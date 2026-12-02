<script setup lang="ts">
/**
 * Búsqueda de profesores del administrador (Figma, sección ADMINISTRADOR).
 * Si la búsqueda encuentra un solo profesor, Laravel redirige directo a sus datos;
 * si encuentra varios, se muestran aquí para elegir.
 * Los datos llegan de BuscarProfesorController.
 */
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import CampoTexto from '@/components/sacpa/CampoTexto.vue';
import SacpaBoton from '@/components/sacpa/SacpaBoton.vue';
import SacpaIcono from '@/components/sacpa/SacpaIcono.vue';
import TablaSacpa from '@/components/sacpa/TablaSacpa.vue';
import SistemaLayout from '@/layouts/SistemaLayout.vue';
import type { ColumnaTabla } from '@/types/sacpa';

type Resultado = {
    id: number;
    numeroTrabajador: string;
    nombre: string;
};

const props = defineProps<{
    busqueda: { nombre: string; numero_trabajador: string; rfc: string };
    resultados: Resultado[] | null;
}>();

const form = useForm({
    nombre: props.busqueda.nombre,
    numero_trabajador: props.busqueda.numero_trabajador,
    rfc: props.busqueda.rfc,
});

// Error general de la búsqueda (ej. "No se encontró ningún profesor").
const page = usePage();
const errorBusqueda = computed(() => page.props.errors?.busqueda);

const columnas: ColumnaTabla[] = [
    { clave: 'numeroTrabajador', titulo: 'Número de Trabajador' },
    { clave: 'nombre', titulo: 'Nombre' },
];

function consultar(): void {
    form.rfc = form.rfc.toUpperCase().trim();
    form.get('/admin', { preserveScroll: true });
}
</script>

<template>
    <Head title="Consulta de profesores" />

    <SistemaLayout>
        <div class="flex flex-col gap-4">
            <!-- Franja superior compacta: aviso + barra de búsqueda -->
            <section
                class="rounded-xl border border-slate-200 bg-white px-4 py-3 shadow-2xs"
            >
                <div
                    class="mb-2.5 flex flex-wrap items-center justify-between gap-2"
                >
                    <h1 class="text-xs font-bold text-slate-800">
                        Para consultar la información de un profesor, ingrese
                        alguno de los siguientes datos:
                    </h1>

                    <p
                        role="status"
                        class="inline-flex items-center gap-1.5 rounded-full border border-slate-300 bg-slate-50 px-2.5 py-0.5 text-[11px] text-slate-700"
                    >
                        <SacpaIcono nombre="error" clase="size-3.5" />
                        <span>
                            <strong>AVISO:</strong> Actualmente usted cuenta con permisos de
                            <span class="underline">administrador</span>.
                        </span>
                    </p>
                </div>

                <form class="flex flex-col gap-2" @submit.prevent="consultar">
                    <div
                        class="grid grid-cols-1 gap-3 md:grid-cols-[1.4fr_1fr_1fr_auto] md:items-end [&_input]:h-8 [&_input]:px-2.5 [&_input]:py-1 [&_input]:text-xs [&_label]:text-xs"
                    >
                        <CampoTexto
                            id="nombre"
                            v-model="form.nombre"
                            etiqueta="Nombre:"
                            :maximo="100"
                            :error="form.errors.nombre"
                        />
                        <CampoTexto
                            id="numero-trabajador"
                            v-model="form.numero_trabajador"
                            etiqueta="No. Trabajador:"
                            :maximo="10"
                            :error="form.errors.numero_trabajador"
                        />
                        <CampoTexto
                            id="rfc"
                            v-model="form.rfc"
                            etiqueta="RFC:"
                            :maximo="13"
                            :error="form.errors.rfc"
                        />

                        <SacpaBoton
                            variante="secundario"
                            tipo="submit"
                            :deshabilitado="form.processing"
                            class="h-8 px-4 text-xs"
                        >
                            {{
                                form.processing ? 'Consultando...' : 'Consultar'
                            }}
                        </SacpaBoton>
                    </div>

                    <p
                        v-if="errorBusqueda"
                        role="alert"
                        class="text-xs text-red-600"
                    >
                        {{ errorBusqueda }}
                    </p>
                </form>
            </section>

            <!-- Espacio central libre (aquí abajo o arriba de resultados irá lo nuevo) -->
            <section
                v-if="resultados && resultados.length"
                class="w-full"
                aria-label="Resultados de la búsqueda"
            >
                <h2 class="mb-2 text-sm font-bold text-black">
                    Se encontraron {{ resultados.length }} profesores. Elige
                    uno:
                </h2>
                <TablaSacpa
                    :columnas="columnas"
                    :filas="resultados"
                    clave-fila="id"
                >
                    <template #acciones="{ fila }">
                        <Link
                            :href="`/admin/profesores/${fila.id}/datos-personales`"
                            class="font-semibold text-sacpa-azul hover:underline"
                        >
                            Consultar
                        </Link>
                    </template>
                </TablaSacpa>
            </section>
        </div>
    </SistemaLayout>
</template>