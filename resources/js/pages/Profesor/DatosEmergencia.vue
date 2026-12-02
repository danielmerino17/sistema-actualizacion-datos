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

type ContactoEmergencia = {
    id: number;
    numero: number;
    nombre: string;
    apellidoPaterno: string;
    apellidoMaterno: string | null;
    parentescoId: number;
    parentesco: string | null;
    celular: string | null;
    alterno: string | null;
    fecha: string | null;
};

const props = defineProps<{
    profesor: DatosProfesor;
    contactos: ContactoEmergencia[];
    parentescos: OpcionSeleccion[];
    ultimaActualizacion: string | null;
    requiereActualizacion: boolean;
    rutaProfesor: string;
    esAdministrador: boolean;
}>();

const pestanas = pestanasProfesor('emergencia', props.rutaProfesor);
const rutaBase = `${props.rutaProfesor}/datos-de-emergencia`;

function descargarExcel(): void {
    window.location.href = `${rutaBase}/excel`;
}

const columnas: ColumnaTabla[] = [
    { clave: 'numero', titulo: 'No.' },
    { clave: 'nombre', titulo: 'Nombre(s)' },
    { clave: 'apellidoPaterno', titulo: 'Apellido paterno' },
    { clave: 'apellidoMaterno', titulo: 'Apellido materno' },
    { clave: 'parentesco', titulo: 'Parentesco' },
    { clave: 'celular', titulo: 'Celular' },
    { clave: 'alterno', titulo: 'Tel. alterno' },
    { clave: 'fecha', titulo: 'Actualización' },
];

// ----- Formulario de alta / edición -----
const mostrandoFormulario = ref(false);
const editando = ref<ContactoEmergencia | null>(null);

const form = useForm<{
    nombre: string;
    apellido_paterno: string;
    apellido_materno: string;
    parentesco: number | string | null;
    telefono_celular: string;
    telefono_alterno: string;
}>({
    nombre: '',
    apellido_paterno: '',
    apellido_materno: '',
    parentesco: null,
    telefono_celular: '',
    telefono_alterno: '',
});

const tituloFormulario = computed(() =>
    editando.value
        ? 'Actualización de contacto de emergencia'
        : 'Nuevo contacto de emergencia',
);

function abrirAlta(): void {
    editando.value = null;
    form.reset();
    form.clearErrors();
    mostrandoFormulario.value = true;
}

function abrirEdicion(contacto: ContactoEmergencia): void {
    editando.value = contacto;
    form.clearErrors();
    form.nombre = contacto.nombre;
    form.apellido_paterno = contacto.apellidoPaterno;
    form.apellido_materno = contacto.apellidoMaterno ?? '';
    form.parentesco = contacto.parentescoId;
    form.telefono_celular = contacto.celular ?? '';
    form.telefono_alterno = contacto.alterno ?? '';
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
const porEliminar = ref<ContactoEmergencia | null>(null);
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
    <Head title="Datos de emergencia" />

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
            v-if="!mostrandoFormulario"
            class="mb-5 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between lg:gap-6"
        >
            <div
                class="min-w-0 flex-1 rounded-xl border border-slate-200 bg-white px-5 py-4 text-xs leading-relaxed text-slate-600 shadow-2xs sm:text-sm"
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
                <AvisoActualizacion
                    v-if="requiereActualizacion"
                    :ultima-actualizacion="ultimaActualizacion"
                />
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
                texto-aceptar="Guardar"
                @regresar="cerrarFormulario"
                @enviar="enviar"
            >
                <div class="grid gap-4 sm:grid-cols-2">
                    <CampoTexto
                        id="nombre"
                        v-model="form.nombre"
                        etiqueta="Nombre(s)"
                        :maximo="40"
                        :error="form.errors.nombre"
                    />
                    <CampoSeleccion
                        id="parentesco"
                        v-model="form.parentesco"
                        etiqueta="Parentesco"
                        :opciones="parentescos"
                        :error="form.errors.parentesco"
                    />
                    <CampoTexto
                        id="apellido-paterno"
                        v-model="form.apellido_paterno"
                        etiqueta="Apellido paterno"
                        :maximo="30"
                        :error="form.errors.apellido_paterno"
                    />
                    <CampoTexto
                        id="telefono-celular"
                        v-model="form.telefono_celular"
                        etiqueta="Teléfono (celular)"
                        tipo="tel"
                        :maximo="20"
                        :error="form.errors.telefono_celular"
                    />
                    <CampoTexto
                        id="apellido-materno"
                        v-model="form.apellido_materno"
                        etiqueta="Apellido materno"
                        :maximo="30"
                        :error="form.errors.apellido_materno"
                    />
                    <CampoTexto
                        id="telefono-alterno"
                        v-model="form.telefono_alterno"
                        etiqueta="Teléfono (alterno)"
                        tipo="tel"
                        :maximo="20"
                        :error="form.errors.telefono_alterno"
                    />
                </div>
            </PanelFormulario>

            <TablaSacpa
                v-else
                :columnas="columnas"
                :filas="contactos"
                clave-fila="id"
                compacta
                :texto-vacio="
                    esAdministrador
                        ? 'Este profesor todavía no tiene contactos de emergencia registrados.'
                        : 'Todavía no has registrado contactos de emergencia. Usa el botón Agregar.'
                "
            >
                <template #celda-apellidoMaterno="{ fila }">
                    {{ fila.apellidoMaterno ?? '—' }}
                </template>
                <template #celda-alterno="{ fila }">
                    {{ fila.alterno ?? '—' }}
                </template>
                <template #acciones="{ fila }">
                    <button
                        type="button"
                        class="inline-flex cursor-pointer items-center justify-center rounded-md p-1.5 text-slate-500 transition hover:bg-blue-50 hover:text-sacpa-azul"
                        :aria-label="`Editar a ${fila.nombre} ${fila.apellidoPaterno}`"
                        @click="abrirEdicion(fila)"
                    >
                        <SacpaIcono nombre="editar" clase="size-4" />
                    </button>
                    <button
                        type="button"
                        class="inline-flex cursor-pointer items-center justify-center rounded-md p-1.5 text-slate-500 transition hover:bg-red-50 hover:text-red-600"
                        :aria-label="`Eliminar a ${fila.nombre} ${fila.apellidoPaterno}`"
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
