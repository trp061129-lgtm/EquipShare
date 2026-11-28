<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DevolutionResource extends JsonResource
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
            'loan_id' => $this->loan_id,
            'returned_at' => $this->returned_at->toIso8601String(),
            'condition_on_return' => $this->condition_on_return,
            'observations' => $this->observations,
            'received_by_user_id' => $this->received_by_user_id,
            'user_name' => $this->relationLoaded('receivedByUser') ? $this->receivedByUser->name : null,
            'created_at' => $this->created_at->toIso8601String(),
            'updated_at' => $this->updated_at->toIso8601String(),
        ];
    }
}