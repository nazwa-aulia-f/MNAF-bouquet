<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //menampilkan table barang beserta tombol tambah
        $products = \App\Models\product::all();
        return view('products.index',compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //menyimpan data 
        $request->validate(
            [
                'nama_barang' => 'required',
                'harga' => 'required|numeric',
                'stok' => 'required|numeric',
                'deskripsi' => 'required',
            ]
        );
        \App\Models\Product::create($request->all());
        return redirect()->route('products.index')->with('success','barang berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //updatae producct:
          $request->validate(
            [
                'nama_barang' => 'required',
                'harga' => 'required|numeric',
                'stok' => 'required|numeric',
                'deskripsi' => 'required',
            ]
        );
        //cari priduk berdsarkan Id :
        $product = \App\Models\Product::find($id);
        //update:
        $product->update($request->all());
        return redirect()->route('products.index')->with('sucees','barang berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //hapus data berdasarkan id 
        $product = \App\Models\Product::findOrFail($id);
        $product->delete();
        return redirect()->route('products.index')->with('sucees','barang berhasil dihapus');
    }

    //fungsi Download Pdf
    public function downloadPdf(){
        //ambil semjua data tabel products
        $products = \App\Models\product::all();
        //muat halaman view khusus (html+css)dan gunakan data products
        $pdf = Pdf::loadView('products/product_pdf',compact('products')); 
        return $pdf->download('Laporan-Data-Product-MNAFBouquet.pdf');
    }
}
