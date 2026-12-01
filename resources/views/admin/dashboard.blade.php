@extends('layouts.admin')

@section('title', 'Dashboard Ringkasan')

@section('content')
<div class="mb-8 flex flex-col md:flex-row md:items-end justify-between gap-4">
    <div>
        <h2 class="text-2xl font-black text-slate-900 tracking-tight font-outfit uppercase">Dashboard Ringkasan</h2>
        <p class="text-sm text-slate-500 mt-1">Pantau performa paket wisata dan inquiry ValteraTravel hari ini secara real-time.</p>
    </div>
    <div class="flex gap-2">
        <a href="{{ route('admin.packages.create') }}" class="px-4 py-2 bg-[#0f6b6e] text-white rounded-xl text-xs font-bold hover:bg-[#0b5457] shadow-sm flex items-center gap-2 transition-all">
            <i data-lucide="plus" size="14"></i> Tambah Paket
        </a>
    </div>
</div>

<!-- 1. KARTU STATISTIK UTAMA -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Inquiry Masuk -->
    <div class="bg-white p-6 rounded-xl border border-[#e5ebe8] shadow-none">
        <div class="flex justify-between items-start mb-4">
            <div class="w-12 h-12 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center border border-emerald-100">
                <i data-lucide="mail" size="24"></i>
            </div>
            <span class="text-[10px] font-medium text-emerald-600 bg-emerald-50 px-2 py-1 rounded-md border border-emerald-100">{{ $todayInquiryCount }} Hari Ini</span>
        </div>
        <h3 class="text-xl font-semibold text-[#10272b] mb-1">{{ $inquiryCount }}</h3>
        <p class="text-xs text-[#6b7c7a]">Inquiry Masuk</p>
    </div>

    <!-- Inquiry Baru -->
    <div class="bg-white p-6 rounded-xl border border-[#e5ebe8] shadow-none">
        <div class="flex justify-between items-start mb-4">
            <div class="w-12 h-12 rounded-lg bg-[#eaf3f2] text-[#0f6b6e] flex items-center justify-center border border-[#cfe3e1]">
                <i data-lucide="inbox" size="24"></i>
            </div>
            <span class="text-[10px] font-medium text-[#0f6b6e] bg-[#eaf3f2] px-2 py-1 rounded-md border border-[#cfe3e1]">{{ $newInquiryCount }} Baru</span>
        </div>
        <h3 class="text-xl font-semibold text-[#10272b] mb-1">{{ $newInquiryCount }}</h3>
        <p class="text-xs text-[#6b7c7a]">Inquiry Baru</p>
    </div>

    <!-- Paket Aktif -->
    <div class="bg-white p-6 rounded-xl border border-[#e5ebe8] shadow-none">
        <div class="flex justify-between items-start mb-4">
            <div class="w-12 h-12 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center border border-indigo-100">
                <i data-lucide="briefcase" size="24"></i>
            </div>
            <span class="text-[10px] font-medium text-indigo-600 bg-indigo-50 px-2 py-1 rounded-md border border-indigo-100">{{ $activePackageCount }} Aktif</span>
        </div>
        <h3 class="text-xl font-semibold text-[#10272b] mb-1">{{ $activePackageCount }}</h3>
        <p class="text-xs text-[#6b7c7a]">Paket Aktif</p>
    </div>

    <!-- Total Paket -->
    <div class="bg-white p-6 rounded-xl border border-[#e5ebe8] shadow-none">
        <div class="flex justify-between items-start mb-4">
            <div class="w-12 h-12 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center border border-amber-100">
                <i data-lucide="map" size="24"></i>
            </div>
            <i data-lucide="trending-up" class="text-emerald-500" size="18"></i>
        </div>
        <h3 class="text-xl font-semibold text-[#10272b] mb-1">{{ $packageCount }}</h3>
        <p class="text-xs text-[#6b7c7a]">Total Paket</p>
    </div>
</div>

