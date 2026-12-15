<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEquipmentRequest;
use App\Http\Requests\UpdateEquipmentRequest;
use App\Models\Category;
use App\Models\Equipment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EquipmentController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        // Nilai filter yang tidak dikenal diabaikan supaya query tetap aman.
        $categoryId = $request->query('category_id');
        $categoryId = is_numeric($categoryId) ? (int) $categoryId : null;

        $condition = $request->query('condition');
        $kondisiSah = ['baik', 'perlu servis', 'rusak'];
        $condition = in_array($condition, $kondisiSah, true) ? $condition : null;

        $equipments = Equipment::query()
            ->with('category')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('code', 'like', "%{$search}%")
                        ->orWhere('brand', 'like', "%{$search}%");
                });
            })
            ->when($categoryId, function ($query) use ($categoryId) {
                $query->where('category_id', $categoryId);
            })
            ->when($condition, function ($query) use ($condition) {
                $query->where('condition', $condition);
            })
            ->latest()
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('equipments.index', compact(
            'equipments',
            'categories',
            'search',
            'categoryId',
            'condition'
        ));
    }

    public function create(): View
    {
        $categories = Category::orderBy('name')->get();

        return view('equipments.create', compact('categories'));
    }

    public function store(StoreEquipmentRequest $request): RedirectResponse
    {
        Equipment::create($request->validated());

        return redirect()
            ->route('equipments.index')
            ->with('success', 'Data peralatan berhasil ditambahkan.');
    }

    public function edit(int $id): View
    {
        $equipment = Equipment::findOrFail($id);
        $categories = Category::orderBy('name')->get();

        return view('equipments.edit', compact('equipment', 'categories'));
    }

    public function update(UpdateEquipmentRequest $request, int $id): RedirectResponse
    {
        $equipment = Equipment::findOrFail($id);
        $equipment->update($request->validated());

        return redirect()
            ->route('equipments.index')
            ->with('success', 'Data peralatan berhasil diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $equipment = Equipment::findOrFail($id);
        $equipment->delete();

        return redirect()
            ->route('equipments.index')
            ->with('success', 'Data peralatan berhasil dihapus.');
    }
}
