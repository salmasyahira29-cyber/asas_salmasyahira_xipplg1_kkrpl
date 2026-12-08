
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ABOUT</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #c5e0d5;
            color: #111;
        }

        /* NAVBAR */
        .navbar {
            width: 100%;
            height: 75px;
            background-color: #528d82;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 35px;
            color: white;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .logo-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: white;
            color: #528d82;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 25px;
            font-weight: bold;
        }

        .logo h3 {
            font-size: 18px;
        }

        .logo p {
            font-size: 10px;
        }

        nav {
            display: flex;
            gap: 45px;
        }

        nav a {
            text-decoration: none;
            color: white;
            font-size: 12px;
            font-weight: bold;
        }

        nav a:hover {
            color: #d5eee5;
        }

        /* CONTAINER */
        .container {
            max-width: 850px;
            margin: 25px auto;
            padding: 0 25px;
        }

        .judul {
            font-size: 17px;
            margin-bottom: 20px;
        }

        /* PROFILE */
        .profile-card {
            width: 100%;
            max-width: 580px;
            min-height: 175px;
            background-color: #528d82;
            border-radius: 8px;
            display: flex;
            align-items: center;
            gap: 25px;
            padding: 12px;
            color: white;
        }

        .foto {
            width: 150px;
            height: 150px;
            background-color: #c5e0d5;
            border-radius: 10px;
            overflow: hidden;
            flex-shrink: 0;
        }

        .foto img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .biodata h2 {
            font-size: 20px;
            margin-bottom: 15px;
        }

        .biodata p {
            font-size: 12px;
            margin-bottom: 5px;
        }

        .motto {
            line-height: 1.4;
        }

        /* PERKENALAN */
        .perkenalan {
            margin-top: 25px;
            max-width: 550px;
        }

        .perkenalan h3 {
            font-size: 16px;
        }

        .perkenalan p {
            font-size: 14px;
            font-weight: bold;
            font-style: italic;
            line-height: 1.3;
        }

        /* KONTAK */
        .kontak {
            margin-top: 40px;
            font-size: 13px;
            font-weight: bold;
            font-style: italic;
        }

        .kontak p {
            margin-bottom: 10px;
        }

        .kontak a {
            color: black;
            text-decoration: none;
            word-break: break-word;
        }

        /* RESPONSIVE */
        @media (max-width: 600px) {
            .navbar {
                height: auto;
                padding: 15px;
                flex-direction: column;
                gap: 18px;
            }

            nav {
                gap: 20px;
            }

            .profile-card {
                gap: 12px;
            }

            .foto {
                width: 110px;
                height: 130px;
            }

            .biodata h2 {
                font-size: 15px;
            }

            .biodata p {
                font-size: 10px;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <header class="navbar">
        <div class="logo">
            <img src="<?php echo e(asset('images/logorpl.jpg')); ?>"
             alt="Logo PPLG"
             class="logo-icon">


                <h3>PPLG</h3>
                <p>SMKN 4 TASIKMALAYA</p>
            </div>
        </div>

        <nav>
<li>
            <a href="<?php echo e(route('dashboard')); ?>"
               class="<?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>">
                DASHBOARD
            </a>
        </li>

        <li>
            <a href="<?php echo e(route('data-guru')); ?>"
               class="<?php echo e(request()->routeIs('data-guru') ? 'active' : ''); ?>">
                DATA GURU
            </a>
        </li>

        <li>
            <a href="<?php echo e(route('about')); ?>"
               class="<?php echo e(request()->routeIs('about') ? 'active' : ''); ?>">
                ABOUT
            </a>
        </li>
        </nav>
    </header>

    <!-- ABOUT ME -->
    <main class="container">

        <h3 class="judul">ABOUT ME</h3>

        <div class="profile-card">

            <div class="foto">
                <img src="<?php echo e(asset('images/lucuu.jpg')); ?>"
                     alt="Foto Profil">
            </div>

            <div class="biodata">
                <h2>SALMA SYAHIRA</h2>

                <p>KELAS : XI PPLG 1</p>
                <p>HOBI : MEMBACA</p>
                <p>CITA-CITA : PENGUSAHA SUKSES</p>

                <p class="motto">
                    MOTO : TERUS TUMBUH<br>
                    DI SETIAP LANGKAH,<br>
                    BELAJAR DARI SETIAP PROSES.
                </p>
            </div>

        </div>

        <section class="perkenalan">
            <h3>HALLO!</h3>

            <p>
                Saya adalah pengembang web pemula
                yang sedang mempelajari HTML, CSS, dan
                JavaScript.
            </p>

            <p>
                Website ini dibuat untuk memenuhi tugas
                mata pelajaran Pemrograman Web.
            </p>
        </section>

        <div class="kontak">
            <p>● Email : salmasyahira29@gmail.com</p>

            <p>
                ● <a href="https://github.com/salmasyahira29-cyber"
                     target="_blank">
                    GitHub : salmasyahira29-cyber
                </a>
            </p>
        </div>

    </main>

</body>
</html>
<?php /**PATH C:\laragon\www\project-amasamla-laravel13\resources\views/about.blade.php ENDPATH**/ ?>