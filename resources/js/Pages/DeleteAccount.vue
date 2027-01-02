<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

const form = useForm({
    email: '',
});

const submitted = ref(false);

const submit = () => {
    form.post(route('delete-account.request'), {
        onSuccess: () => {
            submitted.value = true;
            form.reset();
        },
    });
};
</script>

<template>
    <Head title="Eliminar Cuenta - Tehila">
        <link rel="preconnect" href="https://fonts.googleapis.com" />
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin="anonymous" />
        <link
            href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600&family=Manrope:wght@400;500;600;700&display=swap"
            rel="stylesheet"
        />
    </Head>
    <div class="delete-shell min-h-screen relative text-[#5B6478]">
        <div
            class="relative flex min-h-screen flex-col items-center selection:bg-[#E3C68C] selection:text-[#0F1D45]"
        >
            <div class="relative w-full max-w-6xl px-4 py-12 md:px-8 md:py-16">
                <header class="mb-6 flex justify-center">
                    <Link
                        href="/"
                        class="inline-flex items-center gap-3 rounded-full px-4 py-2 transition hover:bg-white/70 focus-visible:outline focus-visible:outline-2 focus-visible:outline-[#1D3F9E]"
                    >
                        <img
                            src="/images/tehila-logo.svg"
                            alt=""
                            class="h-11 w-11 rounded-xl bg-[#0F1D45] p-1"
                        />
                        <span class="legal-brand">Tehila</span>
                    </Link>
                </header>

                <!-- Contenido Principal -->
                <main
                    class="legal-card rounded-3xl border border-[#E4E7EF] bg-white p-6 shadow-[0_24px_80px_rgba(15,29,69,0.08)] sm:p-12 md:p-16"
                >
                    <h1 class="legal-title mb-2">Solicitud de Eliminación de Cuenta</h1>

                    <p class="mb-8 text-sm text-[#5B6478]">
                        Tehila &mdash; Gestión de cuenta y datos personales
                    </p>

                    <div class="legal-prose max-w-none">
                        <!-- Mensaje de éxito -->
                        <div
                            v-if="submitted"
                            class="mb-8 p-6 bg-[#E9F3EC] border border-[#C7DDCC] rounded-2xl"
                        >
                            <div class="flex items-center gap-3 mb-2">
                                <svg
                                    class="w-6 h-6 text-[#36704A] shrink-0"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"
                                    />
                                </svg>
                                <h3 class="text-lg font-semibold text-[#245236] m-0">
                                    Solicitud recibida
                                </h3>
                            </div>
                            <p class="text-[#36704A] m-0">
                                Hemos recibido tu solicitud de eliminación de cuenta. Tu cuenta y
                                datos asociados serán eliminados en un plazo máximo de
                                <strong>30 días hábiles</strong>. Recibirás una confirmación por
                                correo electrónico cuando el proceso haya sido completado.
                            </p>
                        </div>

                        <!-- Sección informativa -->
                        <section class="mb-8">
                            <h2 class="text-xl font-semibold text-[#0F1D45] mb-4">
                                Acerca de la eliminación de cuenta
                            </h2>
                            <p>
                                En <strong class="text-[#1D3F9E]">Tehila</strong>, respetamos tu
                                derecho a controlar tus datos personales. Si deseas eliminar tu
                                cuenta, puedes hacerlo mediante el formulario que se encuentra más
                                abajo. Una vez procesada tu solicitud, la eliminación es permanente
                                e irreversible.
                            </p>
                        </section>

                        <!-- Datos que se eliminan -->
                        <section class="mb-8">
                            <h2 class="text-xl font-semibold text-[#0F1D45] mb-4">
                                Datos que se eliminan
                            </h2>
                            <p class="mb-4">
                                Al procesar tu solicitud, se eliminarán de forma permanente los
                                siguientes datos:
                            </p>
                            <ul class="list-disc pl-6">
                                <li>
                                    <strong>Nombre y correo electrónico</strong> asociados a tu
                                    cuenta.
                                </li>
                                <li>
                                    <strong>Foto de perfil</strong> (si fue proporcionada mediante
                                    Google Sign-In).
                                </li>
                                <li>
                                    <strong>Repertorios</strong> creados por el usuario dentro de la
                                    aplicación.
                                </li>
                                <li>
                                    <strong>Datos de actividad y preferencias</strong> almacenadas
                                    en la aplicación.
                                </li>
                                <li>
                                    <strong>Tokens de autenticación</strong> y datos de sesión de
                                    Firebase.
                                </li>
                            </ul>
                        </section>

                        <!-- Plazo de eliminación -->
                        <section class="mb-8">
                            <h2 class="text-xl font-semibold text-[#0F1D45] mb-4">
                                Plazo de eliminación
                            </h2>
                            <p>
                                Tu cuenta y todos los datos asociados serán eliminados en un plazo
                                máximo de
                                <strong class="text-[#1D3F9E]">30 días hábiles</strong> a partir de
                                la recepción de tu solicitud. Recibirás una confirmación por correo
                                electrónico una vez que el proceso haya sido completado.
                            </p>
                        </section>

                        <!-- Datos que se conservan -->
                        <section class="mb-8">
                            <h2 class="text-xl font-semibold text-[#0F1D45] mb-4">
                                Datos que se conservan
                            </h2>
                            <p>
                                La eliminación de tu cuenta es <strong>completa</strong>. No
                                conservamos ningún dato personal después de procesar tu solicitud,
                                salvo en los siguientes casos excepcionales:
                            </p>
                            <ul class="list-disc pl-6 mt-4">
                                <li>
                                    Información requerida por
                                    <strong>obligaciones legales o fiscales</strong> vigentes.
                                </li>
                                <li>
                                    Registros necesarios para la
                                    <strong>prevención de fraude o seguridad</strong> de la
                                    plataforma (anonimizados).
                                </li>
                            </ul>
                            <p
                                class="mt-4 text-sm text-[#5B6478] p-3 bg-[#F5F6FA] border border-[#E4E7EF] rounded-lg"
                            >
                                <strong>Nota:</strong> Si no aplica ninguna excepción legal, la
                                eliminación de tus datos será total y permanente.
                            </p>
                        </section>

                        <!-- Formulario -->
                        <section
                            v-if="!submitted"
                            class="mb-8 p-6 bg-[#F5F6FA] rounded-2xl border border-[#E4E7EF]"
                        >
                            <h2 class="text-xl font-semibold text-[#0F1D45] mb-4">
                                Solicitar eliminación de cuenta
                            </h2>
                            <p class="mb-6">
                                Ingresa el correo electrónico asociado a tu cuenta de
                                <strong class="text-[#1D3F9E]">Tehila</strong>
                                para enviar tu solicitud de eliminación.
                            </p>

                            <form @submit.prevent="submit">
                                <div class="mb-4">
                                    <label
                                        for="email"
                                        class="block text-sm font-medium text-[#5B6478] mb-2"
                                    >
                                        Correo electrónico de tu cuenta
                                    </label>
                                    <input
                                        id="email"
                                        type="email"
                                        v-model="form.email"
                                        required
                                        placeholder="tu@correo.com"
                                        class="w-full rounded-xl border border-[#D5DAE7] bg-white px-4 py-3 text-[#0E1630] placeholder:text-[#929BAD] outline-none transition focus:border-[#1D3F9E] focus:ring-2 focus:ring-[#1D3F9E]/20"
                                    />
                                    <p v-if="form.errors.email" class="mt-2 text-sm text-[#B42335]">
                                        {{ form.errors.email }}
                                    </p>
                                </div>

                                <button
                                    type="submit"
                                    :disabled="form.processing"
                                    class="flex min-h-12 w-full items-center justify-center gap-2 rounded-xl bg-[#0F1D45] px-7 py-3 font-semibold text-white transition-colors duration-200 hover:bg-[#1D3F9E] disabled:cursor-not-allowed disabled:opacity-50 sm:w-auto"
                                >
                                    <svg
                                        v-if="form.processing"
                                        class="animate-spin h-5 w-5 text-white"
                                        xmlns="http://www.w3.org/2000/svg"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                    >
                                        <circle
                                            class="opacity-25"
                                            cx="12"
                                            cy="12"
                                            r="10"
                                            stroke="currentColor"
                                            stroke-width="4"
                                        ></circle>
                                        <path
                                            class="opacity-75"
                                            fill="currentColor"
                                            d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
                                        ></path>
                                    </svg>
                                    <span>{{
                                        form.processing
                                            ? 'Enviando...'
                                            : 'Solicitar eliminación de cuenta'
                                    }}</span>
                                </button>
                            </form>
                        </section>

                        <!-- Contacto de soporte -->
                        <section class="mb-4">
                            <h2 class="text-xl font-semibold text-[#0F1D45] mb-4">
                                Contacto de soporte
                            </h2>
                            <p class="mb-4">
                                Si tienes preguntas sobre el proceso de eliminación o necesitas dar
                                seguimiento a tu solicitud, puedes contactarnos a través de:
                            </p>
                            <div class="p-4 bg-[#F5F6FA] border border-[#E4E7EF] rounded-lg">
                                <ul class="list-none space-y-2">
                                    <li>
                                        <strong>Correo electrónico:</strong> <a
                                            href="mailto:support@tehila.com.mx"
                                            class="text-[#1D3F9E] hover:underline"
                                            >support@tehila.com.mx</a
                                        >
                                    </li>
                                    <li>
                                        <strong>Sitio web:</strong> <a
                                            href="https://tehila.com.mx"
                                            target="_blank"
                                            class="text-[#1D3F9E] hover:underline"
                                            >tehila.com.mx</a
                                        >
                                    </li>
                                </ul>
                            </div>
                        </section>
                    </div>
                </main>

                <!-- Footer -->
                <footer class="legal-footer mt-8 text-center text-sm text-[#5B6478]">
                    <nav
                        class="mb-2 flex flex-wrap justify-center gap-x-5 gap-y-2"
                        aria-label="Enlaces legales"
                    >
                        <Link
                            :href="route('aviso-de-privacidad')"
                            class="legal-footer-link hover:underline"
                            >Aviso de Privacidad</Link
                        >
                        <Link
                            :href="route('terminos-y-condiciones')"
                            class="legal-footer-link hover:underline"
                            >Términos y Condiciones</Link
                        >
                        <Link
                            :href="route('delete-account')"
                            class="legal-footer-link hover:underline"
                            >Eliminar cuenta</Link
                        >
                    </nav>
                    Copyright &copy; {{ new Date().getFullYear() }} Tehila. Todos los derechos
                    reservados.
                </footer>
            </div>
        </div>
    </div>
