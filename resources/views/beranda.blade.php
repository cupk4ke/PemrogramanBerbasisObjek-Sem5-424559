
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>FindIt - Barang Hilang dan Temuan UNISNU</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #ffffff;
            color: #263238;
        }

        /* HEADER */
        header {
            background: #11796f;
            color: white;
            height: 65px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 7%;
        }

        .logo {
            font-size: 22px;
            font-weight: bold;
            letter-spacing: 0.5px;
        }

        nav {
            display: flex;
            align-items: center;
            gap: 30px;
        }

        nav a {
            color: white;
            text-decoration: none;
            font-size: 13px;
            transition: 0.3s;
        }

        nav a:hover,
        nav a.active {
            color: #c9fff0;
            font-weight: bold;
        }

        /* HERO */
        .hero {
            background: #e7f5f2;
            text-align: center;
            padding: 42px 20px 38px;
        }

        .hero h1 {
            color: #11796f;
            font-size: 27px;
            margin-bottom: 23px;
        }

        /* SEARCH */
        .search-box {
            display: flex;
            justify-content: center;
            gap: 10px;
            max-width: 600px;
            margin: auto;
        }

        .search-box input {
            flex: 1;
            padding: 12px 15px;
            border: 1px solid #a9c7c2;
            border-radius: 7px;
            outline: none;
            font-size: 13px;
        }

        .search-box input:focus {
            border-color: #11796f;
        }

        .search-box button {
            padding: 12px 25px;
            background: #11796f;
            border: none;
            border-radius: 7px;
            color: white;
            cursor: pointer;
            font-weight: bold;
        }

        /* ACTION BUTTON */
        .action-buttons {
            margin-top: 20px;
            display: flex;
            justify-content: center;
            gap: 12px;
        }

        .btn {
            padding: 11px 18px;
            border-radius: 7px;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            transition: 0.3s;
        }

        .btn-hilang {
            background: white;
            color: #11796f;
            border: 1px solid #11796f;
        }

        .btn-ditemukan {
            background: #11796f;
            color: white;
            border: 1px solid #11796f;
        }

        .btn:hover {
            opacity: 0.8;
            transform: translateY(-2px);
        }

        /* CONTENT */
        .container {
            max-width: 1200px;
            margin: auto;
            padding: 35px 25px;
        }

        .section-title {
            margin-bottom: 20px;
        }

        .section-title h2 {
            font-size: 20px;
            color: #263238;
        }

        .section-title p {
            color: #888;
            font-size: 13px;
            margin-top: 6px;
        }

        /* REPORT CARDS */
        .report-list {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
        }

        .report-card {
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            overflow: hidden;
            background: white;
            transition: 0.3s;
        }

        .report-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.09);
        }

        .report-image {
            width: 100%;
            height: 155px;
            background: #e2e8f0;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #8291a3;
            font-size: 13px;
        }

        .report-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .report-content {
            padding: 15px;
        }

        .report-content h3 {
            font-size: 15px;
            margin-bottom: 9px;
            color: #263238;
        }

        .report-info {
            color: #718096;
            font-size: 12px;
            margin-bottom: 12px;
            line-height: 1.6;
        }

        .status {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 11px;
            margin-bottom: 10px;
        }

        .status-hilang {
            background: #fff0e5;
            color: #d97706;
        }

        .status-ditemukan {
            background: #dcfce7;
            color: #15803d;
        }

        .btn-detail {
            display: inline-block;
            padding: 7px 15px;
            border: 1px solid #11796f;
            border-radius: 6px;
            color: #11796f;
            text-decoration: none;
            font-size: 12px;
            transition: 0.3s;
        }

        .btn-detail:hover {
            background: #11796f;
            color: white;
        }

        /* EMPTY DATA */
        .empty {
            grid-column: 1 / -1;
            text-align: center;
            padding: 45px 20px;
            background: #f8fafc;
            border-radius: 8px;
            color: #718096;
        }

        .empty h3 {
            margin-bottom: 10px;
            color: #11796f;
        }

        /* FOOTER */
        footer {
            background: #11796f;
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 30px;
            font-size: 13px;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            header {
                height: auto;
                padding: 20px;
                flex-direction: column;
                gap: 18px;
            }

            nav {
                flex-wrap: wrap;
                justify-content: center;
                gap: 15px;
            }

            .hero h1 {
                font-size: 22px;
            }

            .report-list {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 500px) {
            .report-list {
                grid-template-columns: 1fr;
            }

            .search-box {
                flex-direction: column;
            }

            .action-buttons {
                flex-direction: column;
            }

            .btn {
                text-align: center;
            }
        }

    </style>
</head>

<body>

    <!-- HEADER / NAVIGASI -->
    <header>

        <div class="logo">
            FindIt.
        </div>

        <nav>
            <a href="{{ route('beranda') }}" class="active">
                Beranda
            </a>

            <a href="#laporan">
                Daftar Laporan
            </a>

            <a href="#buat-laporan">
                Buat Laporan
            </a>

            <a href="#klaim">
                Klaim Saya
            </a>

            <a href="#profil">
                Profil
            </a>
        </nav>

    </header>


    <!-- HERO / PENCARIAN -->
    <section class="hero">

        <h1>Kehilangan atau menemukan barang?</h1>

        <form action="{{ route('beranda') }}" method="GET"
              class="search-box">

            <input
                type="text"
                name="search"
                placeholder="Cari nama barang, lokasi, atau kategori..."
                value="{{ request('search') }}"
            >

            <button type="submit">
                Cari
            </button>

        </form>


        <!-- TOMBOL LAPORAN -->
        <div class="action-buttons">

            <a href="#buat-laporan" class="btn btn-hilang">
                + Lapor Barang Hilang
            </a>

            <a href="#buat-laporan" class="btn btn-ditemukan">
                + Lapor Barang Ditemukan
            </a>

        </div>

    </section>


    <!-- DAFTAR LAPORAN -->
    <main class="container">

        <section id="laporan">

            <div class="section-title">

                <h2>Laporan Terbaru</h2>

                <p>
                    Informasi barang hilang dan ditemukan
                    di lingkungan UNISNU Jepara.
                </p>

            </div>


            <div class="report-list">

                @forelse ($laporanTerbaru as $laporan)

                    <div class="report-card">

                        <!-- FOTO BARANG -->
                        <div class="report-image">

                            @if ($laporan->foto)

                                <img
                                    src="{{ asset('storage/' . $laporan->foto) }}"
                                    alt="{{ $laporan->nama_barang }}"
                                >

                            @else

                                [ Foto Barang ]

                            @endif

                        </div>


                        <!-- INFORMASI BARANG -->
                        <div class="report-content">

                            @if ($laporan->jenis_laporan == 'hilang')

                                <span class="status status-hilang">
                                    Hilang
                                </span>

                            @else

                                <span class="status status-ditemukan">
                                    Ditemukan
                                </span>

                            @endif


                            <h3>
                                {{ $laporan->nama_barang }}
                            </h3>


                            <div class="report-info">

                                {{ $laporan->kategoriBarang->nama_kategori ?? '-' }}

                                &bull;

                                {{ $laporan->lokasi }}

                                &bull;

                                {{ \Carbon\Carbon::parse($laporan->tanggal_kejadian)->format('d M') }}

                            </div>


                            <a href="#detail-laporan"
                               class="btn-detail">

                                Lihat detail

                            </a>

                        </div>

                    </div>

                @empty

                    <div class="empty">

                        <h3>Belum Ada Laporan</h3>

                        <p>
                            Belum ada barang hilang atau ditemukan
                            yang dilaporkan.
                        </p>

                    </div>

                @endforelse

            </div>

        </section>

    </main>


    <!-- FOOTER -->
    <footer>

        <p>
            &copy; {{ date('Y') }}
            FindIt - Find Information of Lost and Found Items
            in UNISNU Jepara.
        </p>

    </footer>

</body>
</html>
