<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use Illuminate\Http\Request;

class BeritaController extends Controller
{
    public function index()
    {
        $beritas = Berita::latest()->get();

        return view('berita.index', compact('beritas'));
    }

    public function create()
    {
        return view('berita.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|max:255',
            'isi' => 'required',
            'penulis' => 'required|max:255',
        ]);

        Berita::create($request->only([
            'judul',
            'isi',
            'penulis',
        ]));

        return redirect()
            ->route('berita.index')
            ->with('success', 'Berita berhasil ditambahkan.');
    }
    public function show(Berita $berita) {}
    public function edit(Berita $berita) {}
    public function update(Request $request, Berita $berita) {}
    public function destroy(Berita $berita)
{
    $berita->delete();

    return redirect()
        ->route('humas.berita.index')
        ->with('success', 'Berita berhasil dihapus.');

}
}