</template>

<style scoped>
.delete-shell {
    background:
        radial-gradient(ellipse at 50% 0%, rgba(227, 198, 140, 0.16), transparent 36%), #f5f6fa;
}

.legal-brand {
    color: #0f1d45;
    font-family: 'Fraunces', Georgia, 'Times New Roman', serif;
    font-size: 1.45rem;
    font-weight: 600;
    letter-spacing: -0.04em;
}

.legal-card,
.legal-footer {
    font-family: 'Manrope', Arial, sans-serif;
}

.legal-title {
    color: #0f1d45;
    font-family: 'Fraunces', Georgia, 'Times New Roman', serif;
    font-size: clamp(2rem, 4vw, 2.65rem);
    font-weight: 600;
    line-height: 1.15;
    letter-spacing: -0.035em;
}

.legal-prose {
    color: #5b6478;
    font-family: 'Manrope', Arial, sans-serif;
    font-size: 1rem;
    line-height: 1.75;
}

.legal-prose > section:not(:last-child) {
    border-bottom: 1px solid #e4e7ef;
    padding-bottom: 1.5rem;
}

.legal-prose h2 {
    color: #0f1d45;
    font-family: 'Fraunces', Georgia, 'Times New Roman', serif;
    font-size: 1.35rem;
    font-weight: 600;
    line-height: 1.35;
}

.legal-prose h3 {
    color: #0f1d45;
    font-family: 'Manrope', Arial, sans-serif;
    font-weight: 700;
}

.legal-prose strong {
    color: #0e1630;
    font-weight: 700;
}

.legal-prose a,
.legal-footer-link {
    color: #1d3f9e;
    text-decoration-thickness: 1px;
    text-underline-offset: 3px;
}

.legal-prose a:hover,
.legal-footer-link:hover {
    color: #b8893a;
}

.legal-prose ul {
    margin-top: 0.5rem;
    margin-bottom: 0.5rem;
}

.legal-prose li {
    margin-top: 0.25rem;
    margin-bottom: 0.25rem;
    padding-left: 0.15rem;
}

.legal-prose p {
    margin-bottom: 1rem;
}

@media (max-width: 640px) {
    .legal-prose {
        font-size: 0.94rem;
    }
}
</style>
