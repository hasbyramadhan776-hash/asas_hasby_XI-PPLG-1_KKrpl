<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Guru PPLG - SMKN 4 Tasikmalaya</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap');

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

        /* Navbar */
        .navbar {
            background-color: #1c2419;
            padding: 16px 48px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 24px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.15);
        }

        .logo-container {
            display: flex;
            align-items: center;
            text-decoration: none;
        }

        .search-box {
            flex: 0 1 220px;
            background-color: #ead7b1;
            border-radius: 10px;
            padding: 6px 12px;
            font-size: 13px;
            color: #6b6557;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .search-box input {
            border: none;
            background: transparent;
            outline: none;
            width: 100%;
            font-size: 13px;
            color: #1e241b;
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

        /* Main Container */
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

        .page-title {
            display: inline-block;
            background-color: #ead7b1;
            color: #1f1d18;
            font-weight: 700;
            font-size: 17px;
            padding: 8px 24px;
            border-radius: 20px;
            margin-bottom: 28px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }

        /* Grid Guru */
        .teachers-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 36px;
        }

        .teacher-card {
            background-color: #ead7b1;
            border-radius: 14px;
            padding: 24px 22px 28px 22px;
            box-shadow: 0 6px 14px rgba(0, 0, 0, 0.22);
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            transition: transform 0.2s ease;
        }

        .teacher-card:hover {
            transform: translateY(-4px);
        }

        .teacher-img-box {
            width: 100%;
            height: 155px;
            border-radius: 10px;
            overflow: hidden;
            margin-bottom: 18px;
            background-color: #cbb58c;
            box-shadow: 0 2px 6px rgba(0,0,0,0.12);
        }

        .teacher-img-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .teacher-name {
            font-size: 15px;
            font-weight: 700;
            color: #1f1d18;
        }

        .teacher-subject {
            font-size: 12px;
            color: #4a4537;
            margin-top: 4px;
        }

        /* Footer */
        .footer {
            background-color: #1c2419;
            color: #d4dcd1;
            text-align: center;
            padding: 16px;
            font-size: 13px;
        }

        /* Responsive */
        @media (max-width: 900px) {
            .navbar {
                flex-direction: column;
                padding: 16px 24px;
            }
            .teachers-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 600px) {
            .teachers-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar">
        <a href="index.html" class="logo-container" aria-label="Logo PPLG">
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

        <div class="search-box">
            <span>&#128269;</span>
            <input type="text" placeholder="Pencarian...">
        </div>

        <ul class="nav-links">
            <li><a href="/">Dashboard</a></li>
            <li><a href="/dg" class="active">Data Guru</a></li>
            <li><a href="/about">About</a></li>
        </ul>
    </nav>

    <!-- Main Container -->
    <div class="main-wrapper">
        <main class="green-board">

            <span class="page-title">Data Guru :</span>

            <section class="teachers-grid">
                <article class="teacher-card">
                    <div class="teacher-img-box">
                        <!-- Ganti src dengan foto guru -->
                        <img src="<?php echo e(asset('images/guruu.jpg')); ?>" alt="" width="200">
                    </div>
                    <p class="teacher-name">Pak Adi</p>
                    <p class="teacher-subject">Guru html</p>
                </article>

                <article class="teacher-card">
                    <div class="teacher-img-box">
                        <img src="<?php echo e(asset('images/guruu.jpg')); ?>" alt="" width="200">
                    </div>
                    <p class="teacher-name">Pak Andi</p>
                    <p class="teacher-subject">Guru KK</p>
                </article>

                <article class="teacher-card">
                    <div class="teacher-img-box">
                        <img src="<?php echo e(asset('images/guruu.jpg')); ?>" alt="" width="200">
                    </div>
                    <p class="teacher-name">Pak Bintang</p>
                    <p class="teacher-subject">Guru Laravel</p>
                </article>

                <article class="teacher-card">
                    <div class="teacher-img-box">
                        <img src="<?php echo e(asset('images/guruu.jpg')); ?>" alt="" width="200">
                    </div>
                    <p class="teacher-name">Pak Deni</p>
                    <p class="teacher-subject">Guru Database</p>
                </article>

                <article class="teacher-card">
                    <div class="teacher-img-box">
                        <img src="<?php echo e(asset('images/guruu.jpg')); ?>" alt="" width="200">
                    </div>
                    <p class="teacher-name">Bu Lisye</p>
                    <p class="teacher-subject">Guru Mapel Pilihan</p>
                </article>

                <article class="teacher-card">
                    <div class="teacher-img-box">
                        <img src="<?php echo e(asset('images/guruu.jpg')); ?>" alt="" width="200">
                    </div>
                    <p class="teacher-name">Bu Suminar</p>
                    <p class="teacher-subject">Guru BRD</p>
                </article>
            </section>

        </main>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <p>&copy; 2026 PPLG XI - SMKN 4 Tasikmalaya. All rights reserved.</p>
    </footer>

</body>
</html><?php /**PATH C:\laragon\www\asas_hasby2_xipplg1_kkrpl\resources\views/dg.blade.php ENDPATH**/ ?>