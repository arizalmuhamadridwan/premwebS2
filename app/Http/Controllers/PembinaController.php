<?php

namespace App\Http\Controllers;

use App\Models\Pembina;
use Illuminate\Http\Request;

class PembinaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        $data_pembina = Pembina::all();
        return view('pembina.index', compact('data_pembina'));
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
        $pembina = new Pembina();
        $pembina->nama = $request->nama;
        $pembina->gender = $request->gender;
        $pembina->tgl_lahir = $request->tgl_lahir;
        $pembina->tmp_lahir = $request->tmp_lahir;
        $pembina->keahlian = $request->kecamatan;
        $pembina->save();
        return redirect('pembina');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $data_pembina = pembina::where('id', $id)->get();
        return view('pembina.detail', compact('data_pembina'));

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data_pembina = pembina::where('id', $id)->get();
        return view('pembina.edit', compact('data_pembina'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $pembina = Pembina::find($request->id);
        $pembina->nama = $request->nama;
        $pembina->gender = $request->gender;
        $pembina->tgl_lahir = $request->tgl_lahir;
        $pembina->tmp_lahir = $request->tmp_lahir;
        $pembina->keahlian = $request->kecamatan;
        $pembina->save();
        return redirect('pembina');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Pembina::where('id', $id)->delete();
        return redirect('pembina');

    }
}
