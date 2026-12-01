<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    /**
     * Store a newly created garment category.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:categories,name'],
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.unique' => 'Kategori dengan nama tersebut sudah tersedia.',
        ]);

        $baseSlug = Str::slug($validated['name']);
        $slug = $baseSlug;
        $counter = 2;

        while (Category::query()->where('slug', $slug)->exists()) {
            $slug = $baseSlug.'-'.$counter;
            $counter++;
        }

        Category::query()->create([
            'name' => $validated['name'],
            'slug' => $slug,
        ]);

        return redirect()
            ->route('admin.portfolios.index')
            ->with('success', 'Kategori baru berhasil ditambahkan.');
    }

    /**
     * Delete a garment category when it has no associated portfolios.
     */
    public function destroy(Category $category): RedirectResponse
    {
        if ($category->portfolios()->exists()) {
            return redirect()
                ->route('admin.portfolios.index')
                ->with('error', 'Kategori tidak dapat dihapus karena masih memiliki karya terkait.');
        }

        $category->delete();

        return redirect()
            ->route('admin.portfolios.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }
}
