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

/**
 * Controller khusus CRUD Data Master (Kategori Barang & Ruangan Sekolah).
 * Seluruh validasi ditangani FormRequest dan seluruh logika ditangani MasterDataService.
 */
class MasterDataController extends Controller
{
    public function __construct(private readonly MasterDataService $masterDataService) {}

    public function index(): View
    {
        $categories = $this->masterDataService->getAllCategories();
        $rooms = $this->masterDataService->getAllRooms();

        return view('pages.admin.master-data', compact('categories', 'rooms'));
    }

    public function storeCategory(StoreCategoryRequest $request): RedirectResponse
    {
        $this->masterDataService->createCategory($request->validated());

        return back()->with('success', 'Kategori baru berhasil ditambahkan.');
    }

    public function updateCategory(UpdateCategoryRequest $request, Category $category): RedirectResponse
    {
        $this->masterDataService->updateCategory($category, $request->validated());

        return back()->with('success', 'Data kategori berhasil diperbarui.');
    }

    public function destroyCategory(Category $category): RedirectResponse
    {
        try {
            $this->masterDataService->deleteCategory($category);
        } catch (InvalidArgumentException $e) {
            return back()->withErrors(['master' => $e->getMessage()]);
        }

        return back()->with('success', 'Kategori berhasil dihapus.');
    }

    public function storeRoom(StoreRoomRequest $request): RedirectResponse
    {
        $this->masterDataService->createRoom($request->validated());

        return back()->with('success', 'Ruangan baru berhasil ditambahkan.');
    }

    public function updateRoom(UpdateRoomRequest $request, Room $room): RedirectResponse
    {
        $this->masterDataService->updateRoom($room, $request->validated());

        return back()->with('success', 'Data ruangan berhasil diperbarui.');
    }

    public function destroyRoom(Room $room): RedirectResponse
    {
        try {
            $this->masterDataService->deleteRoom($room);
        } catch (InvalidArgumentException $e) {
            return back()->withErrors(['master' => $e->getMessage()]);
        }

        return back()->with('success', 'Ruangan berhasil dihapus.');
    }
}
