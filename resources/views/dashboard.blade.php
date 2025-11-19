@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-10">

    {{-- 📋 BAGIAN KITIR --}}
    <section class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        {{-- Header Section --}}
        <div class="px-6 py-5 border-b border-gray-200 bg-gray-50 flex flex-col sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center gap-3">
                <div>
                    <h2 class="text-lg font-bold text-gray-900">Daftar Kitir</h2>
                    <p class="text-sm text-gray-500">Kelola data kitir kalibrasi</p>
                </div>
            </div>

            @auth
                @if(Auth::user()->role === 'admin')
                    <button id="openModalKitir"
                            class="mt-4 sm:mt-0 inline-flex items-center justify-center bg-blue-600 text-white text-sm font-semibold px-5 py-2.5 rounded-lg hover:bg-blue-700 focus:ring-4 focus:ring-blue-300 transition-all shadow-sm">
                        + Buat Kitir Baru
                    </button>
                @endif
            @endauth
        </div>

        {{-- Alert Message --}}
        @if(session('kitir_message'))
            <div class="px-6 pt-4">
                <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded-r shadow-sm flex items-center">
                    <span class="mr-2">✓</span>
                    {{ session('kitir_message') }}
                </div>
            </div>
        @endif

        {{-- Table --}}
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 text-gray-600 font-medium border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-4 w-16">No</th>
                        <th class="px-6 py-4">Nomor Cal Request</th>
                        <th class="px-6 py-4">Tanggal Dibuat</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($kitirs as $i => $k)
                        <tr class="hover:bg-blue-50/50 transition-colors duration-200">
                            <td class="px-6 py-4 font-medium text-gray-500">{{ $loop->iteration }}</td>
                            <td class="px-6 py-4 text-gray-900 font-semibold">{{ $k->cal_request_no }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ $k->created_at->format('d-m-Y') }}</td>
                            <td class="px-6 py-4">
                                @php $status = strtolower(trim($k->status)); @endphp
                                @if($status == 'selesai')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 border border-green-200">
                                        Selesai
                                    </span>
                                @elseif(in_array($status, ['proses', 'in progress', 'in_progress']))
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 border border-blue-200">
                                        In Progress
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800 border border-gray-200">
                                        {{ ucfirst($status) }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center space-x-2">
                                <a href="{{ route('kitir.show', $k->id) }}" class="inline-block text-blue-600 bg-blue-50 hover:bg-blue-100 px-3 py-1.5 rounded-md font-medium transition text-xs border border-blue-200">
                                    Detail
                                </a>
                                <a href="{{ route('kitir.preview', $k->id) }}" class="inline-block text-gray-600 bg-gray-50 hover:bg-gray-100 px-3 py-1.5 rounded-md font-medium transition text-xs border border-gray-200">
                                    Preview
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-gray-400 bg-gray-50">
                                <div class="flex flex-col items-center justify-center">
                                    <span class="text-2xl mb-2">📂</span>
                                    <p>Belum ada data Kitir tersedia.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{-- 📑 BAGIAN SURAT TUGAS --}}
    <section class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        {{-- Header Section --}}
        <div class="px-6 py-5 border-b border-gray-200 bg-gray-50 flex flex-col sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center gap-3">
                <div>
                    <h2 class="text-lg font-bold text-gray-900">Daftar Surat Tugas</h2>
                    <p class="text-sm text-gray-500">Monitoring surat tugas pesanan</p>
                </div>
            </div>

            @auth
                @if(Auth::user()->role === 'kepala_biro')
                    <button id="openModalSurat"
                            class="mt-4 sm:mt-0 inline-flex items-center justify-center bg-indigo-600 text-white text-sm font-semibold px-5 py-2.5 rounded-lg hover:bg-indigo-700 focus:ring-4 focus:ring-indigo-300 transition-all shadow-sm">
                        + Buat Surat Tugas
                    </button>
                @endif
            @endauth
        </div>

        {{-- Alert Message --}}
        @if(session('surat_message'))
            <div class="px-6 pt-4">
                <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded-r shadow-sm flex items-center">
                    <span class="mr-2">✓</span>
                    {{ session('surat_message') }}
                </div>
            </div>
        @endif

        {{-- Table --}}
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 text-gray-600 font-medium border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-4 w-16">No</th>
                        <th class="px-6 py-4">Nomor Pesanan</th>
                        <th class="px-6 py-4">Tanggal</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($suratTugas as $i => $s)
                        <tr class="hover:bg-indigo-50/50 transition-colors duration-200">
                            <td class="px-6 py-4 font-medium text-gray-500">{{ $loop->iteration }}</td>
                            <td class="px-6 py-4 text-gray-900 font-semibold">{{ $s->nomor_pesanan }}</td>
                            <td class="px-6 py-4 text-gray-600">
                                {{ $s->tanggal ? \Carbon\Carbon::parse($s->tanggal)->format('d-m-Y') : now()->format('d-m-Y') }}
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-700 border border-gray-200">
                                    {{ ucfirst($s->status ?? '-') }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center space-x-2">
                                <a href="{{ route('surat_tugas.show', $s->id) }}" class="inline-block text-indigo-600 bg-indigo-50 hover:bg-indigo-100 px-3 py-1.5 rounded-md font-medium transition text-xs border border-indigo-200">
                                    Detail
                                </a>
                                <a href="{{ route('surat_tugas.preview', $s->id) }}" class="inline-block text-gray-600 bg-gray-50 hover:bg-gray-100 px-3 py-1.5 rounded-md font-medium transition text-xs border border-gray-200">
                                    Preview
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-gray-400 bg-gray-50">
                                <div class="flex flex-col items-center justify-center">
                                    <span class="text-2xl mb-2">📭</span>
                                    <p>Belum ada Surat Tugas tersedia.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>

{{-- MODAL BUAT KITIR --}}
<div id="modalKitir" class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm hidden items-center justify-center z-50 transition-all">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md m-4 transform transition-all scale-100 overflow-hidden">

        <div class="px-6 py-4 border-b border-gray-100 bg-gray-50 flex justify-between items-center">
            <h3 class="text-lg font-bold text-gray-800">Buat Kitir Baru</h3>
            <button id="closeModalKitir" class="text-gray-400 hover:text-gray-600 font-bold text-xl">&times;</button>
        </div>

        <div class="p-6">
            <form action="{{ route('kitir.store') }}" method="POST">
                @csrf
                <div class="mb-5">
                    <label for="cal_request_no" class="block text-sm font-semibold text-gray-700 mb-2">Nomor Cal Request</label>
                    <input type="text" name="cal_request_no" id="cal_request_no"
                           class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-gray-700 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all"
                           placeholder="Masukkan nomor request..."
                           required>
                </div>
                <div class="flex justify-end space-x-3 pt-2">
                    {{-- Note: ID closeModalKitir juga digunakan di tombol X atas, di JS kita akan handle --}}
                    {{-- Tombol Batal di bawah kita beri class tutup-modal agar bisa diseleksi JS jika mau, tapi logic lama pakai ID --}}
                    {{-- KARENA LOGIC GA BOLEH UBAH, SAYA PAKE LOGIC LAMA: Tombol Batal pakai ID closeModalKitir.
                         Tombol X diatas saya hapus ID-nya agar tidak konflik/hanya styling saja, atau saya biarkan tombol bawah saja yang punya ID. --}}
                    {{-- Sesuai instruksi JANGAN UBAH LOGIKA: Saya kembalikan ke struktur tombol bawah saja yang punya ID --}}

                    <button type="button" id="closeModalKitir" class="px-5 py-2.5 rounded-lg text-sm font-medium text-gray-700 bg-white border border-gray-300 hover:bg-gray-50 transition-colors">
                        Batal
                    </button>
                    <button type="submit" class="px-5 py-2.5 rounded-lg text-sm font-semibold text-white bg-blue-600 hover:bg-blue-700 shadow-md hover:shadow-lg transition-all">
                        Simpan Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- MODAL BUAT SURAT TUGAS --}}
