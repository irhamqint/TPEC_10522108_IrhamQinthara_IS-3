<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class ProdukController extends Controller
{

/////////////////////////////////////////////////////////////////////////////////////

    public function index(Request $request)
    {
        $q = $request->get('q');

        $data['result'] = Produk::where(function($query) use ($q) {
            $query->whereAny(['nama_produk', 'stok', 'harga_produk'], 'LIKE', '%' . $q . '%');
            $query->orWhereHas('kategori', function($queryKategori) use ($q) {
                $queryKategori->where('nama_kategori', 'LIKE', '%' . $q . '%');
            });
        })->paginate();

        $data['q'] = $q;

        return view('produk.list', $data);
    }

/////////////////////////////////////////////////////////////////////////////////////

    public function create()
    {
        return view('produk.form');
    }

/////////////////////////////////////////////////////////////////////////////////////

    public function store(Request $request, Produk $produk = null)
    {
        $request->validate(
    [
        'kategori_produk' => 'required',
        'harga_produk' => 'required|numeric|min:1000',
        'foto_produk' => 'nullable|image|mimes:jpg,jpeg,png,jfif|max:2048'
    ],

    [
        'foto_produk.image' => 'File harus berupa gambar.',
        'foto_produk.mimes' => 'Format gambar harus JPG, JPEG, PNG atau JFIF.',
        'foto_produk.max' => 'Ukuran gambar maksimal 2 MB.'
    ]

    );

    $input = $request->all();

    if ($request->hasFile('foto_produk')) {
        $fileName = $request->foto_produk->getClientOriginalName();

        $request->foto_produk->storeAs('produk', $fileName);

        $input['foto_produk'] = $fileName;
    }

    Produk::create($input);

    return redirect('/produk')->with('success', 'Data berhasil disimpan');
}

/////////////////////////////////////////////////////////////////////////////////////

    public function edit(Produk $produk)
    {
        return view('produk.form', compact('produk'));
    }

/////////////////////////////////////////////////////////////////////////////////////

    public function destroy(Produk $produk)
    {
        $produk->delete();
        return redirect('/produk')->with('success', 'Data berhasil dihapus');
    }
 
}
