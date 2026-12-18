
<x-filament-widgets::widget>
    <style>
        /* =========================================
           LUXURY EMERALD DASHBOARD - HASIL PREDIKSI
        ========================================= */

        .prediksi-dashboard {
            width: 100%;
            padding: 3px 0 22px;
            color: #24352d;
            font-family: inherit;
        }

        .prediksi-dashboard *,
        .prediksi-dashboard *::before,
        .prediksi-dashboard *::after {
            box-sizing: border-box;
        }

        /* FILTER TAHUN */

        .prediksi-filter {
            position: relative;
            padding: 17px 21px;
            margin-bottom: 17px;
            overflow: hidden;
            background: linear-gradient(120deg, #ffffff 70%, #f4f8f4);
            border: 1px solid #e5ebe5;
            border-radius: 14px;
            box-shadow: 0 5px 18px rgba(25, 64, 43, .055);
        }

        .prediksi-filter::before {
            content: "";
            position: absolute;
            inset: 0 auto 0 0;
            width: 4px;
            background: linear-gradient(180deg, #176b50, #c9a45c);
        }

        .prediksi-filter label {
            display: block;
            margin-bottom: 8px;
            color: #234333;
            font-size: 13px;
            font-weight: 750;
            letter-spacing: .15px;
        }

        .prediksi-filter input {
            width: 100%;
            max-width: 245px;
            padding: 10px 13px;
            color: #34483b;
            background: #ffffff;
            border: 1px solid #dce6dd;
            border-radius: 9px;
            outline: none;
            font-size: 13px;
            transition: .2s ease;
        }

        .prediksi-filter input:focus {
            border-color: #176b50;
            box-shadow: 0 0 0 3px rgba(23, 107, 80, .10);
        }

        .prediksi-filter p {
            margin: 7px 0 0;
            color: #929e96;
            font-size: 11px;
        }

        /* GRID DAN KARTU */

        .prediksi-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr);
            gap: 15px;
        }

        .prediksi-card {
            position: relative;
            min-width: 0;
            padding: 17px 18px;
            overflow: hidden;
            background: #ffffff;
            border: 1px solid #e5ebe6;
            border-radius: 15px;
            box-shadow:
                0 3px 10px rgba(25, 64, 43, .035),
                0 10px 25px rgba(25, 64, 43, .035);
            transition: transform .22s ease, box-shadow .22s ease;
        }

        .prediksi-card:hover {
            /* Jangan gunakan transform pada parent tooltip position: fixed. */
            transform: none;
            box-shadow:
                0 5px 13px rgba(25, 64, 43, .045),
                0 13px 28px rgba(25, 64, 43, .07);
        }

        .prediksi-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 3px;
            background: linear-gradient(
                90deg,
                #176b50 0%,
                #3a9270 65%,
                #d4b16e 100%
            );
            opacity: .85;
        }

        /* HEADER INDIKATOR */

        .prediksi-card-header {
            display: flex;
            align-items: center;
            gap: 11px;
            margin-bottom: 11px;
        }

        .prediksi-card-icon {
            display: flex;
            flex: 0 0 39px;
            width: 39px;
            height: 39px;
            align-items: center;
            justify-content: center;
            border-radius: 11px;
            background: linear-gradient(145deg, #176b50, #104a37);
            color: #ffffff;
            font-size: 13px;
            font-weight: 800;
            box-shadow: 0 4px 9px rgba(23, 107, 80, .18);
        }

        .prediksi-card-title {
            min-width: 0;
        }

        .prediksi-card-title h3 {
            margin: 0 0 3px;
            color: #253b30;
            font-size: 15px;
            line-height: 1.4;
            font-weight: 750;
        }

        .prediksi-card-title p {
            margin: 0;
            color: #929e96;
            font-size: 11px;
        }

        /* LEGENDA */

        .prediksi-legend {
            display: flex;
            flex-wrap: wrap;
            gap: 16px;
            margin: 10px 0 0;
            color: #718078;
            font-size: 11px;
        }

        .prediksi-legend-item {
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .prediksi-legend-line {
            width: 18px;
            height: 3px;
            border-radius: 5px;
        }

        .prediksi-legend-line.ai {
            background: repeating-linear-gradient(
                to right,
                #d5a34c 0,
                #d5a34c 6px,
                transparent 6px,
                transparent 10px
            );
        }

        /* TOMBOL GRAFIK */

        .prediksi-controls {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin: 13px 0 11px;
        }

        .prediksi-btn {
            padding: 8px 13px;
            border: 1px solid #e0e8e2;
            border-radius: 8px;
            background: #ffffff;
            color: #63736a;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
            transition: all .2s ease;
        }

        .prediksi-btn:hover {
            border-color: #176b50;
            background: #f2f7f3;
            color: #176b50;
            transform: translateY(-1px);
        }

        .prediksi-btn.aktif-aktual {
            border-color: #176b50;
            background: linear-gradient(135deg, #176b50, #218365);
            color: #ffffff;
            box-shadow: 0 3px 8px rgba(23, 107, 80, .15);
        }

        .prediksi-btn.aktif-ai {
            border-color: #c99a45;
            background: linear-gradient(135deg, #c99a45, #e1b86f);
            color: #ffffff;
            box-shadow: 0 3px 8px rgba(201, 154, 69, .16);
        }

        .prediksi-btn.aktif-semua {
            border-color: #30483b;
            background: linear-gradient(135deg, #30483b, #435d4e);
            color: #ffffff;
            box-shadow: 0 3px 8px rgba(48, 72, 59, .14);
        }

        /* AREA GRAFIK */

        .prediksi-chart-wrapper {
            width: 100%;
            margin-top: 8px;
            padding: 11px 10px 6px;
            overflow-x: auto;
            overflow-y: hidden;
            border: 1px solid #e6eee8;
            border-radius: 12px;
            background: linear-gradient(
                145deg,
                #f8fbf8 0%,
                #ffffff 75%
            );
            scrollbar-width: thin;
            scrollbar-color: #c7d8cb transparent;
        }

        .prediksi-chart {
            display: block;
            width: 100%;
            min-width: 700px;
            height: 220px;
            overflow: visible;
        }

        .prediksi-chart circle {
            cursor: pointer;
            transition: stroke-width .2s ease;
        }

        .prediksi-chart circle:hover {
            stroke-width: 4;
        }

        /* TOOLTIP */

        [x-cloak] {
            display: none !important;
        }

        .prediksi-tooltip {
            position: fixed;
            z-index: 99999;
            pointer-events: none;
            padding: 9px 12px;
            border: 1px solid rgba(255,255,255,.12);
            border-radius: 9px;
            background: linear-gradient(135deg, #104a37, #176b50);
            color: #ffffff;
            font-size: 11px;
            font-weight: 650;
            line-height: 1.5;
            white-space: nowrap;
            box-shadow: 0 6px 18px rgba(16, 74, 55, .22);
        }

        /* JUMLAH DATA */

        .prediksi-count {
            display: flex;
            flex-wrap: wrap;
            gap: 14px;
            margin-top: 10px;
            color: #87968c;
            font-size: 11px;
        }

        /* DATA KOSONG */

        .prediksi-empty {
            display: flex;
            min-height: 125px;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 15px;
            border: 1px dashed #dce7df;
            border-radius: 11px;
            background: #f8fbf8;
            text-align: center;
        }

        .prediksi-empty-icon {
            display: flex;
            width: 36px;
            height: 36px;
            align-items: center;
            justify-content: center;
            border-radius: 11px;
            background: #eaf4ee;
            color: #176b50;
            font-size: 20px;
        }

        .prediksi-empty strong {
            color: #40564a;
            font-size: 13px;
        }

        .prediksi-empty span {
            color: #929e96;
            font-size: 11px;
        }

        .prediksi-no-data {
            padding: 28px 18px;
            border: 1px dashed #dce7df;
            border-radius: 12px;
            background: #ffffff;
            color: #89968e;
            text-align: center;
            font-size: 13px;
        }

        /* DARK MODE */

        .dark .prediksi-filter,
        .dark .prediksi-card {
            background: #19231d;
            border-color: #35483b;
        }

        .dark .prediksi-filter {
            background: linear-gradient(120deg, #19231d, #202e25);
        }

        .dark .prediksi-filter label,
        .dark .prediksi-card-title h3 {
            color: #edf4ef;
        }

        .dark .prediksi-filter input {
            color: #edf4ef;
            background: #202e25;
            border-color: #455b4b;
        }

        .dark .prediksi-filter p,
        .dark .prediksi-card-title p,
        .dark .prediksi-legend,
        .dark .prediksi-count {
            color: #aab9ae;
        }

        .dark .prediksi-chart-wrapper {
            background: linear-gradient(145deg, #202e25, #19231d);
            border-color: #35483b;
        }

        .dark .prediksi-btn {
            background: #202e25;
            border-color: #455b4b;
            color: #d2ded5;
        }

        .dark .prediksi-btn.aktif-aktual {
            background: #176b50;
            color: #ffffff;
        }

        .dark .prediksi-btn.aktif-ai {
            background: #b98b3e;
            color: #ffffff;
        }

        .dark .prediksi-btn.aktif-semua {
            background: #435d4e;
            color: #ffffff;
        }

        .dark .prediksi-empty,
        .dark .prediksi-no-data {
            background: #202e25;
            border-color: #455b4b;
        }

        .dark .prediksi-empty strong {
            color: #edf4ef;
        }

        .dark .prediksi-empty span,
        .dark .prediksi-no-data {
            color: #aab9ae;
        }

        /* RESPONSIVE */

        @media (max-width: 767px) {
            .prediksi-card {
                padding: 15px;
            }

            .prediksi-filter {
                padding: 15px 16px 15px 19px;
            }

            .prediksi-chart {
                min-width: 700px;
                height: 210px;
            }

            .prediksi-card-title h3 {
                font-size: 14px;
            }
        }

        @media (max-width: 420px) {
            .prediksi-controls {
                display: grid;
                grid-template-columns: 1fr;
            }

            .prediksi-btn {
                width: 100%;
            }

            .prediksi-legend {
                gap: 10px;
            }
        }
    </style>

    <div class="prediksi-dashboard">

        {{-- FILTER TAHUN --}}
        <div class="prediksi-filter">

            <label for="filter-tahun">
                Filter Tahun
            </label>

            <input
                id="filter-tahun"
                type="text"
                inputmode="numeric"
                maxlength="4"
                wire:model.live.debounce.500ms="tahun"
                placeholder="Ketik tahun, contoh: 2027"
            >

            <p>
                Ketik tahun yang ingin ditampilkan, atau kosongkan untuk menampilkan semua tahun.
            </p>

        </div>

        {{-- GRID GRAFIK --}}
        <div class="prediksi-grid">

            @forelse ($grafik as $index => $item)

                @php
                    $points = $item['points'];

                    $semuaNilai = collect($points)
                        ->flatMap(fn ($point) => [
                            $point['aktual'],
                            $point['prediksi'],
                        ])
                        ->filter(fn ($nilai) => $nilai !== null)
                        ->values();

                    $nilaiMaksimum = max(
                        $semuaNilai->max() ?? 0,
                        1
                    );

                    $jumlahPoints = count($points);

                    $lebarGrafik = 930;
                    $awalX = 35;
                    $tinggiGrafik = 115;
                    $bawahGrafik = 150;

                    $koordinat = [];

                    foreach ($points as $nomor => $point) {

                        $x = $jumlahPoints > 1
                            ? $awalX + (
                                $nomor * (
                                    $lebarGrafik / ($jumlahPoints - 1)
                                )
                            )
                            : 500;

                        $yAktual = $point['aktual'] !== null
                            ? $bawahGrafik - (
                                ($point['aktual'] / $nilaiMaksimum)
                                * $tinggiGrafik
                            )
                            : null;

                        $yPrediksi = $point['prediksi'] !== null
                            ? $bawahGrafik - (
                                ($point['prediksi'] / $nilaiMaksimum)
                                * $tinggiGrafik
                            )
                            : null;

                        $koordinat[] = [
                            'x' => $x,
                            'periode' => $point['periode'],
                            'aktual' => $point['aktual'],
                            'prediksi' => $point['prediksi'],
                            'y_aktual' => $yAktual,
                            'y_prediksi' => $yPrediksi,
                        ];
                    }

                    // Membentuk garis aktual
                    $garisAktual = [];
                    $segmenAktual = [];

                    foreach ($koordinat as $point) {

                        if ($point['y_aktual'] === null) {

                            if (count($segmenAktual) > 1) {
                                $garisAktual[] = implode(
                                    ' ',
                                    $segmenAktual
                                );
                            }

                            $segmenAktual = [];

                            continue;
                        }

                        $segmenAktual[] =
                            $point['x'] . ',' . $point['y_aktual'];
                    }

                    if (count($segmenAktual) > 1) {
                        $garisAktual[] = implode(
                            ' ',
                            $segmenAktual
                        );
                    }

                    // Membentuk garis prediksi
                    $garisPrediksi = [];
                    $segmenPrediksi = [];

                    foreach ($koordinat as $point) {

                        if ($point['y_prediksi'] === null) {

                            if (count($segmenPrediksi) > 1) {
                                $garisPrediksi[] = implode(
                                    ' ',
                                    $segmenPrediksi
                                );
                            }

                            $segmenPrediksi = [];

                            continue;
                        }

                        $segmenPrediksi[] =
                            $point['x'] . ',' . $point['y_prediksi'];
                    }

                    if (count($segmenPrediksi) > 1) {
                        $garisPrediksi[] = implode(
                            ' ',
                            $segmenPrediksi
                        );
                    }
                @endphp

                <div
                    class="prediksi-card"
                    x-data="{
                        mode: 'semua',
                        tooltip: {
                            show: false,
                            pinned: false,
                            text: '',
                            x: 0,
                            y: 0
                        }
                    }"
                >

                    {{-- HEADER INDIKATOR --}}
                    <div class="prediksi-card-header">

                        <div class="prediksi-card-icon">
                            {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                        </div>

                        <div class="prediksi-card-title">

                            <h3>
                                {{ $item['nama'] }}
                            </h3>

                            <p>
                                Pengukuran SDGs dan Prediksi Gemini AI
                            </p>

                        </div>

                    </div>

                    {{-- LEGENDA --}}
                    <div class="prediksi-legend">

                        <div class="prediksi-legend-item">
                            <span
                                class="prediksi-legend-line"
                                style="background: #159477;"
                            ></span>

                            Pengukuran SDGs
                        </div>

                        <div class="prediksi-legend-item">
                            <span class="prediksi-legend-line ai"></span>

                            Prediksi Gemini AI
                        </div>

                    </div>

                    {{-- TOMBOL GRAFIK --}}
                    <div class="prediksi-controls">

                        <button
                            type="button"
                            @click="mode = 'aktual'; tooltip.show = false; tooltip.pinned = false"
                            :class="mode === 'aktual' ? 'aktif-aktual' : ''"
                            class="prediksi-btn"
                        >
                            Pengukuran SDGs
                        </button>

                        <button
                            type="button"
                            @click="mode = 'ai'; tooltip.show = false; tooltip.pinned = false"
                            :class="mode === 'ai' ? 'aktif-ai' : ''"
                            class="prediksi-btn"
                        >
                            Prediksi Gemini AI
                        </button>

                        <button
                            type="button"
                            @click="mode = 'semua'; tooltip.show = false; tooltip.pinned = false"
                            :class="mode === 'semua' ? 'aktif-semua' : ''"
                            class="prediksi-btn"
                        >
                            Tampilkan Semua
                        </button>

                    </div>

                    @if (count($koordinat) > 0)

                        {{-- AREA GRAFIK --}}
                        <div class="prediksi-chart-wrapper">

                            <svg
                                class="prediksi-chart"
                                viewBox="0 0 1000 225"
                                preserveAspectRatio="xMidYMid meet"
                                role="img"
                                aria-label="Grafik pengukuran dan prediksi {{ $item['nama'] }}"
                                x-on:click="tooltip.pinned = false; tooltip.show = false"
                            >

                                {{-- GARIS BANTU --}}
                                @foreach ([35, 73, 111, 150] as $posisiY)

                                    <line
                                        x1="25"
                                        y1="{{ $posisiY }}"
                                        x2="975"
                                        y2="{{ $posisiY }}"
                                        stroke="#e5eee7"
                                        stroke-width="1"
                                        stroke-dasharray="4 5"
                                    />

                                @endforeach

                                {{-- GARIS AKTUAL --}}
                                @foreach ($garisAktual as $garis)

                                    <polyline
                                        points="{{ $garis }}"
                                        fill="none"
                                        stroke="#159477"
                                        stroke-width="3.5"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        :opacity="mode === 'ai' ? 0 : 1"
                                    />

                                @endforeach

                                {{-- GARIS PREDIKSI AI --}}
                                @foreach ($garisPrediksi as $garis)

                                    <polyline
                                        points="{{ $garis }}"
                                        fill="none"
                                        stroke="#d5a34c"
                                        stroke-width="3.5"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-dasharray="9 6"
                                        :opacity="mode === 'aktual' ? 0 : 1"
                                    />

                                @endforeach

                                {{-- TITIK GRAFIK --}}
                                @foreach ($koordinat as $point)

                                    {{-- TITIK AKTUAL --}}
                                    @if ($point['y_aktual'] !== null)

                                        <circle
                                            cx="{{ $point['x'] }}"
                                            cy="{{ $point['y_aktual'] }}"
                                            r="6"
                                            fill="#ffffff"
                                            stroke="#159477"
                                            stroke-width="3"
                                            style="cursor: pointer;"
                                            :opacity="mode === 'ai' ? 0 : 1"
                                            data-tooltip="{{ 'Pengukuran SDGs - ' . $point['periode'] . ': ' . number_format($point['aktual'], 0, ',', '.') }}"
                                            x-on:mouseenter="
                                                if (!tooltip.pinned) {
                                                    tooltip.show = true;
                                                    tooltip.text = $el.dataset.tooltip;
                                                    tooltip.x = $event.clientX + 12;
                                                    tooltip.y = $event.clientY + 12;
                                                }
                                            "
                                            x-on:mousemove="
                                                if (!tooltip.pinned) {
                                                    tooltip.x = $event.clientX + 12;
                                                    tooltip.y = $event.clientY + 12;
                                                }
                                            "
                                            x-on:mouseleave="if (!tooltip.pinned) tooltip.show = false"
                                            x-on:click.stop="
                                                tooltip.text = $el.dataset.tooltip;
                                                tooltip.x = $event.clientX + 12;
                                                tooltip.y = $event.clientY + 12;
                                                tooltip.pinned = true;
                                                tooltip.show = true;
                                            "
                                        />

                                    @endif

                                    {{-- TITIK PREDIKSI --}}
                                    @if ($point['y_prediksi'] !== null)

                                        <circle
                                            cx="{{ $point['x'] }}"
                                            cy="{{ $point['y_prediksi'] }}"
                                            r="6"
                                            fill="#ffffff"
                                            stroke="#d5a34c"
                                            stroke-width="3"
                                            style="cursor: pointer;"
                                            :opacity="mode === 'aktual' ? 0 : 1"
                                            data-tooltip="{{ 'Prediksi Gemini AI - ' . $point['periode'] . ': ' . number_format($point['prediksi'], 0, ',', '.') }}"
                                            x-on:mouseenter="
                                                if (!tooltip.pinned) {
                                                    tooltip.show = true;
                                                    tooltip.text = $el.dataset.tooltip;
                                                    tooltip.x = $event.clientX + 12;
                                                    tooltip.y = $event.clientY + 12;
                                                }
                                            "
                                            x-on:mousemove="
                                                if (!tooltip.pinned) {
                                                    tooltip.x = $event.clientX + 12;
                                                    tooltip.y = $event.clientY + 12;
                                                }
                                            "
                                            x-on:mouseleave="if (!tooltip.pinned) tooltip.show = false"
                                            x-on:click.stop="
                                                tooltip.text = $el.dataset.tooltip;
                                                tooltip.x = $event.clientX + 12;
                                                tooltip.y = $event.clientY + 12;
                                                tooltip.pinned = true;
                                                tooltip.show = true;
                                            "
                                        />

                                    @endif

                                @endforeach

                                {{-- LABEL PERIODE --}}
                                @foreach ($koordinat as $point)

                                    <text
                                        x="{{ $point['x'] }}"
                                        y="190"
                                        text-anchor="end"
                                        font-size="11"
                                        font-weight="600"
                                        fill="#748b7c"
                                        transform="rotate(-35 {{ $point['x'] }} 190)"
                                    >
                                        {{ $point['periode'] }}
                                    </text>

                                @endforeach

                            </svg>

                        </div>

                        {{-- TOOLTIP --}}
                        <div
                            x-cloak
                            x-show="tooltip.show"
                            x-transition.opacity.duration.75ms
                            x-text="tooltip.text"
                            class="prediksi-tooltip"
                            :style="`left: ${tooltip.x}px; top: ${tooltip.y}px;`"
                        ></div>

                        <p style="
                            margin: 9px 2px 0;
                            color: #929e96;
                            font-size: 11px;
                        ">
                            Arahkan kursor ke titik pada grafik untuk melihat nilai dan periodenya.
                        </p>

                        {{-- JUMLAH DATA --}}
                        <div class="prediksi-count">

                            <span>
                                {{ $item['jumlah_aktual'] }}
                                data pengukuran
                            </span>

                            <span>
                                {{ $item['jumlah_prediksi'] }}
                                data prediksi AI
                            </span>

                        </div>

                    @else

                        {{-- DATA KOSONG --}}
                        <div class="prediksi-empty">

                            <div class="prediksi-empty-icon">
                                ⌁
                            </div>

                            <strong>
                                Belum ada data grafik
                            </strong>

                            <span>
                                Data pengukuran dan prediksi untuk indikator ini belum tersedia.
                            </span>

                        </div>

                    @endif

                </div>

            @empty

                <div class="prediksi-no-data">
                    Belum ada data pengukuran maupun hasil prediksi SDGs.
                </div>

            @endforelse

        </div>

    </div>
</x-filament-widgets::widget>
