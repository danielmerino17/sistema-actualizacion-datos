<script setup lang="ts">
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import CampoTexto from '@/components/sacpa/CampoTexto.vue';
import SacpaBoton from '@/components/sacpa/SacpaBoton.vue';
import SacpaIcono from '@/components/sacpa/SacpaIcono.vue';
import TablaSacpa from '@/components/sacpa/TablaSacpa.vue';
import SistemaLayout from '@/layouts/SistemaLayout.vue';
import { cn } from '@/lib/utils';
import type { ColumnaTabla } from '@/types/sacpa';

type Resultado = {
    id: number;
    numeroTrabajador: string;
    nombre: string;
};

type ProfesorEstado = {
    id: number;
    nombre: string;
    rfc: string;
    numeroTrabajador: string;
    ultimaActualizacion: string;
    actualizado: boolean;
};

type FiltroEstado = 'todos' | 'actualizados' | 'pendientes';

const props = withDefaults(
    defineProps<{
        busqueda: { nombre: string; numero_trabajador: string; rfc: string };
        resultados: Resultado[] | null;
        profesores?: ProfesorEstado[];
    }>(),
    {
        profesores: () => [],
    },
);

const form = useForm({
    nombre: props.busqueda.nombre,
    numero_trabajador: props.busqueda.numero_trabajador,
    rfc: props.busqueda.rfc,
});

const page = usePage();
const errorBusqueda = computed(() => page.props.errors?.busqueda);

const columnas: ColumnaTabla[] = [
    { clave: 'numeroTrabajador', titulo: 'Número de Trabajador' },
    { clave: 'nombre', titulo: 'Nombre' },
];

const filtroEstado = ref<FiltroEstado>('todos');

const totalActualizados = computed(
    () => props.profesores.filter((p) => p.actualizado).length,
);

const totalPendientes = computed(
    () => props.profesores.filter((p) => !p.actualizado).length,
);

const profesoresFiltrados = computed(() => {
    if (filtroEstado.value === 'actualizados') {
        return props.profesores.filter((p) => p.actualizado);
    }

    if (filtroEstado.value === 'pendientes') {
        return props.profesores.filter((p) => !p.actualizado);
    }

    return props.profesores;
});

const urlExcel = computed(
    () => `/admin/reporte-actualizacion/excel?estado=${filtroEstado.value}`,
);

function consultar(): void {
    form.rfc = form.rfc.toUpperCase().trim();
    form.get('/admin', { preserveScroll: true });
}
</script>

<template>
    <Head title="Consulta de profesores" />

    <SistemaLayout>
        <div class="flex flex-col gap-5">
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
                            <strong>AVISO:</strong> Permisos de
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

            <!-- Resultados cuando la búsqueda encontró varios profesores -->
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

            <!-- Panel de seguimiento de actualización de profesores -->
            <section
                aria-label="Estado de actualización de profesores"
                class="rounded-xl border border-slate-200 bg-white shadow-2xs"
            >
                <div
                    class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 px-4 py-3"
                >
                    <div class="flex flex-wrap items-center gap-2">
                        <h2 class="mr-2 text-sm font-bold text-slate-900">
                            Estado de actualización
                        </h2>

                        <button
                            type="button"
                            :class="
                                cn(
                                    'cursor-pointer rounded-lg border px-3 py-1 text-xs font-semibold transition',
                                    filtroEstado === 'todos'
                                        ? 'border-sacpa-marino bg-sacpa-marino text-white'
                                        : 'border-slate-200 bg-white text-slate-700 hover:bg-slate-50',
                                )
                            "
                            @click="filtroEstado = 'todos'"
                        >
                            Todos ({{ profesores.length }})
                        </button>

                        <button
                            type="button"
                            :class="
                                cn(
                                    'cursor-pointer rounded-lg border px-3 py-1 text-xs font-semibold transition',
                                    filtroEstado === 'actualizados'
                                        ? 'border-emerald-600 bg-emerald-600 text-white'
                                        : 'border-slate-200 bg-white text-slate-700 hover:bg-slate-50',
                                )
                            "
                            @click="filtroEstado = 'actualizados'"
                        >
                            Actualizados ({{ totalActualizados }})
                        </button>

                        <button
                            type="button"
                            :class="
                                cn(
                                    'cursor-pointer rounded-lg border px-3 py-1 text-xs font-semibold transition',
                                    filtroEstado === 'pendientes'
                                        ? 'border-red-600 bg-red-600 text-white'
                                        : 'border-slate-200 bg-white text-slate-700 hover:bg-slate-50',
                                )
                            "
                            @click="filtroEstado = 'pendientes'"
                        >
                            Pendientes ({{ totalPendientes }})
                        </button>
                    </div>

                    <a
                        :href="urlExcel"
                        class="inline-flex items-center gap-1.5 rounded-lg border border-emerald-700 bg-emerald-700 px-3 py-1.5 text-xs font-semibold text-white shadow-2xs transition hover:bg-emerald-800"
                    >
                        <SacpaIcono nombre="descargar" clase="size-3.5" />
                        <span>Descargar Excel</span>
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full border-collapse text-left text-xs">
                        <thead>
                            <tr
                                class="border-b border-slate-200 bg-slate-50 text-slate-700"
                            >
                                <th class="px-4 py-2.5 font-semibold">
                                    Nombre completo
                                </th>
                                <th class="px-4 py-2.5 font-semibold">RFC</th>
                                <th class="px-4 py-2.5 font-semibold">
                                    No. Trabajador UNAM
                                </th>
                                <th class="px-4 py-2.5 font-semibold">
                                    Última actualización
                                </th>
                                <th class="px-4 py-2.5 font-semibold">
                                    Estado
                                </th>
                                <th
                                    class="px-4 py-2.5 text-right font-semibold"
                                >
                                    Acción
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <tr
                                v-for="profesor in profesoresFiltrados"
                                :key="profesor.id"
                                class="hover:bg-slate-50/70"
                            >
                                <td
                                    class="px-4 py-2.5 font-medium text-slate-900"
                                >
                                    {{ profesor.nombre }}
                                </td>
                                <td
                                    class="px-4 py-2.5 font-mono text-slate-700"
                                >
                                    {{ profesor.rfc }}
                                </td>
                                <td class="px-4 py-2.5 text-slate-700">
                                    {{ profesor.numeroTrabajador }}
                                </td>
                                <td class="px-4 py-2.5 text-slate-700">
                                    {{ profesor.ultimaActualizacion }}
                                </td>
                                <td class="px-4 py-2.5">
                                    <span
                                        :class="
                                            cn(
                                                'inline-flex items-center rounded-full px-2.5 py-0.5 text-[11px] font-semibold',
                                                profesor.actualizado
                                                    ? 'bg-emerald-100 text-emerald-800'
                                                    : 'bg-red-100 text-red-800',
                                            )
                                        "
                                    >
                                        {{
                                            profesor.actualizado
                                                ? 'Actualizado'
                                                : 'Pendiente'
                                        }}
                                    </span>
                                </td>
                                <td class="px-4 py-2.5 text-right">
                                    <Link
                                        :href="`/admin/profesores/${profesor.id}/datos-personales`"
                                        class="font-semibold text-sacpa-azul hover:underline"
                                    >
                                        Consultar
                                    </Link>
                                </td>
                            </tr>

                            <tr v-if="!profesoresFiltrados.length">
                                <td
                                    colspan="6"
                                    class="px-4 py-6 text-center text-slate-500"
                                >
                                    No hay profesores en esta categoría.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </SistemaLayout>
</template>
