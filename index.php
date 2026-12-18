<?php
// VehicleAssist landing page
// Update these paths if your existing filenames are different.

$userLogin = "login.php";
$userRegister = "register.php";
$mechanicLogin = "mechanic/login.php";
$adminLogin = "admin/login.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>VehicleAssist | Vehicle Breakdown Assistance System</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --navy: #0b2345;
            --blue: #0877e8;
            --green: #0ca878;
            --orange: #ff861d;
            --purple: #8045cf;
            --text: #17345d;
            --muted: #526987;
        }

        body {
            min-height: 100vh;
            font-family: "Segoe UI", Arial, sans-serif;
            color: var(--text);
            background:
                radial-gradient(
                    ellipse at 12% 8%,
                    rgba(215, 235, 250, 0.95),
                    transparent 40%
                ),
                linear-gradient(
                    180deg,
                    #f3f8fc 0%,
                    #ffffff 52%,
                    #f7e7d9 100%
                );
            display: flex;
            flex-direction: column;
        }

        /* Main page content */
        .main-content {
            flex: 1;
            width: 100%;
            max-width: 1500px;
            margin: 0 auto;
            padding: 36px 5% 45px;
        }

        /* Heading and logo */
        .hero {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 30px;
            margin: 0 auto 45px;
        }

        .logo {
            width: 165px;
            height: 165px;
            flex-shrink: 0;
        }

        .hero-text {
            text-align: center;
        }

        .hero-text h1 {
            color: var(--navy);
            font-size: clamp(28px, 3.3vw, 48px);
            font-weight: 800;
            line-height: 1.2;
            margin-bottom: 20px;
        }

        .tagline {
            color: var(--muted);
            font-size: clamp(15px, 1.7vw, 24px);
            letter-spacing: 0.3px;
        }

        .tagline span {
            padding: 0 12px;
            color: #70839b;
        }

        /* Four access cards */
        .access-cards {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 24px;
        }

        .access-card {
            --accent: var(--blue);
            --tint: #e5f1ff;

            background: rgba(255, 255, 255, 0.94);
            border: 1px solid #dfe8f2;
            border-bottom: 5px solid var(--accent);
            border-radius: 14px;
            padding: 27px 25px 29px;
            min-width: 0;
            min-height: 420px;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            box-shadow: 0 7px 22px rgba(19, 48, 84, 0.10);
            transition: transform 0.25s ease,
                        box-shadow 0.25s ease;
        }

        .access-card:hover {
            transform: translateY(-7px);
            box-shadow: 0 13px 30px rgba(19, 48, 84, 0.16);
        }

        .user-card {
            --accent: #0877e8;
            --tint: #e5f1ff;
        }

        .register-card {
            --accent: #0ca878;
            --tint: #e2f7ef;
        }

        .mechanic-card {
            --accent: #ff861d;
            --tint: #fff0e1;
        }

        .admin-card {
            --accent: #8045cf;
            --tint: #f0e7ff;
        }

        /* Icon circle */
        .icon-circle {
            width: 125px;
            height: 125px;
            border-radius: 50%;
            background: var(--tint);
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 15px;
        }

        .icon-circle svg {
            width: 66px;
            height: 66px;
            fill: var(--accent);
        }

        .access-card h2 {
            font-size: 26px;
            color: var(--navy);
            margin-bottom: 14px;
            font-weight: 750;
        }

        .access-card p {
            color: var(--muted);
            font-size: 16.5px;
            line-height: 1.6;
            margin-bottom: 25px;
            flex: 1;
        }

        /* Functional buttons */
        .access-button {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            width: 100%;
            min-height: 56px;
            padding: 14px 18px;
            background: var(--accent);
            color: #fff;
            text-decoration: none;
            font-size: 17px;
            font-weight: 600;
            border-radius: 11px;
            border: none;
            transition: filter 0.2s ease,
                        transform 0.2s ease;
        }

        .access-button:hover {
            filter: brightness(0.92);
            color: #fff;
            transform: translateY(-2px);
        }

        .access-button:focus-visible {
            outline: 3px solid var(--navy);
            outline-offset: 4px;
        }

        .arrow {
            font-size: 22px;
            line-height: 1;
        }

        /* Footer */
        .footer {
            background: #0b2345;
            color: #fff;
            padding: 23px 5%;
        }

        .footer-inner {
            max-width: 1400px;
            margin: auto;
            display: grid;
            grid-template-columns: 1fr 2fr 1fr;
            align-items: center;
            gap: 20px;
        }

        .footer-item {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            font-size: 14px;
            color: #edf4ff;
        }

        .footer-icon {
            font-size: 23px;
        }

        .footer-center {
            text-align: center;
            line-height: 1.9;
        }

        .footer-center strong {
            font-size: 15px;
        }

        .footer-center p {
            color: #c1d0e4;
            font-size: 13px;
        }

        /* Tablet */
        @media (max-width: 1100px) {
            .access-cards {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .access-card {
                min-height: 390px;
            }

            .hero {
                gap: 20px;
            }

            .logo {
                width: 125px;
                height: 125px;
            }
        }

        /* Mobile */
        @media (max-width: 600px) {
            .main-content {
                padding: 28px 18px 35px;
            }

            .hero {
                flex-direction: column;
                gap: 12px;
                margin-bottom: 32px;
            }

            .logo {
                width: 110px;
                height: 110px;
            }

            .hero-text h1 {
                font-size: 29px;
                margin-bottom: 12px;
            }

            .tagline {
                font-size: 14px;
                line-height: 1.9;
            }

            .tagline span {
                padding: 0 4px;
            }

            .access-cards {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .access-card {
                min-height: 370px;
            }

            .footer-inner {
                grid-template-columns: 1fr;
                gap: 14px;
            }

            .footer-center {
                grid-row: 1;
            }
        }
    </style>
</head>

<body>

<main class="main-content">

    <!-- Project title and logo -->
    <header class="hero">

        <div class="logo" aria-label="VehicleAssist logo">
            <!-- Inline vector logo: car, location pin and repair gear -->
            <svg viewBox="0 0 180 180"
                 xmlns="http://www.w3.org/2000/svg"
                 role="img"
                 aria-label="VehicleAssist car repair logo">

                <defs>
                    <linearGradient id="gearGradient"
                                    x1="0" y1="0"
                                    x2="1" y2="1">
                        <stop offset="0%" stop-color="#087fa0"/>
                        <stop offset="100%" stop-color="#0b2345"/>
                    </linearGradient>
                </defs>

                <g fill="url(#gearGradient)">
                    <path d="M80 9h20l5 13a62 62 0 0 1 16 7l12-6 14 14-6 12a62 62 0 0 1 7 17l13 5v20l-13 5a62 62 0 0 1-7 16l6 12-14 14-12-6a62 62 0 0 1-16 7l-5 13H80l-5-13a62 62 0 0 1-16-7l-12 6-14-14 6-12a62 62 0 0 1-7-16l-13-5V66l13-5a62 62 0 0 1 7-16l-6-12 14-14 12 6a62 62 0 0 1 16-7z"/>
                </g>

                <circle cx="90" cy="76" r="49" fill="#ffffff"/>

                <!-- Location pin -->
                <path d="M111 15c-13 0-23 10-23 23 0 17 23 39 23 39s23-22 23-39c0-13-10-23-23-23z"
                      fill="#ffb52d"/>
                <circle cx="111" cy="38" r="8" fill="#ffffff"/>

                <!-- Car body -->
                <g fill="#0b2345">
                    <path d="M40 91l8-23c2-6 7-10 14-10h43c7 0 12 4 16 10l10 23 7 4v25h-9v-9H41v9h-9V95z"/>
                    <path d="M63 65h19v23H53z" fill="#dceef8"/>
                    <path d="M88 65h17c4 0 7 2 9 6l8 17H88z" fill="#dceef8"/>
                    <circle cx="54" cy="108" r="10" fill="#ffffff"/>
                    <circle cx="54" cy="108" r="5" fill="#0b2345"/>
                    <circle cx="116" cy="108" r="10" fill="#ffffff"/>
                    <circle cx="116" cy="108" r="5" fill="#0b2345"/>
                </g>

                <!-- Repair wrench -->
                <g transform="translate(105 112) rotate(-35)">
                    <path d="M10 0a21 21 0 0 0 20 28l20 20a9 9 0 0 1-13 13L17 41A21 21 0 0 0 10 0zm7 13a8 8 0 0 1-11 11l9-9z"
                          fill="#0b2345"/>
                </g>
            </svg>
        </div>

        <div class="hero-text">
            <h1>
                Vehicle Breakdown Assistance<br>
                System (VehicleAssist)
            </h1>

            <p class="tagline">
                Get Help <span>•</span>
                Stay Mobile <span>•</span>
                Drive with Confidence
            </p>
        </div>

    </header>


    <!-- Login and registration options -->
    <section class="access-cards" aria-label="Portal access options">

        <!-- User Login -->
        <article class="access-card user-card">

            <div class="icon-circle">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12 12a4.5 4.5 0 1 0 0-9 4.5 4.5 0 0 0 0 9zm0 2c-4.2 0-8 2.1-8 5v2h16v-2c0-2.9-3.8-5-8-5z"/>
                </svg>
            </div>

            <h2>User Login</h2>

            <p>
                Login to your account to request assistance,
                track your requests, give feedback and manage
                your vehicles.
            </p>

            <a class="access-button"
               href="<?= htmlspecialchars($userLogin, ENT_QUOTES, 'UTF-8') ?>">
                Login <span class="arrow">→</span>
            </a>

        </article>


        <!-- User Registration -->
        <article class="access-card register-card">

            <div class="icon-circle">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M9 12a4.5 4.5 0 1 0 0-9 4.5 4.5 0 0 0 0 9zM2 21v-2c0-2.9 3.1-5 7-5 1.2 0 2.4.2 3.4.6A5 5 0 0 0 12 17c0 1.5.7 2.9 1.8 4H2zm15-11V6h2v4h4v2h-4v4h-2v-4h-4v-2h4z"/>
                </svg>
            </div>

            <h2>User Register</h2>

            <p>
                Create a new account to access our vehicle
                breakdown assistance services.
            </p>

            <a class="access-button"
               href="<?= htmlspecialchars($userRegister, ENT_QUOTES, 'UTF-8') ?>">
                Register <span class="arrow">→</span>
            </a>

        </article>


        <!-- Mechanic Login -->
        <article class="access-card mechanic-card">

            <div class="icon-circle">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M14.5 6.5a5 5 0 0 0-6.4 6.4L3 18a2.1 2.1 0 0 0 3 3l5.1-5.1a5 5 0 0 0 6.4-6.4L14 13l-3-3 3.5-3.5zM12 2h2v3h-2zM19 5l1.4 1.4-2.1 2.1-1.4-1.4zM21 11v2h-3v-2z"/>
                    <path d="M5 3h9a2 2 0 0 1 2 2v2h-2V5H5v14h4v2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2z"/>
                </svg>
            </div>

            <h2>Mechanic Login</h2>

            <p>
                Login to your mechanic account to view assigned
                requests, update status and provide assistance.
            </p>

            <a class="access-button"
               href="<?= htmlspecialchars($mechanicLogin, ENT_QUOTES, 'UTF-8') ?>">
                Login <span class="arrow">→</span>
            </a>

        </article>


        <!-- Admin Login -->
        <article class="access-card admin-card">

            <div class="icon-circle">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12 1 3 5v6c0 5.5 3.8 10.5 9 12 5.2-1.5 9-6.5 9-12V5l-9-4zm0 3.2 6 2.6V11c0 4-2.5 7.8-6 9-3.5-1.2-6-5-6-9V6.8l6-2.6zm0 3.3a3 3 0 1 0 0 6 3 3 0 0 0 0-6zm-4 8.2a5 5 0 0 1 8 0A7 7 0 0 1 12 18a7 7 0 0 1-4-2.3z"/>
                </svg>
            </div>

            <h2>Admin Login</h2>

            <p>
                Login to your admin account to manage users,
                mechanics, requests and system settings.
            </p>

            <a class="access-button"
               href="<?= htmlspecialchars($adminLogin, ENT_QUOTES, 'UTF-8') ?>">
                Login <span class="arrow">→</span>
            </a>

        </article>

    </section>

</main>


<!-- Footer -->
<footer class="footer">
    <div class="footer-inner">

        <div class="footer-item">
            <span class="footer-icon">🚘</span>
            <span>24/7 Support</span>
        </div>

        <div class="footer-center">
            <strong>
                Vehicle Breakdown Assistance System (VehicleAssist)
            </strong>
            <p>
                Trusted Assistance &nbsp; | &nbsp;
                Faster Service &nbsp; | &nbsp;
                Safer Journeys
            </p>
        </div>

        <div class="footer-item">
            <span class="footer-icon">🛡️</span>
            <span>Reliable &amp; Secure</span>
        </div>

    </div>
</footer>

</body>
</html>