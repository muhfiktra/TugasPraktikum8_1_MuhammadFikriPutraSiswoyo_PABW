<?php

namespace Modules\Pendaftaran\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Pendaftaran\Models\Daftar;


class PendaftaranController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('pendaftaran::index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pendaftaran::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    // validasi data
    $request->validate([
        'nama' => 'required',
        'asal_sekolah' => 'required',
        'prodi_tujuan' => 'required',
    ]);

    // simpan ke database
    Daftar::create([
        'nama' => $request->nama,
        'asal_sekolah' => $request->asal_sekolah,
        'prodi_tujuan' => $request->prodi_tujuan,
    ]);

    // response ke AJAX
    return response()->json([
        'success' => true,
        'message' => 'Data berhasil disimpan'
    ]);
}


    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('pendaftaran::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
    $pendaftaran = Daftar::find($id);
    return response()->json($pendaftaran);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id) {}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id) {
            Daftar::find($id)->delete();

    return response()->json([
        'success' => 'Data berhasil dihapus'
    ]);
    }

    public function getData()
{
    $pendaftarans = Daftar::latest()->get();
    return response()->json($pendaftarans);
}


}


   