
    @extends('layouts.app')

    @section('title', 'Dashboard - SIMLAB RPL')

    @section('content')
    <div class="mx-auto max-w-7xl space-y-8">

        <!-- Header Dashboard -->
        <div>
            <p class="text-sm font-semibold uppercase tracking-wider
                    text-blue-700">
                Sistem Informasi Laboratorium
            </p>

            <h1 class="mt-2 text-3xl font-extrabold text-gray-900
                    md:text-4xl">
                Dashboard SIMLAB RPL
            </h1>

            <p class="mt-3 max-w-2xl text-sm leading-6 text-gray-500
                    md:text-base">
                Pantau jumlah dan ketersediaan inventaris laboratorium
                Rekayasa Perangkat Lunak dalam satu halaman.
            </p>
        </div>

        <!-- Kartu Statistik -->
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">

            <!-- Total Aset -->
            <div class="rounded-2xl border border-gray-200 bg-white
                        p-6 shadow-sm transition hover:shadow-md">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <p class="text-sm font-medium text-gray-500">
                            Total Aset
                        </p>

                        <p class="mt-3 text-3xl font-extrabold
                                text-gray-900">
                            {{ number_format($totalAset) }}
                        </p>

                        <p class="mt-2 text-xs text-gray-500">
                            Seluruh unit inventaris
                        </p>
                    </div>

                    <div class="flex h-14 w-14 shrink-0 items-center
                                justify-center rounded-xl bg-blue-100
                                text-2xl">
                        📦
                    </div>
                </div>
            </div>

            <!-- Unit Tersedia -->
            <div class="rounded-2xl border border-gray-200 bg-white
                        p-6 shadow-sm transition hover:shadow-md">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <p class="text-sm font-medium text-gray-500">
                            Unit Tersedia
                        </p>

                        <p class="mt-3 text-3xl font-extrabold
                                text-emerald-600">
                            {{ number_format($unitTersedia) }}
                        </p>

                        <p class="mt-2 text-xs text-gray-500">
                            Status tersedia
                        </p>
                    </div>

                    <div class="flex h-14 w-14 shrink-0 items-center
                                justify-center rounded-xl bg-emerald-100
                                text-2xl">
                        ✅
                    </div>
                </div>
            </div>

            <!-- Dipinjam / Maintenance -->
            <div class="rounded-2xl border border-gray-200 bg-white
                        p-6 shadow-sm transition hover:shadow-md">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <p class="text-sm font-medium text-gray-500">
                            Dipinjam / Maintenance
                        </p>

                        <p class="mt-3 text-3xl font-extrabold
                                text-amber-600">
                            {{ number_format($unitDipinjamMaintenance) }}
                        </p>

                        <p class="mt-2 text-xs text-gray-500">
                            Status dipinjam atau maintenance
                        </p>
                    </div>

                    <div class="flex h-14 w-14 shrink-0 items-center
                                justify-center rounded-xl bg-amber-100
                                text-2xl">
                        🔧
                    </div>
                </div>
            </div>

        </div>

        <!-- Panel Selamat Datang -->
        <section class="overflow-hidden rounded-2xl bg-gradient-to-r
                        from-blue-700 to-blue-500 p-7 text-white
                        shadow-md md:p-10">

            <div class="max-w-2xl">
                <span class="rounded-full bg-white/20 px-3 py-1
                            text-xs font-semibold">
                    MANAJEMEN INVENTARIS
                </span>

                <h2 class="mt-5 text-2xl font-extrabold md:text-3xl">
                    Selamat Datang di SIMLAB RPL!
                </h2>

                <p class="mt-3 leading-relaxed text-blue-50">
                    Kelola data perangkat laboratorium secara terstruktur.
                    Pantau stok, kondisi, dan status barang melalui
                    sistem informasi inventaris.
                </p>

                <a href="{{ route('barang.index') }}"
                class="mt-6 inline-flex items-center gap-2 rounded-xl
                        bg-white px-5 py-3 font-bold text-blue-700
                        shadow transition hover:bg-blue-50">
                    📦 Kelola Data Barang
                    <span aria-hidden="true">→</span>
                </a>
            </div>
        </section>

        <!-- Informasi Sistem -->
        <section class="rounded-2xl border border-gray-200 bg-white
                        p-6 shadow-sm">
            <h2 class="text-lg font-bold text-gray-900">
                Informasi Sistem
            </h2>

            <p class="mt-3 text-sm leading-6 text-gray-600">
                SIMLAB RPL membantu pengelolaan inventaris laboratorium
                Rekayasa Perangkat Lunak, mulai dari pencatatan barang,
                pemantauan kondisi, hingga pengelolaan ketersediaan aset.
            </p>
        </section>

        <!-- Footer -->
        <footer class="pb-4 text-center text-xs text-gray-400">
            &copy; {{ date('Y') }} SIMLAB RPL
            — Sistem Informasi Manajemen Laboratorium
        </footer>

    </div>
    @endsection
    