<!-- 2. GRAFIK DAN MONITORING -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
    <!-- Chart: Tren Inquiry -->
    <div class="lg:col-span-2 bg-white border border-[#e5ebe8] rounded-xl p-6 md:p-8 shadow-none">
        <div class="flex justify-between items-center mb-8">
            <div>
                <h3 class="text-base font-semibold text-[#10272b]">Tren Inquiry Masuk</h3>
                <p class="text-xs text-[#8a9997] mt-0.5">Permintaan informasi dalam 7 hari terakhir</p>
            </div>
            <div class="flex items-center gap-2">
                <span class="w-3 h-1 bg-[#0f6b6e] rounded-full"></span>
                <span class="text-xs text-[#8a9997]">Inquiry</span>
            </div>
        </div>
        <div id="inquiryChart" class="w-full h-80"></div>
    </div>

    <!-- Monitoring Status Inquiry -->
    <div class="lg:col-span-1 bg-white border border-[#e5ebe8] rounded-xl p-6 md:p-8 shadow-none flex flex-col">
        <h3 class="text-base font-semibold text-[#10272b] mb-1">Status Inquiry</h3>
        <p class="text-xs text-[#8a9997] mb-8">Distribusi tindak lanjut inquiry saat ini</p>

        <div class="space-y-6 flex-1 flex flex-col justify-center">
            @php
                $totalInq = max($inquiryCount, 1);
                $newPct = round(($newInquiryCount / $totalInq) * 100);
                $contactedPct = round(($contactedInquiryCount / $totalInq) * 100);
                $donePct = round(($doneInquiryCount / $totalInq) * 100);
            @endphp

            <div>
                <div class="flex justify-between items-end mb-2">
                    <span class="text-xs font-medium text-[#31423f] flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
                        BARU
                    </span>
                    <span class="text-xs font-medium text-[#10272b]">{{ $newInquiryCount }} Inquiry</span>
                </div>
                <div class="w-full bg-[#f7f8f8] rounded-full h-2 border border-[#eef2f0] overflow-hidden">
                    <div class="bg-amber-500 h-full rounded-full transition-all duration-1000" style="width: {{ $newPct }}%"></div>
                </div>
            </div>

            <div>
                <div class="flex justify-between items-end mb-2">
                    <span class="text-xs font-medium text-[#31423f] flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-blue-500"></span>
                        DIHUBUNGI
                    </span>
                    <span class="text-xs font-medium text-[#10272b]">{{ $contactedInquiryCount }} Inquiry</span>
                </div>
                <div class="w-full bg-[#f7f8f8] rounded-full h-2 border border-[#eef2f0] overflow-hidden">
                    <div class="bg-blue-500 h-full rounded-full transition-all duration-1000" style="width: {{ $contactedPct }}%"></div>
                </div>
            </div>

            <div>
                <div class="flex justify-between items-end mb-2">
                    <span class="text-xs font-medium text-[#31423f] flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                        SELESAI
                    </span>
                    <span class="text-xs font-medium text-[#10272b]">{{ $doneInquiryCount }} Inquiry</span>
                </div>
                <div class="w-full bg-[#f7f8f8] rounded-full h-2 border border-[#eef2f0] overflow-hidden">
                    <div class="bg-emerald-500 h-full rounded-full transition-all duration-1000" style="width: {{ $donePct }}%"></div>
                </div>
            </div>

            <div class="mt-auto pt-8 border-t border-[#eef2f0] flex items-center justify-between">
                <div class="text-center">
                    <p class="text-[10px] font-medium text-[#8a9997] mb-1">Total Inquiry</p>
                    <p class="text-lg font-semibold text-[#10272b]">{{ $inquiryCount }}</p>
                </div>
                <div class="h-10 w-px bg-[#eef2f0]"></div>
                <div class="text-center">
                    <p class="text-[10px] font-medium text-[#8a9997] mb-1">Selesai</p>
                    <p class="text-lg font-semibold text-emerald-600">{{ $doneInquiryCount }}</p>
                </div>
                <div class="h-10 w-px bg-[#eef2f0]"></div>
                <div class="text-center">
                    <p class="text-[10px] font-medium text-[#8a9997] mb-1">Baru</p>
                    <p class="text-lg font-semibold text-amber-500">{{ $newInquiryCount }}</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 3. TABEL INQUIRY TERBARU -->
