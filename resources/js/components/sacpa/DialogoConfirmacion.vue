<script setup lang="ts">
import { onBeforeUnmount, watch } from 'vue';
import SacpaBoton from '@/components/sacpa/SacpaBoton.vue';
import SacpaIcono from '@/components/sacpa/SacpaIcono.vue';

const props = withDefaults(
    defineProps<{
        abierto: boolean;
        procesando?: boolean;
    }>(),
    {
        procesando: false,
    },
);

const emit = defineEmits<{
    cancelar: [];
    aceptar: [];
}>();

function alPresionarTecla(evento: KeyboardEvent): void {
    if (evento.key === 'Escape' && !props.procesando) {
        emit('cancelar');
    }
}

watch(
    () => props.abierto,
    (abierto) => {
        if (abierto) {
            window.addEventListener('keydown', alPresionarTecla);
        } else {
            window.removeEventListener('keydown', alPresionarTecla);
        }
    },
    { immediate: true },
);

onBeforeUnmount(() => window.removeEventListener('keydown', alPresionarTecla));
</script>

<template>
    <Teleport to="body">
        <div
            v-if="abierto"
            class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/40 px-4 backdrop-blur-[2px]"
            @click.self="!procesando && emit('cancelar')"
        >
            <div
                role="alertdialog"
                aria-modal="true"
                aria-labelledby="dialogo-confirmacion-mensaje"
                class="w-full max-w-md rounded-xl border border-slate-200 bg-white p-6 text-center shadow-xl"
            >
                <div
                    class="mx-auto mb-3 flex size-11 items-center justify-center rounded-full bg-red-50 text-red-600"
                >
                    <SacpaIcono nombre="aviso" clase="size-5" />
                </div>

                <p
                    id="dialogo-confirmacion-mensaje"
                    class="text-sm leading-relaxed text-slate-700"
                >
                    <slot />
                </p>

                <div class="mt-6 flex justify-center gap-3">
                    <SacpaBoton
                        variante="secundario"
                        :deshabilitado="procesando"
                        @click="emit('cancelar')"
                    >
                        Cancelar
                    </SacpaBoton>
                    <SacpaBoton
                        v-focus
                        variante="peligro"
                        :deshabilitado="procesando"
                        @click="emit('aceptar')"
                    >
                        {{ procesando ? 'Eliminando...' : 'Eliminar' }}
                    </SacpaBoton>
                </div>
            </div>
        </div>
    </Teleport>
</template>
