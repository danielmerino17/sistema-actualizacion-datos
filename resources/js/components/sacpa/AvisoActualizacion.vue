<script setup lang="ts">
import SacpaIcono from '@/components/sacpa/SacpaIcono.vue';

defineProps<{ ultimaActualizacion: string | null }>();
</script>

<template>
    <div
        role="status"
        class="inline-flex items-center gap-2.5 rounded-lg border border-l-4 border-amber-200 border-l-sacpa-oro bg-sacpa-oro-claro px-3.5 py-2 text-xs text-amber-950 shadow-2xs"
    >
        <SacpaIcono nombre="aviso" clase="size-4 shrink-0 text-sacpa-oro" />
        <p class="leading-snug">
            Estimado profesor, es necesario actualizar sus datos.
            <strong class="font-semibold">
                Última actualización:
                {{ ultimaActualizacion ?? 'sin registro' }}
            </strong>
        </p>
    </div>
</template>