<div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden mb-10">
    <div class="px-8 py-6 border-b border-slate-100 flex justify-between items-center bg-slate-50/30">
        <div>
            <h3 class="text-base font-black text-[#0f6b6e] uppercase tracking-tighter">Inquiry Terbaru</h3>
            <p class="text-[11px] text-slate-400 font-bold uppercase tracking-widest mt-1">5 Permintaan terakhir yang masuk</p>
        </div>
        <a href="{{ route('admin.inquiries.index') }}" class="px-4 py-2 bg-white border border-slate-200 rounded-xl text-[11px] font-black text-[#0f6b6e] hover:bg-[#eaf3f2] transition-all uppercase tracking-widest shadow-sm">
            Semua Data &rarr;
        </a>
    </div>

    @if ($latestInquiries->isEmpty())
        <div class="admin-empty">Belum ada inquiry masuk.</div>
    @else
        <!-- Desktop Table -->
        <div class="hidden md:block overflow-x-auto px-4 pb-4">
            <table class="min-w-full">
                <thead>
                    <tr>
                        <th class="px-6 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest border-b border-slate-100">ID</th>
                        <th class="px-6 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest border-b border-slate-100">Pelanggan</th>
                        <th class="px-6 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest border-b border-slate-100">Paket Wisata</th>
                        <th class="px-6 py-4 text-center text-[10px] font-black text-slate-400 uppercase tracking-widest border-b border-slate-100">Tanggal</th>
                        <th class="px-6 py-4 text-center text-[10px] font-black text-slate-400 uppercase tracking-widest border-b border-slate-100">Status</th>
                        <th class="px-6 py-4 text-right text-[10px] font-black text-slate-400 uppercase tracking-widest border-b border-slate-100">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($latestInquiries as $inquiry)
                        @php
                            $statusColor = match ($inquiry->status) {
                                'selesai' => 'bg-emerald-50 text-emerald-600 border-emerald-100',
                                'dihubungi' => 'bg-blue-50 text-blue-600 border-blue-100',
                                default => 'bg-amber-50 text-amber-600 border-amber-100',
                            };
                        @endphp
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-[11px] font-black text-[#0f6b6e] font-mono bg-slate-50 px-2 py-1 rounded border border-slate-100">#INQ-{{ $inquiry->id }}</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <p class="text-sm font-bold text-slate-900 leading-none mb-1">{{ $inquiry->name }}</p>
                                <p class="text-[11px] font-medium text-slate-400">{{ $inquiry->email }}</p>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-sm font-semibold text-slate-700">{{ $inquiry->package?->name ?? 'Permintaan Umum' }}</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <span class="text-xs font-medium text-slate-500">{{ $inquiry->created_at->format('d M Y, H:i') }}</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <span class="px-2.5 py-1 rounded-lg text-[10px] font-black uppercase tracking-wider border {{ $statusColor }}">
                                    {{ $inquiry->status }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right">
                                <a href="{{ route('admin.inquiries.show', $inquiry) }}" class="text-[#0f6b6e] hover:text-[#0b5457] transition-colors inline-flex items-center">
                                    <i data-lucide="arrow-right-circle" size="22"></i>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Mobile Card Layout -->
        <div class="block md:hidden px-6 pb-6 pt-4 space-y-4">
            @foreach ($latestInquiries as $inquiry)
                @php
                    $statusColor = match ($inquiry->status) {
                        'selesai' => 'bg-emerald-50 text-emerald-600 border-emerald-100',
                        'dihubungi' => 'bg-blue-50 text-blue-600 border-blue-100',
                        default => 'bg-amber-50 text-amber-600 border-amber-100',
                    };
                @endphp
                <div class="bg-slate-50/50 border border-slate-100 rounded-2xl p-5 space-y-3">
                    <div class="flex justify-between items-center">
                        <span class="text-[11px] font-black text-[#0f6b6e] font-mono bg-white px-2.5 py-1 rounded border border-slate-200">#INQ-{{ $inquiry->id }}</span>
                        <span class="px-2.5 py-1 rounded-lg text-[10px] font-black uppercase tracking-wider border {{ $statusColor }}">
                            {{ $inquiry->status }}
                        </span>
                    </div>
                    <div>
                        <p class="font-bold text-slate-900">{{ $inquiry->name }}</p>
                        <p class="text-xs text-slate-400">{{ $inquiry->email }}</p>
                    </div>
                    <div class="pt-3 border-t border-slate-100 flex justify-between items-center">
                        <span class="text-xs font-medium text-slate-600">{{ $inquiry->package?->name ?? 'Permintaan Umum' }}</span>
                        <a href="{{ route('admin.inquiries.show', $inquiry) }}" class="flex items-center gap-1.5 text-[10px] font-black text-[#0f6b6e] bg-white border border-slate-200 px-3 py-1.5 rounded-xl uppercase tracking-wider">
                            Detail <i data-lucide="arrow-right-circle" size="14"></i>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    const isMobile = window.innerWidth < 768;
    const options = {
        series: [{
            name: 'Inquiry Masuk',
            type: 'area',
            data: @json($chartValues)
        }],
        chart: {
            height: isMobile ? 260 : 320,
            type: 'area',
            fontFamily: 'Inter, sans-serif',
            toolbar: { show: false },
            zoom: { enabled: false }
        },
        stroke: {
            curve: 'smooth',
            width: 3
        },
        colors: ['#0f6b6e'],
        fill: {
            type: 'gradient',
            gradient: {
                shadeIntensity: 1,
                opacityFrom: 0.4,
                opacityTo: 0.05,
                stops: [0, 100]
            }
        },
        dataLabels: { enabled: false },
        labels: @json($chartLabels),
        xaxis: {
            axisBorder: { show: false },
            axisTicks: { show: false },
            labels: {
                style: { colors: '#94a3b8', fontSize: isMobile ? '10px' : '11px', fontWeight: 600 }
            }
        },
        yaxis: {
            min: 0,
            forceNiceScale: true,
            labels: {
                formatter: function (val) { return Math.round(val); },
                style: { colors: '#94a3b8', fontSize: isMobile ? '10px' : '11px', fontWeight: 600 }
            }
        },
        legend: { show: false },
        grid: {
            borderColor: '#f1f5f9',
            strokeDashArray: 6,
            yaxis: { lines: { show: true } }
        },
        markers: {
            size: 0,
            hover: { size: 6, strokeWidth: 3 }
        }
    };

    const chart = new ApexCharts(document.querySelector('#inquiryChart'), options);
    chart.render();
</script>
@endpush
