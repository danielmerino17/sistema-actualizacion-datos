<script setup lang="ts">
import SacpaIcono from '@/components/sacpa/SacpaIcono.vue';
import { cn } from '@/lib/utils';
import type { NombreIcono } from '@/types/sacpa';

const props = withDefaults(
    defineProps<{
        variante?: 'primario' | 'secundario' | 'exito' | 'peligro';
        tipo?: 'button' | 'submit';
        icono?: NombreIcono;
        deshabilitado?: boolean;
    }>(),
    {
        variante: 'primario',
        tipo: 'button',
        icono: undefined,
        deshabilitado: false,
    },
);

const estilos = {
    primario:
        'bg-sacpa-azul text-white shadow-2xs hover:bg-sacpa-azul-oscuro focus-visible:outline-sacpa-azul',
    secundario:
        'border border-slate-300 bg-white text-slate-700 shadow-2xs hover:bg-slate-50 hover:text-slate-900 focus-visible:outline-slate-400',
    exito: 'bg-sacpa-verde text-white shadow-2xs hover:bg-sacpa-verde-oscuro focus-visible:outline-sacpa-verde',
    peligro:
        'bg-sacpa-peligro text-white shadow-2xs hover:bg-sacpa-peligro-oscuro focus-visible:outline-sacpa-peligro',
};
</script>

<template>
    <button
        :type="props.tipo"
        :disabled="props.deshabilitado"
        :class="
            cn(
                'inline-flex cursor-pointer items-center justify-center gap-2 rounded-lg px-4 py-2 text-sm font-medium transition focus-visible:outline-2 focus-visible:outline-offset-2 disabled:cursor-not-allowed disabled:opacity-50',
                estilos[props.variante],
            )
        "
    >
        <SacpaIcono v-if="props.icono" :nombre="props.icono" clase="size-4" />
        <slot />
    </button>
</template>
