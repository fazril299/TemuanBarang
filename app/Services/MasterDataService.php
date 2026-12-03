<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Room;
use Illuminate\Support\Collection;
use InvalidArgumentException;

class MasterDataService
{
    public function getAllCategories(): Collection
    {
        // dipanggil MasterDataController@index -> ambil semua kategori dari Model Category.php + hitung laporannya
        return Category::withCount('reports')->orderBy('name')->get();
    }

    public function createCategory(array $data): Category
    {
        // dipanggil MasterDataController@storeCategory (setelah lolos StoreCategoryRequest.php) -> simpan ke Model Category.php
        return Category::create([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
        ]);
    }

    public function updateCategory(Category $category, array $data): Category
    {
        // dipanggil MasterDataController@updateCategory (setelah lolos UpdateCategoryRequest.php) -> update Model Category.php
        $category->update([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
        ]);

        return $category->fresh();
    }

    public function deleteCategory(Category $category): void
    {
        // dipanggil MasterDataController@destroyCategory -> cek relasi reports() di Category.php, kalo masih dipake gabisa dihapus
        if ($category->reports()->exists()) {
            throw new InvalidArgumentException('Kategori tidak dapat dihapus karena masih digunakan oleh laporan barang.');
        }

        $category->delete();
    }

    public function getAllRooms(): Collection
    {
        // dipanggil MasterDataController@index -> ambil semua ruangan dari Model Room.php + hitung laporannya
        return Room::withCount('reports')->orderBy('name')->get();
    }

    public function createRoom(array $data): Room
    {
        // dipanggil MasterDataController@storeRoom (setelah lolos StoreRoomRequest.php) -> simpan ke Model Room.php
        return Room::create([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
        ]);
    }

    public function updateRoom(Room $room, array $data): Room
    {
        // dipanggil MasterDataController@updateRoom (setelah lolos UpdateRoomRequest.php) -> update Model Room.php
        $room->update([
            'name' => $data['name'],
            'description' => $data['description'] ?? null, 
        ]);

        return $room->fresh();
    }

    public function deleteRoom(Room $room): void // void itu buat ngasih tau kalo fungsi ini ga ngembaliin apa2
    {
        // dipanggil MasterDataController@destroyRoom -> cek relasi reports() di Room.php, kalo masih dipake gabisa dihapus
        if ($room->reports()->exists()) {
            throw new InvalidArgumentException('Ruangan tidak dapat dihapus karena masih terhubung dengan laporan barang.');
        }

        $room->delete();
    }
}
