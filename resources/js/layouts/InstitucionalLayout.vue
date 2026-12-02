<script setup lang="ts">
import FooterInstitucional from '@/components/sacpa/FooterInstitucional.vue';
</script>

<template>
    <div class="flex min-h-screen flex-col bg-slate-50 text-slate-800">
        <!-- Encabezado Institucional SACPA -->
        <header
            class="relative flex h-28 w-full items-center overflow-hidden border-b-4 border-sacpa-oro bg-[#001447] shadow-md"
            role="banner"
        >
            <img
                src="/images/headerSACPA.png"
                alt="Header Institucional UNAM - FCA"
                class="h-full w-full object-cover object-left"
            />

            <!-- Nombre del sistema centrado encima del banner -->
            <div
                class="pointer-events-none absolute inset-0 flex items-center justify-center pr-4 pl-44 sm:pr-8 sm:pl-56 lg:px-64"
            >
                <p
                    class="text-center text-xs leading-snug font-semibold tracking-wide text-white drop-shadow-xs sm:text-sm md:text-base"
                >
                    Sistema de Actualización y Consulta de Datos de Profesores y
                    Académicos
                </p>
            </div>

            <!-- Espacio opcional a la derecha del encabezado (ej. pestañas) -->
            <div
                v-if="$slots.acciones"
                class="absolute inset-y-0 right-0 flex items-center gap-4 pr-4 sm:pr-8"
            >
                <slot name="acciones" />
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
