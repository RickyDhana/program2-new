<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Kartu Tugas</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td, th {
            border: 1px solid black;
            padding: 4px;
        }

        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .bold { font-weight: bold; }

        .no-border td {
            border: none;
        }

        .header-table td {
            border: none;
        }

        .section-title {
            background: #f0f0f0;
            font-weight: bold;
        }
    </style>
</head>
<body>

{{-- ================= HEADER ================= --}}
<table class="header-table">
    <tr>
        <td width="20%">
            <div style="border:1px solid black; height:80px; text-align:center; padding-top:30px;">
                Logo PAL
            </div>
        </td>

        <td width="50%" class="text-center bold" style="font-size:16px;">
            KARTU TUGAS
        </td>

        <td width="30%">
            <table>
                <tr>
                    <td>Nomor Pesanan</td>
                    <td>: {{ $surat->nomor_pesanan }}</td>
                </tr>
                <tr>
                    <td>Tanggal</td>
                    <td>: {{ $surat->tanggal ? \Carbon\Carbon::parse($surat->tanggal)->format('d-m-Y') : '-' }}</td>
                </tr>
                <tr>
                    <td>Nomor KT</td>
                    <td>: {{ $surat->nomor_kt }}</td>
                </tr>
            </table>
        </td>
    </tr>
</table>

<hr>

{{-- ================= URAIAN ================= --}}
<table>
    <tr class="section-title">
        <td>Jenis & Uraian Pekerjaan</td>
    </tr>
    <tr>
        <td height="60">{{ $surat->uraian_pekerjaan }}</td>
    </tr>
</table>

<br>

{{-- ================= TABEL REALISASI ================= --}}
<table>
    <tr class="section-title text-center">
        <td rowspan="2">No</td>
        <td rowspan="2">Nama Penera</td>
        <td rowspan="2">NIP</td>
        <td colspan="10">Realisasi</td>
    </tr>

    <tr class="text-center">
        @for($i=1;$i<=5;$i++)
            <td colspan="2">B{{ $i }}</td>
        @endfor
    </tr>

    <tr class="text-center bold">
        <td colspan="3"></td>
        @for($i=1;$i<=5;$i++)
            <td>N</td>
            <td>L</td>
        @endfor
    </tr>

    @foreach($peneraTugas as $i => $p)
    <tr class="text-center">
        <td>{{ $i+1 }}</td>
        <td class="text-left">{{ $p->nama_penera }}</td>
        <td>{{ $p->nip }}</td>

        @for($b=1;$b<=5;$b++)
            <td>{{ $p["realisasi_b{$b}_n"] }}</td>
            <td>{{ $p["realisasi_b{$b}_l"] }}</td>
        @endfor
    </tr>
    @endforeach
</table>

<br>

{{-- ================= CATATAN ================= --}}
<table>
    <tr class="section-title">
        <td>Catatan Pelaksanaan / Kendala / Progres / DLL</td>
    </tr>
    <tr>
        <td height="80">
            @foreach($peneraTugas as $p)
                @if($p->catatan)
                    <b>{{ $p->nama_penera }}:</b> {{ $p->catatan }} <br>
                @endif
            @endforeach
        </td>
    </tr>
</table>

<br>

{{-- ================= FOOTER ================= --}}
<table>
    <tr class="text-center bold">
        <td></td>
        <td>Rencana</td>
        <td>Realisasi</td>
    </tr>
    <tr>
        <td>Jam Orang</td>
        <td class="text-center">{{ $surat->rencana_jam_orang }}</td>
        <td class="text-center">
            {{ $peneraTugas->firstWhere('realisasi_jam_orang','!=',null)?->realisasi_jam_orang ?? '-' }}
        </td>
    </tr>
</table>

<br><br>

<table class="no-border">
    <tr>
        <td width="70%"></td>
        <td class="text-center">
            Kabiro Kalibrasi<br><br><br>
            <b>{{ $surat->kabiro_kalibrasi }}</b>
        </td>
    </tr>
</table>

</body>
</html>
