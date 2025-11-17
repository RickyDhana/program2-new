@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">
    <h2 class="text-xl font-bold mb-4">
        📄 Detail Surat Tugas
    </h2>

    {{-- Pesan sukses --}}
    @if(session('msg'))
        <div class="bg-green-100 text-green-800 p-3 rounded mb-4">
            {{ session('msg') }}
        </div>
    @endif

    {{-- ========================================================= --}}
    {{-- FORM UNTUK KABIRO --}}
    {{-- ========================================================= --}}
    @if($role === 'kepala_biro')
        <form action="{{ isset($surat->id) ? route('surat_tugas.update', $surat->id) : route('surat_tugas.store') }}" method="POST">
            @csrf
            @if(isset($surat->id))
                @method('PUT')
            @endif

            <div class="bg-white shadow rounded p-5 mb-5">
                <h3 class="font-semibold mb-3 text-lg">🧾 Data Surat Tugas</h3>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium">Nomor Pesanan</label>
                        <input type="text" name="nomor_pesanan"
                            value="{{ old('nomor_pesanan', $surat->nomor_pesanan ?? '') }}"
                            class="w-full border rounded p-2" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium">Nomor KT</label>
                        <input type="text" name="nomor_kt"
                            value="{{ old('nomor_kt', $surat->nomor_kt ?? '') }}"
                            class="w-full border rounded p-2">
                    </div>

                    <div>
                        <label class="block text-sm font-medium">Uraian Pekerjaan</label>
                        <input type="text" name="uraian_pekerjaan"
                            value="{{ old('uraian_pekerjaan', $surat->uraian_pekerjaan ?? '') }}"
                            class="w-full border rounded p-2">
                    </div>

                    <div>
                        <label class="block text-sm font-medium">Rencana Jam Orang</label>
                        <input type="text" name="rencana_jam_orang"
                            value="{{ old('rencana_jam_orang', $surat->rencana_jam_orang ?? '') }}"
                            class="w-full border rounded p-2">
                    </div>

                    <div>
                        <label class="block text-sm font-medium">Rencana Mulai</label>
                        <input type="date" name="rencana_mulai"
                            value="{{ old('rencana_mulai', $surat->rencana_mulai ?? '') }}"
                            class="w-full border rounded p-2">
                    </div>

                    <div>
                        <label class="block text-sm font-medium">Rencana Selesai</label>
                        <input type="date" name="rencana_selesai"
                            value="{{ old('rencana_selesai', $surat->rencana_selesai ?? '') }}"
                            class="w-full border rounded p-2">
                    </div>
                </div>

                {{-- Daftar Penera (dynamic input manual) --}}
                <div class="mb-4 mt-4">
                    <h3 class="font-bold text-lg mb-2">Daftar Penera</h3>

                    <div id="penera-container">
                        <!-- Row pertama -->
                        <div class="flex flex-col md:flex-row gap-4 mb-3 penera-row">
                            <input type="text"
                                name="penera[0][nama_penera]"
                                placeholder="Nama Penera"
                                class="w-full md:w-1/2 border p-2 rounded">

                            <input type="text"
                                name="penera[0][nip]"
                                placeholder="NIP"
                                class="w-full md:w-1/2 border p-2 rounded">

                            <button type="button"
                                class="remove-row bg-red-600 text-white px-3 py-2 rounded hidden">
                                Hapus
                            </button>
                        </div>
                    </div>

                    <!-- tombol tambah -->
                    <button type="button" id="add-row"
                        class="bg-blue-600 text-white px-4 py-2 rounded">
                        + Tambah Penera
                    </button>
                </div>

                <script>
                    let index = 1;

                    document.getElementById('add-row').addEventListener('click', function () {
                        const container = document.getElementById('penera-container');

                        const row = document.createElement('div');
                        row.classList.add('flex', 'flex-col', 'md:flex-row', 'gap-4', 'mb-3', 'penera-row');

                        row.innerHTML = `
                            <input type="text"
                                name="penera[${index}][nama_penera]"
                                placeholder="Nama Penera"
                                class="w-full md:w-1/2 border p-2 rounded">

                            <input type="text"
                                name="penera[${index}][nip]"
                                placeholder="NIP"
                                class="w-full md:w-1/2 border p-2 rounded">

                            <button type="button"
                                class="remove-row bg-red-600 text-white px-3 py-2 rounded">
                                Hapus
                            </button>
                        `;

                        container.appendChild(row);
                        index++;

                        row.querySelector('.remove-row').addEventListener('click', function () {
                            row.remove();
                        });
                    });
                </script>

                {{-- Tombol aksi --}}
                <div class="mt-6 flex justify-between items-center">
                    <a href="{{ route('dashboard') }}"
                    class="bg-gray-300 text-gray-800 px-4 py-2 rounded hover:bg-gray-400 transition">
                        ⬅️ Kembali
                    </a>

                    <button type="submit"
                        class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">
                        💾 Simpan
                    </button>
                </div>
            </div>
        </form>
    @endif {{-- end kepala_biro --}}

    {{-- ========================================================= --}}
    {{-- FORM UNTUK PENERA --}}
    {{-- ========================================================= --}}
    @if($role === 'penera')
        <form action="{{ route('surat_tugas.realisasi.update', $surat->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="bg-white shadow rounded p-5">
                <h3 class="font-semibold mb-3 text-lg text-center">🪪 Kartu Tugas</h3>

                {{-- Tabel Realisasi Tanggal --}}
                <div class="mt-4">
                    <h4 class="font-semibold mb-2 text-md">📆 Realisasi Tanggal dan Jam Orang</h4>

                    <div class="grid grid-cols-5 gap-2 mb-4">
                        @for ($i = 1; $i <= 10; $i++)
                            <div>
                                <label class="block text-sm">Tgl B{{ $i }}</label>
                                <input type="date" name="realisasi_tgl_b{{ $i }}"
                                    value="{{ old('realisasi_tgl_b'.$i, $peneraUser?->{'realisasi_tgl_b'.$i} ?? '') }}"
                                    class="w-full border rounded p-1 text-center">
                            </div>
                        @endfor
                    </div>

                    {{-- Tabel N/L --}}
                    {{-- Tabel N/L --}}
