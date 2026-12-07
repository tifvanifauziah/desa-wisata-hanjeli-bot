
<div class="siaga-brand">
    <div class="siaga-brand-logo-wrapper">
        <img
            src="{{ asset('images/logoSIAga5.PNG') }}"
            alt="Logo SIAGa5 Hub"
            class="siaga-brand-logo"
        >
    </div>

    <div class="siaga-brand-text">
        <h1 class="siaga-brand-title">
            SIAGa5 Hub
        </h1>

        <p class="siaga-brand-subtitle">
            SISTEM INFORMASI DESA WISATA
        </p>
    </div>
</div>

<style>
    .siaga-brand {
        display: flex;
        align-items: center;
        gap: 12px;
        width: 100%;
        min-width: 0;
        padding: 5px 0;
    }

    .siaga-brand-logo-wrapper {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 48px;
        height: 48px;
        flex-shrink: 0;
    }

    .siaga-brand-logo {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: contain;
    }

    .siaga-brand-text {
        display: flex;
        flex-direction: column;
        justify-content: center;
        min-width: 0;
        gap: 4px;
    }

    .siaga-brand-title {
        margin: 0;
        padding: 0;
        color: #174A2C;
        font-size: 18px;
        font-weight: 800;
        line-height: 1.2;
        letter-spacing: 0.3px;
    }

    .siaga-brand-subtitle {
        margin: 0;
        padding: 0;
        color: #8A967F;
        font-size: 9px;
        font-weight: 700;
        line-height: 1.4;
        letter-spacing: 1px;
    }

    /* Dark Mode */
    .dark .siaga-brand-title {
        color: #FFFFFF;
    }

    .dark .siaga-brand-subtitle {
        color: #C6D5CA;
    }

    /* Responsive */
    @media (max-width: 640px) {
        .siaga-brand-logo-wrapper {
            width: 42px;
            height: 42px;
        }

        .siaga-brand-title {
            font-size: 16px;
        }

        .siaga-brand-subtitle {
            font-size: 8px;
        }
    }
</style>
