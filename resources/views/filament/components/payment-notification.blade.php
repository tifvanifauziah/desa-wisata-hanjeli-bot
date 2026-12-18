@php
    $admin = auth()->user()?->isAdmin() ?? false;

    // Susun nomor urut dari dataset yang sama dengan tabel Pembayaran:
    // satu pembayaran per pemesanan, prioritaskan Menunggu Verifikasi.
    $nomorUrutPembayaran = $admin
        ? \App\Models\Pembayaran::query()
            ->whereIn(
                'id_pembayaran',
                \App\Models\Pembayaran::query()
                    ->selectRaw("
                        COALESCE(
                            MAX(
                                CASE
                                    WHEN status_pembayaran = 'Menunggu Verifikasi'
                                    THEN id_pembayaran
                                END
                            ),
                            MAX(id_pembayaran)
                        )
                    ")
                    ->groupBy('id_pemesanan')
            )
            ->orderBy('id_pemesanan')
            ->pluck('id_pembayaran')
            ->values()
            ->mapWithKeys(fn ($id, $index) => [$id => $index + 1])
            ->all()
        : [];

    $pembayaranMenunggu = $admin
        ? \App\Models\Pembayaran::query()
            ->with('pemesanan')
            ->where('status_pembayaran', 'Menunggu Verifikasi')
            ->latest('id_pembayaran')
            ->take(5)
            ->get()
        : collect();

    $jumlahMenunggu = $admin
        ? \App\Models\Pembayaran::query()
            ->where('status_pembayaran', 'Menunggu Verifikasi')
            ->count()
        : 0;
@endphp

@if ($admin)

    <div class="relative flex items-center mr-3">

        <x-filament::dropdown placement="bottom-end">

            {{-- TOMBOL LONCENG --}}
            <x-slot name="trigger">

                <button
                    type="button"
                    class="hanjeli-notification-trigger"
                    aria-label="Notifikasi pembayaran"
                    title="Notifikasi Pembayaran"
                >

                    <x-heroicon-o-bell class="h-5 w-5" />

                    @if ($jumlahMenunggu > 0)
                        <span class="hanjeli-notification-badge">
                            {{ $jumlahMenunggu > 99 ? '99+' : $jumlahMenunggu }}
                        </span>
                    @endif

                </button>

            </x-slot>

            {{-- ISI DROPDOWN --}}
            <div class="hanjeli-notification-dropdown">

                {{-- HEADER --}}
                <div class="hanjeli-notification-header">

                    <div class="flex items-center gap-2">

                        <div class="hanjeli-notification-header-icon">
                            <x-heroicon-o-bell class="h-5 w-5" />
                        </div>

                        <div>
                            <div class="hanjeli-notification-heading">
                                Notifikasi Pembayaran
                            </div>

                            <div class="hanjeli-notification-subheading">
                                Informasi pembayaran wisata
                            </div>
                        </div>

                    </div>

                    <div class="hanjeli-notification-count">
                        {{ $jumlahMenunggu }}
                    </div>

                </div>

                {{-- JUMLAH PEMBAYARAN --}}
                <div class="hanjeli-notification-summary">

                    @if ($jumlahMenunggu > 0)

                        Terdapat
                        <strong>{{ $jumlahMenunggu }} pembayaran</strong>
                        yang menunggu verifikasi.

                    @else

                        Semua pembayaran sudah diperiksa.

                    @endif

                </div>

                {{-- DAFTAR PEMBAYARAN --}}
                <div class="hanjeli-notification-list">

                    @forelse ($pembayaranMenunggu as $pembayaran)

                        <a
                            href="{{ \App\Filament\Resources\Pembayarans\PembayaranResource::getUrl('index') }}"
                            class="hanjeli-notification-item"
                        >

                            <div class="hanjeli-notification-item-icon">
                                <x-heroicon-o-credit-card class="h-5 w-5" />
                            </div>

                            <div class="min-w-0 flex-1">

                                <div class="hanjeli-notification-item-title">
                                    Pembayaran #{{ $nomorUrutPembayaran[$pembayaran->id_pembayaran] ?? '-' }}
                                </div>

                                <div class="hanjeli-notification-item-description">
                                    Rp {{ number_format((float) $pembayaran->nominal, 0, ',', '.') }}
                                </div>

                                <div class="hanjeli-notification-status">
                                    <span class="hanjeli-notification-status-dot"></span>
                                    Menunggu Verifikasi
                                </div>

                            </div>

                            <x-heroicon-m-chevron-right
                                class="h-4 w-4 hanjeli-notification-arrow"
                            />

                        </a>

                    @empty

                        <div class="hanjeli-notification-empty">

                            <div class="hanjeli-notification-empty-icon">
                                <x-heroicon-o-check-circle class="h-8 w-8" />
                            </div>

                            <div class="hanjeli-notification-empty-title">
                                Tidak Ada Notifikasi
                            </div>

                            <div class="hanjeli-notification-empty-description">
                                Tidak ada pembayaran yang menunggu verifikasi.
                            </div>

                        </div>

                    @endforelse

                </div>

                {{-- FOOTER --}}
                <div class="hanjeli-notification-footer">

                    <a
                        href="{{ \App\Filament\Resources\Pembayarans\PembayaranResource::getUrl('index') }}"
                        class="hanjeli-notification-footer-link"
                    >
                        Lihat Semua Pembayaran

                        <x-heroicon-m-arrow-right class="h-4 w-4" />

                    </a>

                </div>

            </div>

        </x-filament::dropdown>

    </div>

    <style>

        /* =====================================
           TOMBOL LONCENG
        ===================================== */

        .hanjeli-notification-trigger {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            border-radius: 12px;
            border: 1px solid transparent;
            background: transparent;
            color: #6F9F45;
            cursor: pointer;
            transition: all .2s ease;
        }

        .hanjeli-notification-trigger:hover {
            background: #F3F8EE;
            border-color: #DCE8D2;
            color: #4B6D30;
            transform: translateY(-1px);
        }

        /* =====================================
           BADGE ANGKA NOTIFIKASI
        ===================================== */

        .hanjeli-notification-badge {
            position: absolute;
            top: -3px;
            right: -4px;
            display: flex;
            align-items: center;
            justify-content: center;
            min-width: 19px;
            height: 19px;
            padding: 0 5px;
            border: 2px solid #FFFFFF;
            border-radius: 20px;
            background: #DC4242;
            color: #FFFFFF;
            font-size: 10px;
            font-weight: 800;
        }

        /* =====================================
           DROPDOWN
        ===================================== */

        .hanjeli-notification-dropdown {
            width: 350px;
            max-width: calc(100vw - 30px);
            overflow: hidden;
            border: 1px solid #DCE8D2;
            border-radius: 15px;
            background: #FFFFFF;
            box-shadow: 0 12px 35px rgba(52, 74, 38, .13);
        }

        /* =====================================
           HEADER
        ===================================== */

        .hanjeli-notification-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 17px;
            background: linear-gradient(
                135deg,
                #6F9F45,
                #4B6D30
            );
        }

        .hanjeli-notification-header-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            flex-shrink: 0;
            border-radius: 11px;
            background: rgba(255, 255, 255, .18);
            color: #FFFFFF;
        }

        .hanjeli-notification-heading {
            color: #FFFFFF;
            font-size: 13px;
            font-weight: 800;
        }

        .hanjeli-notification-subheading {
            margin-top: 3px;
            color: #E5EFD9;
            font-size: 10px;
        }

        .hanjeli-notification-count {
            display: flex;
            align-items: center;
            justify-content: center;
            min-width: 30px;
            height: 30px;
            padding: 0 8px;
            border-radius: 20px;
            background: #FFFFFF;
            color: #4B6D30;
            font-size: 12px;
            font-weight: 800;
        }

        /* =====================================
           RINGKASAN
        ===================================== */

        .hanjeli-notification-summary {
            padding: 12px 16px;
            border-bottom: 1px solid #E5EFD9;
            background: #F3F8EE;
            color: #5D7050;
            font-size: 11px;
            line-height: 1.6;
        }

        .hanjeli-notification-summary strong {
            color: #4B6D30;
            font-weight: 800;
        }

        /* =====================================
           DAFTAR PEMBAYARAN
        ===================================== */

        .hanjeli-notification-list {
            max-height: 320px;
            overflow-y: auto;
        }

        .hanjeli-notification-item {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 14px 15px;
            border-bottom: 1px solid #EEF3E9;
            text-decoration: none !important;
            transition: background .2s ease;
        }

        .hanjeli-notification-item:hover {
            background: #F3F8EE;
        }

        .hanjeli-notification-item-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            flex-shrink: 0;
            border-radius: 11px;
            background: #E5EFD9;
            color: #5E893A;
        }

        .hanjeli-notification-item-title {
            overflow: hidden;
            color: #344A26;
            font-size: 12px;
            font-weight: 800;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .hanjeli-notification-item-description {
            margin-top: 4px;
            color: #78866D;
            font-size: 11px;
        }

        .hanjeli-notification-status {
            display: flex;
            align-items: center;
            gap: 6px;
            margin-top: 6px;
            color: #6F9F45;
            font-size: 10px;
            font-weight: 700;
        }

        .hanjeli-notification-status-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #6F9F45;
        }

        .hanjeli-notification-arrow {
            flex-shrink: 0;
            color: #9BAD8D;
        }

        /* =====================================
           KONDISI KOSONG
        ===================================== */

        .hanjeli-notification-empty {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 28px 18px;
            text-align: center;
        }

        .hanjeli-notification-empty-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 55px;
            height: 55px;
            margin-bottom: 12px;
            border-radius: 50%;
            background: #E5EFD9;
            color: #6F9F45;
        }

        .hanjeli-notification-empty-title {
            color: #344A26;
            font-size: 13px;
            font-weight: 800;
        }

        .hanjeli-notification-empty-description {
            margin-top: 5px;
            color: #899581;
            font-size: 11px;
            line-height: 1.6;
        }

        /* =====================================
           FOOTER
        ===================================== */

        .hanjeli-notification-footer {
            padding: 13px 16px;
            border-top: 1px solid #E5EFD9;
            background: #FAFCF8;
        }

        .hanjeli-notification-footer-link {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            color: #5E893A !important;
            font-size: 11px;
            font-weight: 800;
            text-decoration: none !important;
            transition: color .2s ease;
        }

        .hanjeli-notification-footer-link:hover {
            color: #344A26 !important;
        }

        /* =====================================
           RESPONSIVE
        ===================================== */

        @media (max-width: 480px) {
            .hanjeli-notification-dropdown {
                width: 310px;
            }
        }

    </style>

@endif
