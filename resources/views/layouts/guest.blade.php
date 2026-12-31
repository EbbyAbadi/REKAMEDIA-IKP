<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Masuk — Rekap Publikasi NTB</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="icon" type="image/png" href="{{ asset('images/logo-ntb.png') }}">
</head>
<body class="font-sans text-slate-800 antialiased bg-slate-50">
    <div class="min-h-screen flex flex-col lg:flex-row">
        <div class="lg:w-5/12 bg-slate-900 text-white px-8 py-10 lg:px-14 lg:py-16 flex flex-col justify-between">
            <div>
                <div class="flex items-center gap-3">
                   <img src="{{ asset('images/logo-ntb.png') }}"
                        alt="Logo NTB"
                        class="h-10 w-auto object-contain">
                    <span class="text-sm font-medium tracking-wide text-slate-200 uppercase">
                        DISKOMINFOTIK NTB
                    </span>
                </div>
            </div>

            <div class="my-10 lg:my-0">
                <div class="w-10 h-0.5 bg-slate-500 mb-6"></div>
                <h1 class="text-2xl lg:text-3xl font-semibold leading-snug text-white">
                    Sistem Rekapitulasi & Monitoring Publikasi Media
                </h1>
                <p class="mt-4 text-sm leading-relaxed text-slate-300 max-w-sm">
                    Pencatatan terpusat untuk arsip tautan berita, bukti tayang, pemantauan grafik bulanan, dan pencetakan laporan publikasi.
                </p>
            </div>

            <div class="text-xs text-slate-400">
                Akses internal khusus Staff, Admin, dan Pimpinan.
            </div>
        </div>

        <div class="lg:w-7/12 flex flex-col justify-center items-center px-6 py-12 bg-white">
            <div class="w-full max-w-sm">
                {{ $slot }}
            </div>
        </div>
    </div>
</body>
</html>