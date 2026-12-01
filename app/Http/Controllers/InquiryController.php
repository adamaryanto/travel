<?php

namespace App\Http\Controllers;

use App\Models\Inquiry;
use App\Models\Package;
use Illuminate\Http\Request;

class InquiryController extends Controller
{
    public function create()
    {
        $packages = Package::where('is_active', true)->orderBy('id')->get();

        return view('inquiry', compact('packages'));
    }

    public function history()
    {
        $inquiries = Inquiry::with('package')
            ->where('email', auth()->user()->email)
            ->latest()
            ->get();

        return view('inquiry-history', compact('inquiries'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['nullable', 'string', 'max:30'],
            'package_id' => ['nullable', 'exists:packages,id'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        Inquiry::create($validated);

        return redirect()
            ->to(url('/').'#inquiry')
            ->with('inquiry_success', 'Permintaan informasi Anda sudah terkirim. Staf kami akan menghubungi Anda.');
    }
}