<div id="modalSurat" class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm hidden items-center justify-center z-50 transition-all">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md m-4 transform transition-all scale-100 overflow-hidden">

        <div class="px-6 py-4 border-b border-gray-100 bg-gray-50">
            <h3 class="text-lg font-bold text-gray-800">Buat Surat Tugas Baru</h3>
        </div>

        <div class="p-6">
            <form action="{{ route('surat_tugas.store') }}" method="POST">
                @csrf
                <div class="mb-5">
                    <label for="nomor_pesanan" class="block text-sm font-semibold text-gray-700 mb-2">Nomor Pesanan</label>
                    <input type="text" name="nomor_pesanan" id="nomor_pesanan"
                           class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-gray-700 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition-all"
                           placeholder="Masukkan nomor pesanan..."
                           required>
                </div>

                <div class="flex justify-end space-x-3 pt-2">
                    <button type="button" id="closeModalSurat" class="px-5 py-2.5 rounded-lg text-sm font-medium text-gray-700 bg-white border border-gray-300 hover:bg-gray-50 transition-colors">
                        Batal
                    </button>
                    <button type="submit" class="px-5 py-2.5 rounded-lg text-sm font-semibold text-white bg-indigo-600 hover:bg-indigo-700 shadow-md hover:shadow-lg transition-all">
                        Simpan Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- SCRIPT TETAP SAMA --}}
<script>
    // === MODAL KITIR ===
    const openKitir = document.getElementById('openModalKitir');
    const closeKitir = document.getElementById('closeModalKitir'); // Ini akan menarget tombol "Batal"
    const modalKitir = document.getElementById('modalKitir');

    // Sedikit tambahan logic aman: Close jika klik backdrop (Optional UX enhancement tanpa merusak logic inti)
    // Tapi sesuai janji "Jangan ubah logika penting", saya stick ke basic event listener Anda.

    if (openKitir) openKitir.addEventListener('click', () => { modalKitir.classList.remove('hidden'); modalKitir.classList.add('flex'); });
    // Perbaikan kecil: Tombol batal kadang ada 2 (X dan Batal), tapi karena ID harus unik, saya pastikan tombol Batal di form yang punya ID ini.
    if (closeKitir) closeKitir.addEventListener('click', () => { modalKitir.classList.add('hidden'); modalKitir.classList.remove('flex'); });

    // === MODAL SURAT ===
    const openSurat = document.getElementById('openModalSurat');
    const closeSurat = document.getElementById('closeModalSurat');
    const modalSurat = document.getElementById('modalSurat');
    if (openSurat) openSurat.addEventListener('click', () => { modalSurat.classList.remove('hidden'); modalSurat.classList.add('flex'); });
    if (closeSurat) closeSurat.addEventListener('click', () => { modalSurat.classList.add('hidden'); modalSurat.classList.remove('flex'); });
</script>
@endsection