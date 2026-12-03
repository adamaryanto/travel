<?php

namespace App\Http\Controllers;

use App\Mail\InquiryAutoReply;
use App\Mail\InquiryNotification;
use App\Models\Inquiry;
use App\Models\Package;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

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

        $inquiry = Inquiry::create($validated);

        try {
            Mail::to(config('mail.inquiry_admin'))->send(new InquiryNotification($inquiry));
        } catch (\Throwable $e) {
            Log::error('Gagal mengirim notifikasi inquiry ke admin: '.$e->getMessage());
        }

        try {
            Mail::to($inquiry->email)->send(new InquiryAutoReply($inquiry));
        } catch (\Throwable $e) {
            Log::error('Gagal mengirim auto-reply inquiry: '.$e->getMessage());
        }

        return redirect()
            ->to(url('/').'#inquiry')
            ->with('inquiry_success', 'Permintaan informasi Anda sudah terkirim. Staf kami akan menghubungi Anda.');
    }
}
