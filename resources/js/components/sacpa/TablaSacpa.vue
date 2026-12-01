<script setup lang="ts" generic="T extends Record<string, unknown>">
import type { ColumnaTabla } from '@/types/sacpa';

withDefaults(
    defineProps<{
        columnas: ColumnaTabla[];
        filas: T[];
        claveFila: keyof T & string;
        textoVacio?: string;
    }>(),
    {
        textoVacio: 'Todavía no hay datos registrados.',
    },
);

defineSlots<
    {
        acciones?: (props: { fila: T }) => unknown;
    } & {
        [celda: `celda-${string}`]: (props: { fila: T }) => unknown;
    }
>();
</script>

<template>
    <div
        class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xs"
    >
        <div class="overflow-x-auto">
            <table class="w-full border-collapse text-left text-sm">
                <thead>
                    <tr
                        class="border-b border-slate-200 bg-slate-50 text-xs font-semibold tracking-wider text-slate-600 uppercase"
                    >
                        <th
                            v-for="columna in columnas"
                            :key="columna.clave"
                            scope="col"
                            class="px-5 py-3.5 whitespace-nowrap"
                        >
                            {{ columna.titulo }}
                        </th>
                        <th
                            v-if="$slots.acciones"
                            scope="col"
                            class="px-5 py-3.5 text-right whitespace-nowrap"
                        >
                            Acciones
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 bg-white text-slate-700">
                    <tr v-if="filas.length === 0">
                        <td
                            :colspan="columnas.length + ($slots.acciones ? 1 : 0)"
                            class="px-5 py-10 text-center text-sm text-slate-500"
                        >
                            {{ textoVacio }}
                        </td>
                    </tr>
                    <tr
                        v-for="fila in filas"
                        :key="String(fila[claveFila])"
                        class="transition-colors hover:bg-slate-50/80"
                    >
                        <td
                            v-for="columna in columnas"
                            :key="columna.clave"
                            class="px-5 py-3.5 whitespace-nowrap"
                        >
                            <slot :name="`celda-${columna.clave}`" :fila="fila">
                                {{ fila[columna.clave] }}
                            </slot>
                        </td>
                        <td
                            v-if="$slots.acciones"
                            class="px-5 py-3.5 text-right whitespace-nowrap"
                        >
                            <div
                                class="inline-flex items-center justify-end gap-2"
                            >
                                <slot name="acciones" :fila="fila" />
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>