<script setup lang="ts">
import SacpaBoton from '@/components/sacpa/SacpaBoton.vue';
import SacpaIcono from '@/components/sacpa/SacpaIcono.vue';

withDefaults(
    defineProps<{
        titulo: string;
        procesando?: boolean;
        textoAceptar?: string;
    }>(),
    {
        procesando: false,
        textoAceptar: 'Aceptar',
    },
);

const emit = defineEmits<{
    regresar: [];
    enviar: [];
}>();
</script>

<template>
    <form
        class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xs"
        @submit.prevent="emit('enviar')"
    >
        <div
            class="flex items-center gap-3 border-b border-slate-200 bg-slate-50 px-6 py-4"
        >
            <button
                type="button"
                class="inline-flex size-8 cursor-pointer items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-600 transition hover:bg-slate-100 hover:text-slate-900"
                aria-label="Regresar"
                @click="emit('regresar')"
            >
                <SacpaIcono nombre="regresar" clase="size-4" />
            </button>
            <h2 class="text-base font-semibold text-slate-900">
                {{ titulo.replace(/:$/, '') }}
            </h2>
        </div>

        <div class="p-6">
            <slot />
        </div>

        <div
            class="flex items-center justify-end gap-3 border-t border-slate-200 bg-slate-50/70 px-6 py-4"
        >
            <SacpaBoton
                variante="secundario"
                :deshabilitado="procesando"
                @click="emit('regresar')"
            >
                Cancelar
            </SacpaBoton>
            <SacpaBoton
                variante="primario"
                tipo="submit"
                :deshabilitado="procesando"
            >
                {{ procesando ? 'Guardando...' : textoAceptar }}
            </SacpaBoton>
        </div>
    </form>
</template>
