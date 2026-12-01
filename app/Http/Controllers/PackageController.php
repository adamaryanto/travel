<?php

namespace App\Http\Controllers;

use App\Models\Package;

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
}
