
<!DOCTYPE html>
<html>
<head>
    <title>Data Kunjungan UKSCARE</title>

    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
        }

        h2 {
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #333;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #d9ead3;
        }
    </style>
</head>

<body>

    <h2>LAPORAN DATA KUNJUNGAN UKSCARE</h2>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Siswa</th>
                <th>Keluhan</th>
                <th>Obat</th>
                <th>Tanggal Kunjungan</th>
            </tr>
        </thead>

        <tbody>
            @forelse($kunjungans as $kunjungan)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $kunjungan->siswa->nama ?? '-' }}</td>
                    <td>{{ $kunjungan->keluhan ?? '-' }}</td>
                    <td>{{ $kunjungan->obat->nama_obat ?? '-' }}</td>
                    <td>{{ $kunjungan->tanggal_kunjungan }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">Belum ada data kunjungan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>
