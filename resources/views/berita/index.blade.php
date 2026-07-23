<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Daftar Berita
        </h2>
    </x-slot>

    <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">

        <div class="mb-6">
            <a
                href="{{ route('humas.berita.create') }}"
                class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700"
            >
                Tambah Berita
            </a>
        </div>

        <div class="space-y-4">

            @forelse($beritas as $berita)

                <x-berita-card :berita="$berita" />

            @empty

                <div class="bg-white p-6 rounded-lg shadow-sm">
                    <p class="text-gray-600">
                        Belum ada berita yang tersedia.
                    </p>
                </div>

            @endforelse

        </div>

    </div>

</x-app-layout>