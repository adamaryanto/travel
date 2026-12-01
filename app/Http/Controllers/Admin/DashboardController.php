<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use App\Models\Package;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'packageCount' => Package::count(),
            'activePackageCount' => Package::where('is_active', true)->count(),
            'inactivePackageCount' => Package::where('is_active', false)->count(),
            'inquiryCount' => Inquiry::count(),
            'newInquiryCount' => Inquiry::where('status', Inquiry::STATUS_BARU)->count(),
            'todayInquiryCount' => Inquiry::whereDate('created_at', today())->count(),
            'latestInquiries' => Inquiry::with('package')->latest()->take(3)->get(),
        ]);
    }
}
