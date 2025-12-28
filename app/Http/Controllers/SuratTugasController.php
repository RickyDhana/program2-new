<?php

namespace App\Http\Controllers;

use App\Models\SuratTugas;
use App\Models\PeneraTugas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class SuratTugasController extends Controller 
{
    public function index() {
        $user = Auth::user();

        // Jika penera, tampilkan hanya surat tugas yang ditugaskan padanya
        if ($user && $user->isRole('penera')) {
            $suratTugas = SuratTugas::whereHas('peneras', function($q) use ($user) {
                $q->where('nama_penera', $user->nama);
            })->with('peneras')->latest()->get();
        } else {
            $suratTugas = SuratTugas::with('peneras')->latest()->get();
        }

        return view('surat_tugas.index', compact('suratTugas', 'user'));
    }

    public function create()    {
        return view('surat_tugas.detail', [
            'surat' => new SuratTugas(),
            'role' => Auth::user()->role ?? null,
            'peneraTugas' => collect()
        ]);
    }

    public function store(Request $request)
    {
        // Simpan surat tugas
        $surat = SuratTugas::create([
            'nomor_pesanan'     => $request->nomor_pesanan,
            'tanggal'           => now(),
            'nomor_kt'          => $request->nomor_kt,
            'uraian_pekerjaan'  => $request->uraian_pekerjaan,
            'rencana_jam_orang' => $request->rencana_jam_orang,
            'rencana_mulai'     => $request->rencana_mulai,
            'rencana_selesai'   => $request->rencana_selesai,
            'kabiro_kalibrasi'  => Auth::user()->nama,
        ]);

        // Simpan penera (bebas)
        if ($request->has('penera')) {
            foreach ($request->penera as $p) {
                if (!empty($p['nama_penera'])) {
                    PeneraTugas::create([
                        'surat_tugas_id' => $surat->id,
                        'nama_penera'    => $p['nama_penera'],
                        'nip'            => $p['nip'] ?? null,
                    ]);
                }
            }
        }

        return redirect()->route('surat_tugas.show', $surat->id)
    ->with('msg', 'Surat tugas berhasil dibuat.');
    }

    public function show($id)
    {
        $surat = SuratTugas::with('peneras')->findOrFail($id);
        return view('surat_tugas.detail', [
            'surat' => $surat,
            'role' => Auth::user()->role ?? null,
            'peneraTugas' => $surat->peneras
        ]);
    }

    public function edit($id)
    {
        $surat = SuratTugas::with('peneras')->findOrFail($id);
        return view('surat_tugas.detail', [
            'surat' => $surat,
            'role' => Auth::user()->role ?? null,
            'peneraTugas' => $surat->peneras
        ]);
    }

    public function update(Request $request, $id)
    {
        $surat = SuratTugas::findOrFail($id);

        // Update seluruh field yang sama dengan store()
        $surat->update([
            'nomor_pesanan'     => $request->nomor_pesanan,
            'tanggal'           => $request->tanggal,
            'nomor_kt'          => $request->nomor_kt,
            'uraian_pekerjaan'  => $request->uraian_pekerjaan,
            'rencana_jam_orang' => $request->rencana_jam_orang,
            'rencana_mulai'     => $request->rencana_mulai,
            'rencana_selesai'   => $request->rencana_selesai,
            'kabiro_kalibrasi'  => $surat->kabiro_kalibrasi, // jangan diubah
        ]);

        PeneraTugas::where('surat_tugas_id', $surat->id)->delete();

        // Simpan penera baru
        if ($request->has('penera')) {
            foreach ($request->penera as $p) {
                if (!empty($p['nama_penera'])) {
                    PeneraTugas::create([
                        'surat_tugas_id' => $surat->id,
                        'nama_penera'    => $p['nama_penera'],
                        'nip'            => $p['nip'] ?? null,
                    ]);
                }
            }
        }

        return redirect()->route('surat_tugas.show', $surat->id)
                ->with('msg', 'Data berhasil disimpan');
    }


    public function realisasiUpdate(Request $request, $id)
    {
        if ($request->has('penera_data')) {

            foreach ($request->penera_data as $peneraId => $values) {

                $p = PeneraTugas::find($peneraId);

                if ($p) {

                    // update realisasi b1 - b10 (N & L)
                    for ($i = 1; $i <= 10; $i++) {
                        // N dan L
                        $p->{"realisasi_b{$i}_n"} = $values["realisasi_b{$i}_n"] ?? null;
                        $p->{"realisasi_b{$i}_l"} = $values["realisasi_b{$i}_l"] ?? null;

                        // TAMBAHKAN INI (TANGGAL B1–B10)
                        $p->{"realisasi_tgl_b{$i}"} = $values["realisasi_tgl_b{$i}"] ?? null;
                    }

                    // FIELD UMUM
                    $p->catatan = $request->catatan ?? null;
                    $p->realisasi_mulai = $request->realisasi_mulai ?? null;
                    $p->realisasi_selesai = $request->realisasi_selesai ?? null;
                    $p->realisasi_jam_orang = $request->realisasi_jam_orang ?? null;

                    $p->save();
                }
            }
        }

        return back()->with('msg', 'Realisasi berhasil diperbarui untuk semua penera.');
    }

    public function preview(Request $request, $id)
    {
        $surat = SuratTugas::findOrFail($id);
        $peneraTugas = PeneraTugas::where('surat_tugas_id', $id)->get();

        if ($request->query('download') === 'true') {
            $pdf = Pdf::loadView('surat_tugas.pdf', compact('surat', 'peneraTugas'))
                ->setPaper('A4', 'portrait');

            return $pdf->download(
                'Kartu_Tugas_' . ($surat->nomor_pesanan ?? $surat->id) . '.pdf'
            );
        }

        return view('surat_tugas.preview', compact('surat', 'peneraTugas'));
    }


    public function destroy($id)
    {
        SuratTugas::findOrFail($id)->delete();
        return redirect()->route('surat_tugas.index')->with('msg', 'Surat tugas dihapus.');
    }
}