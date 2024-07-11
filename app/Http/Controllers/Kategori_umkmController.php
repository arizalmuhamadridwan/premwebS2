<?php

namespace App\Http\Controllers;
use App\Models\Kategori_umkm;
use Illuminate\Http\Request;

class Kategori_umkmController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
 
        $data_kategori_umkm = Kategori_umkm::all();
        return view('kategori_umkm.index', compact('data_kategori_umkm'));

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
        $kategori_umkm = new Kategori_umkm();
        $kategori_umkm->nama = $request->nama;
        $kategori_umkm->save();
        return redirect('kategori_umkm');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data_kategori_umkm = Kategori_umkm::where('id', $id)->get();
        return view('kategori_umkm.edit', compact('data_kategori_umkm'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $kategori_umkm = Kategori_umkm::find($request->id);
        $kategori_umkm->nama = $request->nama;
        $kategori_umkm->save();
        return redirect('kategori_umkm');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {

        Kategori_umkm::where('id', $id)->delete();
        return redirect('kategori_umkm');

    }
}
