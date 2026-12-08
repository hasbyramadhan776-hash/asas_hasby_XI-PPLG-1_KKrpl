<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About PPLG - SMKN 4 Tasikmalaya</title>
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

        /* Profile Layout */
        .profile-wrapper {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 36px;
            align-items: stretch;
        }

        .profile-card {
            background-color: #ead7b1;
            border-radius: 14px;
            padding: 40px 28px;
            box-shadow: 0 6px 14px rgba(0, 0, 0, 0.22);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: start;
            text-align: center;
            height: 600px;
           
        }

        .profile-photo {
            width: 170px;
            height: 170px;
            border-radius: 100px;
            background-color: #000000;
            overflow: hidden;
            margin-bottom: 40px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.25);
        }

        .profile-photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .profile-name {
            font-size: 17px;
            font-weight: 700;
            color: #1f1d18;
            line-height: 1.4;
        }

        .profile-class {
            font-size: 17px;
            color: #000000;
            margin-top: 8px;
            font-weight: 700;
        }

        .info-card {
            background-color: #ead7b1;
            border-radius: 14px;
            padding: 40px 36px;
            box-shadow: 0 6px 14px rgba(0, 0, 0, 0.22);
            display: flex;
            flex-direction: column;
            justify-content: center;
            gap: 20px;
            align-self: end;
        }

        .info-item {
            font-size: 15px;
            color: #1f1d18;
            line-height: 2.5;
        }

        .info-item strong {
            font-weight: 700;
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
                gap: 16px;
                padding: 16px 24px;
            }
            .profile-wrapper {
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

        <ul class="nav-links">
            <li><a href="/">Dashboard</a></li>
            <li><a href="/dg">Data Guru</a></li>
            <li><a href="/about" class="active">About</a></li>
        </ul>
    </nav>


    <div class="main-wrapper">
        <main class="green-board">

            

            <section class="profile-wrapper">
                
                <article class="profile-card">
                    <div class="profile-photo">
             
                        <img src="<?php echo e(asset('images/lord.jpg')); ?>" alt="" width="200">
                    </div>
                    <h2 class="profile-name">Mohammad Hasby Ramadhan</h2>
                    <p class="profile-class">XI PPLG 1</p>
                </article>

                
                <article class="info-card">
                    <p class="info-item"><strong>Nama:</strong> M. Hasby R.</p>
                    <p class="info-item"><strong>Hobi:</strong> Bermain Game</p>
                    <p class="info-item"><strong>Cita-cita:</strong> Pilot</p>
                </article>
            </section>

        </main>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <p>&copy; 2026 PPLG XI - SMKN 4 Tasikmalaya. All rights reserved.</p>
    </footer>

</body>
</html><?php /**PATH C:\laragon\www\asas_hasby2_xipplg1_kkrpl\resources\views/about.blade.php ENDPATH**/ ?>