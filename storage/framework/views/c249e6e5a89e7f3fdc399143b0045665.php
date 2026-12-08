<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DATA GURU</title>
    <link rel="stylesheet" href="<?php echo e(asset('css/data-guru.css')); ?>">
    <style>

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background-color: #c5ded4;
}

/* Navbar */
.navbar {
    width: 100%;
    height: 76px;
    background-color: #508b80;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 35px;
}

.logo {
    display: flex;
    align-items: center;
    gap: 15px;
}

.logo-icon {
    width: 65px;
    height: 65px;
    background-color: white;
    color: #168fa1;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 40px;
    font-weight: bold;
}

.logo-text h2 {
    color: white;
    font-size: 25px;
}

.logo-text p {
    color: white;
    font-size: 13px;
    margin-top: 3px;
}

/* Menu */
nav {
    display: flex;
    gap: 75px;
    margin-right: 60px;
}

nav a {
    color: white;
    text-decoration: none;
    font-size: 14px;
    font-weight: bold;
}

/* Konten */
.container {
    padding: 30px;
}

.card-container {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    column-gap: 40px;
    row-gap: 110px;
}

.card {
    height: 232px;
    background-color: #508b80;
    border-radius: 18px;
    position: relative;
}

.card-title {
    width: 100%;
    height: 60px;
    background-color: white;
    border-radius: 35px;
    position: absolute;
    bottom: 0;
}


@media (max-width: 768px) {

    .navbar {
        height: auto;
        padding: 15px;
        flex-direction: column;
        gap: 20px;
    }

    nav {
        gap: 20px;
        margin: 0;
    }

    .card-container {
        grid-template-columns: repeat(2, 1fr);
        gap: 50px 15px;
    }

    .card {
        height: 180px;
    }

    .card-title {
        height: 50px;
    }
}

    </style>
</head>
<body>

<header class="navbar">

    <div class="logo">
        <img src="<?php echo e(asset('images/logorpl.jpg')); ?>"
             alt="Logo PPLG"
             class="logo-icon">

        <div class="logo-text">
            <h2>PPLG</h2>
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

<main class="container">
    <divv class="card-container">

    <div class="card-container">

            <div class="card">
                <div class="card-title"></div>
            </div>

            <div class="card">
                <div class="card-title"></div>
            </div>

            <div class="card">
                <div class="card-title"></div>
            </div>

            <div class="card">
                <div class="card-title"></div>
            </div>

            <div class="card">
                <div class="card-title"></div>
            </div>

            <div class="card">
                <div class="card-title"></div>
            </div>

            <div class="card">
                <div class="card-title"></div>
            </div>

            <div class="card">
                <div class="card-title"></div>
            </div>

</div>
</main>
</body>
</html><?php /**PATH C:\laragon\www\project-amasamla-laravel13\resources\views/data-guru.blade.php ENDPATH**/ ?>