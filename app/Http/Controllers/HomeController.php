<?php

namespace App\Http\Controllers;

use App\Models\Package;

class HomeController extends Controller
{
    public function index()
    {
        $packages = Package::where('is_active', true)
            ->orderBy('id')
            ->take(3)
            ->get();

        return view('home', compact('packages'));
    }
}
