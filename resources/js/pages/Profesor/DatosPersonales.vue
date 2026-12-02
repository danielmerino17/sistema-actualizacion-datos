<script setup lang="ts">
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import AvisoActualizacion from '@/components/sacpa/AvisoActualizacion.vue';
import CampoSeleccion from '@/components/sacpa/CampoSeleccion.vue';
import CampoTexto from '@/components/sacpa/CampoTexto.vue';
import DialogoConfirmacion from '@/components/sacpa/DialogoConfirmacion.vue';
import PanelFormulario from '@/components/sacpa/PanelFormulario.vue';
import SacpaBoton from '@/components/sacpa/SacpaBoton.vue';
import SacpaIcono from '@/components/sacpa/SacpaIcono.vue';
import TablaSacpa from '@/components/sacpa/TablaSacpa.vue';
import SistemaLayout from '@/layouts/SistemaLayout.vue';
import { pestanasProfesor } from '@/lib/pestanasProfesor';
import type {
    ColumnaTabla,
    DatosProfesor,
    OpcionSeleccion,
} from '@/types/sacpa';

type ContactoPersonal = {
    id: number;
    tipoId: number;
    medio: string;
    descripcion: string;
    esPrincipal: boolean;
    fecha: string;
};

const props = defineProps<{
    profesor: DatosProfesor;
    contactos: ContactoPersonal[];
    tiposContacto: OpcionSeleccion[];
    ultimaActualizacion: string | null;
    requiereActualizacion: boolean;
    rutaProfesor: string;
    esAdministrador: boolean;
}>();

const pestanas = pestanasProfesor('personales', props.rutaProfesor);
const rutaBase = `${props.rutaProfesor}/datos-personales`;

function descargarExcel(): void {
    window.location.href = `${rutaBase}/excel`;
}

const columnas: ColumnaTabla[] = [
    { clave: 'medio', titulo: 'Medio' },
    { clave: 'descripcion', titulo: 'Datos de contacto' },
    { clave: 'tipoUso', titulo: 'Tipo de uso' },
    { clave: 'fecha', titulo: 'Última fecha de actualización' },
];

const filas = computed(() =>
    props.contactos.map((contacto) => ({
        ...contacto,
        tipoUso: contacto.esPrincipal ? 'Principal' : 'Secundario',
    })),
);

const opcionesUso: OpcionSeleccion[] = [
    { valor: 1, texto: 'Principal' },
    { valor: 0, texto: 'Secundario' },
];

// ----- Formulario de alta / edición -----
const mostrandoFormulario = ref(false);
const editando = ref<ContactoPersonal | null>(null);

const form = useForm<{
    tipo_contacto: number | string | null;
    descripcion: string;
    es_principal: number | string | null;
}>({
    tipo_contacto: null,
    descripcion: '',
    es_principal: null,
});

const tituloFormulario = computed(() =>
    editando.value
        ? 'Actualización de datos personales'
        : 'Registro de nuevos datos personales',
);

function abrirAlta(): void {
    editando.value = null;
    form.reset();
    form.clearErrors();
    mostrandoFormulario.value = true;
}

function abrirEdicion(contacto: ContactoPersonal): void {
    editando.value = contacto;
    form.clearErrors();
    form.tipo_contacto = contacto.tipoId;
    form.descripcion = contacto.descripcion;
    form.es_principal = contacto.esPrincipal ? 1 : 0;
    mostrandoFormulario.value = true;
}

function cerrarFormulario(): void {
    mostrandoFormulario.value = false;
    editando.value = null;
    form.reset();
    form.clearErrors();
}

function enviar(): void {
    const opciones = { preserveScroll: true, onSuccess: cerrarFormulario };

    if (editando.value) {
        form.put(`${rutaBase}/${editando.value.id}`, opciones);
    } else {
        form.post(rutaBase, opciones);
    }
}

// ----- Eliminar -----
const porEliminar = ref<ContactoPersonal | null>(null);
const eliminando = ref(false);

function eliminar(): void {
    if (!porEliminar.value) {
        return;
    }

    router.delete(`${rutaBase}/${porEliminar.value.id}`, {
        preserveScroll: true,
        onStart: () => (eliminando.value = true),
        onFinish: () => {
            eliminando.value = false;
            porEliminar.value = null;
        },
    });
}
</script>

