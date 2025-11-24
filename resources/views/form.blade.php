<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pemesanan Hotel</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #0b1e39, #112b4b);
            font-family: 'Poppins', sans-serif;
        }

        .card {
            border: none;
            overflow: hidden;
            background: #ffffff;
        }

        .card-header {
            background: linear-gradient(135deg, #0d3058, #0a1f38);
            padding: 25px;
            border: none;
        }

        .card-header h3 {
            font-weight: 600;
            letter-spacing: 1px;
        }

        .form-label {
            font-weight: 600;
            color: #0a1f38;
        }

        .btn-luxury {
            background: linear-gradient(135deg, #d4a446, #c2902d);
            border: none;
            color: white;
            font-weight: 600;
            border-radius: 6px;
            padding: 12px;
            transition: 0.3s;
        }

        .btn-luxury:hover {
            background: linear-gradient(135deg, #e0b458, #d09f33);
            transform: translateY(-2px);
        }

        .btn-dark-blue {
            background: #0a1f38;
            color: white;
            font-weight: 500;
            border-radius: 6px;
            padding: 12px;
        }

        .btn-dark-blue:hover {
            background: #0d3058;
        }

        .input-box {
            border-radius: 7px;
        }

        small {
            color: #0d3058 !important;
        }

        .text-danger {
            font-size: 0.875em;
        }
    </style>
</head>

<body>
<div class="container py-5">
    <div class="card shadow-lg rounded-4">
        <div class="card-header text-white text-center">
            <h3 class="mb-0">Pemesanan Kamar Hotel</h3>
        </div>

        <div class="card-body p-4">
            <form action="{{ route('pemesanan.store') }}" method="POST" id="formPemesanan">
                @csrf

                <!-- Nama -->
                <div class="mb-3">
                    <label class="form-label">Nama Pemesan</label>
                    <input type="text" name="Nama_Pemesanan" id="namaPemesan" class="form-control input-box" required>
                    <small id="namaError" class="text-danger d-none">Nama hanya boleh huruf dan spasi</small>
                </div>

                <!-- Gender -->
                <div class="mb-3">
                    <label class="form-label d-block">Jenis Kelamin</label>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="Jenis_Kelamin" value="Laki-laki" required>
                        <label class="form-check-label">Laki-laki</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="Jenis_Kelamin" value="Perempuan" required>
                        <label class="form-check-label">Perempuan</label>
                    </div>
                </div>

                <!-- Nomor Identitas -->
                <div class="mb-3">
                    <label class="form-label">Nomor Identitas</label>
                    <input type="number" name="Nomor_Identitas" id="Nomor_Identitas" maxlength="16" 
                           pattern="\d{16}" title="Isian salah.. data harus 16 digit"
                           class="form-control input-box" required>
                    <small id="idError" class="text-danger d-none">Nomor identitas harus 16 digit</small>
                </div>

                <!-- Tipe Kamar -->
                <div class="mb-3">
                    <label class="form-label">Tipe Kamar</label>
                    <select name="Tipe_Kamar" id="tipeKamar" class="form-select input-box" onchange="updateHarga()" required>
                        <option value="">-- Pilih Tipe Kamar --</option>
                        <option value="Standar">Standar</option>
                        <option value="Deluxe">Deluxe</option>
                        <option value="Family">Executive</option>
                    </select>
                </div>

                <!-- Harga -->
                <div class="mb-3">
                    <label class="form-label">Harga (Rp)</label>
                    <input type="text" id="harga" name="Harga" class="form-control input-box" readonly>
                </div>

                <!-- Tanggal -->
                <div class="mb-3">
                    <label class="form-label">Tanggal Pesan</label>
                    <input type="date" name="Tanggal_Pesan" class="form-control input-box" required>
                </div>

                <!-- Durasi Menginap -->
                <div class="mb-3">
                    <label class="form-label">Durasi Menginap (Hari)</label>
                    <input type="number" id="durasi" name="Durasi_Menginap" class="form-control input-box" min="1" required>
                    <small class="fw-bold text-success">Diskon 10% jika lebih dari 3 hari</small>
                </div>

                <!-- Breakfast -->
                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" id="breakfast" name="Termasuk_Breakfeast" value="1">
                    <label class="form-check-label fw-bold">Breakfast (+ Rp80.000 / malam)</label>
                </div>

                <!-- Total -->
                <div class="mb-3">
                    <label class="form-label">Total Bayar (Rp)</label>
                    <input type="text" id="totalBayar" name="Total_Bayar" class="form-control input-box" readonly>
                </div>

                <!-- Hitung -->
                <button type="button" class="btn btn-luxury w-100 mb-3" onclick="hitungTotal()">Hitung Total Pembayaran</button>

                <!-- Simpan -->
                <button type="submit" class="btn btn-success w-100 fw-bold mb-3">Simpan Pemesanan</button>

                <!-- Kembali -->
                <button type="button" onclick="window.location='/'" class="btn btn-dark-blue w-100">Kembali</button>
            </form>
        </div>
    </div>
</div>

<script>
    function formatRupiah(angka) {
        return angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }

    function updateHarga() {
        const tipe = document.getElementById("tipeKamar").value;
        const hargaInput = document.getElementById("harga");
        let harga = 0;
        if (tipe === "Standar") harga = 500000;
        else if (tipe === "Deluxe") harga = 800000;
        else if (tipe === "Family") harga = 1200000;
        hargaInput.value = formatRupiah(harga);
    }

    function hitungTotal() {
        const hargaText = document.getElementById("harga").value.replace(/\./g, "");
        const harga = parseInt(hargaText) || 0;
        const durasi = parseInt(document.getElementById("durasi").value) || 0;
        const breakfast = document.getElementById("breakfast").checked;
        let total = harga * durasi;
        if (durasi > 3) total *= 0.9; // diskon 10%
        if (breakfast) total += 80000 * durasi;
        document.getElementById("totalBayar").value = formatRupiah(Math.floor(total));
    }

    // Batasi input identitas max 16 digit
    document.getElementById('Nomor_Identitas').addEventListener('input', function() {
        if (this.value.length > 16) this.value = this.value.slice(0, 16);
    });

    // Batasi nama hanya huruf dan spasi
    document.getElementById('namaPemesan').addEventListener('input', function() {
        this.value = this.value.replace(/[^a-zA-Z\s]/g, '');
    });

    // Validasi sebelum submit
    document.getElementById('formPemesanan').addEventListener('submit', function(e) {
        let valid = true;

        // Validasi nama
        const nama = document.getElementById('namaPemesan').value.trim();
        const namaError = document.getElementById('namaError');
        if (nama === '') {
            namaError.textContent = "Nama harus diisi";
            namaError.classList.remove('d-none');
            valid = false;
        } else {
            namaError.classList.add('d-none');
        }

        // Validasi nomor identitas
        const nomor = document.getElementById('Nomor_Identitas').value;
        const idError = document.getElementById('idError');
        if (nomor.length !== 16) {
            idError.classList.remove('d-none');
            valid = false;
        } else {
            idError.classList.add('d-none');
        }

        // Jika tidak valid, cegah submit
        if (!valid) e.preventDefault();

        // Format harga & total untuk dikirim
        let harga = document.getElementById("harga").value.replace(/\./g, "");
        let total = document.getElementById("totalBayar").value.replace(/\./g, "");
        document.getElementById("harga").value = harga;
        document.getElementById("totalBayar").value = total;
    });
</script>
</body>
</html>
