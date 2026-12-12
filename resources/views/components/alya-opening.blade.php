@props(['subtitle' => 'RUMAH JAHIT ALYA • PRESISI & ARTISTIK'])

<style>
    @keyframes alyaSilkLine {
        0% { transform: scaleX(0); opacity: 0; }
        100% { transform: scaleX(1); opacity: 1; }
    }
    @keyframes alyaLetterPop {
        0% { opacity: 0; transform: translateY(22px) scale(0.88); }
        100% { opacity: 1; transform: translateY(0) scale(1); }
    }
    @keyframes alyaSubFade {
        0% { opacity: 0; transform: translateY(10px); }
        100% { opacity: 1; transform: translateY(0); }
    }
    @keyframes alyaCurtainUp {
        0% { transform: translateY(0); }
        100% { transform: translateY(-100%); }
    }
    @media (prefers-reduced-motion: reduce) {
        #alya-opening-screen {
            display: none !important;
        }
    }
</style>

<div id="alya-opening-screen"
     style="position: fixed; inset: 0; z-index: 99999; background-color: #FDF8F6; display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 1.5rem; animation: alyaCurtainUp 0.6s cubic-bezier(0.76, 0, 0.24, 1) 1.75s forwards;"
     aria-hidden="true">
    <div style="display: flex; flex-direction: column; align-items: center; text-align: center;">
        <div style="width: 180px; height: 1.5px; background: linear-gradient(90deg, transparent, #C5728B, transparent); margin-bottom: 1.5rem; transform-origin: center; animation: alyaSilkLine 0.55s cubic-bezier(0.22, 1, 0.36, 1) 0s both;"></div>

        <p style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: clamp(3rem, 7vw, 5.5rem); letter-spacing: 0.25em; color: #1F1A1C; font-weight: 600; line-height: 1; margin: 0;" aria-label="ALYA">
            <span style="display: inline-block; animation: alyaLetterPop 0.55s cubic-bezier(0.22, 1, 0.36, 1) 0.20s both;">A</span>
            <span style="display: inline-block; animation: alyaLetterPop 0.55s cubic-bezier(0.22, 1, 0.36, 1) 0.38s both;">L</span>
            <span style="display: inline-block; animation: alyaLetterPop 0.55s cubic-bezier(0.22, 1, 0.36, 1) 0.56s both;">Y</span>
            <span style="display: inline-block; animation: alyaLetterPop 0.55s cubic-bezier(0.22, 1, 0.36, 1) 0.74s both;">A</span>
        </p>

        <p style="margin-top: 1.1rem; font-size: 0.75rem; font-weight: 600; letter-spacing: 0.26em; text-transform: uppercase; color: #C5728B; animation: alyaSubFade 0.45s ease-out 0.95s both;">
            AKURAT &bull; LENGKAP &bull; YAKIN &bull; ARTISTIK
        </p>

        <p style="margin-top: 0.45rem; font-size: 0.65rem; font-weight: 500; letter-spacing: 0.28em; text-transform: uppercase; color: #6E5D63; animation: alyaSubFade 0.45s ease-out 1.05s both;">
            {{ $subtitle }}
        </p>

        <div style="width: 180px; border-top: 1.5px dashed rgba(197, 114, 139, 0.65); margin-top: 1.5rem; transform-origin: center; animation: alyaSilkLine 0.55s cubic-bezier(0.22, 1, 0.36, 1) 0.1s both;"></div>
    </div>

    <button type="button"
            id="alya-opening-skip"
            style="position: fixed; bottom: 1.5rem; right: 1.5rem; border: 1px solid #EEDCE1; background: rgba(255, 255, 255, 0.92); color: #6E5D63; padding: 0.4rem 1rem; border-radius: 9999px; font-size: 0.7rem; font-weight: 600; letter-spacing: 0.14em; text-transform: uppercase; cursor: pointer;">
        LEWATI
    </button>
</div>

<script>
    (function () {
        const screen = document.getElementById('alya-opening-screen');
        const skipBtn = document.getElementById('alya-opening-skip');
        if (!screen) {
            return;
        }

        const hideOpening = () => {
            screen.style.pointerEvents = 'none';
            screen.style.display = 'none';
        };

        skipBtn?.addEventListener('click', hideOpening);
        window.setTimeout(hideOpening, 2400);
    })();
</script>
