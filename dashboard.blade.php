<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PPLG - SMKN 4 Tasikmalaya</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #d6ede8;
            color: #1a2b29;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Navbar */
        header {
            background-color: #54968c;
            padding: 18px 48px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: #ffffff;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .logo-placeholder {
            width: 54px;
            height: 54px;
            background-color: #d9d9d9;
            border-radius: 50%;
            flex-shrink: 0;
        }

        .brand-text h1 {
            font-size: 24px;
            font-weight: 700;
            letter-spacing: 0.5px;
            line-height: 1.2;
        }

        .brand-text p {
            font-size: 13px;
            font-weight: 400;
            opacity: 0.95;
            letter-spacing: 0.5px;
        }

        nav {
            display: flex;
            gap: 48px;
            margin-right: 40px;
        }

        nav a {
            color: #ffffff;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            letter-spacing: 0.5px;
            transition: opacity 0.2s ease;
        }

        nav a:hover {
            opacity: 0.8;
        }

        /* Main Content */
        main {
            flex: 1;
            max-width: 1100px;
            width: 100%;
            margin: 0 auto;
            padding: 50px 48px;
        }

        /* Hero / About Section */
        .hero-section {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 60px;
            margin-bottom: 80px;
        }

        .hero-text {
            flex: 1;
            max-width: 560px;
        }

        .hero-text h2 {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 24px;
            color: #111111;
        }

        .hero-text p {
            font-size: 15px;
            line-height: 1.55;
            font-style: italic;
            font-weight: 600;
            color: #1a1a1a;
        }

        .hero-image-placeholder {
            width: 340px;
            height: 290px;
            background-color: #d9d9d9;
            flex-shrink: 0;
        }

        /* Lab Cards Section */
        .labs-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 32px;
        }

        .lab-card {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .lab-image-placeholder {
            width: 100%;
            aspect-ratio: 1 / 1.05;
            background-color: #d9d9d9;
            margin-bottom: 22px;
        }

        .lab-btn {
            background-color: #54968c;
            color: #ffffff;
            border: none;
            padding: 10px 36px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.2s ease;
            text-decoration: none;
            display: inline-block;
        }

        .lab-btn:hover {
            background-color: #437c73;
        }

        /* Responsive */
        @media (max-width: 900px) {
            header {
                flex-direction: column;
                gap: 20px;
                padding: 20px 24px;
            }

            nav {
                margin-right: 0;
                gap: 24px;
            }

            .hero-section {
                flex-direction: column;
                align-items: center;
            }

            .hero-image-placeholder {
                width: 100%;
                max-width: 400px;
            }

            .labs-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 24px;
            }
        }

        @media (max-width: 500px) {
            main {
                padding: 32px 20px;
            }

            .labs-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

    <header>
        <div class="brand">
            <div class="logo-placeholder" title="Logo PPLG"></div>
            <div class="brand-text">
                <h1>PPLG</h1>
                <p>SMKN 4 TASIKMALAYA</p>
            </div>
        </div>
        <nav>
            <a href="#dashboard">DASHBOARD</a>
            <a href="#data-guru">DATA GURU</a>
            <a href="#about">ABOUT</a>
        </nav>
    </header>

    <main>
        <section class="hero-section" id="about">
            <div class="hero-text">
                <h2>APA ITU PPLG ?</h2>
                <p>
                    Jurusan PPLG<br>
                    (Pengembangan Perangkat Lunak dan Gim) adalah salah satu kompetensi keahlian di Sekolah Menengah Kejuruan (SMK) yang fokus mempelajari cara merancang, membuat, menguji, dan memelihara aplikasi serta permainan digital.<br>
                    Sebelumnya, jurusan ini dikenal luas dengan nama RPL (Rekayasa Perangkat Lunak) sebelum diperbarui dalam kurikulum merdeka untuk menyesuaikan dengan perkembangan industri kreatif digital, khususnya industri game.
                </p>
            </div>
            <div class="hero-image-placeholder" title="Gambar Ilustrasi PPLG"></div>
        </section>

        <section class="labs-grid" id="dashboard">
            <div class="lab-card">
                <div class="lab-image-placeholder"></div>
                <a href="#lab1" class="lab-btn">LAB 1</a>
            </div>
            <div class="lab-card">
                <div class="lab-image-placeholder"></div>
                <a href="#lab2" class="lab-btn">LAB 2</a>
            </div>
            <div class="lab-card">
                <div class="lab-image-placeholder"></div>
                <a href="#lab3" class="lab-btn">LAB 3</a>
            </div>
            <div class="lab-card">
                <div class="lab-image-placeholder"></div>
                <a href="#lab4" class="lab-btn">LAB 4</a>
            </div>
        </section>
    </main>

</body>
</html>