<div class="overflow-x-auto">
    <table class="min-w-full border text-center text-sm">
    <thead class="bg-gray-100">
        <tr>
            <th class="border p-2">Nama Penera</th>
            @for ($i = 1; $i <= 10; $i++)
                <th colspan="2" class="border p-2">B{{ $i }}</th>
            @endfor
        </tr>
        <tr>
            <th class="border p-1">N/L</th>
            @for ($i = 1; $i <= 10; $i++)
                <th class="border p-1">N</th>
                <th class="border p-1">L</th>
            @endfor
        </tr>
    </thead>

    <tbody>
        @foreach ($peneraTugas as $p)
        <tr>
            <td class="border p-1 font-semibold">{{ $p->nama_penera }}</td>

            @for ($i = 1; $i <= 10; $i++)
                <td class="border p-1">
                    <input type="text"
                        name="penera_data[{{ $p->id }}][realisasi_b{{ $i }}_n]"
                        value="{{ $p->{'realisasi_b'.$i.'_n'} ?? '' }}"
                        class="w-full border rounded p-1 text-center">
                </td>

                <td class="border p-1">
                    <input type="text"
                        name="penera_data[{{ $p->id }}][realisasi_b{{ $i }}_l]"
                        value="{{ $p->{'realisasi_b'.$i.'_l'} ?? '' }}"
                        class="w-full border rounded p-1 text-center">
                </td>
            @endfor
        </tr>
        @endforeach
    </tbody>
</table>
</div>


                {{-- Catatan --}}
                <div class="mt-4">
                    <label class="block text-sm">Catatan Pelaksanaan / Kendala / Progres / DLL</label>
                    <textarea name="catatan" rows="5" maxlength="700"
                        class="w-full border rounded p-2">{{ old('catatan', $peneraUser->catatan ?? '') }}</textarea>
                </div>

                {{-- Jam Orang, Mulai, Selesai --}}
                <div class="grid grid-cols-3 gap-4 mt-5">
                    <div>
                        <label class="block text-sm">Jam Orang</label>
                        <input type="text" name="realisasi_jam_orang"
                            value="{{ old('realisasi_jam_orang', $peneraUser->realisasi_jam_orang ?? '') }}"
                            class="w-full border rounded p-2" placeholder="Masukkan jumlah jam">
                    </div>

                    <div>
                        <label class="block text-sm">Mulai</label>
                        <input type="date" name="realisasi_mulai"
                            value="{{ old('realisasi_mulai', $peneraUser->realisasi_mulai ?? '') }}"
                            class="w-full border rounded p-2">
                    </div>

                    <div>
                        <label class="block text-sm">Selesai</label>
                        <input type="date" name="realisasi_selesai"
                            value="{{ old('realisasi_selesai', $peneraUser->realisasi_selesai ?? '') }}"
                            class="w-full border rounded p-2">
                    </div>
                </div>

                {{-- Tombol Aksi --}}
                <div class="mt-6 flex justify-between items-center">
                    <a href="{{ route('dashboard') }}"
                    class="bg-gray-300 text-gray-800 px-4 py-2 rounded hover:bg-gray-400 transition">
                        ⬅️ Kembali
                    </a>

                    <button type="submit"
                        class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">
                        💾 Simpan
                    </button>
                </div>
            </div>
        </form>
    @endif {{-- end penera --}}

</div>
@endsection
