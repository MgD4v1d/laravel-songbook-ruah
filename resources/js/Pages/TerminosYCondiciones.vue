<script setup>
import { Head, Link } from '@inertiajs/vue3';

// Fecha fija: en un documento legal la "última actualización" debe cambiar
// solo cuando cambia el texto. Actualízala a mano al editar estos términos.

const year = new Date().getFullYear();
const inicioAno = new Date(new Date().getFullYear(), 0, 1).toLocaleDateString('es-MX', {
    month: 'long',
});

const lastUpdated = inicioAno.charAt(0).toUpperCase() + inicioAno.slice(1) + ' ' + year;
</script>

<template>
    <Head title="Términos y Condiciones">
        <link rel="preconnect" href="https://fonts.googleapis.com" />
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin="anonymous" />
        <link
            href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600&family=Manrope:wght@400;500;600;700&display=swap"
            rel="stylesheet"
        />
    </Head>
    <div class="legal-shell min-h-screen relative text-[#5B6478]">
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
                    <h1 class="legal-title mb-2">Términos y Condiciones</h1>

                    <p class="mb-8 text-sm text-[#5B6478]">
                        Última actualización: {{ lastUpdated }}
                    </p>

                    <div class="legal-prose max-w-none">
                        <!-- Sección 1 -->
                        <section class="mb-8">
                            <h2 class="text-xl font-semibold text-[#0F1D45] mb-4">
                                1. Aceptación de los Términos
                            </h2>
                            <p>
                                Estos Términos y Condiciones regulan el uso de
                                <strong class="text-[#1D3F9E]">Tehila</strong>, cancionero católico
                                disponible como aplicación móvil (Android e iOS) y en
                                <a
                                    href="https://tehila.com.mx"
                                    class="text-[#1D3F9E] hover:underline"
                                    >tehila.com.mx</a
                                >
                                (en adelante, "la aplicación"). Al descargar, acceder o utilizar la
                                aplicación aceptas estos términos. Si no estás de acuerdo con ellos,
                                te pedimos no utilizarla.
                            </p>
                        </section>

                        <!-- Sección 2 -->
                        <section class="mb-8">
                            <h2 class="text-xl font-semibold text-[#0F1D45] mb-4">
                                2. Descripción del Servicio
                            </h2>
                            <p class="mb-4">
                                Tehila es una herramienta de apoyo para coros, ministerios de música
                                y comunidades que permite:
                            </p>
                            <ul class="list-disc pl-6">
                                <li>
                                    Consultar letras y acordes de cantos litúrgicos y religiosos.
                                </li>
                                <li>Buscar y filtrar cantos por categoría y tiempo litúrgico.</li>
                                <li>
                                    Crear esquemas o repertorios para celebraciones y compartirlos
                                    con otras personas.
                                </li>
                                <li>
                                    Usar la aplicación sin conexión a internet con los cantos
                                    previamente descargados.
                                </li>
                            </ul>
                            <p class="mt-4">
                                La aplicación es <strong>gratuita</strong> y
                                <strong>no contiene publicidad</strong>. Podemos agregar, modificar
                                o retirar funciones en cualquier momento para mejorar el servicio.
                            </p>
                        </section>

                        <!-- Sección 3 -->
                        <section class="mb-8">
                            <h2 class="text-xl font-semibold text-[#0F1D45] mb-4">
                                3. Cuenta de Usuario
                            </h2>
                            <ul class="list-disc pl-6">
                                <li>
                                    Algunas funciones requieren iniciar sesión con tu cuenta de
                                    Google. El acceso se gestiona mediante Firebase Authentication
                                    de Google.
                                </li>
                                <li>
                                    Eres responsable de mantener la seguridad de la cuenta de Google
                                    con la que accedes y de la actividad realizada desde tu
                                    dispositivo.
                                </li>
                                <li>La aplicación no está dirigida a menores de 13 años.</li>
                                <li>
                                    Puedes solicitar la eliminación de tu cuenta en cualquier
                                    momento desde
                                    <Link
                                        :href="route('delete-account')"
                                        class="text-[#1D3F9E] hover:underline"
                                        >esta página</Link
                                    >.
                                </li>
                            </ul>
                        </section>

                        <!-- Sección 4 -->
                        <section class="mb-8">
                            <h2 class="text-xl font-semibold text-[#0F1D45] mb-4">
                                4. Uso Aceptable
                            </h2>
                            <p class="mb-4">Al utilizar la aplicación te comprometes a:</p>
                            <ul class="list-disc pl-6">
                                <li>
                                    Usarla con fines personales, comunitarios, pastorales o
                                    litúrgicos, y no con fines comerciales.
                                </li>
                                <li>
                                    No copiar, extraer ni redistribuir de forma masiva el contenido
                                    del cancionero (por ejemplo, mediante programas automatizados).
                                </li>
                                <li>
                                    No intentar acceder sin autorización a los sistemas, a la API o
                                    a las cuentas de otros usuarios.
                                </li>
                                <li>
                                    No interferir con el funcionamiento normal del servicio ni
                                    usarlo para actividades ilícitas.
                                </li>
                            </ul>
                        </section>

                        <!-- Sección 5 -->
                        <section class="mb-8">
                            <h2 class="text-xl font-semibold text-[#0F1D45] mb-4">
                                5. Contenido y Derechos de Autor
                            </h2>
                            <p class="mb-4">
                                Las letras, melodías y obras musicales incluidas en el cancionero
                                pertenecen a sus respectivos autores, compositores y editores.
                                Tehila las pone a disposición <strong>sin fines de lucro</strong>,
                                como apoyo para la oración y la celebración litúrgica, y
                                <strong>no reclama la titularidad</strong> sobre ellas.
                            </p>
                            <p class="mb-4">
                                Si eres titular de los derechos de alguna obra y deseas que se
                                corrija su atribución o que sea retirada de la aplicación,
                                escríbenos a
                                <a
                                    href="mailto:hola@tehila.com.mx"
                                    class="text-[#1D3F9E] hover:underline"
                                    >hola@tehila.com.mx</a
                                >
                                indicando el título de la obra y los datos que acrediten tu
                                titularidad. Atenderemos tu solicitud a la brevedad.
                            </p>
                            <p>
                                El nombre, el logotipo, el diseño y el software de Tehila son
                                propiedad de sus creadores y no pueden utilizarse sin autorización
                                previa.
                            </p>
                        </section>

                        <!-- Sección 6 -->
                        <section class="mb-8">
                            <h2 class="text-xl font-semibold text-[#0F1D45] mb-4">
                                6. Esquemas y Contenido del Usuario
                            </h2>
                            <ul class="list-disc pl-6">
                                <li>
                                    Los esquemas o repertorios que creas se guardan
                                    <strong>en tu dispositivo</strong>.
                                </li>
                                <li>
                                    Si desinstalas la aplicación o borras sus datos, esos esquemas
                                    pueden perderse. Te recomendamos compartirlos o respaldarlos si
                                    son importantes para ti.
                                </li>
                                <li>
                                    Cuando compartes un esquema mediante un enlace, cualquier
                                    persona que reciba ese enlace podrá verlo.
                                </li>
                            </ul>
                        </section>

                        <!-- Sección 7 -->
                        <section class="mb-8">
                            <h2 class="text-xl font-semibold text-[#0F1D45] mb-4">7. Privacidad</h2>
                            <p>
                                El tratamiento de tus datos personales se describe en nuestro
                                <Link
                                    :href="route('aviso-de-privacidad')"
                                    class="text-[#1D3F9E] hover:underline"
                                    >Aviso de Privacidad</Link
                                >, que forma parte de estos Términos y Condiciones.
                            </p>
                        </section>

                        <!-- Sección 8 -->
                        <section class="mb-8">
                            <h2 class="text-xl font-semibold text-[#0F1D45] mb-4">
                                8. Disponibilidad y Exactitud
                            </h2>
                            <ul class="list-disc pl-6">
                                <li>
                                    La aplicación se ofrece "tal cual" y "según disponibilidad". No
                                    garantizamos que funcione sin interrupciones ni errores.
                                </li>
                                <li>
                                    Procuramos que las letras, acordes y la información litúrgica
                                    sean correctas, pero pueden contener errores. Si encuentras
                                    alguno, te agradeceremos que nos lo hagas saber.
                                </li>
                                <li>
                                    El tiempo litúrgico sugerido por la aplicación es una ayuda
                                    orientativa; la referencia final es el calendario litúrgico de
                                    tu diócesis o parroquia.
                                </li>
                            </ul>
                        </section>

                        <!-- Sección 9 -->
                        <section class="mb-8">
                            <h2 class="text-xl font-semibold text-[#0F1D45] mb-4">
                                9. Limitación de Responsabilidad
                            </h2>
                            <p>
                                En la medida permitida por la ley, Tehila no será responsable por
                                daños indirectos o pérdidas derivadas del uso o la imposibilidad de
                                uso de la aplicación, incluida la pérdida de esquemas guardados en
                                tu dispositivo.
                            </p>
                        </section>

                        <!-- Sección 10 -->
                        <section class="mb-8">
                            <h2 class="text-xl font-semibold text-[#0F1D45] mb-4">
                                10. Suspensión y Terminación
                            </h2>
                            <p>
                                Puedes dejar de usar la aplicación en cualquier momento. Podemos
                                suspender o restringir el acceso a quien incumpla estos términos o
                                haga un uso indebido del servicio.
                            </p>
                        </section>

                        <!-- Sección 11 -->
                        <section class="mb-8">
                            <h2 class="text-xl font-semibold text-[#0F1D45] mb-4">
                                11. Cambios en estos Términos
                            </h2>
                            <p>
                                Podemos actualizar estos Términos y Condiciones ocasionalmente.
                                Publicaremos la versión vigente en esta página con su fecha de
                                "última actualización". Si sigues usando la aplicación después de un
                                cambio, se entenderá que aceptas los términos actualizados.
                            </p>
                        </section>

                        <!-- Sección 12 -->
                        <section class="mb-8">
                            <h2 class="text-xl font-semibold text-[#0F1D45] mb-4">
                                12. Legislación Aplicable
                            </h2>
                            <p>
                                Estos términos se rigen por las leyes de los Estados Unidos
                                Mexicanos. Para cualquier controversia, las partes se someten a los
                                tribunales competentes de Mérida, Yucatán, México.
                            </p>
                        </section>

                        <!-- Sección 13 -->
                        <section class="mb-4">
                            <h2 class="text-xl font-semibold text-[#0F1D45] mb-4">13. Contacto</h2>
                            <p class="mb-4">
                                Si tienes dudas sobre estos Términos y Condiciones, escríbenos:
                            </p>
                            <div class="p-4 bg-[#F5F6FA] border border-[#E4E7EF] rounded-lg">
                                <ul class="list-none space-y-2">
                                    <li>
                                        <strong>Correo electrónico:</strong> <a
                                            href="mailto:hola@tehila.com.mx"
                                            class="text-[#1D3F9E] hover:underline"
                                            >hola@tehila.com.mx</a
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
                    Copyright © {{ new Date().getFullYear() }} Tehila. Todos los derechos
                    reservados.
                </footer>
            </div>
        </div>
    </div>
</template>

<style scoped>
.legal-shell {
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
