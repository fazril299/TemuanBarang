<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\StoreRoomRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Http\Requests\UpdateRoomRequest;
use App\Models\Category;
use App\Models\Room;
use App\Services\MasterDataService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use InvalidArgumentException;

class MasterDataController extends Controller
{
    public function __construct(private readonly MasterDataService $masterDataService) {}

    public function index(): View
    {
        // panggil MasterDataService.php buat ambil semua kategori & ruangan
        $categories = $this->masterDataService->getAllCategories();
        $rooms = $this->masterDataService->getAllRooms();

        // kirim datanya ke view resources/views/halaman/admin/data-master.blade.php
        return view('halaman.admin.data-master', compact('categories', 'rooms'));
    }

    public function storeCategory(StoreCategoryRequest $request): RedirectResponse
    {
        // input divalidasi dulu di StoreCategoryRequest.php -> lalu dikirim ke MasterDataService@createCategory
        $this->masterDataService->createCategory($request->validated());

        return back()->with('success', 'Kategori baru berhasil ditambahkan.');
    }

    public function updateCategory(UpdateCategoryRequest $request, Category $category): RedirectResponse
    {
        // input divalidasi dulu di UpdateCategoryRequest.php -> lalu dikirim ke MasterDataService@updateCategory
        $this->masterDataService->updateCategory($category, $request->validated());

        return back()->with('success', 'Data kategori berhasil diperbarui.');
    }

    // route DELETE /admin/kategori/{category} (admin.categories.destroy di routes/web.php)
    public function destroyCategory(Category $category): RedirectResponse
    {
        try {
            // panggil MasterDataService@deleteCategory buat hapus (gagal kalo masih dipake laporan)
            $this->masterDataService->deleteCategory($category);
        } catch (InvalidArgumentException $e) {
            return back()->withErrors(['master' => $e->getMessage()]);
        }

        return back()->with('success', 'Kategori berhasil dihapus.');
    }

    public function storeRoom(StoreRoomRequest $request): RedirectResponse
    {
        // input divalidasi dulu di StoreRoomRequest.php -> lalu simpan lewat MasterDataService@createRoom
        $this->masterDataService->createRoom($request->validated());

        return back()->with('success', 'Ruangan baru berhasil ditambahkan.');
    }

    public function updateRoom(UpdateRoomRequest $request, Room $room): RedirectResponse
    {
        // input divalidasi dulu di UpdateRoomRequest.php -> lalu update lewat MasterDataService@updateRoom
        $this->masterDataService->updateRoom($room, $request->validated());

        return back()->with('success', 'Data ruangan berhasil diperbarui.');
    }

    // route DELETE /admin/ruangan/{room} (admin.rooms.destroy di routes/web.php)
    public function destroyRoom(Room $room): RedirectResponse
    {
        try {
            // panggil MasterDataService@deleteRoom buat hapus ruangan
            $this->masterDataService->deleteRoom($room);
        } catch (InvalidArgumentException $e) {
            return back()->withErrors(['master' => $e->getMessage()]);
        }

        return back()->with('success', 'Ruangan berhasil dihapus.');
    }
}
