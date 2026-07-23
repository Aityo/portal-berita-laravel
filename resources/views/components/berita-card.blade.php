<article class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">

    <h3 class="text-xl font-semibold text-gray-900">
        {{ $berita->judul }}
    </h3>

    <p class="mt-1 text-sm text-gray-500">
        Penulis: {{ $berita->penulis }}
    </p>

    @if(!empty($berita->isi))
        <p class="mt-4 text-gray-700">
            {{ \Illuminate\Support\Str::limit($berita->isi, 180) }}
        </p>
    @endif
<<form
    action="{{ route('humas.berita.destroy', $berita->id_berita) }}"
    method="POST"
>
    @csrf
    @method('DELETE')

    <button
        onclick="return confirm('Yakin ingin menghapus berita ini?')"
        class="px-3 py-2 bg-red-600 text-white rounded hover:bg-red-700"
    >
        Hapus
    </button>

</form>
</article>