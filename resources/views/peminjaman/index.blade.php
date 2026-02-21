<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Peminjaman Buku - PustakaKita</title>
    <link rel="stylesheet" href="{{ asset('Css/page.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        .peminjaman-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            padding: 30px;
        }

        .peminjaman-card {
            background: #ffffff;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            transition: all 0.3s ease;
        }

        .peminjaman-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }

        .peminjaman-icon {
            font-size: 60px;
            color: #2e8b57;
            margin-bottom: 20px;
            background: rgba(46, 139, 87, 0.1);
            width: 100px;
            height: 100px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .peminjaman-title {
            font-size: 22px;
            font-weight: 700;
            color: #333;
            margin-bottom: 15px;
        }

        .peminjaman-desc {
            font-size: 14px;
            color: #666;
            line-height: 1.6;
            margin-bottom: 25px;
        }

        .btn-peminjaman {
            background: linear-gradient(135deg, #2e8b57 0%, #1e5a3f 100%);
            color: #ffffff;
            border: none;
            padding: 12px 30px;
            border-radius: 25px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .btn-peminjaman:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(46, 139, 87, 0.3);
        }

        .scanner-section {
            background: linear-gradient(135deg, #e6c038 0%, #1e5a3f 100%);
            border-radius: 15px;
            padding: 40px;
            color: #ffffff;
            margin: 30px;
            text-align: center;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }

        .scanner-title {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
        }

        .scanner-title i {
            font-size: 35px;
        }

        .scanner-desc {
            font-size: 15px;
            margin-bottom: 30px;
            line-height: 1.8;
        }

        .barcode-input {
            width: 100%;
            max-width: 400px;
            padding: 15px;
            border: 2px solid #f2b36d;
            border-radius: 10px;
            font-size: 16px;
            margin-bottom: 20px;
        }

        .btn-scan {
            background: #f2b36d;
            color: #1e5a3f;
            border: none;
            padding: 12px 40px;
            border-radius: 25px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .btn-scan:hover {
            background: #e6a85a;
            transform: translateY(-2px);
        }

        .riwayat-peminjaman {
            margin: 30px;
        }

        .riwayat-title {
            font-size: 22px;
            font-weight: 700;
            color: #333;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .table-peminjaman {
            width: 100%;
            border-collapse: collapse;
            background: #ffffff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        .table-peminjaman thead {
            background: linear-gradient(135deg, #2e8b57 0%, #1e5a3f 100%);
            color: #ffffff;
        }

        .table-peminjaman th {
            padding: 15px;
            text-align: left;
            font-weight: 700;
            font-size: 14px;
        }

        .table-peminjaman td {
            padding: 15px;
            border-bottom: 1px solid #f0f0f0;
            font-size: 13px;
        }

        .table-peminjaman tbody tr:hover {
            background: #f9f9f9;
        }

        .status-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .status-aktif {
            background: rgba(46, 139, 87, 0.2);
            color: #2e8b57;
        }

        .status-kembali {
            background: rgba(52, 211, 153, 0.2);
            color: #10b981;
        }

        .status-kadaluarsa {
            background: rgba(239, 68, 68, 0.2);
            color: #ef4444;
        }

        @media (max-width: 1024px) {
            .peminjaman-container {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body style="display: flex; flex-direction: column; min-height: 100vh; margin: 0; padding: 0;">

<div class="container" style="display: flex; flex: 1; flex-direction: row;">

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="logo">
            <img src="{{ asset('images/logo.png') }}" alt="PustakaKita">
        </div>

        <ul class="menu">
            <li><i class="fa-solid fa-house"></i> <a href="{{ route('index') }}" style="color: inherit; text-decoration: none;">Beranda</a></li>
            <li><i class="fa-solid fa-book"></i> <a href="{{ route('user.buku-saya') }}" style="color: inherit; text-decoration: none;">Buku Saya</a></li>
            <li><i class="fa-solid fa-heart"></i> <a href="{{ route('buku.favorit') }}" style="color: inherit; text-decoration: none;">Favorit</a></li>
            <li><i class="fa-solid fa-clock"></i> <a href="{{ route('user.riwayat-baca') }}" style="color: inherit; text-decoration: none;">Riwayat Baca</a></li>
            <li class="active"><i class="fa-solid fa-barcode"></i> <a href="{{ route('user.riwayat-peminjaman') }}" style="color: inherit; text-decoration: none;">Peminjaman Buku</a></li>
            <li><i class="fa-solid fa-gear"></i> <a href="{{ route('user.pengaturan') }}" style="color: inherit; text-decoration: none;">Pengaturan</a></li>
            <li style="padding: 0; margin-bottom: 12px;">
                <form action="{{ route('logout') }}" method="POST" style="width: 100%; padding: 14px 16px; display: flex; align-items: center; gap: 10px; cursor: pointer; border-radius: 10px; transition: all 0.3s ease; margin: 0;" onmouseover="this.style.background='#f0f0f0'" onmouseout="this.style.background='transparent'">
                    @csrf
                    <button type="submit" style="background: none; border: none; color: inherit; cursor: pointer; padding: 0; font-family: inherit; text-decoration: none; display: flex; align-items: center; gap: 10px; width: 100%; font-size: 14px; font-weight: 500; color: #666;"><i class="fa-solid fa-right-from-bracket"></i> Logout</button>
                </form>
            </li>
        </ul>
    </aside>

    <!-- MAIN -->
    <main class="main" style="flex: 1; display: flex; flex-direction: column; background: #f6f7f6;">

        <!-- TOP BAR -->
        <div class="topbar">
            <div class="search-box">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" placeholder="Cari peminjaman...">
            </div>
            <div class="top-icon">
                <i class="fa-regular fa-bell"></i>
            </div>
        </div>

        <!-- PEMINJAMAN SECTION -->
        <div style="flex: 1; padding: 20px;">
            <h1 style="font-size: 28px; font-weight: 700; color: #333; margin-bottom: 30px; display: flex; align-items: center; gap: 15px;">
                <i class="fa-solid fa-book-open" style="color: #2e8b57;"></i>
                Sistem Peminjaman Buku
            </h1>

            <!-- PEMINJAMAN OPTIONS -->
            <div class="peminjaman-container">
                <div class="peminjaman-card">
                    <div class="peminjaman-icon">
                        <i class="fa-solid fa-mobile"></i>
                    </div>
                    <div class="peminjaman-title">Pindai Barcode</div>
                    <div class="peminjaman-desc">Gunakan kamera atau scanner untuk membaca barcode buku yang ingin dipinjam dengan cepat dan mudah.</div>
                    <button class="btn-peminjaman" onclick="document.getElementById('barcodeInput').focus();">
                        <i class="fa-solid fa-camera"></i> Mulai Pindai
                    </button>
                </div>

                <div class="peminjaman-card">
                    <div class="peminjaman-icon">
                        <i class="fa-solid fa-list"></i>
                    </div>
                    <div class="peminjaman-title">Cari Manual</div>
                    <div class="peminjaman-desc">Jika tidak memiliki barcode, Anda dapat mencari dan memilih buku secara manual dari katalog kami.</div>
                    <button class="btn-peminjaman" onclick="alert('Fitur pencarian manual akan segera hadir');">
                        <i class="fa-solid fa-magnifying-glass"></i> Cari Buku
                    </button>
                </div>
            </div>

            <!-- SCANNER SECTION -->
            <div class="scanner-section">
                <div class="scanner-title">
                    <i class="fa-solid fa-barcode"></i>
                    Scanner Barcode
                </div>
                <div class="scanner-desc">
                    Masukkan kode barcode buku untuk memproses peminjaman. Sistem akan secara otomatis memproses permintaan peminjaman Anda.
                </div>
                <input type="text" class="barcode-input" id="barcodeInput" placeholder="Masukkan atau pindai barcode buku..." autocomplete="off">
                <button class="btn-scan" onclick="prosesBarcode();">
                    <i class="fa-solid fa-check"></i> Proses Peminjaman
                </button>
            </div>

            <!-- RIWAYAT PEMINJAMAN -->
            <div class="riwayat-peminjaman">
                <div class="riwayat-title">
                    <i class="fa-solid fa-history"></i>
                    Riwayat Peminjaman Anda
                </div>
                <table class="table-peminjaman">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Judul Buku</th>
                            <th>Penulis</th>
                            <th>Tanggal Peminjaman</th>
                            <th>Tenggat Waktu</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>Lovers By The Sea</td>
                            <td>Adillazhi</td>
                            <td>20 Jan 2026</td>
                            <td>03 Feb 2026</td>
                            <td><span class="status-badge status-aktif"><i class="fa-solid fa-circle"></i> Aktif</span></td>
                            <td>
                                <button style="background: #f2b36d; color: #333; border: none; padding: 6px 12px; border-radius: 5px; cursor: pointer; font-size: 12px; font-weight: 600;">
                                    Kembalikan
                                </button>
                            </td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td>Fantasy Quest</td>
                            <td>J.R.R. Tolkien</td>
                            <td>15 Jan 2026</td>
                            <td>01 Feb 2026</td>
                            <td><span class="status-badge status-aktif"><i class="fa-solid fa-circle"></i> Aktif</span></td>
                            <td>
                                <button style="background: #f2b36d; color: #333; border: none; padding: 6px 12px; border-radius: 5px; cursor: pointer; font-size: 12px; font-weight: 600;">
                                    Kembalikan
                                </button>
                            </td>
                        </tr>
                        <tr>
                            <td>3</td>
                            <td>Last Trip</td>
                            <td>Anthony</td>
                            <td>10 Jan 2026</td>
                            <td>24 Jan 2026</td>
                            <td><span class="status-badge status-kembali"><i class="fa-solid fa-check-circle"></i> Dikembalikan</span></td>
                            <td>
                                <button style="background: #10b981; color: #ffffff; border: none; padding: 6px 12px; border-radius: 5px; cursor: pointer; font-size: 12px; font-weight: 600;">
                                    Detail
                                </button>
                            </td>
                        </tr>
                        <tr>
                            <td>4</td>
                            <td>UTBK SNBT 2028</td>
                            <td>Hendra B</td>
                            <td>05 Jan 2026</td>
                            <td>19 Jan 2026</td>
                            <td><span class="status-badge status-kadaluarsa"><i class="fa-solid fa-exclamation-circle"></i> Kadaluarsa</span></td>
                            <td>
                                <button style="background: #ef4444; color: #ffffff; border: none; padding: 6px 12px; border-radius: 5px; cursor: pointer; font-size: 12px; font-weight: 600;">
                                    Hubungi
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

        </div>

    </main>

</div>

<!-- FOOTER -->
<footer class="footer" style="margin-top: auto;">
    <div class="footer-content">
        <div class="footer-section">
            <h4><i class="fa-solid fa-book"></i> PustakaKita</h4>
            <p>Platform membaca buku digital terlengkap dan terpercaya</p>
        </div>

        <div class="footer-section">
            <h4><i class="fa-solid fa-link"></i> Quick Links</h4>
            <ul>
                <li><a href="#"><i class="fa-solid fa-arrow-right"></i> Beranda</a></li>
                <li><a href="#"><i class="fa-solid fa-arrow-right"></i> Koleksi Buku</a></li>
                <li><a href="#"><i class="fa-solid fa-arrow-right"></i> Bantuan</a></li>
                <li><a href="#"><i class="fa-solid fa-arrow-right"></i> Kontak</a></li>
            </ul>
        </div>

        <div class="footer-section">
            <h4><i class="fa-solid fa-share-nodes"></i> Follow Us</h4>
            <div class="social-links">
                <a href="#"><i class="fa-brands fa-facebook"></i></a>
                <a href="#"><i class="fa-brands fa-twitter"></i></a>
                <a href="#"><i class="fa-brands fa-instagram"></i></a>
                <a href="#"><i class="fa-brands fa-youtube"></i></a>
            </div>
        </div>

        <div class="footer-section">
            <h4><i class="fa-solid fa-info"></i> Informasi</h4>
            <p>© 2026 PustakaKita. Hak Cipta Dilindungi.</p>
            <p style="font-size: 11px; color: #e0e0e0; margin-top: 5px;">Dibuat dengan <i class="fa-solid fa-heart" style="color: #e74c3c;"></i> untuk para pecinta buku</p>
        </div>
    </div>
</footer>

<script>
    function prosesBarcode() {
        const barcode = document.getElementById('barcodeInput').value;
        if (barcode.trim() === '') {
            alert('Silakan masukkan kode barcode terlebih dahulu');
            return;
        }
        alert('Peminjaman buku dengan barcode: ' + barcode + ' berhasil diproses!\n\nTenggat waktu pengembalian: 14 hari');
        document.getElementById('barcodeInput').value = '';
        document.getElementById('barcodeInput').focus();
    }

    document.getElementById('barcodeInput').addEventListener('keypress', function(event) {
        if (event.key === 'Enter') {
            prosesBarcode();
        }
    });
</script>

</body>
</html>

