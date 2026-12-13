<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UKSCARE - UKS Digital Sekolah</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #ffffff;
            color: #333;
        }

        /* Navbar */
        .navbar {
            padding: 18px 60px;
            border-bottom: 1px solid #eeeeee;
        }

        .logo {
            color: #B91F24;
            font-size: 25px;
            font-weight: bold;
        }

        .btn-admin {
            background-color: #B91F24;
            color: white;
            padding: 10px 22px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
            transition: 0.2s;
        }

        .btn-admin:hover {
            background-color: #94171B;
            color: white;
        }

        /* Hero */
        .hero {
            min-height: 85vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 50px 20px;
        }

        .hero-content {
            max-width: 700px;
        }

        .badge-uks {
            display: inline-block;
            background-color: #FCE8E8;
            color: #B91F24;
            padding: 8px 18px;
            border-radius: 30px;
            font-size: 13px;
            margin-bottom: 20px;
        }

        .hero h1 {
            font-size: 45px;
            font-weight: bold;
            margin-bottom: 18px;
        }

        .hero h1 span {
            color: #B91F24;
        }

        .hero p {
            color: #777;
            font-size: 17px;
            line-height: 1.8;
        }

        .illustration {
            margin-top: 35px;
            font-size: 100px;
        }

        .footer {
            text-align: center;
            padding: 20px;
            color: #888;
            font-size: 13px;
            border-top: 1px solid #eeeeee;
        }

        @media (max-width: 768px) {
            .navbar {
                padding: 15px 20px;
            }

            .hero h1 {
                font-size: 32px;
            }

            .hero p {
                font-size: 15px;
            }
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar d-flex justify-content-between align-items-center">
        <div class="logo">
            ♥ UKSCARE
        </div>

        <a href="{{ route('login') }}" class="btn-admin">
            Masuk Admin
        </a>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">

            <div class="badge-uks">
                Layanan Kesehatan Sekolah
            </div>

            <h1>
                Selamat Datang di <span>UKSCARE</span>
            </h1>

            <p>
                UKSCARE merupakan sistem informasi UKS sekolah yang membantu
                pengelolaan data siswa, obat, dan kunjungan agar lebih mudah,
                teratur, dan efisien.
            </p>

            <div class="illustration">
                🏥
            </div>

            <p class="mt-4">
                <b>UKSCARE</b> — Sistem Informasi Unit Kesehatan Sekolah
            </p>

        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        &copy; {{ date('Y') }} UKSCARE | Unit Kesehatan Sekolah
    </footer>

</body>
</html>