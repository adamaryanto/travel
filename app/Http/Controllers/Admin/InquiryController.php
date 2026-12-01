<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use Illuminate\Http\Request;

class InquiryController extends Controller
{
    public function index()
    {
        $inquiries = Inquiry::with('package')->latest()->paginate(20);

        return view('admin.inquiries.index', compact('inquiries'));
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
}
