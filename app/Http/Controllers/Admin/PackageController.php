<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Package;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PackageController extends Controller
{
    public function index()
    {
        $packages = Package::orderBy('id')->get();

        return view('admin.packages.index', compact('packages'));
    }

    public function create()
    {
        return view('admin.packages.create');
    }

    public function store(Request $request)
    {
        $validated = $this->validatePackage($request);

        $validated['slug'] = $this->uniqueSlug($validated['name']);
        $validated['departure_dates'] = $this->parseDepartureDates($validated['departure_dates'] ?? null);

        if ($request->hasFile('image')) {
            $validated['image_url'] = $request->file('image')->store('packages', 'public');
        }

        Package::create($validated);

        return redirect()->route('admin.packages.index')
            ->with('success', 'Paket berhasil ditambah.');
    }

    public function edit(Package $package)
    {
        return view('admin.packages.edit', compact('package'));
    }

    public function update(Request $request, Package $package)
    {
        $validated = $this->validatePackage($request, $package->id);

        $validated['slug'] = $this->uniqueSlug($validated['name'], $package->id);
        $validated['departure_dates'] = $this->parseDepartureDates($validated['departure_dates'] ?? null);

        if ($request->hasFile('image')) {
            $validated['image_url'] = $request->file('image')->store('packages', 'public');
        }

        $package->update($validated);

        return redirect()->route('admin.packages.index')
            ->with('success', 'Paket berhasil diubah.');
    }

    public function destroy(Package $package)
    {
        $package->delete();

        return redirect()->route('admin.packages.index')
            ->with('success', 'Paket berhasil dihapus.');
    }

    public function toggle(Package $package)
    {
        $package->update(['is_active' => ! $package->is_active]);

        return redirect()->route('admin.packages.index')
            ->with('success', $package->is_active ? 'Paket diaktifkan.' : 'Paket dinonaktifkan.');
    }

    protected function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'paket';
        $slug = $base;
        $suffix = 2;

        while (Package::where('slug', $slug)
            ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = $base.'-'.$suffix++;
        }

        return $slug;
    }

    protected function validatePackage(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'location' => ['required', 'string', 'max:100'],
            'country' => ['required', 'string', 'max:100'],
            'category' => ['required', 'string', 'exists:package_categories,slug'],
            'duration_days' => ['required', 'integer', 'min:1', 'max:365'],
            'highlights' => ['required', 'string', 'max:500'],
            'image' => [$ignoreId ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'price_per_person' => ['nullable', 'numeric', 'min:0'],
            'departure_dates' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['sometimes', 'boolean'],
        ]);
    }

    /**
     * Terima tanggal berangkat sebagai teks, satu tanggal per baris
     * (YYYY-MM-DD), simpan sebagai JSON array.
     */
    protected function parseDepartureDates(?string $input): ?array
    {
        if ($input === null || trim($input) === '') {
            return null;
        }

        $dates = array_values(array_filter(array_map(
            fn ($line) => trim($line),
            preg_split('/\r\n|\r|\n/', $input)
        )));

        return $dates === [] ? null : $dates;
    }
}
