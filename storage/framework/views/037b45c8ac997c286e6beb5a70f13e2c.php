<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<style>
* {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background-color: #ffffff;
            color: #1e241b;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Top Navbar */
        .navbar {
            background-color: #1c2419;
            padding: 16px 48px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.15);
        }

        .logo-container {
            display: flex;
            align-items: center;
            text-decoration: none;
        }

        .nav-links {
            display: flex;
            gap: 36px;
            list-style: none;
        }

        .nav-links a {
            color: #d4dcd1;
            text-decoration: none;
            font-size: 15px;
            font-weight: 500;
            padding-bottom: 4px;
            transition: color 0.2s ease;
        }

        .nav-links a:hover {
            color: #ffffff;
        }

        .nav-links a.active {
            color: #ffffff;
            border-bottom: 2px solid #ffffff;
        }

        /* Main Green Container */
        .main-wrapper {
            padding: 28px 32px;
            flex: 1;
            display: flex;
            justify-content: center;
        }

        .green-board {
            background-color: #2f5642;
            width: 100%;
            max-width: 1200px;
            border-radius: 16px;
            padding: 36px 42px 48px 42px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.12);
        }

        /* Hero Banner Card */
        .hero-card {
            background-color: #ead7b1;
            border-radius: 14px;
            padding: 36px 48px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 48px;
            box-shadow: 0 6px 14px rgba(0, 0, 0, 0.22);
            position: relative;
        }

        .hero-logo {
            flex: 0 0 260px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .hero-content {
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .hero-text {
            font-size: 16.5px;
            line-height: 1.55;
            color: #1f1d18;
            margin-bottom: 24px;
        }

        .hero-text strong {
            font-weight: 700;
        }

        .btn-wrapper {
            display: flex;
            justify-content: flex-end;
        }

        .btn-selengkapnya {
            background-color: #84a55a;
            color: #1a2412;
            font-weight: 700;
            font-size: 14px;
            padding: 10px 20px;
            border-radius: 25px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.25);
            transition: transform 0.2s ease, background-color 0.2s ease;
            border: none;
            cursor: pointer;
        }

        .btn-selengkapnya:hover {
            background-color: #76964e;
            transform: translateY(-2px);
        }

        .arrow-circle {
            width: 22px;
            height: 22px;
            border: 1.8px solid #1a2412;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            font-weight: bold;
        }

        /* Section Title Pill */
        .section-badge {
            display: inline-block;
            background-color: #ead7b1;
            color: #1f1d18;
            font-weight: 700;
            font-size: 17px;
            padding: 8px 24px;
            border-radius: 20px;
            margin-top: 38px;
            margin-bottom: 28px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }

        /* 3-Column Cards Grid */
        .cards-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 36px;
        }

        .info-card {
            background-color: #ead7b1;
            border-radius: 14px;
            padding: 24px 22px 30px 22px;
            box-shadow: 0 6px 14px rgba(0, 0, 0, 0.22);
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            transition: transform 0.2s ease;
        }

        .info-card:hover {
            transform: translateY(-4px);
        }

        .card-img-box {
            width: 100%;
            height: 155px;
            border-radius: 10px;
            overflow: hidden;
            margin-bottom: 18px;
            background-color: #cbb58c;
            box-shadow: 0 2px 6px rgba(0,0,0,0.12);
        }

        .card-img-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .card-desc {
            font-size: 12px;
            line-height: 1.55;
            color: #1f1d18;
            font-weight: 500;
        }

        /* Responsive */
        @media (max-width: 900px) {
            .hero-card {
                flex-direction: column;
                text-align: center;
                padding: 28px 24px;
            }
            .btn-wrapper {
                justify-content: center;
            }
            .cards-grid {
                grid-template-columns: 1fr;
            }
            .navbar {
                padding: 16px 24px;
            }
        }
</style>
<body>
    <nav class="navbar">
        <a href="#" class="logo-container" aria-label="Logo PPLG">
            <svg width="36" height="40" viewBox="0 0 120 135" fill="none" xmlns="http://www.w3.org/2000/svg">
                <defs>
                    <linearGradient id="navGrad1" x1="0" y1="0" x2="40" y2="130" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#009688"/>
                        <stop offset="100%" stop-color="#1976d2"/>
                    </linearGradient>
                    <linearGradient id="navGrad2" x1="50" y1="15" x2="115" y2="80" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#1976d2"/>
                        <stop offset="100%" stop-color="#26a69a"/>
                    </linearGradient>
                </defs>
                <rect x="12" y="12" width="28" height="112" rx="6" transform="rotate(-10 12 12)" fill="url(#navGrad1)"/>
                <circle cx="82" cy="48" r="32" fill="url(#navGrad2)"/>
            </svg>
        </a>
        <ul class="nav-links">
            <li><a href="/" >Dashboard</a></li>
            <li><a href="/dg" class="active">Data Guru</a></li>
            <li><a href="/about">About</a></li>
        </ul>
    </nav>
    <div class="main-wrapper" id="data-guru">
        <main class="green-board">

            <!-- Hero Card -->
            

            <!-- 3 Cards Grid -->
            <section class="cards-grid">
                <!-- Card 1 -->
                <article class="info-card">
                    <div class="card-img-box">
                        <!-- Ganti src dengan lokasi file foto Lab RPL Anda -->
                        <img src="guruu.jpg" alt="">
                    </div>
                    <p class="card-desc">
                        Pak Adi
                    </p>
                </article>

                <!-- Card 2 -->
                <article class="info-card">
                    <div class="card-img-box">
                        <!-- Ganti src dengan lokasi file foto Guru PPLG Anda -->
                        <img src="guruu.jpg" alt="">
                    </div>
                    <p class="card-desc">
                        Pak Andi
                    </p>
                </article>

                <!-- Card 3 -->
                <article class="info-card">
                    <div class="card-img-box">
                        <!-- Ganti src dengan lokasi file foto Sekolah/Siswa Anda -->
                        <img src="guruu.jpg" alt="">
                    </div>
                    <p class="card-desc">
                       Pak Bintang
                    </p>
                </article>

                <article class="info-card">
                    <div class="card-img-box">
                        <!-- Ganti src dengan lokasi file foto Sekolah/Siswa Anda -->
                        <img src="guruu.jpg" alt="">
                    </div>
                    <p class="card-desc">
                       Pak Deni
                    </p>
                </article>

                <article class="info-card">
                    <div class="card-img-box">
                        <!-- Ganti src dengan lokasi file foto Sekolah/Siswa Anda -->
                        <img src="guruu.jpg" alt="">
                    </div>
                    <p class="card-desc">
                       Bu Suminar
                    </p>
                </article>

                <article class="info-card">
                    <div class="card-img-box">
                        <!-- Ganti src dengan lokasi file foto Sekolah/Siswa Anda -->
                        <img src="guruu.jpg" alt="">
                    </div>
                    <p class="card-desc">
                       Bu Lisye
                    </p>
                </article>
            </section>

        </main>
    </div>
</body>
</html><?php /**PATH C:\laragon\www\asas_hasby2_xipplg1_kkrpl\resources\views/dg.blade.php ENDPATH**/ ?>