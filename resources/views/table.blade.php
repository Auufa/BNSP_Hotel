<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Data Pemesanan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #fdfcfb, #f5ebe0);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .container {
            background: #fff;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        }

        h2 {
            font-weight: bold;
            color: #5d4037;
            text-align: center;
            margin-bottom: 25px;
        }

        table {
            border-radius: 10px;
            overflow: hidden;
        }

        thead {
            background: linear-gradient(90deg, #6d4c41, #a1887f);
            color: white;
        }

        tbody tr:hover {
            background-color: #f9f3ef !important;
            transition: 0.3s;
        }

        .btn-custom {
            background: linear-gradient(90deg, #6d4c41, #a1887f);
            border: none;
            border-radius: 50px;
            padding: 10px 25px;
            font-weight: bold;
            color: #fff;
            transition: 0.3s;
        }

        .btn-custom:hover {
            background: linear-gradient(90deg, #a1887f, #6d4c41);
            transform: translateY(-2px);
        }

        .alert {
            border-radius: 10px;
            background-color: #d7ccc8;
            color: #3e2723;
            border: none;
        }

        .badge-success {
            background-color: #8d6e63 !important;
        }

        .badge-danger {
            background-color: #bcaaa4 !important;
            color: #3e2723;
        }

        .badge-discount {
            background-color: #ff9800 !important;
            color: #fff;
        }
    </style>
</head>

<body class="p-5">

<div class="container">
    <h2>Daftar Pemesanan Hotel</h2>

    @if(session('success'))
        <div class="alert text-center">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-striped text-center align-middle shadow-sm">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Pemesan</th>
                <th>Jenis Kelamin</th>
                <th>Nomor Identitas</th>
                <th>Tipe Kamar</th>
                <th>Harga</th>
                <th>Tanggal Pesan</th>
                <th>Durasi Menginap</th>
                <th>Discount</th>
                <th>Breakfast</th>
                <th>Total Bayar</th>
            </tr>
        </thead>

        <tbody>
            @forelse($pemesanan as $item)
                <tr>
                    <td>{{ $item->id }}</td>
                    <td>{{ $item->Nama_Pemesanan }}</td>
                    <td>{{ $item->Jenis_Kelamin }}</td>
                    <td>{{ $item->Nomor_Identitas }}</td>
                    <td>{{ $item->Tipe_Kamar }}</td>
                    <td>Rp {{ number_format($item->Harga, 0, ',', '.') }}</td>
                    <td>{{ \Carbon\Carbon::parse($item->Tanggal_Pesan)->translatedFormat('d F Y') }}</td>
                    <td>{{ $item->Durasi_Menginap }} Hari</td>

                    {{-- Discount --}}
                    <td>
                        <span class="badge {{ $item->Durasi_Menginap > 3 ? 'badge-discount' : '' }}">
                            {{ $item->Durasi_Menginap > 3 ? '10%' : '-' }}
                        </span>
                    </td>

                    <td>
                        <span class="badge {{ $item->Termasuk_Breakfeast ? 'badge-success' : 'badge-danger' }}">
                            {{ $item->Termasuk_Breakfeast ? 'Ya' : 'Tidak' }}
                        </span>
                    </td>

                    <!-- Total Bayar + Modal -->
                    <td>
                        <strong>Rp {{ number_format($item->Total_Bayar, 0, ',', '.') }}</strong>

                        <!-- Tombol Modal -->
                        <button class="btn btn-sm btn-primary ms-2" data-bs-toggle="modal" data-bs-target="#detailModal{{ $item->id }}">
                            Detail
                        </button>

                        <!-- Modal Detail -->
<div class="modal fade" id="detailModal{{ $item->id }}" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header" style="background:#6d4c41; color:white;">
                <h5 class="modal-title">Detail Pemesanan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <table class="table table-borderless">
                    <tr>
                        <th>Nama Pemesan</th>
                        <td>: {{ $item->Nama_Pemesanan }}</td>
                    </tr>

                    <tr>
                        <th>Nomor Identitas</th>
                        <td>: {{ $item->Nomor_Identitas }}</td>
                    </tr>

                    <tr>
                        <th>Jenis Kelamin</th>
                        <td>: {{ $item->Jenis_Kelamin }}</td>
                    </tr>

                    <tr>
                        <th>Tipe Kamar</th>
                        <td>: {{ $item->Tipe_Kamar }}</td>
                    </tr>

                    <tr>
                        <th>Durasi Menginap</th>
                        <td>: {{ $item->Durasi_Menginap }} Hari</td>
                    </tr>

                    <!-- Harga Kamar -->
                    <tr>
                        <th>Harga Kamar</th>
                        <td>: Rp {{ number_format($item->Harga, 0, ',', '.') }}</td>
                    </tr>

                    <!-- Sub Total -->
                    <tr>
                        <th>Sub Total</th>
                        <td>
                            : Rp {{ number_format($item->Harga * $item->Durasi_Menginap, 0, ',', '.') }}
                            <small> ({{ number_format($item->Harga, 0, ',', '.') }} x {{ $item->Durasi_Menginap }} Hari)</small>
                        </td>
                    </tr>

                    <!-- Diskon -->
                    <tr>
                        <th>Discount</th>
                        <td>
                            :
                            @if($item->Durasi_Menginap > 3)
                                - Rp {{ number_format(($item->Harga * $item->Durasi_Menginap) * 0.10, 0, ',', '.') }}
                                <small>(10%)</small>
                            @else
                                -
                            @endif
                        </td>
                    </tr>

                    <!-- Total Bayar -->
                    <tr>
                        <th>Total Bayar</th>
                        <td>
                            : <strong>Rp {{ number_format($item->Total_Bayar, 0, ',', '.') }}</strong>
                        </td>
                    </tr>
                </table>
            </div>

            <div class="modal-footer" style="background:#f5ebe0;">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>

        </div>
    </div>
</div>


                    </td>
                </tr>

            @empty
                <tr>
                    <td colspan="11" class="text-center text-muted">
                        Belum ada data pemesanan
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="text-center mt-4 d-flex justify-content-center gap-3">
        <a href="{{ route('welcome') }}" class="btn btn-secondary" 
           style="border-radius: 50px; padding: 10px 25px; font-weight: bold;">
           Kembali
        </a>

        <a href="{{ route('pemesanan.create') }}" class="btn btn-custom">
            + Tambah Pemesanan
        </a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
