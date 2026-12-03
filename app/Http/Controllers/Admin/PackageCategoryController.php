<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Package;
use App\Models\PackageCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PackageCategoryController extends Controller
{
    public function index()
    {
        return view('admin.categories.index', [
            'categories' => PackageCategory::orderBy('id')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(Request $request)
    {
        $validated = $this->validateCategory($request);

        $base = Str::slug($validated['name']) ?: 'kategori';
        $slug = $base;
        $suffix = 2;

        while (PackageCategory::where('slug', $slug)->exists()) {
            $slug = $base.'-'.$suffix++;
        }

        PackageCategory::create([
            'name' => $validated['name'],
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori berhasil ditambah.');
    }

    public function edit(PackageCategory $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, PackageCategory $category)
    {
        $validated = $this->validateCategory($request);

        $category->update([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori berhasil diubah.');
    }

    public function destroy(PackageCategory $category)
    {
        if (Package::where('category', $category->slug)->exists()) {
            return redirect()->route('admin.categories.index')
                ->with('error', 'Kategori masih dipakai paket dan tidak bisa dihapus.');
        }

        $category->delete();

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }

    protected function validateCategory(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:300'],
            'is_active' => ['sometimes', 'boolean'],
        ]);
    }
}
