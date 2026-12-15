<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        $categories = Category::withCount('equipments')
            ->orderBy('name')
            ->get();

        return view('categories.index', compact('categories'));
    }

    public function destroy(int $id): RedirectResponse
    {
        $category = Category::findOrFail($id);

        try {
            $category->delete();

            return redirect()
                ->route('categories.index')
                ->with('success', 'Kategori berhasil dihapus.');
        } catch (QueryException $e) {
            report($e);

            return redirect()
                ->route('categories.index')
                ->with('error', 'Kategori tidak dapat dihapus karena masih digunakan oleh data peralatan.');
        }
    }
}
