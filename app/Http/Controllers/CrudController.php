<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku;


class CrudController extends Controller
{
    public function kelolabuku()
    {
        $books = Buku::with('rak_buku')->get();
        return view('crud.kelolabuku', compact('books'));
    }

    public function tambah()
    {
        return view('crud.tambah'); 
    }

    public function postbuku(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'penulis' => 'required',
            'isbn' => 'required',
            'tahun_terbit' => 'required',
            'sampul_buku' => 'image|file|max:2048',
            'rak_buku_id' => 'required'
        ]);

        $path = null;
        if ($request->hasFile('sampul_buku')) {
        $file = $request->file('sampul_buku');
        $fileName = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('images'), $fileName);
        
        $path = 'images/' . pathinfo($fileName, PATHINFO_FILENAME);
    }
        Buku::create([
            'judul' => $request->judul,
            'penulis' => $request->penulis,
            'isbn' => $request->isbn,
            'tahun_terbit' => $request->tahun_terbit,
            'sampul_buku' => $path,
            'status' => 'tersedia', 
            'rak_buku_id' => $request->rak_buku_id
        ]);

        return redirect()->route('kelolabuku')->with('success', 'Buku berhasil ditambahkan!');
    }


    public function edit($id)
{
    $buku = Buku::findOrFail($id);
    return view('crud.edit', compact('buku'));
}

public function postedit(Request $request, $id)
{
    $buku = Buku::findOrFail($id);

    $request->validate([
        'judul' => 'required',
        'sampul_buku' => 'image|file|max:2048'
    ]);

    if ($request->hasFile('sampul_buku')) {
        if ($buku->sampul_buku && file_exists(public_path($buku->sampul_buku . '.jpg'))) {
            unlink(public_path($buku->sampul_buku . '.jpg'));
        }

        $file = $request->file('sampul_buku');
        $fileName = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('images'), $fileName);
        $path = 'images/' . pathinfo($fileName, PATHINFO_FILENAME);
    } else {
        $path = $buku->sampul_buku; 
    }

    $buku->update([
        'judul' => $request->judul,
        'penulis' => $request->penulis,
        'tahun_terbit' => $request->tahun_terbit,
        'sampul_buku' => $path
    ]);

    return redirect()->route('kelolabuku')->with('success', 'Buku berhasil diupdate!');
}

public function hapusbuku($id)
{
    $buku = Buku::findOrFail($id);

    if ($buku->sampul_buku && file_exists(public_path($buku->sampul_buku . '.jpg'))) {
        unlink(public_path($buku->sampul_buku . '.jpg'));
    }

    $buku->delete();

    return redirect()->route('kelolabuku')->with('success', 'Buku berhasil dihapus!');
}
}

