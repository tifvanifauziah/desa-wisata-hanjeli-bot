
<div class="prediksi-musiman-card">

    <style>
        .prediksi-musiman-card {
            background: #ffffff;
            border: 1px solid #DCE8DE;
            border-radius: 16px;
            overflow: hidden;
            height: 100%;
            box-shadow: 0 4px 15px rgba(30, 50, 35, .04);
        }

        .prediksi-musiman-header {
            padding: 17px 18px;
            text-align: center;
            background: linear-gradient(120deg, #174A38, #287849, #397F55);
            border-bottom: 1px solid #286343;
        }

        .prediksi-musiman-heading {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 6px;
        }

        .prediksi-musiman-icon {
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 11px;
            background: rgba(255,255,255,.17);
            border: 1px solid rgba(255,255,255,.22);
            color: #FFFFFF;
            font-size: 20px;
        }

        .prediksi-musiman-title {
            color: #FFFFFF;
            font-size: 16px;
            font-weight: 800;
        }

        .prediksi-musiman-subtitle {
            color: #D8EBDD;
            font-size: 10px;
            margin-top: 3px;
        }

        .prediksi-musiman-body {
            padding: 16px;
        }

        .prediksi-musiman-generate {
            display: flex;
            justify-content: center;
            margin-bottom: 17px;
        }

        .prediksi-musiman-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 9px 17px;
            border: none;
            border-radius: 8px;
            background: linear-gradient(110deg, #287849, #4F9560);
            color: white;
            font-size: 10px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s ease;
        }

        .prediksi-musiman-button:hover {
            background: #1F633C;
            transform: translateY(-1px);
        }

        .prediksi-musiman-button:disabled {
            opacity: .6;
            cursor: not-allowed;
            transform: none;
        }

        .prediksi-musiman-chart {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 8px;
            min-height: 190px;
            padding: 12px 5px 0;
            border-bottom: 1px solid #E7EEE8;
            overflow: visible;
        }

        .prediksi-musiman-column {
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            align-items: center;
            min-width: 0;
            overflow: visible;
        }

        .prediksi-musiman-bars {
            display: flex;
            align-items: flex-end;
            justify-content: center;
            gap: 5px;
            width: 100%;
            height: 135px;
            overflow: visible;
        }

        .prediksi-musiman-bar-wrapper {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-end;
            width: 34%;
            max-width: 32px;
            height: 100%;
            overflow: visible;
        }

        .prediksi-musiman-bar-value {
            color: #63746A;
            font-size: 8px;
            font-weight: 700;
            margin-bottom: 4px;
            white-space: nowrap;
        }

        .prediksi-musiman-bar {
            width: 100%;
            min-height: 0;
            border-radius: 5px 5px 0 0;
            transition: height .7s ease, filter .2s ease;
            cursor: pointer;
            position: relative;
        }

        /* TOOLTIP NOMINAL */

        .prediksi-musiman-bar::after {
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

        .prediksi-musiman-bar:hover {
            filter: brightness(.88);
            z-index: 20;
        }

        .prediksi-musiman-bar:hover::after {
            opacity: 1;
            visibility: visible;
        }

        .prediksi-musiman-bar.aktual {
            background: linear-gradient(180deg, #2999A3, #176F89);
        }

        .prediksi-musiman-bar.prediksi {
            background: linear-gradient(180deg, #A1C57C, #72A04F);
        }

        .prediksi-musiman-category {
            min-height: 34px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 7px 2px;
            color: #52685A;
            font-size: 8px;
            font-weight: 700;
            text-align: center;
            line-height: 1.4;
        }

        .prediksi-musiman-legend {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-top: 13px;
        }

        .prediksi-musiman-legend-item {
            display: flex;
            align-items: center;
            gap: 6px;
            color: #78877D;
            font-size: 9px;
        }

        .prediksi-musiman-legend-dot {
            width: 8px;
            height: 8px;
            border-radius: 3px;
        }

        .prediksi-musiman-insight {
            margin-top: 16px;
            padding: 11px 12px;
            border: 1px solid #DCEBDD;
            border-radius: 10px;
            background: #F4F9F2;
        }

        .prediksi-musiman-insight-title {
            color: #39734A;
            font-size: 10px;
            font-weight: 800;
        }

        .prediksi-musiman-insight-text {
            margin-top: 4px;
            color: #718578;
            font-size: 9px;
            line-height: 1.6;
        }

        .prediksi-musiman-error {
            margin-bottom: 12px;
            padding: 9px 11px;
            border: 1px solid #F1CACA;
            border-radius: 8px;
            background: #FFF4F4;
            color: #B54747;
            font-size: 10px;
            line-height: 1.5;
        }

        .prediksi-musiman-footer {
            margin-top: 12px;
            color: #9AA59D;
            font-size: 8px;
            line-height: 1.5;
        }

        /* DARK MODE */

        .dark .prediksi-musiman-card {
            background: #181F1B;
            border-color: #34443A;
        }

        .dark .prediksi-musiman-header {
            background: linear-gradient(120deg, #174A38, #287849, #397F55);
            border-color: #286343;
        }

        .dark .prediksi-musiman-title,
        .dark .prediksi-musiman-subtitle {
            color: #FFFFFF;
        }

        .dark .prediksi-musiman-chart {
            border-color: #34443A;
        }

        .dark .prediksi-musiman-category,
        .dark .prediksi-musiman-bar-value,
        .dark .prediksi-musiman-legend-item {
            color: #C1D0C3;
        }

        .dark .prediksi-musiman-insight {
            background: #263B2E;
            border-color: #3C5741;
        }

        .dark .prediksi-musiman-insight-title {
            color: #A9D6A7;
        }

        .dark .prediksi-musiman-insight-text {
            color: #B4C8B6;
        }

        @media(max-width: 480px) {
            .prediksi-musiman-body {
                padding: 12px;
            }

            .prediksi-musiman-chart {
                gap: 4px;
            }

            .prediksi-musiman-bar-value {
                font-size: 7px;
            }

            .prediksi-musiman-category {
                font-size: 7px;
            }

            .prediksi-musiman-bar::after {
                font-size: 9px;
                padding: 6px 8px;
            }
        }
    </style>

    {{-- HEADER --}}

    <div class="prediksi-musiman-header">
        <div class="prediksi-musiman-heading">

            <div class="prediksi-musiman-icon">
                ✦
            </div>

            <div>
                <div class="prediksi-musiman-title">
                    AI Prediksi Musiman
                </div>

                <div class="prediksi-musiman-subtitle">
                    Analisis dan prediksi jumlah kunjungan wisatawan
                </div>
            </div>

        </div>
    </div>

    <div class="prediksi-musiman-body">

        {{-- GENERATE AI --}}

        <div class="prediksi-musiman-generate">

            <button
                type="button"
                wire:click="generatePrediksi"
                wire:loading.attr="disabled"
                wire:target="generatePrediksi"
                class="prediksi-musiman-button"
            >
                <span wire:loading.remove wire:target="generatePrediksi">
                    ✦ Generate Prediksi AI
                </span>

                <span wire:loading wire:target="generatePrediksi">
                    Sedang menganalisis dengan Gemini...
                </span>
            </button>

        </div>

        {{-- ERROR --}}

        @if (!empty($pesanError))
            <div class="prediksi-musiman-error">
                {{ $pesanError }}
            </div>
        @endif

        {{-- CHART --}}

        <div class="prediksi-musiman-chart">

            @foreach ($dataMusim as $item)

                @php
                    $aktual = (float) $item['aktual'];
                    $prediksi = $item['prediksi'] !== null
                        ? (float) $item['prediksi']
                        : null;

                    $tooltipAktual = 'Aktual ' . $tahunAktual . ': '
                        . number_format($aktual, 0, ',', '.') . ' wisatawan';

                    $tooltipPrediksi = $prediksi !== null
                        ? 'Prediksi ' . $tahunTarget . ': '
                            . number_format($prediksi, 0, ',', '.') . ' wisatawan'
                        : 'Prediksi belum tersedia';
                @endphp

                <div class="prediksi-musiman-column">

                    <div class="prediksi-musiman-bars">

                        {{-- DATA AKTUAL --}}

                        <div class="prediksi-musiman-bar-wrapper">

                            <div class="prediksi-musiman-bar-value">
                                {{ number_format($aktual, 0, ',', '.') }}
                            </div>

                            <div
                                class="prediksi-musiman-bar aktual"
                                data-tooltip="{{ $tooltipAktual }}"
                                title="{{ $tooltipAktual }}"
                                style="height: {{ $maksimum > 0
                                    ? ($aktual / $maksimum) * 100
                                    : 0 }}%;"
                            ></div>

                        </div>

                        {{-- PREDIKSI GEMINI --}}

                        <div class="prediksi-musiman-bar-wrapper">

                            <div class="prediksi-musiman-bar-value">
                                {{ $prediksi !== null
                                    ? number_format($prediksi, 0, ',', '.')
                                    : '—' }}
                            </div>

                            <div
                                class="prediksi-musiman-bar prediksi"
                                data-tooltip="{{ $tooltipPrediksi }}"
                                title="{{ $tooltipPrediksi }}"
                                style="height: {{ $prediksi !== null && $maksimum > 0
                                    ? ($prediksi / $maksimum) * 100
                                    : 0 }}%;"
                            ></div>

                        </div>

                    </div>

                    <div class="prediksi-musiman-category">
                        {{ $item['nama'] }}
                    </div>

                </div>

            @endforeach

        </div>

        {{-- LEGEND --}}

        <div class="prediksi-musiman-legend">

            <div class="prediksi-musiman-legend-item">
                <span
                    class="prediksi-musiman-legend-dot"
                    style="background:#176F89"
                ></span>

                Aktual {{ $tahunAktual }}
            </div>

            <div class="prediksi-musiman-legend-item">
                <span
                    class="prediksi-musiman-legend-dot"
                    style="background:#72A04F"
                ></span>

                Prediksi Gemini AI {{ $tahunTarget }}
            </div>

        </div>

        {{-- ANALISIS AI --}}

        <div class="prediksi-musiman-insight">

            <div class="prediksi-musiman-insight-title">
                ✦ Ringkasan Analisis AI
            </div>

            <div class="prediksi-musiman-insight-text">

                @if ($analisisAI)
                    {{ \Illuminate\Support\Str::limit($analisisAI, 180) }}
                @else
                    Prediksi tahun {{ $tahunTarget }} belum tersedia.
                    Klik Generate Prediksi AI untuk memulai.
                @endif

            </div>

        </div>

        {{-- FOOTER --}}

        <div class="prediksi-musiman-footer">

            * Prediksi merupakan estimasi berdasarkan data historis
            kunjungan maksimal tiga tahun sebelumnya.

            @if ($hasilTersimpan)
                <br>
                Sumber: {{ $hasilTersimpan->sumber }}.
                Jumlah data historis:
                {{ $hasilTersimpan->jumlah_data_historis }}.
            @endif

        </div>

    </div>

</div>
