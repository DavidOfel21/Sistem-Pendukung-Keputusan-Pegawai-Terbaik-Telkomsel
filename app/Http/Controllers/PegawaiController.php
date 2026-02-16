<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use App\Models\Nilai;
use Illuminate\Http\Request;

class PegawaiController extends Controller
{
    public function index()
    {
        $pegawais = Pegawai::with('nilais')->get();
        return view('pegawai.index', compact('pegawais'));
    }

    public function create()
    {
        $kriteria = Nilai::daftarKriteria();
        return view('pegawai.create', compact('kriteria'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'       => 'required|string',
            'departemen' => 'required|string',
            'transaksi'  => 'array', // transaksi[kriteria] => angka
        ]);

        $pegawai = Pegawai::create($request->only('nama','departemen'));

        // pastikan 10 baris nilai ada
        $pegawai->ensureDefaultNilai();

        // isi transaksi dari form, lalu hitung score otomatis
        $trx = $request->input('transaksi', []);
        foreach ($pegawai->nilais as $n) {
            if (isset($trx[$n->kriteria])) {
                $n->transaksi = is_numeric($trx[$n->kriteria]) ? $trx[$n->kriteria] + 0 : 0;
                $n->save();
                $n->hitungScore();
            }
        }

        return redirect()->route('pegawai.index')->with('success','Pegawai berhasil ditambahkan');
    }

    public function edit(Pegawai $pegawai)
    {
        $pegawai->load('nilais');
        // jaga-jaga jika ada kriteria yang belum ada
        $pegawai->ensureDefaultNilai();
        $pegawai->load('nilais');
        return view('pegawai.edit', compact('pegawai'));
    }

    public function update(Request $request, Pegawai $pegawai)
    {
        $request->validate([
            'nama'       => 'required|string',
            'departemen' => 'required|string',
        ]);

        $pegawai->update($request->only('nama','departemen'));
        return redirect()->route('pegawai.index')->with('success','Pegawai berhasil diupdate');
    }

    /** Update transaksi per-kriteria -> score otomatis */
    public function updateTransaksi(Request $request, Pegawai $pegawai)
    {
        $request->validate([
            'transaksi' => 'required|array', // transaksi[nilai_id] => angka
        ]);

        foreach ($request->transaksi as $nilaiId => $t) {
            $nilai = $pegawai->nilais()->find($nilaiId);
            if ($nilai) {
                $nilai->transaksi = is_numeric($t) ? $t + 0 : 0;
                $nilai->save();
                $nilai->hitungScore();
            }
        }

        return redirect()->route('pegawai.edit', $pegawai->id)->with('success', 'Transaksi & score berhasil diupdate');
    }

    /** Dashboard ranking WSM */
    public function dashboard(Request $request)
    {
        $pegawais = Pegawai::with('nilais')->get();

        // hitung totalScore on the fly (sudah ada di model)
        $pegawais = $pegawais->sortByDesc(fn($p) => $p->totalScore())->values();

        return view('dashboard.index', [
            'pegawais' => $pegawais,
        ]);
    }

    public function destroy(Pegawai $pegawai)
    {
        $pegawai->delete();
        return redirect()->route('pegawai.index')->with('success','Pegawai dihapus');
    }
}
