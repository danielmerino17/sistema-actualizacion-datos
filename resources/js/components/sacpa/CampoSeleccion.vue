<script setup lang="ts">
import type { OpcionSeleccion } from '@/types/sacpa';

withDefaults(
    defineProps<{
        id: string;
        etiqueta: string;
        opciones: OpcionSeleccion[];
        error?: string;
        textoVacio?: string;
        requerido?: boolean;
    }>(),
    {
        error: undefined,
        textoVacio: 'Selecciona una opción...',
        requerido: false,
    },
);

const modelo = defineModel<string | number | null>({ default: null });
</script>

<template>
    <div class="flex flex-col gap-1.5">
        <label :for="id" class="block text-sm font-medium text-slate-700">
            {{ etiqueta.replace(/:$/, '') }}
        </label>
        <select
            :id="id"
            v-model="modelo"
            :required="requerido"
            :aria-invalid="error ? 'true' : undefined"
            :aria-describedby="error ? `${id}-error` : undefined"
            :class="[
                'h-10 w-full rounded-lg border bg-white px-3 text-sm text-slate-900 focus:ring-3 focus:outline-none',
                error
                    ? 'border-red-500 focus:border-red-500 focus:ring-red-500/15'
                    : 'border-slate-300 focus:border-sacpa-azul focus:ring-sacpa-azul/15',
            ]"
        >
            <option :value="null" disabled>{{ textoVacio }}</option>
            <option
                v-for="opcion in opciones"
                :key="opcion.valor"
                :value="opcion.valor"
            >
                {{ opcion.texto }}
            </option>
        </select>
        <p v-if="error" :id="`${id}-error`" class="text-xs text-red-600">
            {{ error }}
        </p>
    </div>
</template>
