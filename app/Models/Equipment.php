<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Equipment extends Model
{
    use HasFactory;

    // Nome da tabela
    protected $table = 'equipment';

    // Campos que podem ser preenchidos via formulário/controller
    protected $fillable = [
        'name',
        'description',
        'serial_number',
        'category',
        'status',
        'image',
    ];

    // As tabelas relacionadas usam o serial_number como chave estrangeira

    // Relação: Um equipamento tem várias reservas
    public function reservations()
    {
        return $this->hasMany(Reservation::class, 'serial_number', 'serial_number');
    }

    // Relação: Um equipamento tem vários empréstimos
    public function loans()
    {
        return $this->hasMany(Loan::class, 'serial_number', 'serial_number');
    }

    // Relação: Um equipamento tem vários períodos de indisponibilidade
    public function unavailabilities()
    {
        return $this->hasMany(Unavailability::class, 'serial_number', 'serial_number');
    }

    // Relação: Devoluções do equipamento (através dos empréstimos)
    public function devolutions()
    {
        return $this->hasManyThrough(
            Devolution::class,
            Loan::class,
            'serial_number', // FK em loans
            'loan_id',       // FK em devolutions
            'serial_number', // chave local em equipment
            'id'             // chave local em loans
        );
    }

    // Disco onde ficam as imagens (config/filesystems.php, equipment_images_disk)
    public static function imageDisk(): string
    {
        return config('filesystems.equipment_images_disk', 'public');
    }

    // Endereço público da imagem, ou null se o equipamento não tiver imagem
    public function imageUrl(): ?string
    {
        if (!$this->image) {
            return null;
        }

        // Disco 'public' (public/storage): usa o endereço de onde a página foi pedida,
        // para funcionar mesmo que o APP_URL do .env não seja o do servidor
        if (self::imageDisk() === 'public') {
            return asset('storage/' . $this->image);
        }

        // Bucket (ex.: Laravel Cloud): o endereço vem da configuração do disco
        return Storage::disk(self::imageDisk())->url($this->image);
    }

    public function isAvailable(): bool
    {
        return $this->status === 'available';
    }

    // Nome do estado como aparece na interface
    public function statusLabel(): string
    {
        return match ($this->status) {
            'available' => 'Disponível',
            'borrowed' => 'Emprestado',
            'maintenance' => 'Em manutenção',
            default => 'Indisponível',
        };
    }

    // Classe CSS do estado (definida em public/css/equipshare.css)
    public function statusClass(): string
    {
        return match ($this->status) {
            'available' => 'es-estado es-estado-disponivel',
            'borrowed' => 'es-estado es-estado-emprestado',
            'maintenance' => 'es-estado es-estado-manutencao',
            default => 'es-estado es-estado-indisponivel',
        };
    }

    // Ícone (Bootstrap Icons) que representa a categoria
    public function categoryIcon(): string
    {
        return self::iconForCategory($this->category);
    }

    public static function iconForCategory(?string $category): string
    {
        return match ($category) {
            'Audiovisual' => 'bi-projector',
            'Informática' => 'bi-laptop',
            'Fotografia e vídeo' => 'bi-camera-video',
            'Som' => 'bi-mic',
            'Laboratório' => 'bi-eyedropper',
            'Trabalho de campo' => 'bi-compass',
            default => 'bi-box-seam',
        };
    }
}
