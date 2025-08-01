<table>
    <thead>
        <tr>
            <th>Tanggal</th>
            <th>Unit Kerja</th>
            <th>Bidang</th>
            <th>Uraian Kegiatan</th>
            <th>Foto</th>
            <th>Review 1</th>
            <th>Review 2</th>
            <th>Lampiran PDF</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($kegiatan as $item)
        <tr>
            <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('d-m-Y') }}</td>
            <td>{{ $item->user->unitKerja->nama ?? '-' }}</td>
            <td>{{ $item->bidang->nama ?? '-' }}</td>
            <td>{{ $item->uraian_kegiatan }}</td>
            <td>
                @for ($i = 1; $i <= 4; $i++)
                    @php
                        $fotoField = 'foto' . $i;
                    @endphp
                    @if (!empty($item->$fotoField))
                        {{ asset('storage/foto_kegiatan/' . $item->$fotoField) }}  
                        <br>
                    @endif
                @endfor
            </td>
            <td>{{ $item->review1 ?? '-' }}</td>
            <td>{{ $item->review2 ?? '-' }}</td>
            <td>
                @if ($item->lampiran_pdf)
                    {{ asset('storage/pdf/' . $item->lampiran_pdf) }}
                @else
                    -
                @endif
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
