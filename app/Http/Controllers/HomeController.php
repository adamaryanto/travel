<?php

namespace App\Http\Controllers;

use App\Models\Package;
use App\Models\PackageCategory;

class HomeController extends Controller
{
    public function index()
    {
        $packages = Package::where('is_active', true)
            ->orderBy('id')
            ->take(3)
            ->get();

        $categoryList = PackageCategory::where('is_active', true)->orderBy('id')->get();

        $categories = [];

        foreach ($categoryList as $category) {
            $categories[$category->slug] = Package::where('is_active', true)
                ->where('category', $category->slug)
                ->orderBy('id')
                ->take(3)
                ->get();
        }

        return view('home', compact('packages', 'categories', 'categoryList'));
    }
}
