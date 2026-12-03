<?php

namespace App\Http\Controllers;

use App\Models\Package;
use App\Models\PackageCategory;

class PackageController extends Controller
{
    public function index()
    {
        $packages = Package::where('is_active', true)->orderBy('id')->get();

        return view('packages', compact('packages'));
    }

    public function show(Package $package)
    {
        return view('packages.show', compact('package'));
    }

    public function category(string $category)
    {
        $categoryModel = PackageCategory::where('slug', $category)
            ->where('is_active', true)
            ->firstOrFail();

        $packages = Package::where('is_active', true)
            ->where('category', $category)
            ->orderBy('id')
            ->get();

        return view('packages.category', [
            'packages' => $packages,
            'category' => $category,
            'categoryModel' => $categoryModel,
            'categoryLabel' => $categoryModel->name,
        ]);
    }
}
