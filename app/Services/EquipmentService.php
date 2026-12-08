<?php

namespace App\Services;

use App\Models\Equipment;
use App\Models\Loan;
use App\Models\Reservation;
use App\Models\Unavailability;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class EquipmentService
{
    /**
     * Get filtered equipments based on search and filter criteria.
     */
    public function getFilteredEquipments(?string $search, ?string $category, ?string $status)
    {
        $query = Equipment::query();

        // Search by name or serial number
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                    ->orWhere('serial_number', 'LIKE', "%{$search}%");
            });
        }

        // Filter by category
        if ($category) {
            $query->where('category', $category);
        }

        // Filter by status
        if ($status) {
            $query->where('status', $status);
        }

        // 12 por página; withQueryString mantém a pesquisa e os filtros ao mudar de página
        return $query->orderBy('name')->paginate(12)->withQueryString();
    }

    /**
     * Cria um equipamento e guarda a imagem, se vier uma.
     */
    public function createEquipment(array $data, ?UploadedFile $image = null): Equipment
    {
        unset($data['image'], $data['remove_image']);

        if ($image) {
            $data['image'] = $this->storeImage($image);
        }

        return Equipment::create($data);
    }

    /**
     * Atualiza um equipamento. Uma imagem nova substitui a anterior;
     * $removeImage apaga a imagem atual sem pôr outra.
     */
    public function updateEquipment(Equipment $equipment, array $data, ?UploadedFile $image = null, bool $removeImage = false): Equipment
    {
        unset($data['image'], $data['remove_image']);
        $oldImage = $equipment->image;

        if ($image) {
            $data['image'] = $this->storeImage($image);
        } elseif ($removeImage) {
            $data['image'] = null;
        }

        $equipment->update($data);

        // A imagem antiga só é apagada depois de o registo estar atualizado
        if ($oldImage && $oldImage !== $equipment->image) {
            $this->deleteImage($oldImage);
        }

        // Se estiver emprestado ou em manutenção, esse estado prevalece sobre o do formulário
        $this->refreshStatus($equipment);

        return $equipment;
    }

    /**
     * Apaga o equipamento e a sua imagem.
     */
    public function deleteEquipment(Equipment $equipment): void
    {
        $image = $equipment->image;
        $equipment->delete();

        if ($image) {
            $this->deleteImage($image);
        }
    }

    // Guarda a imagem com um nome aleatório na pasta 'equipamentos' do disco configurado
    private function storeImage(UploadedFile $image): string
    {
        return $image->store('equipamentos', Equipment::imageDisk());
    }

    private function deleteImage(string $path): void
    {
        Storage::disk(Equipment::imageDisk())->delete($path);
    }

    /**
     * Get unique categories.
     */
    public function getCategories()
    {
        return Equipment::select('category')->distinct()->pluck('category');
    }

    /**
     * Categorias com o total de equipamentos e quantos estão disponíveis agora.
     */
    public function getCategorySummary()
    {
        return Equipment::query()
            ->select('category')
            ->selectRaw('COUNT(*) as total')
            ->selectRaw("SUM(CASE WHEN status = 'available' THEN 1 ELSE 0 END) as available")
            ->whereNotNull('category')
            ->groupBy('category')
            ->orderBy('category')
            ->get();
    }

    /**
     * Count equipments by status.
     */
    public function getCountsByStatus()
    {
        return [
            'available' => Equipment::where('status', 'available')->count(),
            'borrowed' => Equipment::where('status', 'borrowed')->count(),
            'maintenance' => Equipment::where('status', 'maintenance')->count(),
            'unavailable' => Equipment::where('status', 'unavailable')->count(),
        ];
    }

    /**
     * Get featured equipments.
     */
    public function getFeaturedEquipments(int $limit = 6)
    {
        // Ao acaso, para a página inicial mostrar equipamentos de várias categorias
        return Equipment::where('status', 'available')->inRandomOrder()->take($limit)->get();
    }

    /**
     * Verifica se o equipamento já está ocupado no intervalo [start, end] (RF04/RF07).
     * Conta como ocupado: reservas aprovadas, empréstimos ativos/em atraso
     * e indisponibilidades que se sobreponham ao intervalo.
     * Devolve a mensagem do conflito, ou null se estiver livre.
     */
    public function findConflict(string $serialNumber, $start, $end, ?int $ignoreReservationId = null): ?string
    {
        $approvedReservation = Reservation::where('serial_number', $serialNumber)
            ->where('status', 'approved')
            ->when($ignoreReservationId, fn ($q) => $q->where('id', '!=', $ignoreReservationId))
            ->where('requested_start_date', '<', $end)
            ->where('requested_end_date', '>', $start)
            ->exists();

        if ($approvedReservation) {
            return 'O equipamento já tem uma reserva aprovada nessas datas.';
        }

        // Um empréstimo em atraso continua a ocupar o equipamento até ser devolvido
        $activeLoan = Loan::where('serial_number', $serialNumber)
            ->whereIn('status', ['active', 'overdue'])
            ->where('borrowed_at', '<', $end)
            ->where(function ($q) use ($start) {
                $q->where('expected_return_at', '>', $start)
                    ->orWhere('status', 'overdue');
            })
            ->exists();

        if ($activeLoan) {
            return 'O equipamento está emprestado nessas datas.';
        }

        // Indisponibilidade sem data de fim continua em vigor
        $unavailability = Unavailability::where('serial_number', $serialNumber)
            ->where('start_date', '<', $end)
            ->where(function ($q) use ($start) {
                $q->whereNull('end_date')->orWhere('end_date', '>', $start);
            })
            ->exists();

        if ($unavailability) {
            return 'O equipamento está indisponível (manutenção/avaria) nessas datas.';
        }

        return null;
    }

    /**
     * Recalcula o estado de um equipamento a partir dos registos:
     * - empréstimo ativo/em atraso -> 'borrowed'
     * - indisponibilidade em vigor agora -> 'maintenance'
     * - caso contrário volta a 'available' (um 'unavailable' definido à mão mantém-se)
     */
    public function refreshStatus(Equipment $equipment): void
    {
        $hasOpenLoan = Loan::where('serial_number', $equipment->serial_number)
            ->whereIn('status', ['active', 'overdue'])
            ->exists();

        $now = now();
        $inMaintenance = Unavailability::where('serial_number', $equipment->serial_number)
            ->where('start_date', '<=', $now)
            ->where(function ($q) use ($now) {
                $q->whereNull('end_date')->orWhere('end_date', '>', $now);
            })
            ->exists();

        if ($hasOpenLoan) {
            $status = 'borrowed';
        } elseif ($inMaintenance) {
            $status = 'maintenance';
        } elseif (in_array($equipment->status, ['borrowed', 'maintenance'])) {
            $status = 'available';
        } else {
            $status = $equipment->status;
        }

        if ($status !== $equipment->status) {
            $equipment->update(['status' => $status]);
        }
    }
}
