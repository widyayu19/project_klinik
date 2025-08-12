<?php

namespace App\Http\Controllers;

use App\Models\Daftar;
use App\Models\Pasien;
use App\Models\Poli;
use Illuminate\Http\Request;
use App\Http\Requests\StoreDaftarRequest;
use App\Http\Requests\UpdateDaftarRequest;

class DaftarController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (request()->filled('q')){
            $data['daftar'] = \App\Models\Daftar::search(request('q'))->paginate(10);
        }else{
            $data['daftar'] = \App\Models\Daftar::latest()->paginate(10);
        }
        return view('daftar_index', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $listPasien = Pasien::orderBy('nama', 'asc')->get(); 
        $listPoli = Poli::orderBy('nama', 'asc')->get(); 
        return view('daftar_create', compact('listPasien', 'listPoli'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal_daftar' => 'required|date',
            'pasien_id' => 'required|exists:pasien,id',
            'poli_id' => 'required|exists:poli,id',
            'keluhan' => 'required|string',
        ]);

        $daftar = new Daftar();
        $daftar->fill($validated);
        $daftar->save();

        flash('Data berhasil disimpan')->success();
        return redirect()->route('daftar.index');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        // Pastikan relasi pasien dan riwayat daftar ikut dimuat
        $daftar = Daftar::with(['pasien.daftar'])->findOrFail($id);
        return view('daftar_show', compact('daftar'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Daftar $daftar)
    {
        // Tambahkan jika kamu nanti ingin mengedit data pendaftaran
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $requestData = $request->validate([
            'diagnosis' => 'required',
            'tindakan' => 'required',
        ]);
        $daftar = Daftar::findOrFail($id);
        $daftar->fill($requestData);
        $daftar->save();
        flash('Data berhasil diupdate')->success();
        return back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $daftar = Daftar::findOrFail($id);
        $daftar->delete();
        flash('Data berhasil dihapus')->success();
        return back();
    }
}