<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import InstitucionalLayout from '@/layouts/InstitucionalLayout.vue';

const form = useForm({
    numero_trabajador: '',
    rfc: '',
});

const submit = () => {
    form.rfc = form.rfc.toUpperCase().trim();
    form.numero_trabajador = form.numero_trabajador.trim();

    form.post('/login');
};
</script>

<template>
    <Head title="Iniciar sesión" />

    <InstitucionalLayout>
        <div
            class="flex flex-grow flex-col items-center justify-center px-4 py-12"
        >
            <div
                class="w-full max-w-md overflow-hidden rounded-xl border border-t-4 border-slate-200 border-t-sacpa-marino bg-white shadow-sm"
            >
                <div class="border-b border-slate-100 px-6 py-5 sm:px-8">
                    <h1 class="mt-1 text-xl font-semibold text-slate-900">
                        Acceso para docentes
                    </h1>
                    <p class="mt-1 text-sm text-slate-500">
                        Ingrese sus datos para consultar o actualizar su
                        información.
                    </p>
                </div>

                <form
                    class="space-y-5 px-6 py-6 sm:px-8"
                    @submit.prevent="submit"
                >
                    <div>
                        <label
                            for="numero_trabajador"
                            class="mb-1.5 block text-sm font-medium text-slate-700"
                        >
                            Número de trabajador
                        </label>
                        <input
                            id="numero_trabajador"
                            v-model="form.numero_trabajador"
                            type="text"
                            maxlength="7"
                            placeholder="Ej. 2903872"
                            required
                            autofocus
                            :class="[
                                'h-10 w-full rounded-lg border bg-white px-3 text-sm text-slate-900 placeholder:text-slate-400 focus:ring-3 focus:outline-none',
                                form.errors.numero_trabajador
                                    ? 'border-red-500 focus:border-red-500 focus:ring-red-500/15'
                                    : 'border-slate-300 focus:border-sacpa-azul focus:ring-sacpa-azul/15',
                            ]"
                        />
                        <p
                            v-if="form.errors.numero_trabajador"
                            class="mt-1.5 text-xs text-red-600"
                        >
                            {{ form.errors.numero_trabajador }}
                        </p>
                    </div>

                    <div>
                        <label
                            for="rfc"
                            class="mb-1.5 block text-sm font-medium text-slate-700"
                        >
                            RFC
                        </label>
                        <input
                            id="rfc"
                            v-model="form.rfc"
                            type="text"
                            maxlength="13"
                            placeholder="13 caracteres con homoclave"
                            required
                            :class="[
                                'h-10 w-full rounded-lg border bg-white px-3 text-sm text-slate-900 uppercase placeholder:text-slate-400 placeholder:normal-case focus:ring-3 focus:outline-none',
                                form.errors.rfc
                                    ? 'border-red-500 focus:border-red-500 focus:ring-red-500/15'
                                    : 'border-slate-300 focus:border-sacpa-azul focus:ring-sacpa-azul/15',
                            ]"
                        />
                        <p
                            v-if="form.errors.rfc"
                            class="mt-1.5 text-xs text-red-600"
                        >
                            {{ form.errors.rfc }}
                        </p>
                    </div>

                    <div class="pt-1">
                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="h-10 w-full cursor-pointer rounded-lg bg-sacpa-azul px-4 text-sm font-semibold text-white transition hover:bg-sacpa-azul-oscuro focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sacpa-azul disabled:cursor-not-allowed disabled:opacity-50"
                        >
                            {{
                                form.processing ? 'Verificando...' : 'Ingresar'
                            }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </InstitucionalLayout>
</template>
