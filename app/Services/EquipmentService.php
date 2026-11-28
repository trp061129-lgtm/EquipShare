<?php

namespace App\Services;

use App\Models\Equipment;

class EquipmentService
{
    /**
     * Get filtered equipments based on search and filter criteria.
     */
    public function getFilteredEquipments(?string $search, ?string $category, ?string $status): array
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

        return $query->get();
    }

    /**
     * Get unique categories.
     */
    public function getCategories(): array
    {
        return Equipment::select('category')->distinct()->pluck('category');
    }

    /**
     * Count equipments by status.
     */
    public function getCountsByStatus(): array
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
    public function getFeaturedEquipments(int $limit = 6): array
    {
        return Equipment::where('status', 'available')->take($limit)->get();
    }
}
