<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\InquiryReply;
use App\Models\Inquiry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class InquiryController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->input('q', ''));

        $query = Inquiry::with('package')->latest();

        if ($q !== '') {
            $query->where(function ($w) use ($q) {
                $w->where('name', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%")
                    ->orWhere('phone', 'like', "%{$q}%")
                    ->orWhereHas('package', fn ($p) => $p->where('name', 'like', "%{$q}%"));
            });
        }

        $inquiries = $query->paginate(20)->withQueryString();

        return view('admin.inquiries.index', compact('inquiries', 'q'));
    }

    public function show(Inquiry $inquiry)
    {
        $inquiry->load('package');

        return view('admin.inquiries.show', compact('inquiry'));
    }

    public function update(Request $request, Inquiry $inquiry)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:'.implode(',', Inquiry::statuses())],
        ]);

        $inquiry->update($validated);

        return redirect()->route('admin.inquiries.show', $inquiry)
            ->with('success', 'Status inquiry diubah menjadi "'.$validated['status'].'".');
    }

    public function reply(Request $request, Inquiry $inquiry)
    {
        $validated = $request->validate([
            'reply_message' => ['required', 'string', 'max:2000'],
        ]);

        $inquiry->update([
            'reply_message' => $validated['reply_message'],
            'replied_at' => now(),
            'status' => Inquiry::STATUS_SELESAI,
        ]);

        try {
            Mail::to($inquiry->email)->send(new InquiryReply($inquiry));
            $message = 'Balasan terkirim ke '.$inquiry->email.'.';
        } catch (\Throwable $e) {
            Log::error('Gagal mengirim balasan inquiry: '.$e->getMessage());
            $message = 'Balasan tersimpan, tetapi email gagal dikirim. Cek log aplikasi.';
        }

        return redirect()->route('admin.inquiries.show', $inquiry)
            ->with('success', $message);
    }
}
