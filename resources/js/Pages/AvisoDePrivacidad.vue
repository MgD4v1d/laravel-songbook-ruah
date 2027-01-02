<script setup>
import { Head, Link } from '@inertiajs/vue3';

const year = new Date().getFullYear();
const inicioAno = new Date(new Date().getFullYear(), 0, 1).toLocaleDateString('es-MX', {
    month: 'long',
});

const fullDate = inicioAno.charAt(0).toUpperCase() + inicioAno.slice(1) + ' ' + year;
</script>

<template>
    <Head title="Aviso de Privacidad">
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
                    <h1 class="legal-title mb-2">Aviso de Privacidad</h1>

                    <p class="mb-8 text-sm text-[#5B6478]">Última actualización: {{ fullDate }}</p>

                    <div class="legal-prose max-w-none">
                        <!-- Sección 1 -->
                        <section class="mb-8">
                            <h2 class="text-xl font-semibold text-[#0F1D45] mb-4">
                                1. Introducción
                            </h2>
                            <p>
                                Bienvenido a <strong class="text-[#1D3F9E]">Tehila</strong>. Nos
                                comprometemos a proteger tu privacidad y tus datos personales. Este
                                Aviso de Privacidad describe cómo recopilamos, usamos, almacenamos y
                                protegemos tu información cuando utilizas nuestra aplicación web y
                                móvil disponible en
                                <a
                                    href="https://tehila.com.mx"
                                    class="text-[#1D3F9E] hover:underline"
                                    >tehila.com.mx</a
                                >.
                            </p>
                        </section>

                        <!-- Sección 2 -->
                        <section class="mb-8">
                            <h2 class="text-xl font-semibold text-[#0F1D45] mb-4">
                                2. Responsable del Tratamiento de Datos
                            </h2>
                            <p>
                                <strong class="text-[#1D3F9E]">Tehila</strong> es el responsable del
                                tratamiento de tus datos personales. Para cualquier consulta
                                relacionada con privacidad, puedes contactarnos a:
                            </p>
                            <ul class="list-disc pl-6 mt-2">
                                <li>
                                    <strong>Sitio web:</strong> <a
                                        href="https://tehila.com.mx"
                                        class="text-[#1D3F9E] hover:underline"
                                        >tehila.com.mx</a
                                    >
                                </li>
                                <li>
                                    <strong>Correo electrónico:</strong> <a
                                        href="mailto:hola@tehila.com.mx"
                                        class="text-[#1D3F9E] hover:underline"
                                        >hola@tehila.com.mx</a
                                    >
                                </li>
                            </ul>
                        </section>

                        <!-- Sección 3 -->
                        <section class="mb-8">
                            <h2 class="text-xl font-semibold text-[#0F1D45] mb-4">
                                3. Datos que Recopilamos
                            </h2>
                            <p class="mb-4">
                                Recopilamos únicamente la información mínima necesaria para el
                                funcionamiento de la aplicación:
                            </p>

                            <h3 class="text-lg font-medium text-[#0F1D45] mb-2">
                                3.1 Datos proporcionados por el usuario o mediante inicio de sesión:
                            </h3>
                            <ul class="list-disc pl-6 mb-4">
                                <li>
                                    <strong>Nombre:</strong> Para personalizar tu experiencia en la
                                    aplicación.
                                </li>
                                <li>
                                    <strong>Correo electrónico:</strong> Para crear tu cuenta,
                                    iniciar sesión y comunicaciones importantes.
                                </li>
                                <li>
                                    <strong>Foto de perfil:</strong> Si inicias sesión con Google,
                                    podemos recibir tu foto de perfil de Google.
                                </li>
                                <li>
                                    <strong>Identificador único:</strong> Un ID proporcionado por
                                    Google/Firebase para vincular tu cuenta.
                                </li>
                            </ul>

                            <h3 class="text-lg font-medium text-[#0F1D45] mb-2">
                                3.2 Datos obtenidos mediante Google Sign-In:
                            </h3>
                            <p class="mb-2">
                                Si eliges iniciar sesión con tu cuenta de Google, recibiremos:
                            </p>
                            <ul class="list-disc pl-6 mb-4">
                                <li>Tu nombre completo asociado a tu cuenta de Google.</li>
                                <li>Tu dirección de correo electrónico de Google.</li>
                                <li>Tu foto de perfil de Google (si está disponible).</li>
                                <li>Un identificador único de usuario.</li>
                            </ul>
                            <p
                                class="text-sm text-[#5B6478] mb-4 p-3 bg-[#F5F6FA] border border-[#E4E7EF] rounded-lg"
                            >
                                <strong>Nota:</strong> No tenemos acceso a tu contraseña de Google
                                ni a otros datos de tu cuenta de Google más allá de los mencionados.
                            </p>

                            <h3 class="text-lg font-medium text-[#0F1D45] mb-2">
                                3.3 Datos recopilados automáticamente:
                            </h3>
                            <ul class="list-disc pl-6">
                                <li>
                                    <strong>Datos de sesión:</strong> Información técnica necesaria
                                    para mantener tu sesión activa.
                                </li>
                                <li>
                                    <strong>Dirección IP:</strong> Para propósitos de seguridad y
                                    prevención de fraude.
                                </li>
                                <li>
                                    <strong>Información del dispositivo:</strong> Tipo de navegador
                                    y sistema operativo para optimizar la experiencia.
                                </li>
                                <li>
                                    <strong>Datos de Firebase:</strong> Tokens de autenticación y
                                    datos analíticos básicos del uso de la aplicación.
                                </li>
                            </ul>
                        </section>

                        <!-- Sección 4 -->
                        <section class="mb-8">
                            <h2 class="text-xl font-semibold text-[#0F1D45] mb-4">
                                4. Finalidad del Tratamiento
                            </h2>
                            <p class="mb-4">Utilizamos tus datos personales para:</p>
                            <ul class="list-disc pl-6">
                                <li>Crear y administrar tu cuenta de usuario.</li>
                                <li>Proporcionar acceso a las funcionalidades de la aplicación.</li>
                                <li>Personalizar tu experiencia dentro de la aplicación.</li>
                                <li>
                                    Enviar comunicaciones importantes sobre tu cuenta o cambios en
                                    el servicio.
                                </li>
                                <li>
                                    Garantizar la seguridad de la plataforma y prevenir actividades
                                    fraudulentas.
                                </li>
                                <li>Cumplir con obligaciones legales aplicables.</li>
                            </ul>
                        </section>

                        <!-- Sección 5 -->
                        <section class="mb-8">
                            <h2 class="text-xl font-semibold text-[#0F1D45] mb-4">
                                5. Base Legal para el Tratamiento
                            </h2>
                            <p class="mb-4">El tratamiento de tus datos se fundamenta en:</p>
                            <ul class="list-disc pl-6">
                                <li>
                                    <strong>Consentimiento:</strong> Al registrarte y aceptar este
                                    aviso de privacidad.
                                </li>
                                <li>
                                    <strong>Ejecución de contrato:</strong> Para proporcionarte los
                                    servicios de la aplicación.
                                </li>
                                <li>
                                    <strong>Interés legítimo:</strong> Para mejorar la seguridad y
                                    funcionalidad del servicio.
                                </li>
                            </ul>
                        </section>

                        <!-- Sección 6 -->
                        <section class="mb-8">
                            <h2 class="text-xl font-semibold text-[#0F1D45] mb-4">
                                6. Compartición de Datos
                            </h2>
                            <p class="mb-4">
                                <strong
                                    >No vendemos, alquilamos ni compartimos tu información personal
                                    con terceros</strong
                                >
                                para fines comerciales o de marketing.
                            </p>
                            <p class="mb-4">
                                Compartimos información con los siguientes proveedores de servicios
                                esenciales:
                            </p>

                            <h3 class="text-lg font-medium text-[#0F1D45] mb-2">
                                6.1 Google y Firebase:
                            </h3>
                            <ul class="list-disc pl-6 mb-4">
                                <li>
                                    <strong>Firebase Authentication:</strong> Utilizamos Firebase de
                                    Google para gestionar la autenticación de usuarios. Esto incluye
                                    el almacenamiento seguro de credenciales y tokens de sesión.
                                </li>
                                <li>
                                    <strong>Google Sign-In:</strong> Si eliges iniciar sesión con
                                    Google, tus datos de autenticación son procesados por Google
                                    conforme a su
                                    <a
                                        href="https://policies.google.com/privacy"
                                        target="_blank"
                                        class="text-[#1D3F9E] hover:underline"
                                        >Política de Privacidad</a
                                    >.
                                </li>
                            </ul>

                            <h3 class="text-lg font-medium text-[#0F1D45] mb-2">
                                6.2 Otros casos de compartición:
                            </h3>
                            <ul class="list-disc pl-6">
                                <li>Cuando sea requerido por ley o autoridades competentes.</li>
                                <li>
                                    Para proteger nuestros derechos, privacidad, seguridad o
                                    propiedad.
                                </li>
                                <li>
                                    Con proveedores de servicios que nos ayudan a operar la
                                    aplicación (bajo acuerdos de confidencialidad).
                                </li>
                            </ul>
                        </section>

                        <!-- Sección 7 -->
                        <section class="mb-8">
                            <h2 class="text-xl font-semibold text-[#0F1D45] mb-4">
                                7. Seguridad de los Datos
                            </h2>
                            <p class="mb-4">
                                Implementamos medidas de seguridad técnicas y organizativas para
                                proteger tu información:
                            </p>
                            <ul class="list-disc pl-6">
                                <li>
                                    Autenticación segura mediante Firebase Authentication de Google.
                                </li>
                                <li>Conexiones seguras mediante HTTPS/TLS.</li>
                                <li>
                                    Protección contra ataques CSRF (Cross-Site Request Forgery).
                                </li>
                                <li>
                                    Cookies de sesión con atributos de seguridad (HttpOnly,
                                    SameSite).
                                </li>
                                <li>Tokens de autenticación con expiración automática.</li>
                                <li>
                                    Acceso restringido a datos personales solo a personal
                                    autorizado.
                                </li>
                            </ul>
                        </section>

                        <!-- Sección 8 -->
                        <section class="mb-8">
                            <h2 class="text-xl font-semibold text-[#0F1D45] mb-4">
                                8. Uso de Cookies
                            </h2>
                            <p class="mb-4">
                                Utilizamos cookies esenciales para el funcionamiento de la
                                aplicación:
                            </p>
                            <ul class="list-disc pl-6">
                                <li>
                                    <strong>Cookie de sesión:</strong> Mantiene tu sesión activa
                                    mientras navegas.
                                </li>
                                <li>
                                    <strong>Token CSRF:</strong> Protege contra ataques de
                                    falsificación de solicitudes.
                                </li>
                                <li>
                                    <strong>Remember me:</strong> Permite mantener tu sesión
                                    iniciada si lo solicitas.
                                </li>
                            </ul>
                            <p class="mt-4 p-3 bg-[#F5F6FA] border border-[#E4E7EF] rounded-lg">
                                <strong>No utilizamos cookies de terceros</strong>, cookies de
                                publicidad ni cookies de seguimiento/analytics.
                            </p>
                        </section>

                        <!-- Sección 9 -->
                        <section class="mb-8">
                            <h2 class="text-xl font-semibold text-[#0F1D45] mb-4">
                                9. Retención de Datos
                            </h2>
                            <p>
                                Conservamos tus datos personales mientras tu cuenta permanezca
                                activa o según sea necesario para proporcionarte los servicios. Si
                                solicitas la eliminación de tu cuenta, eliminaremos tus datos
                                personales en un plazo razonable, salvo que debamos conservarlos por
                                obligaciones legales.
                            </p>
                        </section>

                        <!-- Sección 10 -->
                        <section class="mb-8">
                            <h2 class="text-xl font-semibold text-[#0F1D45] mb-4">
                                10. Tus Derechos
                            </h2>
                            <p class="mb-4">
                                De acuerdo con la legislación aplicable, tienes derecho a:
                            </p>
                            <ul class="list-disc pl-6">
                                <li>
                                    <strong>Acceso:</strong> Solicitar información sobre los datos
                                    personales que tenemos sobre ti.
                                </li>
                                <li>
                                    <strong>Rectificación:</strong> Corregir datos inexactos o
                                    incompletos.
                                </li>
                                <li>
                                    <strong>Cancelación/Eliminación:</strong> Solicitar la
                                    eliminación de tus datos personales.
                                </li>
                                <li>
                                    <strong>Oposición:</strong> Oponerte al tratamiento de tus datos
                                    en ciertas circunstancias.
                                </li>
                                <li>
                                    <strong>Portabilidad:</strong> Recibir tus datos en un formato
                                    estructurado y de uso común.
                                </li>
                                <li>
                                    <strong>Revocación del consentimiento:</strong> Retirar tu
                                    consentimiento en cualquier momento.
                                </li>
                            </ul>
                            <p class="mt-4">
                                Para ejercer cualquiera de estos derechos, contáctanos en
                                <a
                                    href="mailto:hola@tehila.com.mx"
                                    class="text-[#1D3F9E] hover:underline"
                                    >hola@tehila.com.mx</a
                                >.
                            </p>
                        </section>

                        <!-- Sección 11 -->
                        <section class="mb-8">
                            <h2 class="text-xl font-semibold text-[#0F1D45] mb-4">
                                11. Menores de Edad
                            </h2>
                            <p>
                                Nuestra aplicación no está dirigida a menores de 13 años. No
                                recopilamos intencionadamente información personal de niños menores
                                de esta edad. Si eres padre o tutor y crees que tu hijo nos ha
                                proporcionado información personal, contáctanos para que podamos
                                tomar las medidas necesarias.
                            </p>
                        </section>

                        <!-- Sección 12 -->
                        <section class="mb-8">
                            <h2 class="text-xl font-semibold text-[#0F1D45] mb-4">
                                12. Cambios en este Aviso de Privacidad
                            </h2>
                            <p>
                                Podemos actualizar este Aviso de Privacidad ocasionalmente. Te
                                notificaremos sobre cambios significativos publicando el nuevo aviso
                                en esta página y actualizando la fecha de "última actualización". Te
                                recomendamos revisar este aviso periódicamente.
                            </p>
                        </section>

                        <!-- Sección 13 -->
                        <section class="mb-8">
                            <h2 class="text-xl font-semibold text-[#0F1D45] mb-4">13. Contacto</h2>
                            <p class="mb-4">
                                Si tienes preguntas, comentarios o solicitudes relacionadas con este
                                Aviso de Privacidad o el tratamiento de tus datos personales, puedes
                                contactarnos a través de:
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

                        <!-- Sección 14 - Google Play -->
                        <section
                            class="mb-4 p-6 bg-[#E3C68C]/20 rounded-xl border border-[#B8893A]/30"
                        >
                            <h2 class="text-xl font-semibold text-[#0F1D45] mb-4">
                                14. Información Adicional para Google Play
                            </h2>
                            <p class="mb-4">
                                En cumplimiento con las políticas de Google Play Store, declaramos
                                que:
                            </p>
                            <ul class="list-disc pl-6 mb-6">
                                <li>
                                    La aplicación
                                    <strong>no recopila datos sensibles</strong> (ubicación,
                                    contactos, cámara, micrófono, etc.).
                                </li>
                                <li>
                                    Los datos recopilados
                                    <strong>no se comparten con terceros</strong> para publicidad.
                                </li>
                                <li>
                                    Los datos <strong>se cifran en tránsito</strong> mediante
                                    conexiones seguras (HTTPS/TLS).
                                </li>
                                <li>
                                    Utilizamos <strong>Firebase Authentication</strong> y
                                    <strong>Google Sign-In</strong> para autenticación segura.
                                </li>
                                <li>
                                    Los usuarios <strong>pueden solicitar la eliminación</strong> de
                                    sus datos contactando a
                                    <a
                                        href="mailto:hola@tehila.com.mx"
                                        class="text-[#1D3F9E] hover:underline"
                                        >hola@tehila.com.mx</a
                                    >.
                                </li>
                                <li>
                                    La aplicación <strong>no contiene anuncios</strong> ni servicios
                                    de tracking publicitario.
                                </li>
                            </ul>

                            <h3 class="text-lg font-medium text-[#0F1D45] mb-2">
                                Tipo de datos según Google Play Data Safety:
                            </h3>
                            <ul class="list-disc pl-6">
                                <li>
                                    <strong>Datos recopilados:</strong> Nombre, correo electrónico,
                                    foto de perfil (opcional vía Google).
                                </li>
                                <li>
                                    <strong>Datos compartidos:</strong> Ninguno con terceros para
                                    publicidad o marketing.
                                </li>
                                <li>
                                    <strong>Prácticas de seguridad:</strong> Datos cifrados en
                                    tránsito, posibilidad de eliminar datos.
                                </li>
                            </ul>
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