<template>
    <Head title="Datos personales" />

    <SistemaLayout :pestanas="pestanas" :profesor="profesor">
        <Link
            v-if="esAdministrador"
            href="/admin"
            class="mb-3 inline-flex items-center gap-1.5 self-start text-sm font-medium text-sacpa-azul hover:underline"
        >
            <SacpaIcono nombre="regresar" clase="size-4" />
            Buscar otro profesor
        </Link>

        <div
            v-if="!mostrandoFormulario && requiereActualizacion"
            class="mb-3 w-full"
        >
            <AvisoActualizacion
                :ultima-actualizacion="ultimaActualizacion"
                class="w-full"
            />
        </div>

        <div
            v-if="!mostrandoFormulario"
            class="mb-4 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between lg:gap-6"
        >
            <div
                class="min-w-0 flex-1 rounded-xl border border-slate-200 bg-white px-5 py-3 text-xs leading-relaxed text-slate-600 shadow-2xs sm:text-sm"
            >
                <p>
                    Estimado docente: usted puede modificar su información
                    cuando lo considere necesario; con el fin de mantener los
                    registros actualizados, el sistema requiere una revisión de
                    datos con una periodicidad máxima de seis meses.
                </p>
                <p class="mt-1 font-medium text-slate-800">
                    Los datos registrados actualmente son los siguientes:
                </p>
            </div>

            <div class="flex shrink-0 flex-wrap items-center justify-end gap-3">
                <SacpaBoton icono="agregar" @click="abrirAlta">
                    Agregar
                </SacpaBoton>
                <SacpaBoton
                    v-if="esAdministrador"
                    variante="exito"
                    icono="descargar"
                    @click="descargarExcel"
                >
                    Descargar Excel
                </SacpaBoton>
            </div>
        </div>

        <div class="w-full">
            <PanelFormulario
                v-if="mostrandoFormulario"
                :titulo="tituloFormulario"
                :procesando="form.processing"
                @regresar="cerrarFormulario"
                @enviar="enviar"
            >
                <div class="grid gap-4 sm:grid-cols-2">
                    <CampoTexto
                        id="descripcion"
                        v-model="form.descripcion"
                        class="sm:col-span-2 sm:mx-auto sm:w-2/3"
                        etiqueta="Medio de contacto"
                        :maximo="50"
                        :error="form.errors.descripcion"
                    />
                    <CampoSeleccion
                        id="tipo-contacto"
                        v-model="form.tipo_contacto"
                        etiqueta="Tipo de medio"
                        :opciones="tiposContacto"
                        :error="form.errors.tipo_contacto"
                    />
                    <CampoSeleccion
                        id="es-principal"
                        v-model="form.es_principal"
                        etiqueta="Tipo de uso"
                        :opciones="opcionesUso"
                        :error="form.errors.es_principal"
                    />
                </div>
            </PanelFormulario>

            <TablaSacpa
                v-else
                :columnas="columnas"
                :filas="filas"
                clave-fila="id"
                :texto-vacio="
                    esAdministrador
                        ? 'Este profesor todavía no tiene datos de contacto registrados.'
                        : 'Todavía no has registrado datos de contacto. Usa el botón Agregar.'
                "
            >
                <template #celda-medio="{ fila }">
                    <span class="font-semibold text-slate-900">
                        {{ fila.medio }}
                    </span>
                </template>
                <template #celda-tipoUso="{ fila }">
                    <span
                        :class="[
                            'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium ring-1 ring-inset',
                            fila.esPrincipal
                                ? 'bg-blue-50 text-sacpa-azul ring-blue-200'
                                : 'bg-slate-100 text-slate-600 ring-slate-200',
                        ]"
                    >
                        {{ fila.tipoUso }}
                    </span>
                </template>
                <template #acciones="{ fila }">
                    <button
                        type="button"
                        class="inline-flex cursor-pointer items-center justify-center rounded-md p-1.5 text-slate-500 transition hover:bg-blue-50 hover:text-sacpa-azul"
                        :aria-label="`Editar ${fila.medio} ${fila.descripcion}`"
                        @click="abrirEdicion(fila)"
                    >
                        <SacpaIcono nombre="editar" clase="size-4" />
                    </button>
                    <button
                        type="button"
                        class="inline-flex cursor-pointer items-center justify-center rounded-md p-1.5 text-slate-500 transition hover:bg-red-50 hover:text-red-600"
                        :aria-label="`Eliminar ${fila.medio} ${fila.descripcion}`"
                        @click="porEliminar = fila"
                    >
                        <SacpaIcono nombre="eliminar" clase="size-4" />
                    </button>
                </template>
            </TablaSacpa>
        </div>

        <DialogoConfirmacion
            :abierto="porEliminar !== null"
            :procesando="eliminando"
            @cancelar="porEliminar = null"
            @aceptar="eliminar"
        >
            ¿Está seguro de que desea <strong>eliminar</strong> el registro
            seleccionado?
        </DialogoConfirmacion>
    </SistemaLayout>
</template>
