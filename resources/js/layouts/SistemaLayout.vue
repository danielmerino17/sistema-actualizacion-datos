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
        <template v-if="pestanas.length" #acciones>
            <nav
                aria-label="Secciones"
                class="flex items-center gap-2.5 sm:gap-3"
            >
                <Link
                    v-for="pestana in pestanas"
                    :key="pestana.href"
                    :href="pestana.href"
                    :aria-current="pestana.activa ? 'page' : undefined"
                    :class="
                        cn(
                            'flex h-12 w-28 items-center justify-center rounded-lg border px-3 text-center text-xs leading-tight font-semibold transition sm:w-36 sm:text-sm',
                            pestana.activa
                                ? 'border-sacpa-oro bg-white/15 text-white shadow-sm backdrop-blur-xs'
                                : 'border-white/20 bg-sacpa-marino/70 text-white/85 hover:border-white/45 hover:bg-white/10 hover:text-white',
                        )
                    "
                >
                    {{ pestana.titulo }}
                </Link>
            </nav>
        </template>

        <DatosProfesor v-if="profesor" :profesor="profesor" />

        <div
            class="mx-auto flex w-full max-w-6xl flex-grow flex-col px-4 py-6 sm:px-8"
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

        <MensajeFlash />
    </InstitucionalLayout>
</template>
