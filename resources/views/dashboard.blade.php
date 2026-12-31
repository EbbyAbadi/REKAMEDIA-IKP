@php
    $namaBulan = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
    ];
    $periode = $namaBulan[now()->month] . ' ' . now()->year;
    $platformAktif = $platforms->where('publikasis_count', '>', 0)->count();
    $terbanyak = $platforms->sortByDesc('publikasis_count')->first();
@endphp

<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-semibold text-slate-900">Dashboard</h1>
                <p class="mt-1 text-sm text-slate-500">Ringkasan publikasi media periode {{ $periode }}</p>
            </div>

            <div class="flex items-center gap-2">
                <a href="{{ route('publikasi.index') }}"
                   class="px-3.5 py-2 rounded-md border border-slate-300 bg-white text-sm font-medium text-slate-700 hover:bg-slate-50 transition">
                    Lihat Rekap
                </a>
                @if(auth()->user()->role !== 'pimpinan')
                    <a href="{{ route('publikasi.create') }}"
                       class="px-3.5 py-2 rounded-md bg-slate-900 text-white text-sm font-medium hover:bg-slate-800 transition">
                        + Tambah Publikasi
                    </a>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            <div class="bg-white border border-slate-200 rounded-lg p-5">
                <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Total Bulan Ini</p>
                <p class="mt-2 text-3xl font-semibold text-slate-900 tabular-nums">{{ $total }}</p>
                <p class="mt-1 text-xs text-slate-500">Publikasi tercatat pada {{ $periode }}</p>
            </div>

            <div class="bg-white border border-slate-200 rounded-lg p-5">
                <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Platform Aktif</p>
                <p class="mt-2 text-3xl font-semibold text-slate-900 tabular-nums">
                    {{ $platformAktif }} <span class="text-base font-normal text-slate-400">/ {{ $platforms->count() }}</span>
                </p>
                <p class="mt-1 text-xs text-slate-500">Memiliki minimal satu publikasi bulan ini</p>
            </div>

            <div class="bg-white border border-slate-200 rounded-lg p-5">
                <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Platform Terbanyak</p>
                <p class="mt-2 text-2xl font-semibold text-slate-900 truncate">
                    {{ ($terbanyak && $terbanyak->publikasis_count > 0) ? $terbanyak->nama_platform : '—' }}
                </p>
                <p class="mt-1 text-xs text-slate-500">
                    {{ ($terbanyak && $terbanyak->publikasis_count > 0) ? $terbanyak->publikasis_count . ' publikasi tercatat' : 'Belum ada data bulan ini' }}
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 bg-white border border-slate-200 rounded-lg p-5">
                <div class="mb-4">
                    <h2 class="text-base font-semibold text-slate-900">Jumlah Publikasi per Platform</h2>
                    <p class="text-xs text-slate-500">Data bulan {{ $periode }}</p>
                </div>
                <div class="relative h-72">
                    <canvas id="grafik"></canvas>
                </div>
            </div>

            <div class="bg-white border border-slate-200 rounded-lg p-5 flex flex-col justify-between">
                <div>
                    <h2 class="text-base font-semibold text-slate-900 mb-4">Rincian Angka</h2>
                    <ul class="divide-y divide-slate-100">
                        @forelse($platforms as $p)
                            <li class="py-2.5 flex items-center justify-between text-sm">
                                <span class="text-slate-700">{{ $p->nama_platform }}</span>
                                <span class="font-semibold text-slate-900 tabular-nums">{{ $p->publikasis_count }}</span>
                            </li>
                        @empty
                            <li class="py-4 text-sm text-slate-500">Belum ada platform.</li>
                        @endforelse
                    </ul>
                </div>

                <a href="{{ route('publikasi.index') }}" class="mt-4 pt-3 border-t border-slate-100 text-xs font-medium text-slate-700 hover:text-slate-900 inline-block">
                    Buka tabel data lengkap →
                </a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script>
        new Chart(document.getElementById('grafik'), {
            type: 'bar',
            data: {
                labels: @json($platforms->pluck('nama_platform')),
                datasets: [{
                    label: 'Jumlah publikasi',
                    data: @json($platforms->pluck('publikasis_count')),
                    backgroundColor: '#1e3a5f',
                    hoverBackgroundColor: '#0f2942',
                    borderRadius: 4,
                    maxBarThickness: 48
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: { color: '#475569' }
                    },
                    y: {
                        beginAtZero: true,
                        grid: { color: '#e2e8f0' },
                        ticks: { precision: 0, color: '#64748b' }
                    }
                }
            }
        });
    </script>
</x-app-layout>