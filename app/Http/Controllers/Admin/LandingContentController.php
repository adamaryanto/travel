<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;

class LandingContentController extends Controller
{
    public function edit()
    {
        $landing = array_replace_recursive(config('landing'), SiteSetting::where('key', 'landing')->first()?->value ?? []);

        return view('admin.landing-content', compact('landing'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'brand' => ['required', 'string', 'max:100'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'hero_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'budget.min' => ['required', 'numeric', 'min:0'],
            'budget.max' => ['required', 'numeric', 'min:0'],
            'budget.step' => ['required', 'integer', 'min:1'],
            'destinations.kicker' => ['required', 'string', 'max:100'],
            'destinations.title' => ['required', 'string', 'max:150'],
            'destinations.items.*.name' => ['required', 'string', 'max:100'],
            'destinations.items.*.region' => ['required', 'string', 'max:100'],
            'destinations.items.*.image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'why.title' => ['required', 'string', 'max:150'],
            'why.items.*.title' => ['required', 'string', 'max:150'],
            'why.items.*.description' => ['required', 'string', 'max:300'],
            'steps.title' => ['required', 'string', 'max:150'],
            'steps.items.*.title' => ['required', 'string', 'max:150'],
            'steps.items.*.description' => ['required', 'string', 'max:300'],
            'faq.title' => ['required', 'string', 'max:150'],
            'faq.items.*.question' => ['required', 'string', 'max:300'],
            'faq.items.*.answer' => ['required', 'string', 'max:1000'],
            'footer.tagline' => ['required', 'string', 'max:300'],
            'footer.contact_title' => ['required', 'string', 'max:100'],
            'footer.contact_detail' => ['required', 'string', 'max:300'],
            'footer.copyright' => ['required', 'string', 'max:300'],
        ]);

        if ((float) $validated['budget']['max'] <= (float) $validated['budget']['min']) {
            return back()->withErrors([
                'budget.max' => 'Budget maksimal harus lebih besar dari budget minimal.',
            ])->withInput();
        }

        $current = SiteSetting::where('key', 'landing')->first()?->value ?? [];

        if ($request->hasFile('logo')) {
            $validated['logo'] = $request->file('logo')->store('branding', 'public');
        } else {
            $validated['logo'] = $current['logo'] ?? null;
        }

        if ($request->hasFile('hero_image')) {
            $validated['hero_image'] = $request->file('hero_image')->store('hero', 'public');
        } else {
            $validated['hero_image'] = $current['hero_image'] ?? config('landing.hero_image');
        }

        foreach ($validated['destinations']['items'] as $i => $item) {
            $file = $request->file("destinations.items.$i.image");
            $validated['destinations']['items'][$i]['image'] = $file
                ? $file->store('destinations', 'public')
                : ($current['destinations']['items'][$i]['image'] ?? $item['image'] ?? '');
        }

        SiteSetting::updateOrCreate(
            ['key' => 'landing'],
            ['value' => $validated]
        );

        return redirect()->route('admin.landing-content.edit')
            ->with('success', 'Konten landing berhasil disimpan.');
    }
}
