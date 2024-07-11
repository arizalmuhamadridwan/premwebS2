<?php

namespace App\Http\Controllers;

use App\Models\Umkm;
use App\Models\Kategori_umkm;
use App\Models\Kabkota;
use App\Models\Pembina;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UmkmController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        $data_umkm = DB::table('umkm')
        ->leftJoin('pembina', 'umkm.pembina_id', '=', 'pembina.id')
        ->leftJoin('kabkota', 'umkm.kabkota_id', '=', 'kabkota.id')
        ->leftJoin('kategori_umkm', 'umkm.kategori_umkm_id', '=', 'kategori_umkm.id')
        ->select('umkm.*', 'pembina.nama as nama_pembina', 'kabkota.nama as nama_kabkota', 'kategori_umkm.nama as nama_kategori_umkm')
        ->get();


        $kabkotas = Kabkota::all();
        $pembinas = Pembina::all();
        $kategori_umkms = Kategori_umkm::all();

        return view('umkm.index', compact('data_umkm','kabkotas','pembinas', 'kategori_umkms'));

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
        $umkm = new Umkm();
        $umkm->nama = $request->nama;
        $umkm->modal = $request->modal;
        $umkm->pemilik = $request->pemilik;
        $umkm->alamat = $request->alamat;
        $umkm->website = $request->website;
        $umkm->email = $request->email;
        $umkm->rating = $request->rating;
        $umkm->pembina_id = $request->pembina_id;
        $umkm->kabkota_id = $request->kabkota_id;
        $umkm->kategori_umkm_id = $request->kategori_umkm_id;
        $umkm->save();
        return redirect('umkm');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $data = DB::table('umkm')
        ->leftJoin('pembina', 'umkm.pembina_id', '=', 'pembina.id')
        ->leftJoin('kabkota', 'umkm.kabkota_id', '=', 'kabkota.id')
        ->leftJoin('kategori_umkm', 'umkm.kategori_umkm_id', '=', 'kategori_umkm.id')
        ->select('umkm.*', 'pembina.nama as nama_pembina', 'kabkota.nama as nama_kabkota', 'kategori_umkm.nama as nama_kategori_umkm')
        ->get();
        $data_umkm = $data->where('id',$id);
        return view('umkm.detail', compact('data_umkm'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {

        $data_umkm = DB::table('umkm')->where('id',$id)->get();
        $kabkotas = DB::table('kabkota')->get();
        $pembinas = DB::table('pembina')->get();
        $kategori_umkms = DB::table('kategori_umkm')->get();
        return view('umkm.edit', compact('data_umkm','kabkotas','pembinas','kategori_umkms'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $umkm = Umkm::find($request->id);
        $umkm->nama = $request->nama;
        $umkm->pemilik = $request->pemilik;
        $umkm->alamat = $request->alamat;
        $umkm->rating = $request->rating;
        $umkm->pembina_id = $request->pembina_id;
        $umkm->kabkota_id = $request->kabkota_id;
        $umkm->kategori_umkm_id = $request->kategori_umkm_id;
        $umkm->save();
        return redirect('umkm');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        DB::table('umkm')->where('id',$id)->delete();
        return redirect('umkm');
    }
}
