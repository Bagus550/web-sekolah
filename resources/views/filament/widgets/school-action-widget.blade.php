<x-filament-widgets::widget>
    <x-filament::section>
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-primary-600 text-white flex items-center justify-center text-xl shadow-md shrink-0">
                    <x-filament::icon icon="heroicon-o-academic-cap" class="w-6 h-6 text-white" />
                </div>
                <div>
                    <h2 class="text-base sm:text-lg font-bold text-gray-950 dark:text-white">
                        Selamat Datang di Portal Manajemen MTs Ma'arif NU 01 Sidareja
                    </h2>
                    <p class="text-xs text-gray-600 dark:text-gray-400 mt-0.5 font-medium">
                        Tahun Pelajaran 2026/2027 • Sistem Informasi & Administrasi Terpadu Madrasah Digital
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <x-filament::button
                    tag="a"
                    href="{{ route('home') }}"
                    target="_blank"
                    color="gray"
                    icon="heroicon-m-arrow-top-right-on-square"
                    size="sm"
                >
                    Website Utama
                </x-filament::button>

                <x-filament::button
                    tag="a"
                    href="{{ route('filament.admin.resources.posts.create') }}"
                    color="gray"
                    icon="heroicon-m-pencil-square"
                    size="sm"
                >
                    Tulis Berita
                </x-filament::button>

                <x-filament::button
                    tag="a"
                    href="{{ route('filament.admin.resources.ppdb-registrations.index') }}"
                    color="primary"
                    icon="heroicon-m-clipboard-document-check"
                    size="sm"
                >
                    Verifikasi PPDB
                </x-filament::button>
            </div>
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
