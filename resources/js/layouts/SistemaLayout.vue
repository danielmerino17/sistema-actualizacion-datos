<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import DatosProfesor from '@/components/sacpa/DatosProfesor.vue';
import MensajeFlash from '@/components/sacpa/MensajeFlash.vue';
import InstitucionalLayout from '@/layouts/InstitucionalLayout.vue';
import { cn } from '@/lib/utils';
import type { DatosProfesor as Profesor, Pestana } from '@/types/sacpa';

withDefaults(
    defineProps<{
        pestanas?: Pestana[];
        profesor?: Profesor | null;
        salirHref?: string;
    }>(),
    {
        pestanas: () => [],
        profesor: null,
        salirHref: '/logout',
    },
);
</script>

<template>
    <InstitucionalLayout>
        <DatosProfesor v-if="profesor" :profesor="profesor" />

        <div
            class="flex w-full flex-grow flex-col md:flex-row md:items-stretch"
        >
            <aside
                v-if="pestanas.length"
                aria-label="Secciones"
                class="w-full shrink-0 border-b border-slate-200 bg-white p-3 md:w-64 md:border-r md:border-b-0"
            >
                <nav class="flex flex-col gap-1.5">
                    <Link
                        v-for="pestana in pestanas"
                        :key="pestana.href"
                        :href="pestana.href"
                        :aria-current="pestana.activa ? 'page' : undefined"
                        :class="
                            cn(
                                'flex w-full items-center rounded-lg border px-3.5 py-2.5 text-left text-sm font-semibold transition',
                                pestana.activa
                                    ? 'border-sacpa-marino bg-sacpa-marino text-white shadow-2xs'
                                    : 'border-transparent text-slate-700 hover:border-slate-200 hover:bg-slate-50 hover:text-slate-900',
                            )
                        "
                    >
                        {{ pestana.titulo }}
                    </Link>
                </nav>
            </aside>

            <div class="flex min-w-0 flex-1 flex-col">
                <div
                    class="mx-auto w-full max-w-6xl flex-grow px-4 py-6 sm:px-8"
                >
                    <slot />
                </div>

                <footer class="mx-auto w-full max-w-6xl px-4 pb-6 sm:px-8">
                    <Link
                        :href="salirHref"
                        method="post"
                        as="button"
                        class="inline-flex cursor-pointer items-center justify-center rounded-lg border border-slate-300 bg-white px-6 py-2 text-sm font-medium text-slate-700 shadow-2xs transition hover:bg-slate-50 hover:text-slate-900"
                    >
                        Salir
                    </Link>
                </footer>
            </div>
        </div>

        <MensajeFlash />
    </InstitucionalLayout>
</template>
