<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Kegiatan Pegawai</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
        }

        .judul {
            text-align: center;
            font-size: 14px;
            font-weight: bold;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            table-layout: fixed;
        }

        th, td {
            border: 1px solid #000;
            padding: 5px;
            vertical-align: top;
            text-align: left;
            word-break: break-word;
        }

        th {
            background-color: #f0f0f0;
            text-align: center;
        }

        td.center {
            text-align: center;
        }

        img.foto {
            display: block;
            margin: 0 auto;
            max-width: 80px;
            max-height: 80px;
            object-fit: contain;
        }

        tr {
            page-break-inside: avoid;
            page-break-after: auto;
        }

        .link {
            color: #000;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="judul">
        Laporan Kegiatan Pegawai<br>
        <small>{{ \Carbon\Carbon::parse($tanggalAwal)->format('d M Y') }} s/d {{ \Carbon\Carbon::parse($tanggalAkhir)->format('d M Y') }}</small>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 6%;">Tanggal</th>
                <th style="width: 10%;">Nama</th>
                <th style="width: 10%;">Unit Kerja</th>
                <th style="width: 10%;">Bidang</th>
                <th style="width: 20%;">Uraian Kegiatan</th>
                <th style="width: 6%;">Foto 1</th>
                <th style="width: 6%;">Foto 2</th>
                <th style="width: 6%;">Foto 3</th>
                <th style="width: 6%;">Foto 4</th>
                <th style="width: 10%;">Review Camat</th>
                <th style="width: 10%;">Review Sekretaris</th>
                <th style="width: 10%;">Lampiran PDF</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($kegiatan as $item)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('d-m-Y') }}</td>
                    <td>{{ $item->user->name ?? '-' }}</td>
                    <td>{{ $item->user->unitKerja->nama ?? '-' }}</td>
                    <td>{{ $item->bidang->nama ?? '-' }}</td>
                    <td>{{ $item->uraian_kegiatan }}</td>

                    @for ($i = 1; $i <= 4; $i++)
                        @php
                            $foto = 'foto' . $i;
                            $url = !empty($item->$foto) ? asset('storage/dokumentasi_kegiatan/' . $item->$foto) : null;
                        @endphp
                        <td class="center">
                            @if ($url)
                                <img src="{{ $url }}" class="foto">
                            @else
                                -
                            @endif
                        </td>
                    @endfor


                    <td>{{ $item->review1 ?? '-' }}</td>
                    <td>{{ $item->review2 ?? '-' }}</td>
                    <td class="center">
                        @if ($item->lampiran_pdf)
                            <span class="link">{{ $item->lampiran_pdf }}</span>
                        @else
                            -
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
