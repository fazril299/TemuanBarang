<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Room;
use Illuminate\Support\Collection;
use InvalidArgumentException;

/**
 * Menangani seluruh logika CRUD Data Master (Kategori Barang & Ruangan Sekolah)
 * secara terpisah dari controller dan UI Blade.
 */
class MasterDataService
{
    public function getAllCategories(): Collection
    {
        return Category::withCount('reports')->orderBy('name')->get();
    }

    public function createCategory(array $data): Category
    {
        return Category::create([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
        ]);
    }

    public function updateCategory(Category $category, array $data): Category
    {
        $category->update([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
        ]);

        return $category->fresh();
    }

    public function deleteCategory(Category $category): void
    {
        if ($category->reports()->exists()) {
            throw new InvalidArgumentException('Kategori tidak dapat dihapus karena masih digunakan oleh laporan barang.');
        }

        $category->delete();
    }

    public function getAllRooms(): Collection
    {
        return Room::withCount('reports')->orderBy('name')->get();
    }

    public function createRoom(array $data): Room
    {
        return Room::create([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
        ]);
    }

    public function updateRoom(Room $room, array $data): Room
    {
        $room->update([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
        ]);

        return $room->fresh();
    }

    public function deleteRoom(Room $room): void
    {
        if ($room->reports()->exists()) {
            throw new InvalidArgumentException('Ruangan tidak dapat dihapus karena masih terhubung dengan laporan barang.');
        }

        $room->delete();
    }
}
