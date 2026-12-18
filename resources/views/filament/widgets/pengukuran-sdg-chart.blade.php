
<x-filament-widgets::widget>
    <style>
        /* =========================================
           DASHBOARD SDGS
        ========================================= */

        .sdg-dashboard {
            width: 100%;
            max-width: none;
            margin: 0 auto;
            padding: 4px 0 24px;
            color: #172033;
        }

        .sdg-dashboard *,
        .sdg-dashboard *::before,
        .sdg-dashboard *::after {
            box-sizing: border-box;
        }

        /* HEADER DAN FILTER */

        .sdg-top-card {
            position: relative;
            overflow: hidden;
            background: #ffffff;
            border: 1px solid #e3eae5;
            border-radius: 17px;
            padding: 23px 25px 16px;
            margin-bottom: 20px;
            box-shadow: 0 4px 16px rgba(23, 72, 48, .055);
        }

        .sdg-top-card::before {
            content: "";
            position: absolute;
            inset: 0 auto 0 0;
            width: 5px;
            background: #176B50;
        }

        .sdg-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 18px;
            margin-bottom: 15px;
        }

        .sdg-heading {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .sdg-heading-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 46px;
            height: 46px;
            flex-shrink: 0;
            border-radius: 13px;
            background: #e8f3ed;
            color: #176B50;
            font-size: 22px;
            font-weight: 800;
        }

        .sdg-heading h2 {
            margin: 0;
            font-size: 24px;
            font-weight: 800;
            letter-spacing: -.5px;
            color: #172033;
        }

        .sdg-heading p {
            margin: 4px 0 0;
            font-size: 14px;
            color: #8992a3;
        }

        /* FILTER */

        .sdg-controls {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        .sdg-year-control {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 9px 13px;
            min-height: 43px;
            border: 1px solid #e5eaf0;
            border-radius: 11px;
            background: #fff;
        }

        .sdg-year-control label {
            font-size: 14px;
            font-weight: 650;
            color: #687386;
            white-space: nowrap;
        }

        .sdg-year-control input {
            width: 100px;
            border: 0;
            outline: 0;
            background: transparent;
            color: #172033;
            font-size: 14px;
            font-weight: 750;
        }

        .sdg-year-control input:focus {
            outline: none;
            box-shadow: none;
        }

        .sdg-year-control input:disabled {
            opacity: .45;
            cursor: not-allowed;
        }

        .sdg-year-control input::-webkit-inner-spin-button,
        .sdg-year-control input::-webkit-outer-spin-button {
            opacity: 1;
        }

        .sdg-mode {
            display: flex;
            gap: 3px;
            padding: 4px;
            border: 1px solid #e5eaf0;
            border-radius: 11px;
            background: #f5f7f8;
        }

        .sdg-mode button {
            border: 0;
            border-radius: 8px;
            padding: 9px 14px;
            font-size: 14px;
            font-weight: 650;
            color: #738092;
            background: transparent;
            cursor: pointer;
            transition: all .2s ease;
        }

        .sdg-mode button.active {
            background: #fff;
            color: #176B50;
            box-shadow: 0 1px 5px rgba(20, 36, 58, .10);
        }

        .sdg-mode button:hover:not(.active) {
            color: #13836c;
        }

        /* INFORMASI PERIODE */

        .sdg-period-info {
            display: flex;
            align-items: center;
            gap: 9px;
            padding-top: 13px;
            margin: 0;
            border-top: 1px solid #edf0f3;
            color: #8490a0;
            font-size: 13px;
        }

        .sdg-period-dot {
            width: 7px;
            height: 7px;
            flex-shrink: 0;
            border-radius: 50%;
            background: #159477;
        }

        /* GRID INDIKATOR */

        .sdg-grid {
            display: grid !important;
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
            gap: 18px !important;
            width: 100%;
            align-items: stretch;
        }

        /* KARTU INDIKATOR */

        .sdg-card {
            min-width: 0;
            padding: 20px;
            border: 1px solid #e3eae5;
            border-radius: 17px;
            background: #fff;
            box-shadow: 0 4px 15px rgba(23, 72, 48, .045);
            transition:
                transform .2s ease,
                box-shadow .2s ease,
                border-color .2s ease;
        }

        .sdg-card:hover {
            transform: translateY(-2px);
            border-color: #c8dfd0;
            box-shadow: 0 9px 23px rgba(20, 65, 43, .085);
        }

        .sdg-card-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 15px;
        }

        .sdg-card-icon {
            display: flex;
            flex: 0 0 43px;
            width: 43px;
            height: 43px;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            background: #eaf4ee;
            color: #176B50;
            font-size: 15px;
            font-weight: 800;
        }

        .sdg-card-title {
            min-width: 0;
            flex: 1;
        }

        .sdg-card-title h3 {
            margin: 0 0 4px;
            color: #202b3d;
            font-size: 17px;
            line-height: 1.4;
            font-weight: 750;
        }

        .sdg-card-title p {
            margin: 0;
            color: #929bab;
            font-size: 12px;
        }

        .sdg-card-count {
            padding: 6px 10px;
            border-radius: 8px;
            background: #edf6f0;
            color: #176B50;
            font-size: 12px;
            font-weight: 750;
            white-space: nowrap;
        }

        /* PENGUKURAN TERBARU */

        .sdg-latest {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            padding: 13px 15px;
            margin: 2px 0 12px;
            border: 1px solid #dcebe1;
            border-radius: 12px;
            background: linear-gradient(
                110deg,
                #f0f7f2 0%,
                #f8fbf9 100%
            );
        }

        .sdg-latest-left {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 0;
        }

        .sdg-latest-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            width: 34px;
            height: 34px;
            border-radius: 10px;
            background: #dcefe4;
            color: #176B50;
            font-size: 17px;
            font-weight: 800;
        }

        .sdg-latest-label {
            color: #64746a;
            font-size: 12px;
            font-weight: 650;
            line-height: 1.4;
        }

        .sdg-latest-caption {
            display: block;
            margin-top: 2px;
            color: #99a59d;
            font-size: 10px;
            font-weight: 500;
        }

        .sdg-latest-right {
            text-align: right;
            min-width: 0;
        }

        .sdg-latest-value {
            color: #176B50;
            font-size: 23px;
            line-height: 1.2;
            font-weight: 850;
            letter-spacing: -.7px;
            overflow-wrap: anywhere;
        }

        .sdg-latest-period {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-top: 5px;
            padding: 4px 9px;
            border-radius: 7px;
            background: #dcefe4;
            color: #176B50;
            font-size: 10px;
            font-weight: 750;
        }

        /* AREA GRAFIK */

        .sdg-chart-wrapper {
            width: 100%;
            padding: 3px 0 0;
            overflow-x: auto;
        }

        .sdg-chart {
            display: block;
            width: 100%;
            height: 210px;
            overflow: visible;
        }

        .sdg-chart [x-cloak] {
            display: none !important;
        }

        .sdg-chart circle {
            cursor: pointer;
            transition: r .15s ease;
        }

        .sdg-chart circle:hover {
            r: 8;
        }

        /* KONDISI KOSONG */

        .sdg-empty {
            display: flex;
            min-height: 165px;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 8px;
            border: 1px dashed #dce5e9;
            border-radius: 12px;
            background: #f8fafb;
            text-align: center;
            padding: 18px;
        }

        .sdg-empty-icon {
            display: flex;
            width: 40px;
            height: 40px;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            background: #eaf2ed;
            color: #6c9293;
            font-size: 20px;
        }

        .sdg-empty strong {
            color: #536173;
            font-size: 14px;
        }

        .sdg-empty span {
            color: #9aa4b2;
            font-size: 12px;
        }

        .sdg-no-indicator {
            grid-column: 1 / -1;
            padding: 35px;
            border: 1px dashed #dce5e9;
            border-radius: 15px;
            color: #8992a3;
            background: #fff;
            text-align: center;
            font-size: 14px;
        }

        /* DARK MODE */

        .dark .sdg-top-card,
        .dark .sdg-card,
        .dark .sdg-year-control {
            background: #181f1b;
            border-color: #34443a;
        }

        .dark .sdg-latest {
            background: #202a23;
            border-color: #34443a;
        }

        .dark .sdg-latest-icon {
            background: #344b3b;
            color: #8bd5b5;
        }

        .dark .sdg-latest-value {
            color: #8bd5b5;
        }

        .dark .sdg-latest-period {
            background: #344b3b;
            color: #a5e5c5;
        }

        .dark .sdg-top-card .sdg-period-info {
            border-color: #34443a;
        }

        .dark .sdg-heading h2,
        .dark .sdg-card-title h3,
        .dark .sdg-year-control input {
            color: #f3f4f6;
        }

        .dark .sdg-mode {
            background: #202a23;
            border-color: #34443a;
        }

        .dark .sdg-mode button.active {
            background: #34443a;
            color: #8bd5b5;
        }

        .dark .sdg-empty {
            background: #202a23;
            border-color: #45564a;
        }

        .dark .sdg-no-indicator {
            background: #181f1b;
            border-color: #34443a;
            color: #aab5ac;
        }

        /* RESPONSIVE */

        @media (max-width: 767px) {
            .sdg-header {
                align-items: flex-start;
            }

            .sdg-controls {
                width: 100%;
            }

            .sdg-grid {
                grid-template-columns: minmax(0, 1fr) !important;
                gap: 13px !important;
            }

            .sdg-card {
                padding: 16px;
            }

            .sdg-latest-value {
                font-size: 20px;
            }

            .sdg-card-title h3 {
                font-size: 16px;
            }

            .sdg-chart {
                height: 215px;
            }
        }

        @media (max-width: 420px) {
            .sdg-top-card {
                padding: 16px 16px 14px 19px;
            }

            .sdg-heading h2 {
                font-size: 19px;
            }

            .sdg-heading p {
                font-size: 12px;
            }

            .sdg-controls {
                align-items: stretch;
                flex-direction: column;
            }

            .sdg-mode {
                width: 100%;
            }

            .sdg-mode button {
                flex: 1;
                padding: 9px 8px;
                font-size: 12px;
            }

            .sdg-year-control {
                justify-content: space-between;
            }

            .sdg-year-control input {
                width: 120px;
                text-align: right;
            }

            .sdg-card-count {
                font-size: 10px;
                padding: 5px 7px;
            }

            .sdg-card-header {
                gap: 8px;
            }

            .sdg-card-title h3 {
                font-size: 14px;
            }

            .sdg-latest {
                padding: 11px;
                gap: 8px;
            }

            .sdg-latest-value {
                font-size: 18px;
            }

            .sdg-latest-label {
                font-size: 11px;
            }

            .sdg-latest-caption {
                font-size: 9px;
            }

            .sdg-chart {
                height: 205px;
            }
        }
    </style>

    <div class="sdg-dashboard">

        {{-- HEADER DAN FILTER --}}
        <div class="sdg-top-card">

            <div class="sdg-header">

                <div class="sdg-heading">

                    <div class="sdg-heading-icon">
                        ↗
                    </div>

                    <div>
                        <h2>Grafik Pengukuran SDGs</h2>

                        <p>
                            Ringkasan perkembangan indikator desa berdasarkan periode pengukuran
                        </p>
                    </div>

                </div>

                {{-- FILTER PERIODE --}}
                <div class="sdg-controls">

                    <div class="sdg-mode">

                        <button
                            type="button"
                            wire:click="ubahModeGrafik('semua')"
                            class="{{ $modeGrafik === 'semua' ? 'active' : '' }}"
                        >
                            Semua Tahun
                        </button>

                        <button
                            type="button"
                            wire:click="ubahModeGrafik('tahunan')"
                            class="{{ $modeGrafik === 'tahunan' ? 'active' : '' }}"
                        >
                            Tahun Dipilih
                        </button>

                    </div>

                    {{-- INPUT TAHUN MANUAL --}}
                    <div class="sdg-year-control">

                        <label for="tahun-sdg">
                            Tahun
                        </label>

                        <input
                            type="number"
                            id="tahun-sdg"
                            wire:model.live.debounce.500ms="tahun"
                            min="2000"
                            max="2100"
                            placeholder="Tahun"
                            @disabled($modeGrafik === 'semua')
                        >

                    </div>

                </div>

            </div>

            {{-- INFORMASI PERIODE --}}
            <div class="sdg-period-info">

                <span class="sdg-period-dot"></span>

                @if ($modeGrafik === 'semua')

                    Menampilkan seluruh data bulanan

                    @if ($tahunMulaiGrafik === $tahunAkhirGrafik)
                        tahun {{ $tahunMulaiGrafik }}
                    @else
                        dari {{ $tahunMulaiGrafik }} sampai {{ $tahunAkhirGrafik }}
                    @endif

                @else

                    Menampilkan data Januari–Desember {{ $tahun }}

                @endif

            </div>

        </div>

        {{-- GRID INDIKATOR --}}
        <div class="sdg-grid">

            @forelse ($grafik as $index => $item)

                @php
                    $nilaiValid = collect($item['points'])
                        ->pluck('nilai')
                        ->filter(fn ($nilai) => $nilai !== null);

                    $nilaiMaksimum = $nilaiValid->max() ?? 0;

                    $nilaiMaksimum = $nilaiMaksimum > 0
                        ? $nilaiMaksimum
                        : 1;

                    $jumlahPoints = count($item['points']);

                    $koordinat = [];
                    $segmen = [];
                    $segmenSaatIni = [];

                    $lebarGrafik = 930;
                    $awalX = 35;
                    $tinggiGrafik = 115;
                    $bawahGrafik = 150;

                    $isRupiah = str_contains(
                        strtolower($item['satuan']),
                        'rupiah'
                    );

                    // MENGAMBIL PENGUKURAN TERBARU
                    $latestPoint = collect($item['points'])
                        ->filter(fn ($point) => $point['nilai'] !== null)
                        ->last();

                    $latestValue = $latestPoint
                        ? ($isRupiah
                            ? 'Rp ' . number_format(
                                (float) $latestPoint['nilai'],
                                0,
                                ',',
                                '.'
                            )
                            : number_format(
                                (float) $latestPoint['nilai'],
                                0,
                                ',',
                                '.'
                            ))
                        : null;

                    // MEMBENTUK KOORDINAT GRAFIK
                    foreach ($item['points'] as $nomor => $point) {

                        $x = $jumlahPoints > 1
                            ? $awalX + (
                                $nomor * ($lebarGrafik / ($jumlahPoints - 1))
                            )
                            : 500;

                        if ($point['nilai'] !== null) {

                            $y = $bawahGrafik - (
                                ($point['nilai'] / $nilaiMaksimum) * $tinggiGrafik
                            );

                            $koordinat[] = [
                                'x' => $x,
                                'y' => $y,
                                'nilai' => $point['nilai'],
                                'bulan' => $point['bulan'],
                                'tahun' => $point['tahun'],
                            ];

                            $segmenSaatIni[] = $x . ',' . $y;

                        } else {

                            if (count($segmenSaatIni) > 1) {
                                $segmen[] = implode(' ', $segmenSaatIni);
                            }

                            $segmenSaatIni = [];

                        }
                    }

                    if (count($segmenSaatIni) > 1) {
                        $segmen[] = implode(' ', $segmenSaatIni);
                    }
                @endphp

                <div class="sdg-card">

                    {{-- HEADER KARTU --}}
                    <div class="sdg-card-header">

                        <div class="sdg-card-icon">
                            {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                        </div>

                        <div class="sdg-card-title">

                            <h3>
                                {{ $item['nama'] }}
                            </h3>

                            <p>
                                Satuan: {{ $item['satuan'] ?: 'Tidak ditentukan' }}
                            </p>

                        </div>

                        <div class="sdg-card-count">
                            {{ $item['jumlah_data'] }} data
                        </div>

                    </div>

                    {{-- PENGUKURAN TERBARU --}}
                    @if ($latestPoint)

                        <div class="sdg-latest">

                            <div class="sdg-latest-left">

                                <div class="sdg-latest-icon">
                                    ↗
                                </div>

                                <div>

                                    <div class="sdg-latest-label">
                                        Nilai Pengukuran Terakhir
                                    </div>

                                    <span class="sdg-latest-caption">
                                        Data pengukuran paling baru
                                    </span>

                                </div>

                            </div>

                            <div class="sdg-latest-right">

                                <div class="sdg-latest-value">
                                    {{ $latestValue }}
                                </div>

                                <div class="sdg-latest-period">
                                    {{ $latestPoint['bulan'] }} {{ $latestPoint['tahun'] }}
                                </div>

                            </div>

                        </div>

                    @endif

                    {{-- GRAFIK --}}
                    @if (count($koordinat) > 0)

                        <div class="sdg-chart-wrapper">

                            <svg
                                class="sdg-chart"
                                viewBox="0 0 1000 205"
                                preserveAspectRatio="xMidYMid meet"
                                role="img"
                                aria-label="Grafik {{ $item['nama'] }}"
                                x-data="{ activePoint: null, pinnedPoint: null }"
                                x-on:mouseleave="activePoint = null"
                                x-on:click="pinnedPoint = null"
                            >

                                {{-- GARIS BANTU --}}
                                @foreach ([35, 73, 111, 150] as $posisiY)

                                    <line
                                        x1="25"
                                        y1="{{ $posisiY }}"
                                        x2="975"
                                        y2="{{ $posisiY }}"
                                        stroke="#e9eef3"
                                        stroke-width="1"
                                        stroke-dasharray="4 5"
                                    />

                                @endforeach

                                {{-- GARIS GRAFIK --}}
                                @foreach ($segmen as $garis)

                                    <polyline
                                        points="{{ $garis }}"
                                        fill="none"
                                        stroke="#159477"
                                        stroke-width="4"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                    />

                                @endforeach

                                {{-- TITIK DAN TOOLTIP --}}
                                @foreach ($koordinat as $pointIndex => $point)

                                    @php
                                        $nilaiTooltip = $isRupiah
                                            ? 'Rp ' . number_format(
                                                (float) $point['nilai'],
                                                0,
                                                ',',
                                                '.'
                                            )
                                            : number_format(
                                                (float) $point['nilai'],
                                                0,
                                                ',',
                                                '.'
                                            );

                                        $tooltipWidth = $isRupiah ? 210 : 150;

                                        $tooltipX = max(
                                            10,
                                            min(
                                                990 - $tooltipWidth,
                                                $point['x'] - ($tooltipWidth / 2)
                                            )
                                        );

                                        $tooltipY = max(
                                            5,
                                            $point['y'] - 65
                                        );
                                    @endphp

                                    <g
                                        x-on:mouseenter="activePoint = {{ $pointIndex }}"
                                        x-on:click.stop="
                                            pinnedPoint = pinnedPoint === {{ $pointIndex }}
                                                ? null
                                                : {{ $pointIndex }};
                                            activePoint = {{ $pointIndex }};
                                        "
                                        style="cursor: pointer;"
                                    >

                                        {{-- AREA HOVER --}}
                                        <circle
                                            cx="{{ $point['x'] }}"
                                            cy="{{ $point['y'] }}"
                                            r="13"
                                            fill="transparent"
                                            stroke="none"
                                            style="cursor: pointer;"
                                        />

                                        {{-- TITIK UTAMA --}}
                                        <circle
                                            cx="{{ $point['x'] }}"
                                            cy="{{ $point['y'] }}"
                                            r="5.5"
                                            fill="#ffffff"
                                            stroke="#159477"
                                            stroke-width="3"
                                            style="pointer-events: none;"
                                        />

                                        {{-- TOOLTIP --}}
                                        <g
                                            x-show="pinnedPoint !== null
                                                ? pinnedPoint === {{ $pointIndex }}
                                                : activePoint === {{ $pointIndex }}"
                                            x-cloak
                                            style="pointer-events: none;"
                                        >

                                            <rect
                                                x="{{ $tooltipX }}"
                                                y="{{ $tooltipY }}"
                                                width="{{ $tooltipWidth }}"
                                                height="49"
                                                rx="9"
                                                fill="#176f5b"
                                            />

                                            <text
                                                x="{{ $tooltipX + ($tooltipWidth / 2) }}"
                                                y="{{ $tooltipY + 19 }}"
                                                text-anchor="middle"
                                                font-size="16"
                                                font-weight="500"
                                                fill="#d5f5e9"
                                            >
                                                {{ $point['bulan'] }} {{ $point['tahun'] }}
                                            </text>

                                            <text
                                                x="{{ $tooltipX + ($tooltipWidth / 2) }}"
                                                y="{{ $tooltipY + 38 }}"
                                                text-anchor="middle"
                                                font-size="{{ $isRupiah ? 17 : 18 }}"
                                                font-weight="800"
                                                fill="#ffffff"
                                            >
                                                {{ $nilaiTooltip }}
                                            </text>

                                        </g>

                                    </g>

                                @endforeach

                                {{-- LABEL BULAN / TAHUN --}}
                                @foreach ($item['points'] as $nomor => $point)

                                    @if ($point['tampil_label'])

                                        @php
                                            $xLabel = $jumlahPoints > 1
                                                ? $awalX + (
                                                    $nomor * (
                                                        $lebarGrafik / ($jumlahPoints - 1)
                                                    )
                                                )
                                                : 500;

                                            $label = $modeGrafik === 'semua'
                                                ? $point['tahun']
                                                : $point['bulan'];
                                        @endphp

                                        <text
                                            x="{{ $xLabel }}"
                                            y="183"
                                            text-anchor="middle"
                                            font-size="24"
                                            font-weight="700"
                                            fill="#667085"
                                        >
                                            {{ $label }}
                                        </text>

                                    @endif

                                @endforeach

                            </svg>

                        </div>

                    @else

                        {{-- BELUM ADA DATA --}}
                        <div class="sdg-empty">

                            <div class="sdg-empty-icon">
                                ⌁
                            </div>

                            <strong>
                                Belum ada data pengukuran
                            </strong>

                            <span>
                                Belum terdapat data bulanan untuk periode ini.
                            </span>

                        </div>

                    @endif

                </div>

            @empty

                {{-- BELUM ADA INDIKATOR --}}
                <div class="sdg-no-indicator">
                    Belum ada indikator SDGs yang tersedia.
                </div>

            @endforelse

        </div>

    </div>
</x-filament-widgets::widget>
