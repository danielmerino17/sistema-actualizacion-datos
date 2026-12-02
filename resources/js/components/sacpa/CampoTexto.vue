<script setup lang="ts">
withDefaults(
    defineProps<{
        id: string;
        etiqueta: string;
        error?: string;
        tipo?: 'text' | 'email' | 'tel';
        maximo?: number;
        requerido?: boolean;
        anchoEtiqueta?: string;
        placeholder?: string;
    }>(),
    {
        error: undefined,
        tipo: 'text',
        maximo: undefined,
        requerido: false,
        anchoEtiqueta: undefined,
        placeholder: undefined,
    },
);

const modelo = defineModel<string>({ default: '' });
</script>

<template>
    <div class="flex flex-col gap-1.5">
        <label :for="id" class="block text-sm font-medium text-slate-700">
            {{ etiqueta.replace(/:$/, '') }}
        </label>
        <input
            :id="id"
            v-model="modelo"
            :type="tipo"
            :maxlength="maximo"
            :required="requerido"
            :placeholder="placeholder"
            :aria-invalid="error ? 'true' : undefined"
            :aria-describedby="error ? `${id}-error` : undefined"
            :class="[
                'h-10 w-full rounded-lg border bg-white px-3 text-sm text-slate-900 placeholder:text-slate-400 focus:ring-3 focus:outline-none',
                error
                    ? 'border-red-500 focus:border-red-500 focus:ring-red-500/15'
                    : 'border-slate-300 focus:border-sacpa-azul focus:ring-sacpa-azul/15',
            ]"
        />
        <p v-if="error" :id="`${id}-error`" class="text-xs text-red-600">
            {{ error }}
        </p>
    </div>
</template>
