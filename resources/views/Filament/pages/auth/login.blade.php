
<x-filament-panels::page.simple>
    <div class="siaga-login-wrapper">

        {{-- PANEL KIRI --}}
        <section class="siaga-left">

            <div class="siaga-glow siaga-glow-one"></div>
            <div class="siaga-glow siaga-glow-two"></div>

            <div class="siaga-center-content">

                <div class="siaga-logo-wrapper">
                    <img
                        src="{{ asset('images/logoSIAga5.PNG') }}"
                        alt="Logo SIAGa5"
                        class="siaga-main-logo"
                    >
                </div>

                <div class="siaga-label">
                    DESA WISATA
                </div>

                <h1 class="siaga-welcome">
                    Selamat Datang
                </h1>

                <p class="siaga-description">
                    Sistem informasi terpadu untuk pengelolaan dan
                    pengembangan Desa Wisata.
                </p>

                <div class="siaga-divider"></div>

                <span class="siaga-tagline">
                    Mengelola Potensi, Mengembangkan Desa
                </span>

            </div>

            {{-- POWERED BY: POJOK KANAN BAWAH --}}
            <div class="siaga-powered">
                <span>Powered by</span>

                <img
                    src="{{ asset('images/logoSiaga5.PNG') }}"
                    alt="SIAga5"
                >
            </div>

        </section>


        {{-- PANEL KANAN --}}
        <section class="siaga-right">

            <div class="siaga-form-container">

                <div class="siaga-form-header">

                    <div class="siaga-form-label">
                        <span class="siaga-status-dot"></span>
                        SIAga5 Hub • ADMINISTRATION
                    </div>

                    <h2>Masuk ke Akun</h2>

                    <p>
                        Selamat datang kembali! Silakan masuk untuk
                        mengakses sistem informasi Desa Wisata.
                    </p>

                </div>

                {{-- FORM LOGIN FILAMENT --}}
                <div class="siaga-form-content">
                    {{ $this->content }}
                </div>

                <div class="siaga-form-footer">
                    <span>© {{ date('Y') }} SIAga5 Hub</span>
                    <span>•</span>
                    <span>All rights reserved</span>
                </div>

            </div>

        </section>

    </div>


    <style>
        /* =====================================
           RESET FILAMENT
        ===================================== */

        .fi-simple-layout {
            min-height: 100vh !important;
            padding: 0 !important;
            background: #F6F5EF !important;
        }

        .fi-simple-main-ctn,
        .fi-simple-main {
            width: 100% !important;
            max-width: none !important;
            min-height: 100vh !important;
            padding: 0 !important;
            margin: 0 !important;
        }

        .fi-simple-header,
        .fi-simple-header-heading,
        .fi-simple-header-subheading {
            display: none !important;
        }


        /* =====================================
           MAIN LAYOUT
        ===================================== */

        .siaga-login-wrapper {
            display: grid !important;
            grid-template-columns: minmax(0, 1.08fr) minmax(400px, 0.92fr);

            width: 100% !important;
            max-width: none !important;
            min-height: 100vh !important;

            margin: 0 !important;
            padding: 0 !important;

            overflow: hidden;
            box-sizing: border-box;
        }


        /* =====================================
           PANEL KIRI - GRADIENT
        ===================================== */

        .siaga-left {
            position: relative;
            isolation: isolate;

            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;

            min-width: 0;
            min-height: 100vh;

            padding: 65px 45px 90px;
            box-sizing: border-box;
            overflow: hidden;

            background: linear-gradient(
                135deg,
                #123B2B 0%,
                #1B5038 35%,
                #326D4B 68%,
                #789B70 100%
            );

            color: #FFFFFF;
        }

        /* EFEK CAHAYA */
        .siaga-glow {
            position: absolute;
            z-index: -1;
            border-radius: 50%;
            pointer-events: none;
        }

        .siaga-glow-one {
            width: 390px;
            height: 390px;

            top: -180px;
            right: -130px;

            background: radial-gradient(
                circle,
                rgba(183, 210, 151, 0.22) 0%,
                rgba(183, 210, 151, 0.04) 55%,
                transparent 72%
            );
        }

        .siaga-glow-two {
            width: 450px;
            height: 450px;

            bottom: -230px;
            left: -170px;

            background: radial-gradient(
                circle,
                rgba(10, 45, 31, 0.45) 0%,
                rgba(10, 45, 31, 0.08) 60%,
                transparent 75%
            );
        }


        /* =====================================
           KONTEN TENGAH
        ===================================== */

        .siaga-center-content {
            position: relative;
            z-index: 2;

            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;

            width: 100%;
            max-width: 450px;

            margin: auto;
            text-align: center;
        }

        .siaga-logo-wrapper {
            display: flex;
            align-items: center;
            justify-content: center;

            width: 220px;
            height: 220px;

            margin-bottom: 20px;
        }

        .siaga-main-logo {
            display: block;

            width: 100%;
            height: 100%;

            object-fit: contain;

            filter: drop-shadow(
                0 12px 20px rgba(0, 0, 0, 0.10)
            );
        }

        .siaga-label {
            color: #E7D27A;

            font-size: 10px;
            font-weight: 800;
            letter-spacing: 3.5px;

            margin-bottom: 18px;
        }

        .siaga-welcome {
            color: #FFFFFF !important;

            font-size: clamp(27px, 3vw, 34px);
            font-weight: 750;
            letter-spacing: -0.8px;
            line-height: 1.3;

            margin: 0 0 14px;
        }

        .siaga-description {
            max-width: 360px;

            color: rgba(255, 255, 255, 0.85);

            font-size: 13px;
            font-weight: 400;
            line-height: 1.9;

            margin: 0;
        }

        .siaga-divider {
            width: 48px;
            height: 3px;

            background: #D9C66A;
            border-radius: 10px;

            margin: 27px 0 17px;
        }

        .siaga-tagline {
            color: rgba(255, 255, 255, 0.78);

            font-size: 10px;
            font-weight: 600;
            letter-spacing: 1.5px;
        }


        /* =====================================
           POWERED BY - KANAN BAWAH
        ===================================== */

        .siaga-powered {
            position: absolute;
            z-index: 3;

            right: 28px;
            bottom: 18px;
            left: auto;

            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 8px;

            color: rgba(255, 255, 255, 0.85);
            font-size: 10px;
        }

        .siaga-powered img {
            width: 42px;
            height: 42px;
            object-fit: contain;
        }


        /* =====================================
           PANEL KANAN
        ===================================== */

        .siaga-right {
            display: flex;
            align-items: center;
            justify-content: center;

            min-width: 0;
            min-height: 100vh;

            box-sizing: border-box;

            padding: 60px clamp(35px, 6vw, 95px);

            background: linear-gradient(
                145deg,
                #FAF9F4 0%,
                #F3F1E8 100%
            );
        }

        .siaga-form-container {
            width: 100%;
            max-width: 420px;
            margin: auto;
        }


        /* =====================================
           HEADER LOGIN
        ===================================== */

        .siaga-form-header {
            margin-bottom: 38px;
        }

        .siaga-form-label {
            display: flex;
            align-items: center;
            gap: 9px;

            color: #66836B;

            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.8px;

            margin-bottom: 20px;
        }

        .siaga-status-dot {
            width: 8px;
            height: 8px;

            border-radius: 50%;
            background: #78A77B;

            box-shadow: 0 0 0 4px
                rgba(120, 167, 123, 0.13);
        }

        .siaga-form-header h2 {
            color: #193D2C !important;

            font-size: 31px;
            font-weight: 750;
            letter-spacing: -0.8px;
            line-height: 1.3;

            margin: 0 0 12px;
        }

        .siaga-form-header p {
            color: #85877E;

            font-size: 13px;
            line-height: 1.9;

            margin: 0;
        }


        /* =====================================
           FORM FILAMENT
        ===================================== */

        .siaga-form-content {
            width: 100%;
        }

        .siaga-right .fi-input-wrp {
            border: 1px solid #E5E5D9 !important;
            border-radius: 10px !important;

            background: #FFFFFF !important;

            box-shadow: 0 2px 8px
                rgba(31, 61, 43, 0.025) !important;

            transition: border-color 0.2s ease,
                        box-shadow 0.2s ease;
        }

        .siaga-right .fi-input-wrp:focus-within {
            border-color: #6E9877 !important;

            box-shadow: 0 0 0 3px
                rgba(110, 152, 119, 0.12) !important;
        }

        .siaga-right .fi-btn {
            min-height: 44px;
            border-radius: 10px !important;
            font-weight: 650 !important;

            transition: all 0.2s ease;
        }

        .siaga-right .fi-btn-primary {
            background: linear-gradient(
                110deg,
                #193D2C 0%,
                #326B49 100%
            ) !important;

            box-shadow: 0 5px 14px
                rgba(25, 61, 44, 0.15) !important;
        }

        .siaga-right .fi-btn-primary:hover {
            background: linear-gradient(
                110deg,
                #24563B 0%,
                #3D7B53 100%
            ) !important;

            box-shadow: 0 7px 18px
                rgba(25, 61, 44, 0.22) !important;

            transform: translateY(-1px);
        }


        /* =====================================
           FOOTER PANEL KANAN
        ===================================== */

        .siaga-form-footer {
            display: flex;
            align-items: center;
            gap: 9px;

            color: #A0A398;
            font-size: 10px;

            margin-top: 48px;
        }


        /* =====================================
           RESPONSIVE TABLET
        ===================================== */

        @media (max-width: 900px) and (min-width: 701px) {

            .siaga-login-wrapper {
                grid-template-columns:
                    minmax(0, 1fr) minmax(340px, 0.9fr);
            }

            .siaga-left {
                padding-left: 25px;
                padding-right: 25px;
            }

            .siaga-logo-wrapper {
                width: 175px;
                height: 175px;
            }

            .siaga-right {
                padding: 45px 30px;
            }

            .siaga-form-header h2 {
                font-size: 27px;
            }

            .siaga-powered {
                right: 18px;
                bottom: 12px;
            }
        }


        /* =====================================
           RESPONSIVE MOBILE
        ===================================== */

        @media (max-width: 700px) {

            .siaga-login-wrapper {
                display: flex !important;
                flex-direction: column !important;
                overflow: visible;
            }

            .siaga-left {
                flex: none;
                width: 100%;
                min-height: 390px;

                padding: 40px 25px 80px;
            }

            .siaga-logo-wrapper {
                width: 125px;
                height: 125px;
                margin-bottom: 15px;
            }

            .siaga-label {
                font-size: 9px;
                letter-spacing: 2.5px;
            }

            .siaga-welcome {
                font-size: 25px;
            }

            .siaga-description {
                font-size: 12px;
            }

            .siaga-divider {
                margin: 20px 0 13px;
            }

            .siaga-tagline {
                font-size: 9px;
            }

            /* POWERED BY DI UJUNG KANAN */
            .siaga-powered {
                right: 18px;
                bottom: 10px;
                left: auto;
                gap: 6px;
            }

            .siaga-powered img {
                width: 34px;
                height: 34px;
            }

            .siaga-right {
                flex: none;
                width: 100%;
                min-height: 520px;

                padding: 50px 25px;
            }

            .siaga-form-header {
                margin-bottom: 30px;
            }

            .siaga-form-header h2 {
                font-size: 27px;
            }

            .siaga-form-footer {
                margin-top: 35px;
            }
        }


        @media (max-width: 380px) {

            .siaga-left {
                min-height: 360px;
            }

            .siaga-logo-wrapper {
                width: 110px;
                height: 110px;
            }

            .siaga-powered {
                right: 12px;
                bottom: 8px;
            }

            .siaga-right {
                padding: 40px 20px;
            }

            .siaga-form-footer {
                font-size: 9px;
            }
        }

    </style>
</x-filament-panels::page.simple>
