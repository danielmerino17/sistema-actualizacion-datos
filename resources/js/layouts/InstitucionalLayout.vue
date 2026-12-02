<script setup lang="ts">
import FooterInstitucional from '@/components/sacpa/FooterInstitucional.vue';
</script>

<template>
    <div class="flex min-h-screen flex-col bg-slate-50 text-slate-800">
        <!-- Encabezado Institucional SACPA -->
        <header
            class="relative flex h-28 w-full items-center justify-between overflow-hidden bg-[#001447] px-4 shadow-md sm:px-8"
            role="banner"
        >
            <!-- Fondo azul institucional -->
            <img
                src="/images/fondo_sacpa.jpeg"
                alt=""
                aria-hidden="true"
                class="pointer-events-none absolute inset-0 h-full w-full scale-[1.02] object-cover"
            />

            <!-- Logo UNAM a la izquierda -->
            <div class="relative z-10 flex items-center">
                <a
                    href="https://www.unam.mx/"
                    target="_blank"
                    rel="noopener noreferrer"
                    aria-label="Universidad Nacional Autónoma de México"
                    class="flex h-16 items-center rounded transition hover:opacity-90 focus:outline-2 focus:outline-white sm:h-20"
                >
                    <img
                        src="/images/logoUNAM.png"
                        alt="Escudo UNAM"
                        class="h-full w-auto object-contain"
                    />
                </a>
            </div>

            <!-- Nombre del sistema centrado encima del banner -->
            <div
                class="pointer-events-none absolute inset-0 flex items-center justify-center px-24 sm:px-32 lg:px-40"
            >
                <p
                    class="text-center text-xs leading-snug font-semibold tracking-wide text-white drop-shadow-xs sm:text-sm md:text-base"
                >
                    Sistema de Gestión de Medios de Comunicación
                    <br />
                    de Personal Académico
                </p>
            </div>

            <!-- Acciones opcionales + Logo FCA a la derecha -->
            <div class="relative z-10 flex items-center gap-4">
                <slot name="acciones" />

                <a
                    href="https://www.fca.unam.mx/"
                    target="_blank"
                    rel="noopener noreferrer"
                    aria-label="Facultad de Contaduría y Administración"
                    class="flex h-16 items-center rounded transition hover:opacity-90 focus:outline-2 focus:outline-white sm:h-20"
                >
                    <img
                        src="/images/logoFCA.png"
                        alt="Escudo Facultad de Contaduría y Administración"
                        class="h-full w-auto object-contain"
                    />
                </a>
            </div>
        </header>

        <!-- Contenido dinámico de cada pantalla -->
        <main class="flex flex-grow flex-col">
            <slot />
        </main>

        <!-- Pie de página institucional -->
        <FooterInstitucional />
    </div>
</template>
