<?php

namespace App\Http\Controllers;

use App\Models\Kabkota;
use App\Models\Provinsi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KabkotaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data_kabkota = DB::table('kabkota')->join('provinsi','kabkota.provinsi_id','=','provinsi.id')
        ->select('kabkota.*','provinsi.nama as nama_provinsi_id')
        ->get();

        $provinsis = Provinsi::all();
        return view('kabkota.index', compact('data_kabkota','provinsis'));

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
        $kabkota = new Kabkota();
        $kabkota->nama = $request->nama;
        $kabkota->latitude = $request->latitude;
        $kabkota->longitude = $request->longitude;
        $kabkota->provinsi_id = $request->provinsi_id;
        $kabkota->save();
        return redirect('kabkota');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $data = DB::table('kabkota')->join('provinsi','kabkota.provinsi_id','=','provinsi.id')
        ->select('kabkota.*','provinsi.nama as nama_provinsi')->get();
        $data_kabkota = $data->where('id',$id);
        return view('kabkota.detail', compact('data_kabkota'));

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data_kabkota = DB::table('kabkota')->where('id',$id)->get();
        $provinsis = DB::table('provinsi')->get();
        return view('kabkota.edit', compact('data_kabkota','provinsis'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $kabkota = Kabkota::find($request->id);
        $kabkota->nama = $request->nama;
        $kabkota->latitude = $request->latitude;
        $kabkota->longitude = $request->longitude;
        $kabkota->provinsi_id = $request->provinsi_id;
        $kabkota->save();
        return redirect('kabkota');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        DB::table('kabkota')->where('id',$id)->delete();
        return redirect('kabkota');
    }
}