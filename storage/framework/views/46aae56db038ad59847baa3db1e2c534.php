<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Jurusan PPLG</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #eeeeee;
        }

        .container {
            width: 82%;
            min-height: 348px;
            margin: auto;
            background-color: #c4ded5;
        }

        /* NAVBAR */
        header {
            height: 25px;
            background-color: #4d897f;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 20px;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .logo-icon {
            width: 30px;
            height: 25px;
            background-color: white;
            color: #4d897f;
            font-size: 20px;
            font-weight: bold;
            text-align: center;
            border-radius: 50%;
        }

        .logo-text h3 {
            color: white;
            font-size: 11px;
        }

        .logo-text p {
            color: white;
            font-size: 6px;
        }

        nav {
            display: flex;
            gap: 30px;
        }

        nav a {
            color: white;
            text-decoration: none;
            font-size: 7px;
            font-weight: bold;
        }

        /* KONTEN */
        main {
            padding: 10px 16px 45px;
        }

        .profil {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            padding: 0 10px;
        }

        .deskripsi {
            width: 55%;
        }

        .deskripsi h3 {
            font-size: 8px;
            margin-bottom: 10px;
        }

        .deskripsi p {
            font-size: 8px;
            font-style: italic;
            line-height: 1.15;
            width: 210px;
        }

        .gambar {
            width: 115px;
            height: 113px;
            background-color: #579087;
            border-radius: 9px;
            margin-top: 17px;
        }

        /* LABORATORIUM */
        .laboratorium {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            margin-top: 48px;
        }

        .lab {
            width: 25%;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
        }

        .kotak {
            width: 100%;
            height: 63px;
            background-color: #d7d7d7;
            border-radius: 9px;
        }

        .lab button {
            width: 75%;
            height: 15px;
            border: none;
            background-color: #4d897f;
            color: white;
            font-size: 7px;
            font-weight: bold;
            border-radius: 2px;
            cursor: pointer;
        }

        /* RESPONSIVE */
        @media (max-width: 600px) {
            .container {
                width: 95%;
            }

            nav {
                gap: 12px;
            }

            .deskripsi p {
                width: 100%;
            }

            .gambar {
                flex-shrink: 0;
                width: 30%;
            }

            .laboratorium {
                gap: 8px;
                margin-top: 35px;
            }
        }
    </style>
</head>

<body>

    <div class="container">

        <!-- NAVBAR -->
        <header>
            <div class="logo">
                <img src="<?php echo e(asset('images/logorpl.jpg')); ?>"
     alt="Logo PPLG"
     class="logo-icon">

                <div class="logo-text">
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

        <!-- KONTEN PROFIL -->
        <main>

            <section class="profil">

                <div class="deskripsi">
                    <h3>APA ITU PPLG?</h3>

                    <p>
                        Jurusan PPLG (Pengembangan Perangkat Lunak
                        dan Gim) adalah salah satu kompetensi keahlian
                        di Sekolah Menengah Kejuruan (SMK) yang fokus
                        mempelajari cara merancang, membuat, menguji,
                        dan memelihara aplikasi serta permainan digital.

                        Sebelumnya, jurusan ini dikenal luas dengan
                        nama RPL (Rekayasa Perangkat Lunak) sebelum
                        diperbarui dalam kurikulum merdeka untuk
                        menyesuaikan dengan perkembangan industri
                        kreatif digital, khususnya industri game.
                    </p>
                </div>

                <div class="gambar"></div>

            </section>

            <!-- MENU LAB -->
            <section class="laboratorium">

                <div class="lab">
                    <div class="kotak"></div>
                    <button>LAB 1</button>
                </div>

                <div class="lab">
                    <div class="kotak"></div>
                    <button>LAB 2</button>
                </div>

                <div class="lab">
                    <div class="kotak"></div>
                    <button>LAB 3</button>
                </div>

                <div class="lab">
                    <div class="kotak"></div>
                    <button>LAB 4</button>
                </div>

            </section>

        </main>
    </div>

</body>
</html>
<?php /**PATH C:\laragon\www\project-amasamla-laravel13\resources\views/dashboard.blade.php ENDPATH**/ ?>