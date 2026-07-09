<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-background text-text-primary">
        <div class="min-h-screen relative overflow-hidden bg-background">
            <div class="pointer-events-none absolute inset-x-0 top-0 h-72 bg-gradient-to-r from-primary/15 via-transparent to-cyan-400/10 blur-3xl"></div>
            <div class="pointer-events-none absolute left-1/2 top-1/3 h-72 w-72 -translate-x-1/2 rounded-full bg-primary/10 blur-3xl"></div>

            <div class="relative flex min-h-screen items-center justify-center px-4 py-12 sm:px-6">
                <div class="w-full max-w-5xl space-y-8">
                    <div class="text-center">
                        <a href="/" class="text-4xl font-semibold tracking-tight text-text-primary transition hover:text-primary-light">{{ config('app.name', 'Laravel') }}</a>
                        <p class="mt-3 text-sm text-text-muted sm:text-base">Akses dashboard Mahasiswa dan manajemen tugas dengan antarmuka yang dirancang untuk fokus dan produktivitas.</p>
                    </div>

                    <div class="grid gap-6 lg:grid-cols-[1.15fr_0.85fr]">
                        <div class="hidden rounded-[32px] border border-border bg-surface-elevated p-10 shadow-glow lg:block">
                            <div class="space-y-6">
                                <div class="rounded-3xl bg-primary/5 p-6">
                                    <p class="text-sm uppercase tracking-[0.24em] text-primary">Selamat datang</p>
                                    <h2 class="mt-4 text-3xl font-semibold text-text-primary">Masuk ke sistem manajemen tugas mahasiswa</h2>
                                </div>

                                <div class="space-y-4">
                                    <div class="rounded-3xl bg-background/80 p-5 border border-border">
                                        <p class="text-sm font-semibold text-text-primary">Dashboard khusus mahasiswa</p>
                                        <p class="mt-2 text-sm text-text-muted">Lihat status tugas, deadline, dan pelaporan aktivitas Anda dalam satu layar.</p>
                                    </div>

                                    <div class="rounded-3xl bg-background/80 p-5 border border-border">
                                        <p class="text-sm font-semibold text-text-primary">Akses cepat</p>
                                        <ul class="mt-3 space-y-2 text-sm text-text-muted">
                                            <li>• Kelola todo</li>
                                            <li>• Lihat kategori</li>
                                            <li>• Edit profil dan keamanan</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="rounded-[32px] border border-border bg-surface p-8 shadow-glow">
                            {{ $slot }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>
