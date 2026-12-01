<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use App\Models\Package;

class DashboardController extends Controller
{
    public function index()
    {
        $chartLabels = [];
        $chartValues = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $chartLabels[] = $date->format('d M');
            $chartValues[] = Inquiry::whereDate('created_at', $date->toDateString())->count();
        }

        return view('admin.dashboard', [
            'packageCount' => Package::count(),
            'activePackageCount' => Package::where('is_active', true)->count(),
            'inactivePackageCount' => Package::where('is_active', false)->count(),
            'inquiryCount' => Inquiry::count(),
            'newInquiryCount' => Inquiry::where('status', Inquiry::STATUS_BARU)->count(),
            'contactedInquiryCount' => Inquiry::where('status', Inquiry::STATUS_DIHUBUNGI)->count(),
            'doneInquiryCount' => Inquiry::where('status', Inquiry::STATUS_SELESAI)->count(),
            'todayInquiryCount' => Inquiry::whereDate('created_at', today())->count(),
            'latestInquiries' => Inquiry::with('package')->latest()->take(5)->get(),
            'chartLabels' => $chartLabels,
            'chartValues' => $chartValues,
        ]);
    }
}
