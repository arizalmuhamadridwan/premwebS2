<?php

namespace App\Http\Controllers;

use App\Models\Provinsi;
use Illuminate\Http\Request;

class ProvinsiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        $data_provinsi = Provinsi::all();
        return view('provinsi.index', compact('data_provinsi'));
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
        $provinsi = new Provinsi();
        $provinsi->nama = $request->nama;
        $provinsi->kecamatan = $request->kecamatan;
        $provinsi->save();
        return redirect('provinsi');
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
        $data_provinsi = Provinsi::where('id', $id)->get();
        return view('provinsi.edit', compact('data_provinsi'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $provinsi = Provinsi::find($request->id);
        $provinsi->nama = $request->nama;
        $provinsi->kecamatan = $request->kecamatan;
        $provinsi->save();
        return redirect('provinsi');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Provinsi::where('id', $id)->delete();
        return redirect('provinsi');

    }
}
