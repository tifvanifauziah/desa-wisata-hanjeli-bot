
<x-filament-panels::page>
    <style>
        :root {
            --dash-green: #176B50;
            --dash-green-dark: #103D2D;
            --dash-green-deep: #0C3024;
            --dash-green-light: #EAF3ED;
            --dash-gold: #C5A66A;
            --dash-gold-light: #E5D2A4;
            --dash-ivory: #F4F1E8;
            --dash-border: #E8E6DD;
        }

        /* =====================================================
           DASHBOARD LAYOUT
        ===================================================== */

        .fi-page {
            gap: 16px !important;
        }

        .fi-page-content {
            gap: 16px !important;
        }

        .fi-wi {
            row-gap: 18px !important;
        }

        /* =====================================================
           WELCOME BANNER
        ===================================================== */

        .dashboard-welcome {
            position: relative;
            isolation: isolate;
            overflow: hidden;
            min-height: 210px;
            padding: 38px 42px;
            border-radius: 22px;
            background:
                radial-gradient(
                    circle at 85% 25%,
                    rgba(197, 166, 106, .20),
                    transparent 25%
                ),
                radial-gradient(
                    circle at 15% 110%,
                    rgba(48, 132, 91, .35),
                    transparent 35%
                ),
                linear-gradient(
                    115deg,
                    #0C3024 0%,
                    #144832 55%,
                    #245B3D 100%
                );
            border: 1px solid rgba(197, 166, 106, .38);
            box-shadow:
                0 12px 35px rgba(16, 61, 45, .15),
                inset 0 1px 0 rgba(255,255,255,.08);
            transition:
                transform .3s ease,
                box-shadow .3s ease;
        }

        .dashboard-welcome:hover {
            transform: translateY(-2px);
            box-shadow:
                0 18px 40px rgba(16, 61, 45, .20),
                inset 0 1px 0 rgba(255,255,255,.08);
        }

        /* Ornamen lingkaran */

        .dashboard-welcome::before {
            content: "";
            position: absolute;
            z-index: -1;
            width: 270px;
            height: 270px;
            right: -80px;
            top: -125px;
            border: 1px solid rgba(229, 210, 164, .25);
            border-radius: 50%;
            box-shadow:
                0 0 0 20px rgba(229, 210, 164, .035),
                0 0 0 42px rgba(229, 210, 164, .025),
                0 0 0 68px rgba(229, 210, 164, .018);
        }

        .dashboard-welcome::after {
            content: "";
            position: absolute;
            z-index: -1;
            width: 180px;
            height: 180px;
            right: 230px;
            bottom: -135px;
            border: 1px solid rgba(229, 210, 164, .17);
            border-radius: 50%;
        }

        .dashboard-welcome-content {
            position: relative;
            z-index: 2;
            max-width: 650px;
        }

        .dashboard-eyebrow {
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--dash-gold-light);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 4px;
            margin-bottom: 15px;
        }

        .dashboard-eyebrow::before {
            content: "";
            width: 24px;
            height: 2px;
            border-radius: 5px;
            background: var(--dash-gold);
        }

        .dashboard-welcome h1 {
            color: #FFFFFF;
            font-size: clamp(25px, 3vw, 36px);
            font-weight: 850;
            letter-spacing: -1px;
            line-height: 1.2;
            margin: 0 0 14px;
        }

        .dashboard-gold-line {
            width: 58px;
            height: 3px;
            border-radius: 10px;
            background: linear-gradient(
                90deg,
                var(--dash-gold),
                #F5E7BD
            );
            margin-bottom: 15px;
        }

        .dashboard-welcome p {
            color: #DCE9E0;
            font-size: 13px;
            line-height: 1.85;
            margin: 0;
            max-width: 520px;
        }

        .dashboard-welcome-tag {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            margin-top: 20px;
            padding: 7px 12px;
            border: 1px solid rgba(229, 210, 164, .30);
            border-radius: 30px;
            background: rgba(255,255,255,.07);
            color: #E8D9B5;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .5px;
        }

        .dashboard-welcome-tag span {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #D5BB7E;
            box-shadow: 0 0 8px rgba(213,187,126,.8);
        }

        /* =====================================================
           LOGO
        ===================================================== */

        .dashboard-logo {
            position: absolute;
            z-index: 1;
            right: 45px;
            top: 50%;
            transform: translateY(-50%);
            width: 125px;
            height: 125px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 8px;
            border-radius: 50%;
            background: rgba(255,255,255,.045);
            border: 1px solid rgba(229,210,164,.22);
            box-shadow:
                0 0 0 12px rgba(255,255,255,.018),
                0 10px 30px rgba(0,0,0,.10);
        }

        .dashboard-logo img {
            display: block;
            width: 75%;
            height: 75%;
            object-fit: contain;
            object-position: center;
            background: transparent !important;
            border: none !important;
            border-radius: 0 !important;
            box-shadow: none !important;
        }

        /* =====================================================
           FILTER TAHUN
        ===================================================== */

        .dashboard-filter {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            flex-wrap: wrap;
            padding: 18px 24px;
            background: #FFFFFF;
            border: 1px solid var(--dash-border);
            border-radius: 17px;
            box-shadow: 0 5px 20px rgba(30,50,35,.045);
            transition: box-shadow .25s ease;
        }

        .dashboard-filter:hover {
            box-shadow: 0 9px 25px rgba(30,50,35,.075);
        }

        .dashboard-filter-label {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .dashboard-filter-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 45px;
            height: 45px;
            flex-shrink: 0;
            border-radius: 13px;
            background: linear-gradient(
                145deg,
                #EDF5EF,
                #E2EEE5
            );
            color: var(--dash-green);
            font-size: 22px;
        }

        .dashboard-filter-title {
            color: #24392D;
            font-size: 14px;
            font-weight: 800;
        }

        .dashboard-filter-subtitle {
            color: #929B94;
            font-size: 11px;
            margin-top: 4px;
        }

        .dashboard-filter-control {
            min-width: 150px;
        }

        .dashboard-year-input {
            width: 150px;
            padding: 10px 14px;
            border: 1px solid #DDE4DC;
            border-radius: 10px;
            background: #FAFCFA;
            color: var(--dash-green-dark);
            font-size: 13px;
            font-weight: 750;
            outline: none;
            transition:
                border-color .2s ease,
                box-shadow .2s ease,
                background .2s ease;
        }

        .dashboard-year-input:hover {
            border-color: #A8C5B0;
        }

        .dashboard-year-input:focus {
            border-color: var(--dash-green);
            background: #FFFFFF;
            box-shadow: 0 0 0 4px rgba(23,107,80,.10);
        }

        .dashboard-year-input:disabled {
            opacity: .65;
            cursor: wait;
        }

        .dashboard-active-year {
            margin-top: 7px;
            color: #8A948D;
            font-size: 10px;
            text-align: right;
        }

        .dashboard-active-year strong {
            color: var(--dash-green);
            font-weight: 800;
        }

        /* =====================================================
           STATISTIK
        ===================================================== */

        .fi-wi-stats-overview-stat {
            position: relative;
            overflow: hidden;
            border: 1px solid var(--dash-border) !important;
            border-radius: 17px !important;
            background: #FFFFFF !important;
            box-shadow: 0 5px 20px rgba(30,50,35,.045) !important;
            transition:
                transform .3s ease,
                box-shadow .3s ease !important;
        }

        .fi-wi-stats-overview-stat:hover {
            transform: translateY(-4px);
            box-shadow: 0 13px 28px rgba(23,61,43,.11) !important;
        }

        /* =====================================================
           KARTU GRAFIK
        ===================================================== */

        .fi-wi-chart {
            overflow: hidden;
            border: 1px solid var(--dash-border) !important;
            border-radius: 18px !important;
            background: #FFFFFF !important;
            box-shadow: 0 5px 20px rgba(30,50,35,.045) !important;
            transition:
                transform .3s ease,
                box-shadow .3s ease !important;
        }

        .fi-wi-chart:hover {
            transform: translateY(-3px);
            box-shadow: 0 13px 28px rgba(23,61,43,.10) !important;
        }

        .fi-wi-chart .fi-section-header {
            border-bottom: 1px solid #EEF0EB;
        }

        /* =====================================================
           WIDGET LAINNYA
        ===================================================== */

        .fi-wi {
            animation: dashboardFadeIn .55s ease both;
        }

        .fi-wi:nth-child(2) {
            animation-delay: .08s;
        }

        .fi-wi:nth-child(3) {
            animation-delay: .15s;
        }

        .fi-wi:nth-child(4) {
            animation-delay: .22s;
        }

        @keyframes dashboardFadeIn {
            from {
                opacity: 0;
                transform: translateY(9px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* =====================================================
           DARK MODE
        ===================================================== */

        .dark .dashboard-filter {
            background: #181F1B;
            border-color: #34443A;
        }

        .dark .dashboard-filter-title {
            color: #F3F4F6;
        }

        .dark .dashboard-filter-subtitle {
            color: #A0AAA2;
        }

        .dark .dashboard-filter-icon {
            background: #263B2E;
            color: #C5DCC8;
        }

        .dark .dashboard-year-input {
            background: #202A23;
            color: #F3F4F6;
            border-color: #45564A;
        }

        .dark .dashboard-year-input:focus {
            border-color: #6AA486;
            background: #202A23;
        }

        .dark .dashboard-active-year {
            color: #AAB5AC;
        }

        .dark .dashboard-active-year strong {
            color: #9AC8A8;
        }

        .dark .fi-wi-stats-overview-stat,
        .dark .fi-wi-chart {
            background: #181F1B !important;
            border-color: #34443A !important;
        }

        .dark .fi-wi-chart .fi-section-header {
            border-color: #34443A;
        }

        /* =====================================================
           RESPONSIVE
        ===================================================== */

        @media (max-width: 768px) {
            .dashboard-welcome {
                min-height: 190px;
                padding: 30px 26px;
            }

            .dashboard-logo {
                width: 85px;
                height: 85px;
                right: 20px;
                top: 20px;
                transform: none;
            }

            .dashboard-welcome-content {
                max-width: 75%;
            }

            .dashboard-welcome h1 {
                font-size: 25px;
            }

            .dashboard-welcome p {
                font-size: 12px;
            }

            .dashboard-filter {
                padding: 16px;
            }
        }

        @media (max-width: 480px) {
            .dashboard-welcome {
                min-height: 205px;
                padding: 25px 20px;
            }

            .dashboard-logo {
                width: 58px;
                height: 58px;
                right: 14px;
                top: 14px;
                padding: 4px;
            }

            .dashboard-welcome-content {
                max-width: 100%;
            }

            .dashboard-welcome h1 {
                max-width: 80%;
                font-size: 23px;
            }

            .dashboard-welcome p {
                max-width: 95%;
                font-size: 11px;
            }

            .dashboard-eyebrow {
                font-size: 9px;
                letter-spacing: 3px;
            }

            .dashboard-filter {
                align-items: flex-start;
                gap: 15px;
            }

            .dashboard-filter-control {
                width: 100%;
            }

            .dashboard-year-input {
                width: 100%;
            }

            .dashboard-active-year {
                text-align: left;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .dashboard-welcome,
            .fi-wi,
            .fi-wi-chart,
            .fi-wi-stats-overview-stat {
                animation: none !important;
                transition: none !important;
            }
        }
    </style>

    {{-- =====================================================
         WELCOME BANNER
    ====================================================== --}}

    <div class="dashboard-welcome">

        <div class="dashboard-welcome-content">

            <div class="dashboard-eyebrow">
                DESA WISATA
            </div>

            <h1>
                Selamat Datang, Admin! 👋
            </h1>

            <div class="dashboard-gold-line"></div>

            <p>
                Kelola data, pantau aktivitas, dan lihat perkembangan
                Desa Wisata melalui satu dashboard terpadu.
            </p>

            <div class="dashboard-welcome-tag">
                <span></span>
                SISTEM INFORMASI DESA WISATA
            </div>

        </div>

        {{-- LOGO SIAGA 5 --}}

        <div class="dashboard-logo">
            <img
                src="{{ asset('images/logoSIAga5.png') }}"
                alt="Logo SIAGa5"
            >
        </div>

    </div>


    {{-- =====================================================
         FILTER TAHUN DASHBOARD
    ====================================================== --}}

    <div class="dashboard-filter">

        <div class="dashboard-filter-label">

            <div class="dashboard-filter-icon">
                ◷
            </div>

            <div>
                <div class="dashboard-filter-title">
                    Ringkasan Dashboard
                </div>

                <div class="dashboard-filter-subtitle">
                    Pilih tahun untuk melihat statistik dan perkembangan
                    Desa Wisata.
                </div>
            </div>

        </div>

        <div class="dashboard-filter-control">

            <input
                type="number"
                wire:model.live.debounce.500ms="tahun"
                wire:loading.attr="disabled"
                wire:target="tahun"
                class="dashboard-year-input"
                min="2000"
                max="2100"
                placeholder="Masukkan tahun"
                aria-label="Masukkan tahun dashboard"
            >

            <div class="dashboard-active-year">
                Tahun aktif:
                <strong>{{ $tahun }}</strong>
            </div>

        </div>

    </div>

</x-filament-panels::page>
