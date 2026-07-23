<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Tambah Berita
        </h2>
    </x-slot>

    <div class="max-w-4xl mx-auto py-8">

        <form action="{{ route('humas.berita.store') }}" method="POST">

            @csrf

            <!-- Judul -->

            <div class="mb-4">

                <x-input-label
                    for="judul"
                    value="Judul Berita"
                />

                <x-text-input
                    id="judul"
                    class="block mt-1 w-full"
                    type="text"
                    name="judul"
                    :value="old('judul')"
                    required
                    autofocus
                />

                <x-input-error
                    :messages="$errors->get('judul')"
                    class="mt-2"
                />

            </div>

            <!-- Isi -->

            <div class="mb-4">

                <x-input-label
                    for="isi"
                    value="Isi Berita"
                />

                <textarea
                    id="isi"
                    name="isi"
                    rows="8"
                    class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block mt-1 w-full"
                >{{ old('isi') }}</textarea>

                <x-input-error
                    :messages="$errors->get('isi')"
                    class="mt-2"
                />

            </div>

            <!-- Penulis -->

            <div class="mb-4">

                <x-input-label
                    for="penulis"
                    value="Penulis"
                />

                <x-text-input
                    id="penulis"
                    class="block mt-1 w-full"
                    type="text"
                    name="penulis"
                    :value="old('penulis')"
                    required
                />

                <x-input-error
                    :messages="$errors->get('penulis')"
                    class="mt-2"
                />

            </div>

            <div class="flex items-center gap-3">

                <x-primary-button>

                    Simpan Berita

                </x-primary-button>

                <a
                    href="{{ route('humas.berita.index') }}"
                    class="text-gray-600 underline"
                >
                    Kembali
                </a>

            </div>

        </form>

    </div>

</x-app-layout>