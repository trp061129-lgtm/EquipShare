<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LoanResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'reservation_id' => $this->reservation_id,
            'user_id' => $this->user_id,
            'serial_number' => $this->serial_number,
            'borrowed_at' => $this->borrowed_at->toIso8601String(),
            'expected_return_at' => $this->expected_return_at?->toIso8601String(),
            'status' => $this->status,
            'equipment_name' => $this->relationLoaded('equipment') ? $this->equipment?->name : null,
            'created_at' => $this->created_at->toIso8601String(),
            'updated_at' => $this->updated_at->toIso8601String(),
        ];
    }
}