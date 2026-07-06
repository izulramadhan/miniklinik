<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\Pasien;
use App\Models\Dokter;
use App\Models\Diagnosis;
use Illuminate\Http\Request;

class KunjunganController extends Controller
{
    public function index()
    {
        $kunjungan = Kunjungan::with('pasien')
        ->with('dokter')
        ->with('diagnosis')
        ->orderBy('id')
        ->paginate(10);

        $pasienList = Pasien::orderBy('nama')->get();
        $dokterList = Dokter::orderBy('nama')->get();
        $diagnosisList = Diagnosis::orderBy('nama')->get();
        return view('kunjungan.index', compact('kunjungan', 'pasienList', 'dokterList', 'diagnosisList'));
    }

    public function create()
    {
        $pasienList = Pasien::orderBy('nama')->get();
        $dokterList = Dokter::orderBy('nama')->get();
        $diagnosisList = Diagnosis::orderBy('nama')->get();
        return view('kunjungan.create', compact('pasienList', 'dokterList', 'diagnosisList'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'pasien_id'     => 'required|exists:pasien,id',
            'dokter_id'     => 'required|exists:dokter,id',
            'tanggal'       => 'required|date',
            'keluhan'       => 'nullable|string',
            'diagnosis'   => 'nullable|exists:diagnosis,id',
            'biaya'         => 'nullable|numeric|min:0',
            'status'        => 'nullable|in:pending,completed,cancelled',
        ]);

        Kunjungan::create($data);

        return redirect()->route('kunjungan.index')->with('ok', 'Data kunjungan berhasil ditambahkan.');
    }

    public function show(Kunjungan $kunjungan)
    {
        return redirect()->route('kunjungan.index');
    }

    public function edit(Kunjungan $kunjungan)
    {
        $pasienList = Pasien::orderBy('nama')->get();
        $dokterList = Dokter::orderBy('nama')->get();
        $diagnosisList = Diagnosis::orderBy('nama')->get();
        return view('kunjungan.edit', compact('kunjungan', 'pasienList', 'dokterList', 'diagnosisList'));
    }

    public function update(Request $request, Kunjungan $kunjungan)
    {
        $data = $request->validate([
            'pasien_id'     => 'required|exists:pasien,id',
            'dokter_id'     => 'required|exists:dokter,id',
            'tanggal'       => 'required|date',
            'keluhan'       => 'nullable|string',
            'diagnosis'   => 'nullable|exists:diagnosis,id',
            'biaya'         => 'nullable|numeric|min:0',
            'status'        => 'nullable|in:pending,completed,cancelled',
        ]);

        $kunjungan->update($data);

        return redirect()->route('kunjungan.index')->with('ok', 'Data kunjungan diperbarui.');
    }

    public function destroy(Kunjungan $kunjungan)
    {
        $kunjungan->delete();

        return redirect()->route('kunjungan.index')->with('ok', 'Data kunjungan dihapus.');
    }
}
