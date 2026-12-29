<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index()
    {
        return view('admin.categories', ['categories' => Category::withCount(['lostReports', 'foundItems'])->orderBy('name')->paginate(15)]);
    }

    public function form(?Category $category = null)
    {
        return view('admin.category', ['category' => $category ?? new Category]);
    }

    public function save(Request $request, ?Category $category = null)
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:80', Rule::unique('categories')->ignore($category?->id)],
            'description' => 'nullable|string|max:240']);
        $entry = $category ?? new Category;
        $entry->fill($data)->save();
        Activity::record(($category ? 'Mengubah' : 'Membuat').' kategori · '.$entry->name);

        return to_route('categories.index')->with('success', 'Kategori berhasil disimpan.');
    }

    public function destroy(Category $category)
    {
        if ($category->lostReports()->exists() || $category->foundItems()->exists()) {
            return back()->withErrors(['category' => 'Pindahkan laporan ke kategori lain sebelum menghapus kategori ini.']);
        }
        $category->delete();
        Activity::record('Menghapus kategori · '.$category->name);

        return to_route('categories.index')->with('success', 'Kategori dihapus.');
    }
}
