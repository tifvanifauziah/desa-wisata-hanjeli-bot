
@php
    $namaMusim = [
        'Liburan Sekolah',
        'Libur Lebaran',
        'Libur Natal',
        'Tahun Baru',
    ];

    $nilaiPrediksi = collect($dataPrediksi ?? [])
        ->pluck('nilai_prediksi')
        ->map(fn ($nilai) => (float) $nilai)
        ->values()
        ->all();

    $nilaiAktual = array_values($dataAktual ?? []);

    $maksimum = max(
        array_merge([1], $nilaiAktual, $nilaiPrediksi)
    );

    $totalAktual = array_sum($nilaiAktual);
    $totalPrediksi = array_sum($nilaiPrediksi);

    $analisisTampil = trim($analisis ?? '');

    if ($analisisTampil !== '') {
        $kalimat = preg_split(
            '/(?<=[.!?])\s+/',
            $analisisTampil,
            3,
            PREG_SPLIT_NO_EMPTY
        );

        $analisisTampil = implode(' ', array_slice($kalimat, 0, 2));
    }
@endphp

<div class="prediksi-pendapatan-card">

    <style>
        .prediksi-pendapatan-card {
            background: #ffffff;
            border: 1px solid #DCE8DE;
            border-radius: 14px;
            overflow: hidden;
            height: 100%;
            box-shadow: 0 4px 15px rgba(30, 50, 35, .04);
        }

        .prediksi-pendapatan-header {
            padding: 17px 18px;
            text-align: center;
            background: linear-gradient(120deg, #174A38, #287849, #397F55);
            border-bottom: 1px solid #286343;
        }

        .prediksi-pendapatan-icon {
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 0;
            border-radius: 11px;
            background: rgba(255,255,255,.17);
            border: 1px solid rgba(255,255,255,.22);
            color: #FFFFFF;
            font-size: 20px;
        }

        .prediksi-pendapatan-title {
            color: #FFFFFF;
            font-size: 16px;
            font-weight: 800;
        }

        .prediksi-pendapatan-subtitle {
            color: #D8EBDD;
            font-size: 10px;
            margin-top: 3px;
        }

        .prediksi-pendapatan-body {
            padding: 16px;
        }

        .prediksi-generate {
            display: flex;
            justify-content: center;
            margin-bottom: 17px;
        }

        .prediksi-generate button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            background: linear-gradient(110deg, #287849, #4F9560);
            color: white;
            border: none;
            border-radius: 8px;
            padding: 9px 17px;
            font-size: 10px;
            font-weight: 700;
            cursor: pointer;
        }

        .prediksi-generate button:disabled {
            opacity: .6;
            cursor: wait;
        }

        .prediksi-pendapatan-error {
            margin-bottom: 12px;
            padding: 9px 11px;
            border: 1px solid #F1CACA;
            border-radius: 8px;
            background: #FFF4F4;
            color: #B54747;
            font-size: 10px;
            line-height: 1.5;
        }

        .prediksi-chart-empty-values {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 34px;
            min-height: 18px;
            margin-bottom: 5px;
            color: #63746A;
            font-size: 8px;
            font-weight: 700;
        }

        .prediksi-pendapatan-summary {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 8px;
            margin-bottom: 14px;
        }

        .prediksi-summary-item {
            padding: 10px;
            border-radius: 10px;
            background: #F4F8F3;
            border: 1px solid #E3EDE2;
        }

        .prediksi-summary-label {
            font-size: 9px;
            color: #829087;
            margin-bottom: 4px;
        }

        .prediksi-summary-value {
            font-size: 12px;
            font-weight: 800;
            color: #254A38;
            overflow-wrap: anywhere;
        }

        /* GRAFIK MUSIMAN */

        .prediksi-chart {
            height: 190px;
            display: flex;
            align-items: stretch;
            gap: 8px;
            border-bottom: 1px solid #DCE8DE;
            padding: 12px 5px 0;
            overflow: visible;
        }

        .prediksi-chart-column {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            align-items: center;
            gap: 6px;
            overflow: visible;
        }

        .prediksi-chart-bars {
            flex: 1;
            width: 100%;
            display: flex;
            align-items: flex-end;
            justify-content: center;
            gap: 5px;
            overflow: visible;
        }

        .prediksi-chart-bar {
            width: 34%;
            max-width: 32px;
            min-height: 2px;
            border-radius: 5px 5px 0 0;
            transition: height .3s ease, filter .2s ease;
            position: relative;
            cursor: pointer;
        }

        /* TOOLTIP NOMINAL */

        .prediksi-chart-bar:hover {
            filter: brightness(1.12);
            z-index: 20;
        }

        .prediksi-chart-bar::after {
            content: attr(data-tooltip);
            position: absolute;
            bottom: calc(100% + 9px);
            left: 50%;
            transform: translateX(-50%);
            background: #254A38;
            color: #FFFFFF;
            padding: 7px 10px;
            border-radius: 7px;
            font-size: 10px;
            font-weight: 700;
            line-height: 1.4;
            white-space: nowrap;
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            z-index: 999;
            box-shadow: 0 4px 12px rgba(0, 0, 0, .18);
            transition: opacity .15s ease, visibility .15s ease;
        }

        .prediksi-chart-bar:hover::after {
            opacity: 1;
            visibility: visible;
        }

        .prediksi-chart-actual {
            background: #72A04F;
        }

        .prediksi-chart-forecast {
            background: #287849;
        }

        .prediksi-chart-label {
            font-size: 8px;
            color: #829087;
            text-align: center;
            line-height: 1.4;
            min-height: 27px;
            padding-bottom: 4px;
        }

        .prediksi-chart-legend {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin: 13px 0 16px;
            flex-wrap: wrap;
        }

        .prediksi-legend-item {
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 9px;
            color: #829087;
        }

        .prediksi-legend-dot {
            width: 8px;
            height: 8px;
            border-radius: 3px;
        }

        .prediksi-analysis {
            background: #F4F9F2;
            border: 1px solid #DFEBDD;
            border-radius: 10px;
            padding: 11px 12px;
        }

        .prediksi-analysis-title {
            font-size: 10px;
            font-weight: 800;
            color: #254A38;
            margin-bottom: 5px;
        }

        .prediksi-analysis-text {
            font-size: 9px;
            line-height: 1.6;
            color: #64766A;
        }

        .prediksi-source {
            text-align: right;
            font-size: 8px;
            color: #829087;
            margin-top: 8px;
        }

        .prediksi-empty {
            min-height: 190px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            gap: 8px;
        }

        .prediksi-empty-icon {
            width: 38px;
            height: 38px;
            border-radius: 11px;
            background: #EEF6EA;
            color: #72A04F;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 19px;
        }

        .prediksi-empty-title {
            color: #254A38;
            font-size: 11px;
            font-weight: 800;
        }

        .prediksi-empty-text {
            color: #829087;
            font-size: 9px;
            line-height: 1.6;
            max-width: 260px;
        }

        /* DARK MODE */

        .dark .prediksi-pendapatan-card {
            background: #181F1B;
            border-color: #34443A;
        }

        .dark .prediksi-summary-item {
            background: #263B2E;
            border-color: #344C3B;
        }

        .dark .prediksi-summary-label,
        .dark .prediksi-chart-label,
        .dark .prediksi-legend-item,
        .dark .prediksi-source {
            color: #A7BBAA;
        }

        .dark .prediksi-summary-value,
        .dark .prediksi-analysis-title,
        .dark .prediksi-empty-title {
            color: #D3E2D5;
        }

        .dark .prediksi-analysis {
            background: #263B2E;
            border-color: #344C3B;
        }

        .dark .prediksi-analysis-text,
        .dark .prediksi-empty-text {
            color: #A7BBAA;
        }

        .dark .prediksi-empty-icon {
            background: #263B2E;
        }

        @media (max-width: 640px) {
            .prediksi-pendapatan-body {
                padding: 10px;
            }

            .prediksi-chart {
                height: 160px;
                gap: 5px;
                padding-left: 2px;
                padding-right: 2px;
            }

            .prediksi-chart-label {
                font-size: 8px;
            }

            .prediksi-chart-bars {
                gap: 4px;
            }

            .prediksi-chart-bar::after {
                font-size: 9px;
                padding: 6px 8px;
            }
        }
    </style>

    {{-- HEADER --}}

    <div class="prediksi-pendapatan-header">

        <div class="prediksi-pendapatan-icon">
            ✦
        </div>

        <div class="prediksi-pendapatan-title">
            AI Prediksi Pendapatan Musiman
        </div>

        <div class="prediksi-pendapatan-subtitle">
            Analisis dan proyeksi pendapatan berdasarkan musim
        </div>

    </div>

    {{-- BODY --}}

    <div class="prediksi-pendapatan-body">

        {{-- GENERATE BUTTON --}}

        <div class="prediksi-generate">
            <button
                type="button"
                wire:click="ambilPrediksi"
                wire:loading.attr="disabled"
                wire:target="ambilPrediksi"
            >
                <span wire:loading.remove wire:target="ambilPrediksi">
                    ✦ Generate Prediksi AI
                </span>

                <span wire:loading wire:target="ambilPrediksi">
                    Sedang menganalisis dengan Gemini...
                </span>
            </button>
        </div>

        @if (empty($dataPrediksi))

            {{-- PESAN DATA BELUM TERSEDIA --}}

            <div class="prediksi-pendapatan-error">
                {{ $error ?: 'Belum tersedia data pendapatan terverifikasi tahun ' . ($tahunAktual ?? date('Y')) . ' untuk dianalisis.' }}
            </div>

            {{-- GRAFIK KOSONG, MENYESUAIKAN PREDIKSI MUSIMAN --}}

            <div class="prediksi-chart">

                @foreach ($namaMusim as $musim)

                    <div class="prediksi-chart-column">

                        <div class="prediksi-chart-bars">
                            <div class="prediksi-chart-empty-values">
                                <span>0</span>
                                <span>—</span>
                            </div>
                        </div>

                        <div class="prediksi-chart-label">
                            {{ $musim }}
                        </div>

                    </div>

                @endforeach

            </div>

            {{-- LEGENDA --}}

            <div class="prediksi-chart-legend">

                <div class="prediksi-legend-item">
                    <span
                        class="prediksi-legend-dot"
                        style="background:#176F89;"
                    ></span>

                    Aktual {{ $tahunAktual }}
                </div>

                <div class="prediksi-legend-item">
                    <span
                        class="prediksi-legend-dot"
                        style="background:#72A04F;"
                    ></span>

                    Prediksi Gemini AI {{ $tahun }}
                </div>

            </div>

            {{-- RINGKASAN ANALISIS --}}

            <div class="prediksi-analysis">

                <div class="prediksi-analysis-title">
                    ✦ Ringkasan Analisis AI
                </div>

                <div class="prediksi-analysis-text">
                    Prediksi pendapatan tahun {{ $tahun }} belum tersedia.
                    Klik Generate Prediksi AI untuk memulai.
                </div>

            </div>

            <div class="prediksi-source" style="text-align:left;">
                * Prediksi merupakan estimasi berdasarkan data historis
                pendapatan terverifikasi maksimal tiga tahun sebelumnya.
            </div>

        @else

            {{-- RINGKASAN --}}

            <div class="prediksi-pendapatan-summary">

                <div class="prediksi-summary-item">
                    <div class="prediksi-summary-label">
                        Aktual {{ $tahunAktual }}
                    </div>

                    <div class="prediksi-summary-value">
                        Rp {{ number_format($totalAktual, 0, ',', '.') }}
                    </div>
                </div>

                <div class="prediksi-summary-item">
                    <div class="prediksi-summary-label">
                        Prediksi {{ $tahun }}
                    </div>

                    <div class="prediksi-summary-value">
                        Rp {{ number_format($totalPrediksi, 0, ',', '.') }}
                    </div>
                </div>

            </div>

            {{-- GRAFIK MUSIMAN --}}

            <div class="prediksi-chart">

                @foreach ($namaMusim as $index => $musim)

                    @php
                        $aktual = (float) ($nilaiAktual[$index] ?? 0);
                        $prediksi = (float) ($nilaiPrediksi[$index] ?? 0);

                        $tinggiAktual = ($aktual / $maksimum) * 100;
                        $tinggiPrediksi = ($prediksi / $maksimum) * 100;

                        $tooltipAktual = 'Aktual: Rp ' . number_format($aktual, 0, ',', '.');
                        $tooltipPrediksi = 'Prediksi: Rp ' . number_format($prediksi, 0, ',', '.');
                    @endphp

                    <div class="prediksi-chart-column">

                        <div class="prediksi-chart-bars">

                            <div
                                class="prediksi-chart-bar prediksi-chart-actual"
                                style="height: {{ $tinggiAktual }}%;"
                                data-tooltip="{{ $tooltipAktual }}"
                                title="{{ $tooltipAktual }}"
                            ></div>

                            <div
                                class="prediksi-chart-bar prediksi-chart-forecast"
                                style="height: {{ $tinggiPrediksi }}%;"
                                data-tooltip="{{ $tooltipPrediksi }}"
                                title="{{ $tooltipPrediksi }}"
                            ></div>

                        </div>

                        <div class="prediksi-chart-label">
                            {{ $musim }}
                        </div>

                    </div>

                @endforeach

            </div>

            {{-- LEGENDA --}}

            <div class="prediksi-chart-legend">

                <div class="prediksi-legend-item">
                    <span
                        class="prediksi-legend-dot"
                        style="background:#176F89;"
                    ></span>

                    Aktual {{ $tahunAktual }}
                </div>

                <div class="prediksi-legend-item">
                    <span
                        class="prediksi-legend-dot"
                        style="background:#72A04F;"
                    ></span>

                    Prediksi Gemini AI {{ $tahun }}
                </div>

            </div>

            {{-- ANALISIS --}}

            @if ($analisisTampil)

                <div class="prediksi-analysis">

                    <div class="prediksi-analysis-title">
                        ✦ Ringkasan Analisis AI
                    </div>

                    <div class="prediksi-analysis-text">
                        {{ $analisisTampil }}
                    </div>

                </div>

            @endif

            {{-- SUMBER --}}

            @if ($sumber)

                <div class="prediksi-source" style="text-align:left;">
                    Sumber: {{ $sumber }}
                </div>

            @endif

        @endif

    </div>

</div>
