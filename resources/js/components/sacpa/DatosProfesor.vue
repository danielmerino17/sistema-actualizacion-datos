<script setup lang="ts">
import type { DatosProfesor } from '@/types/sacpa';

defineProps<{ profesor: DatosProfesor }>();
</script>

<template>
    <section
        aria-label="Datos del profesor"
        class="w-full border-b border-slate-200 bg-white shadow-2xs"
    >
        <div
            class="mx-auto grid max-w-6xl grid-cols-2 gap-4 px-4 py-3.5 text-center sm:grid-cols-4 sm:px-8"
        >
            <div>
                <p
                    class="text-[11px] font-semibold tracking-wider text-slate-500 uppercase"
                >
                    Nombre(s)
                </p>
                <p class="mt-0.5 text-sm font-semibold text-slate-900">
                    {{ profesor.nombre }}
                </p>
            </div>
            <div>
                <p
                    class="text-[11px] font-semibold tracking-wider text-slate-500 uppercase"
                >
                    Apellido paterno
                </p>
                <p class="mt-0.5 text-sm font-semibold text-slate-900">
                    {{ profesor.apellidoPaterno }}
                </p>
            </div>
            <div>
                <p
                    class="text-[11px] font-semibold tracking-wider text-slate-500 uppercase"
                >
                    Apellido materno
                </p>
                <p class="mt-0.5 text-sm font-semibold text-slate-900">
                    {{ profesor.apellidoMaterno ?? '—' }}
                </p>
            </div>
            <div>
                <p
                    class="text-[11px] font-semibold tracking-wider text-slate-500 uppercase"
                >
                    Número de trabajador
                </p>
                <p class="mt-0.5">
                    <span
                        class="inline-flex items-center rounded-md bg-slate-100 px-2.5 py-0.5 font-mono text-sm font-semibold text-slate-800"
                    >
                        {{ profesor.numeroTrabajador }}
                    </span>
                </p>
            </div>
        </div>
    </section>
</template>
