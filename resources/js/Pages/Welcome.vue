<script setup>
import { Head, Link } from '@inertiajs/vue3';
</script>

<template>
    <Head title="Tehila · Cancionero católico">
        <link rel="preconnect" href="https://fonts.googleapis.com" />
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin="anonymous" />
        <link
            href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600&family=Manrope:wght@400;500;600;700&display=swap"
            rel="stylesheet"
        />
    </Head>

    <main class="landing-shell relative flex min-h-screen flex-col overflow-hidden text-[#0E1630]">
        <div class="landing-orbit landing-orbit-one" aria-hidden="true"></div>
        <div class="landing-orbit landing-orbit-two" aria-hidden="true"></div>

        <section class="relative z-10 flex flex-1 items-center justify-center px-6 py-20 sm:px-10">
            <div class="brand-lockup text-center">
                <div
                    class="brand-emblem mx-auto mb-9 flex items-center justify-center"
                    aria-hidden="true"
                >
                    <img
                        src="/images/tehila-logo.svg"
                        alt=""
                        class="h-full w-full object-contain"
                    />
                </div>

                <h1
                    class="brand-title text-6xl font-semibold leading-none tracking-[-0.055em] sm:text-8xl md:text-9xl"
                >
                    Tehila
                </h1>
                <div
                    class="brand-divider mx-auto my-7 flex items-center justify-center gap-3"
                    aria-hidden="true"
                >
                    <span></span><i></i><span></span>
                </div>
                <p
                    class="brand-subtitle text-[11px] font-medium uppercase text-[#5B6478] sm:text-sm"
                >
                    Cancionero católico
                </p>
            </div>
        </section>

        <footer
            class="relative z-10 flex flex-col items-center justify-center gap-3 px-6 pb-7 text-center text-xs text-[#5B6478] sm:flex-row sm:gap-6"
        >
            <span>© {{ new Date().getFullYear() }} Tehila</span>
            <span class="hidden text-[#B8893A] sm:inline" aria-hidden="true">·</span>
            <nav class="flex items-center gap-5" aria-label="Enlaces legales">
                <Link :href="route('aviso-de-privacidad')" class="legal-link"
                    >Aviso de privacidad</Link
                >
                <Link :href="route('terminos-y-condiciones')" class="legal-link"
                    >Términos y condiciones</Link
                >
            </nav>
        </footer>
    </main>
</template>

<style scoped>
.landing-shell {
    isolation: isolate;
    background:
        radial-gradient(ellipse at 50% 44%, rgba(227, 198, 140, 0.07), transparent 42%), #f5f6fa;
}

.landing-orbit {
    position: absolute;
    width: min(76vw, 58rem);
    aspect-ratio: 1;
    border: 1px solid rgba(29, 63, 158, 0.2);
    border-radius: 50%;
    pointer-events: none;
    opacity: 0;
    animation: sound-wave 12s ease-out infinite;
}

.landing-orbit-one {
    top: 50%;
    left: 50%;
    animation-delay: 0s;
}

.landing-orbit-two {
    width: min(62vw, 47rem);
    top: 50%;
    left: 50%;
    border-color: rgba(184, 137, 58, 0.3);
    animation-delay: -6s;
}

.brand-lockup {
    animation: arrive 1.2s ease-out both;
}

.brand-emblem {
    width: clamp(6.5rem, 11vw, 8.5rem);
    aspect-ratio: 1;
    padding: 0.45rem;
    border: 1px solid rgba(184, 137, 58, 0.45);
    border-radius: 1.75rem;
    background: #0f1d45;
    box-shadow: 0 12px 32px rgba(15, 29, 69, 0.14);
}

.brand-overline,
.brand-subtitle {
    letter-spacing: 0.34em;
}

.brand-title {
    color: #0f1d45;
    font-family: 'Fraunces', Georgia, 'Times New Roman', serif;
}

.brand-divider span {
    width: 2.5rem;
    height: 1px;
    background: linear-gradient(90deg, transparent, rgba(184, 137, 58, 0.65));
}

.brand-divider span:last-child {
    transform: rotate(180deg);
}

.brand-divider i {
    width: 5px;
    height: 5px;
    border: 1px solid #b8893a;
    transform: rotate(45deg);
}

.legal-link {
    transition: color 0.2s ease;
}

.legal-link:hover,
.legal-link:focus-visible {
    color: #1d3f9e;
}

footer,
.brand-overline,
.brand-subtitle {
    font-family: 'Manrope', Arial, sans-serif;
}

@keyframes arrive {
    from {
        opacity: 0;
        transform: translateY(10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes sound-wave {
    0% {
        opacity: 0;
        transform: translate(-50%, -54%) scale(0.82);
    }
    18% {
        opacity: 0.82;
    }
    72% {
        opacity: 0.38;
    }
    100% {
        opacity: 0;
        transform: translate(-50%, -54%) scale(1.12);
    }
}

@media (prefers-reduced-motion: reduce) {
    .brand-lockup {
        animation: none;
    }
    .landing-orbit {
        animation: none;
        opacity: 0.25;
        transform: translate(-50%, -54%);
    }
}
</style>
