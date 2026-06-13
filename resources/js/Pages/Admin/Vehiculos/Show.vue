<script setup>
import { ref } from "vue";
import AdminLayout from "@/Layouts/AdminLayout.vue";
import { computed } from "vue";
import Dialog from "primevue/dialog";
import Button from "primevue/button";
import InputText from "primevue/inputtext";
import Textarea from "primevue/textarea";
import DatePicker from "primevue/datepicker";
import {
    tieneFechaExpedicion,
    tieneFechaVencimiento,
    textoFecha,
} from "@/Utils/documentos";

import {
    etiquetaFechaRenovacion
} from "@/Utils/documentos";

import { router } from '@inertiajs/vue3'
defineOptions({
    layout: AdminLayout,
});
import Swal from 'sweetalert2'

import Select from 'primevue/select'
const props = defineProps({
    vehiculo: Object,
});

const currentTab = ref("informacion");
const documentos = computed(() => {

    return [

        ...props.vehiculo.documentos.map((d) => ({
            ...d,
            categoria: "Vehículo",
        })),

        ...(props.vehiculo.conductor_activo?.documentos || []).map((d) => ({
            ...d,
            categoria: "Conductor",
        })),

        ...(props.vehiculo.propietario_activo?.documentos || []).map((d) => ({
            ...d,
            categoria: "Propietario",
        })),

    ].map((doc) => {

        const diasRestantes = doc.fecha_vencimiento
            ? Math.ceil(
                (
                    new Date(doc.fecha_vencimiento) -
                    new Date()
                ) /
                (1000 * 60 * 60 * 24)
            )
            : null;

        return {

            ...doc,

            dias_restantes: diasRestantes,

            estado_visual:
                diasRestantes === null
                    ? "Actualizada"
                    : diasRestantes < 0
                        ? "Vencida"
                        : diasRestantes <= 30
                            ? "Por vencer"
                            : "Vigente",

        };

    });

});
const documentosVencidos = computed(() => {
    return documentos.value.filter((doc) => {
        if (!doc.fecha_vencimiento) {
            return false;
        }

        return new Date(doc.fecha_vencimiento) < new Date();
    }).length;
});

const documentosVigentes = computed(() => {
    return documentos.value.filter((doc) => {
        if (!doc.fecha_vencimiento) {
            return doc.estado !== "faltante";
        }

        return new Date(doc.fecha_vencimiento) > new Date();
    }).length;
});

const documentosAlerta = computed(() => {
    return documentos.value.filter((doc) => {
        if (doc.estado === "faltante") {
            return true;
        }

        if (!doc.fecha_vencimiento) {
            return false;
        }

        const dias = Math.ceil(
            (new Date(doc.fecha_vencimiento) - new Date()) /
            (1000 * 60 * 60 * 24),
        );

        return dias <= 30;
    }).length;
});

const documentosPorVencer = computed(() => {
    return documentos.value.filter((doc) => {
        if (!doc.fecha_vencimiento) {
            return false;
        }

        const dias = Math.ceil(
            (new Date(doc.fecha_vencimiento) - new Date()) /
            (1000 * 60 * 60 * 24),
        );

        return dias >= 0 && dias <= 30;
    }).length;
});
function formatearFecha(fecha) {
    if (!fecha) {
        return "No aplica";
    }

    return new Date(fecha).toLocaleDateString("es-CO", {
        day: "2-digit",
        month: "2-digit",
        year: "numeric",
    });
}
function esImagen(archivo) {
    if (!archivo) {
        return false;
    }

    return [".jpg", ".jpeg", ".png", ".webp"].some((ext) =>
        archivo.toLowerCase().endsWith(ext),
    );
}

function urlArchivo(archivo) {
    return archivo ? `/${archivo}` : null;
}

const mostrarModalRenovacion = ref(false);

const documentoRenovar = ref(null);

const formularioRenovacion = ref({
    archivo: null,
    fecha_expedicion: null,
    fecha_vencimiento: null,
    motivo: "",
});

function abrirRenovacion(documento) {

    documentoRenovar.value = documento;

    previewRenovacion.value = null;

    formularioRenovacion.value = {
        archivo: null,
        fecha_expedicion: documento.fecha_expedicion,
        fecha_vencimiento: documento.fecha_vencimiento,
        motivo: "",
    };

    mostrarModalRenovacion.value = true;
}

const previewRenovacion = ref(null);
function cargarPreviewRenovacion(event) {

    const archivo = event.target.files[0];

    formularioRenovacion.value.archivo = archivo;

    if (!archivo) {

        previewRenovacion.value = null;

        return;
    }

    if (archivo.type.startsWith("image/")) {

        previewRenovacion.value =
            URL.createObjectURL(archivo);

    } else {

        previewRenovacion.value = "pdf";
    }
}


function guardarRenovacion() {


    const formData = new FormData();

    formData.append(
        'motivo',
        formularioRenovacion.value.motivo ?? ''
    );

    if (formularioRenovacion.value.fecha_expedicion) {

        const fechaExpedicion = new Date(
            formularioRenovacion.value.fecha_expedicion
        )
            .toISOString()
            .split('T')[0];

        formData.append(
            'fecha_expedicion',
            fechaExpedicion
        );
    }

    if (formularioRenovacion.value.fecha_vencimiento) {

        const fechaVencimiento = new Date(
            formularioRenovacion.value.fecha_vencimiento
        )
            .toISOString()
            .split('T')[0];

        formData.append(
            'fecha_vencimiento',
            fechaVencimiento
        );
    }

    if (formularioRenovacion.value.archivo) {

        formData.append(
            'archivo',
            formularioRenovacion.value.archivo
        );
    }

    router.post(
        '/renovar-documento/' + documentoRenovar.value.id,
        formData,
        {
            forceFormData: true,


            onSuccess: () => {

                mostrarModalRenovacion.value = false;

                Swal.fire({
                    icon: 'success',
                    title: 'Documento renovado',
                    text: 'La renovación fue registrada correctamente',
                    confirmButtonColor: '#2563eb',
                    timer: 2500,
                    showConfirmButton: false
                });

            }
        }


    );


}
const tallasCamisa = [
    'XS',
    'S',
    'M',
    'L',
    'XL',
    'XXL'
];

const tallasPantalon = [
    '28',
    '30',
    '32',
    '34',
    '36',
    '38',
    '40',
    '42',
    '44'
];

const tallasBotas = [
    '35',
    '36',
    '37',
    '38',
    '39',
    '40',
    '41',
    '42',
    '43',
    '44',
    '45',
    '46'
];
const mostrarModalConductor = ref(false);

const formularioConductor = ref({
    nombres: '',
    apellidos: '',
    cedula: '',
    celular: '',
    whatsapp: '',
    rh: '',
    fecha_cumpleanos: null,
    camisa: '',
    pantalon: '',
    botas: '',
    observaciones: '',
    foto_conductor: null
});
function editarConductor() {

    formularioConductor.value = {

        nombres:
            props.vehiculo.conductor_activo.nombres,

        apellidos:
            props.vehiculo.conductor_activo.apellidos,

        cedula:
            props.vehiculo.conductor_activo.cedula,
        celular:
            props.vehiculo.conductor_activo.celular,

        whatsapp:
            props.vehiculo.conductor_activo.whatsapp,

        rh:
            props.vehiculo.conductor_activo.rh,

        fecha_cumpleanos:
            props.vehiculo.conductor_activo.fecha_cumpleanos,

        camisa:
            props.vehiculo.conductor_activo.camisa,

        pantalon:
            props.vehiculo.conductor_activo.pantalon,

        botas:
            props.vehiculo.conductor_activo.botas,

        observaciones:
            props.vehiculo.conductor_activo.observaciones,

    };

    mostrarModalConductor.value = true;
}

const previewConductor = ref(null);

function cargarFotoConductor(event) {

    const archivo = event.target.files[0];

    if (!archivo) {
        return;
    }

    formularioConductor.value.foto_conductor = archivo;

    previewConductor.value =
        URL.createObjectURL(archivo);
}
function guardarConductor() {

    const formData = new FormData();

    formData.append(
        'nombres',
        formularioConductor.value.nombres ?? ''
    );

    formData.append(
        'apellidos',
        formularioConductor.value.apellidos ?? ''
    );
    formData.append(
        'cedula',
        formularioConductor.value.cedula ?? ''
    );
    formData.append(
        'celular',
        formularioConductor.value.celular ?? ''
    );

    formData.append(
        'whatsapp',
        formularioConductor.value.whatsapp ?? ''
    );

    formData.append(
        'rh',
        formularioConductor.value.rh ?? ''
    );

    formData.append(
        'camisa',
        formularioConductor.value.camisa ?? ''
    );

    formData.append(
        'pantalon',
        formularioConductor.value.pantalon ?? ''
    );

    formData.append(
        'botas',
        formularioConductor.value.botas ?? ''
    );

    formData.append(
        'observaciones',
        formularioConductor.value.observaciones ?? ''
    );

    if (formularioConductor.value.fecha_cumpleanos) {

        const fecha = new Date(
            formularioConductor.value.fecha_cumpleanos
        )
            .toISOString()
            .split('T')[0];

        formData.append(
            'fecha_cumpleanos',
            fecha
        );
    }

    if (formularioConductor.value.foto_conductor) {

        formData.append(
            'foto_conductor',
            formularioConductor.value.foto_conductor
        );
    }

    router.post(
        '/conductores/' +
        props.vehiculo.conductor_activo.id +
        '/actualizar',
        formData,
        {
            forceFormData: true,

            onSuccess: () => {

                mostrarModalConductor.value = false;

                Swal.fire({
                    icon: 'success',
                    title: 'Conductor actualizado',
                    text: 'Los datos fueron guardados correctamente.',
                    confirmButtonColor: '#10b981',
                    timer: 2500,
                    showConfirmButton: false
                });

            },

            onError: (errors) => {

                console.log(errors);

                Swal.fire({
                    icon: 'error',
                    title: 'Error de validación',
                    text: 'Verifica los datos ingresados.'
                });

            }
        }
    );

}


const mostrarModalPropietario = ref(false);

const formularioPropietario = ref({

    nombres: '',
    apellidos: '',
    cedula: '',
    lugar_expedicion: '',
    email: '',
    rh: '',
    fecha_cumpleanos: null,
    celular: '',
    whatsapp: '',
    observaciones: '',
    foto_propietario: null,

});

const previewPropietario = ref(null);

function editarPropietario() {

    formularioPropietario.value = {

        nombres:
            props.vehiculo.propietario_activo.nombres,

        apellidos:
            props.vehiculo.propietario_activo.apellidos,

        cedula:
            props.vehiculo.propietario_activo.cedula,

        lugar_expedicion:
            props.vehiculo.propietario_activo.lugar_expedicion,

        email:
            props.vehiculo.propietario_activo.email,

        rh:
            props.vehiculo.propietario_activo.rh,

        fecha_cumpleanos:
            props.vehiculo.propietario_activo.fecha_cumpleanos,

        celular:
            props.vehiculo.propietario_activo.celular,

        whatsapp:
            props.vehiculo.propietario_activo.whatsapp,

        observaciones:
            props.vehiculo.propietario_activo.observaciones,

        foto_propietario: null,

    };

    previewPropietario.value = null;

    mostrarModalPropietario.value = true;
}
function cargarFotoPropietario(event) {

    const archivo = event.target.files[0];

    if (!archivo) {
        return;
    }

    formularioPropietario.value.foto_propietario = archivo;

    previewPropietario.value =
        URL.createObjectURL(archivo);
}
function guardarPropietario() {

    const formData = new FormData();

    formData.append(
        'nombres',
        formularioPropietario.value.nombres ?? ''
    );

    formData.append(
        'apellidos',
        formularioPropietario.value.apellidos ?? ''
    );

    formData.append(
        'cedula',
        formularioPropietario.value.cedula ?? ''
    );

    formData.append(
        'lugar_expedicion',
        formularioPropietario.value.lugar_expedicion ?? ''
    );

    formData.append(
        'email',
        formularioPropietario.value.email ?? ''
    );

    formData.append(
        'rh',
        formularioPropietario.value.rh ?? ''
    );

    formData.append(
        'celular',
        formularioPropietario.value.celular ?? ''
    );

    formData.append(
        'whatsapp',
        formularioPropietario.value.whatsapp ?? ''
    );

    formData.append(
        'observaciones',
        formularioPropietario.value.observaciones ?? ''
    );

    if (formularioPropietario.value.fecha_cumpleanos) {

        const fecha = new Date(
            formularioPropietario.value.fecha_cumpleanos
        )
            .toISOString()
            .split('T')[0];

        formData.append(
            'fecha_cumpleanos',
            fecha
        );
    }

    if (formularioPropietario.value.foto_propietario) {

        formData.append(
            'foto_propietario',
            formularioPropietario.value.foto_propietario
        );
    }

    router.post(

        '/propietarios/' +
        props.vehiculo.propietario_activo.id +
        '/actualizar',

        formData,

        {
            forceFormData: true,

            onSuccess: () => {

                mostrarModalPropietario.value = false;

                Swal.fire({

                    icon: 'success',

                    title: 'Propietario actualizado',

                    text:
                        'Los datos fueron guardados correctamente.',

                    confirmButtonColor: '#10b981',

                    timer: 2500,

                    showConfirmButton: false

                });

            },

            onError: (errors) => {

                console.log(errors);

                Swal.fire({

                    icon: 'error',

                    title: 'Error de validación',

                    text:
                        'Verifica los datos ingresados.'

                });

            }

        }

    );

}
function irActualizarCedula() {

    const cedula = documentos.value.find(

        d => d.tipo_documento === 'cedula_conductor'

    );

    if (!cedula) {

        Swal.fire({
            icon: 'warning',
            title: 'Documento no encontrado'
        });

        return;
    }

    abrirRenovacion(cedula);

}
const historialCompleto = computed(() => {

    const conductor =
        props.vehiculo.conductor_activo?.auditorias || [];

    const propietario =
        props.vehiculo.propietario_activo?.auditorias || [];

    return [

        ...conductor.map(a => ({
            ...a,
            entidad: 'Conductor'
        })),

        ...propietario.map(a => ({
            ...a,
            entidad: 'Propietario'
        }))

    ].sort((a, b) =>

        new Date(b.fecha_cambio)
        - new Date(a.fecha_cambio)

    );

});
</script>

<template>
    <div class="space-y-6">
        <div class="bg-white rounded-3xl shadow-sm border border-slate-200 p-6">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
                <!-- FOTO -->

                <div class="lg:col-span-2">
                    <img v-if="vehiculo.imagen" :src="`/${vehiculo.imagen}`"
                        class="w-40 h-40 rounded-2xl object-cover border" />
                </div>

                <!-- INFORMACIÓN -->

                <div class="lg:col-span-7">
                    <h1 class="text-4xl font-bold text-slate-800">
                        {{ vehiculo.placa }}
                    </h1>

                    <p class="text-lg text-slate-500 mt-2">
                        {{ vehiculo.marca }}
                        -
                        {{ vehiculo.modelo }}
                    </p>

                    <p class="text-slate-600 mt-1">
                        {{ vehiculo.tipo_vehiculo }}
                    </p>

                    <div class="mt-4 inline-flex px-4 py-2 rounded-full bg-emerald-100 text-emerald-700 font-semibold">
                        {{ vehiculo.activo ? "ACTIVO" : "INACTIVO" }}
                    </div>
                </div>

                <!-- INDICADORES -->

                <div class="lg:col-span-3">
                    <div class="space-y-3">
                        <div class="flex justify-between items-center">
                            <span class="text-slate-500">
                                Documentos vencidos
                            </span>

                            <span class="font-bold text-red-600">
                                {{ documentosVencidos }}
                            </span>
                        </div>

                        <div class="flex justify-between items-center">
                            <span class="text-slate-500">
                                Próximos a vencer
                            </span>

                            <span class="font-bold text-amber-600">
                                {{ documentosPorVencer }}
                            </span>
                        </div>

                        <div class="flex justify-between items-center">
                            <span class="text-slate-500"> Vigentes </span>

                            <span class="font-bold text-emerald-600">
                                {{ documentosVigentes }}
                            </span>
                        </div>

                        <div class="flex justify-between items-center">
                            <span class="text-slate-500"> Alertas </span>

                            <span class="font-bold text-orange-600">
                                {{ documentosAlerta }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- CARD -->

        <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
            <!-- TABS -->

            <div class="border-b border-slate-200">
                <div class="flex flex-wrap">
                    <button @click="currentTab = 'informacion'" :class="[
                        'px-6 py-4 text-sm font-semibold transition',
                        currentTab === 'informacion'
                            ? 'border-b-2 border-emerald-600 text-emerald-600'
                            : 'text-slate-500 hover:text-slate-700',
                    ]">
                        Información
                    </button>

                    <button @click="currentTab = 'documentos'" :class="[
                        'px-6 py-4 text-sm font-semibold transition',
                        currentTab === 'documentos'
                            ? 'border-b-2 border-emerald-600 text-emerald-600'
                            : 'text-slate-500 hover:text-slate-700',
                    ]">
                        Documentos
                    </button>

                    <button @click="currentTab = 'conductor'" :class="[
                        'px-6 py-4 text-sm font-semibold transition',
                        currentTab === 'conductor'
                            ? 'border-b-2 border-emerald-600 text-emerald-600'
                            : 'text-slate-500 hover:text-slate-700',
                    ]">
                        Conductor
                    </button>

                    <button @click="currentTab = 'propietario'" :class="[
                        'px-6 py-4 text-sm font-semibold transition',
                        currentTab === 'propietario'
                            ? 'border-b-2 border-emerald-600 text-emerald-600'
                            : 'text-slate-500 hover:text-slate-700',
                    ]">
                        Propietario
                    </button>

                    <button @click="currentTab = 'historial'" :class="[
                        'px-6 py-4 text-sm font-semibold transition',
                        currentTab === 'historial'
                            ? 'border-b-2 border-emerald-600 text-emerald-600'
                            : 'text-slate-500 hover:text-slate-700',
                    ]">
                        Historial
                    </button>
                </div>
            </div>

            <!-- CONTENIDO -->

            <div class="p-8">
                <!-- INFORMACION -->

                <div v-if="currentTab === 'informacion'">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        <div>
                            <label class="text-sm text-slate-500">
                                Placa
                            </label>

                            <p class="font-semibold text-lg text-black">
                                {{ vehiculo.placa }}
                            </p>
                        </div>

                        <div>
                            <label class="text-sm text-slate-500">
                                Marca
                            </label>

                            <p class="font-semibold text-black">
                                {{ vehiculo.marca }}
                            </p>
                        </div>

                        <div>
                            <label class="text-sm text-slate-500">
                                Modelo
                            </label>

                            <p class="font-semibold text-black">
                                {{ vehiculo.modelo }}
                            </p>
                        </div>

                        <div>
                            <label class="text-sm text-slate-500"> Tipo </label>

                            <p class="font-semibold text-black">
                                {{ vehiculo.tipo_vehiculo }}
                            </p>
                        </div>

                        <div>
                            <label class="text-sm text-slate-500">
                                Estado
                            </label>

                            <p class="font-semibold text-black">
                                {{ vehiculo.activo ? "Activo" : "Inactivo" }}
                            </p>
                        </div>
                    </div>

                    <div class="mt-8">
                        <label class="text-sm text-slate-500">
                            Observaciones
                        </label>

                        <p class="mt-2 text-black font-bold">
                            {{ vehiculo.observaciones || "Sin observaciones" }}
                        </p>
                    </div>
                </div>

                <!-- DOCUMENTOS -->

                <div v-if="currentTab === 'documentos'">
                    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                        <div v-for="documento in documentos" :key="documento.id"
                            class="border rounded-3xl p-5 shadow-sm transition" :class="{
                                'border-red-300 bg-red-50':
                                    documento.estado_visual === 'Vencida',

                                'border-slate-300 bg-slate-50':
                                    documento.estado_visual === 'faltante',

                                'border-emerald-300 bg-emerald-50':
                                    documento.estado_visual === 'OK' ||
                                    documento.estado_visual === 'Actualizada',
                            }">
                            <!-- TITULO -->

                            <div class="flex justify-between gap-4">
                                <!-- DATOS -->

                                <div class="flex-1">
                                    <h3 class="text-lg font-bold text-slate-800">
                                        {{
                                            documento.tipo_documento
                                                .replaceAll("_", " ")
                                                .toUpperCase()
                                        }}
                                    </h3>

                                    <p class="text-sm text-slate-500 mt-1">
                                        {{ documento.categoria }}
                                    </p>
                                </div>

                                <!-- MINIATURA -->

                                <div class="w-24 h-24 flex-shrink-0">
                                    <img v-if="
                                        documento.archivo &&
                                        esImagen(documento.archivo)
                                    " :src="urlArchivo(documento.archivo)"
                                        class="w-full h-full object-cover rounded-xl border" />

                                    <div v-else
                                        class="w-full h-full rounded-xl border bg-slate-100 flex items-center justify-center text-slate-500 text-xs font-semibold">
                                        {{
                                            documento.archivo
                                                ? "PDF"
                                                : "SIN ARCHIVO"
                                        }}
                                    </div>
                                </div>
                            </div>

                            <!-- ESTADO -->

                            <div class="mt-4">
                                <span class="px-3 py-1 rounded-full text-xs font-semibold" :class="{
                                    'bg-red-100 text-red-700':
                                        documento.estado_visual === 'Vencida',

                                    'bg-slate-200 text-slate-700':
                                        documento.estado_visual === 'faltante',

                                    'bg-emerald-100 text-emerald-700':
                                        documento.estado_visual === 'OK' ||
                                        documento.estado_visual === 'Actualizada',
                                }">
                                    {{ documento.estado_visual }}
                                </span>
                            </div>

                            <!-- FECHA -->

                            <div class="mt-4">

                                <p class="text-sm text-slate-500">
                                    {{ textoFecha(documento) }}
                                </p>

                                <p class="font-semibold text-slate-700">
                                    {{
                                        formatearFecha(
                                            documento.fecha_expedicion ??
                                            documento.fecha_vencimiento
                                        )
                                    }}
                                </p>

                            </div>
                            <div v-if="documento.dias_restantes !== null" class="mt-2">
                                <p class="text-sm text-slate-500">
                                    Vigencia
                                </p>

                                <p class="font-semibold" :class="{
                                    'text-red-600':
                                        documento.dias_restantes < 0,

                                    'text-amber-600':
                                        documento.dias_restantes >= 0 &&
                                        documento.dias_restantes <= 30,

                                    'text-emerald-600':
                                        documento.dias_restantes > 30
                                }">
                                    {{ documento.dias_restantes }} días
                                </p>
                            </div>
                            <!-- BOTONES -->

                            <div class="mt-6 flex gap-3">
                                <a v-if="documento.archivo" :href="`/${documento.archivo}`" target="_blank"
                                    class="px-4 py-2 rounded-xl bg-blue-600 text-white text-sm">
                                    Ver
                                </a>

                                <button @click="abrirRenovacion(documento)"
                                    class="px-4 py-2 rounded-xl bg-emerald-600 text-white text-sm">
                                    Renovar
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <Dialog v-model:visible="mostrarModalRenovacion" modal :header="tieneFechaVencimiento(documentoRenovar)
                    ? 'Renovar documento'
                    : 'Actualizar documento'
                    " :style="{ width: '600px' }">
                    <div class="space-y-4">

                        <div>
                            <label class="font-medium">
                                Documento
                            </label>

                            <InputText :model-value="documentoRenovar?.tipo_documento
                                ?.replaceAll('_', ' ')
                                ?.toUpperCase()
                                " disabled class="w-full" />
                        </div>

                        <div v-if="
                            documentoRenovar?.archivo &&
                            esImagen(documentoRenovar.archivo)
                        ">



                            <label class="font-medium block mb-2">
                                Documento actual
                            </label>

                            <img :src="urlArchivo(documentoRenovar.archivo)"
                                class="w-full max-h-64 object-contain border rounded-xl" />
                        </div>

                        <div v-else-if="documentoRenovar?.archivo">
                            <label class="font-medium block mb-2">
                                Documento actual
                            </label>

                            <div class="border rounded-xl p-6 text-center">
                                PDF actual
                            </div>
                        </div>
                        <div v-if="
                            etiquetaFechaRenovacion(
                                documentoRenovar?.tipo_documento
                            )
                        ">
                            <label class="font-medium">

                                {{
                                    etiquetaFechaRenovacion(
                                        documentoRenovar?.tipo_documento
                                    )
                                }}

                            </label>

                            <DatePicker v-model="formularioRenovacion.fecha_expedicion
                                " showIcon class="w-full" />
                        </div>



                        <div>
                            <label class="font-medium">
                                Archivo nuevo
                            </label>

                            <input type="file" accept=".jpg,.jpeg,.png,.webp,.pdf" @change="cargarPreviewRenovacion" />
                        </div>

                        <div>
                            <label class="font-medium">
                                Motivo
                            </label>

                            <Textarea v-model="formularioRenovacion.motivo" rows="3" class="w-full" />
                        </div>
                        <div v-if="previewRenovacion">

                            <label class="font-medium block mb-2">
                                Nuevo documento
                            </label>

                            <img v-if="previewRenovacion !== 'pdf'" :src="previewRenovacion"
                                class="w-full max-h-64 object-contain border rounded-xl" />

                            <div v-else class="border rounded-xl p-6 text-center">
                                PDF seleccionado
                            </div>

                        </div>
                        <div class="flex justify-end gap-2">
                            <Button label="Cancelar" severity="secondary" @click="
                                mostrarModalRenovacion = false
                                " />

                            <Button label="Guardar" icon="pi pi-save" @click="guardarRenovacion" />
                        </div>

                    </div>
                </Dialog>





                <!-- CONDUCTOR -->

                <div v-if="currentTab === 'conductor'">


                    <div v-if="vehiculo.conductor_activo" class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                        <!-- FOTO -->

                        <div class="bg-slate-50 rounded-3xl border p-6 flex flex-col items-center">

                            <img v-if="vehiculo.conductor_activo.foto_conductor"
                                :src="`/${vehiculo.conductor_activo.foto_conductor}`"
                                class="w-48 h-48 rounded-2xl object-cover border" />

                            <div v-else
                                class="w-48 h-48 rounded-2xl border bg-slate-100 flex items-center justify-center">
                                Sin foto
                            </div>

                        </div>

                        <!-- INFORMACIÓN -->

                        <div class="lg:col-span-2">

                            <h2 class="text-2xl font-bold text-black mb-6">
                                {{
                                    vehiculo.conductor_activo.nombres
                                }}
                                {{
                                    vehiculo.conductor_activo.apellidos
                                }}
                            </h2>

                            <div class="grid md:grid-cols-2 gap-6">

                                <div>
                                    <label class="text-sm text-slate-500">
                                        Cédula
                                    </label>

                                    <p class="text-black font-semibold">
                                        {{
                                            vehiculo.conductor_activo.cedula
                                        }}
                                    </p>
                                </div>

                                <div>
                                    <label class="text-sm text-slate-500">
                                        Celular
                                    </label>

                                    <p class="text-black font-semibold">
                                        {{
                                            vehiculo.conductor_activo.celular
                                        }}
                                    </p>
                                </div>

                                <div>
                                    <label class="text-sm text-slate-500">
                                        WhatsApp
                                    </label>

                                    <p class="text-black font-semibold">
                                        {{
                                            vehiculo.conductor_activo.whatsapp
                                        }}
                                    </p>
                                </div>

                                <div>
                                    <label class="text-sm text-slate-500">
                                        RH
                                    </label>

                                    <p class="text-black font-semibold">
                                        {{
                                            vehiculo.conductor_activo.rh
                                        }}
                                    </p>
                                </div>

                                <div>
                                    <label class="text-sm text-slate-500">
                                        Fecha cumpleaños
                                    </label>

                                    <p class="text-black font-semibold">
                                        {{
                                            formatearFecha(
                                                vehiculo.conductor_activo.fecha_cumpleanos
                                            )
                                        }}
                                    </p>
                                </div>

                                <div>
                                    <label class="text-sm text-slate-500">
                                        Estado
                                    </label>

                                    <p class="text-black font-semibold" :class="vehiculo.conductor_activo.activo
                                        ? 'text-emerald-600'
                                        : 'text-red-600'
                                        ">
                                        {{
                                            vehiculo.conductor_activo.activo
                                                ? 'ACTIVO'
                                                : 'INACTIVO'
                                        }}
                                    </p>
                                </div>

                            </div>

                            <!-- DOTACIÓN -->

                            <div class="mt-8">

                                <h3 class="font-bold text-slate-700 mb-4">
                                    Dotación
                                </h3>

                                <div class="grid md:grid-cols-3 gap-4">

                                    <div class="bg-slate-50 rounded-xl p-4">
                                        <p class="text-sm text-slate-500">
                                            Camisa
                                        </p>

                                        <p class="font-semibold text-black">
                                            {{ vehiculo.conductor_activo.camisa || 'N/A' }}
                                        </p>
                                    </div>

                                    <div class="bg-slate-50 rounded-xl p-4">
                                        <p class="text-sm text-slate-500">
                                            Pantalón
                                        </p>

                                        <p class="font-semibold text-black">
                                            {{ vehiculo.conductor_activo.pantalon || 'N/A' }}
                                        </p>
                                    </div>

                                    <div class="bg-slate-50 rounded-xl p-4">
                                        <p class="text-sm text-slate-500">
                                            Botas
                                        </p>

                                        <p class="font-semibold text-black">
                                            {{ vehiculo.conductor_activo.botas || 'N/A' }}
                                        </p>
                                    </div>

                                </div>

                            </div>

                            <!-- OBSERVACIONES -->

                            <div class="mt-8">

                                <h3 class="font-bold text-slate-700 mb-2">
                                    Observaciones
                                </h3>

                                <p class="text-black font-semibold">
                                    {{
                                        vehiculo.conductor_activo.observaciones
                                        || 'Sin observaciones'
                                    }}
                                </p>

                            </div>

                            <!-- BOTONES -->

                            <div class="mt-8 flex flex-wrap gap-3">

                                <Button label="Editar Datos" icon="pi pi-pencil" severity="warning"
                                    @click="editarConductor" />

                                <Button label="Actualizar Cédula" icon="pi pi-id-card" severity="info"
                                    @click="irActualizarCedula" />

                            </div>

                        </div>

                    </div>


                </div>
                <Dialog v-model:visible="mostrarModalConductor" modal header="Editar conductor"
                    :style="{ width: '900px' }">

                    <!-- DATOS PERSONALES -->

                    <h3 class="text-lg font-bold mb-4">
                        Datos personales
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                        <div>
                            <label class="font-medium">
                                Nombres
                            </label>

                            <InputText v-model="formularioConductor.nombres" class="w-full" />
                        </div>

                        <div>
                            <label class="font-medium">
                                Apellidos
                            </label>

                            <InputText v-model="formularioConductor.apellidos" class="w-full" />
                        </div>
                        <div>
                            <label class="font-medium">
                                Cédula
                            </label>

                            <InputText v-model="formularioConductor.cedula" maxlength="10" class="w-full" @input="
                                formularioConductor.cedula =
                                formularioConductor.cedula
                                    .replace(/\D/g, '')
                                    .slice(0, 10)
                                " />
                        </div>

                    </div>

                    <!-- CONTACTO -->

                    <h3 class="text-lg font-bold mt-6 mb-4">
                        Información de contacto
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                        <div>
                            <label class="font-medium">
                                Celular
                            </label>

                            <InputText v-model="formularioConductor.celular" maxlength="10" class="w-full" @input="
                                formularioConductor.celular =
                                formularioConductor.celular
                                    .replace(/\D/g, '')
                                    .slice(0, 10)
                                " />
                        </div>

                        <div>
                            <label class="font-medium">
                                WhatsApp
                            </label>

                            <InputText v-model="formularioConductor.whatsapp" maxlength="10" class="w-full" @input="
                                formularioConductor.whatsapp =
                                formularioConductor.whatsapp
                                    .replace(/\D/g, '')
                                    .slice(0, 10)
                                " />
                        </div>

                    </div>

                    <!-- INFORMACIÓN PERSONAL -->

                    <h3 class="text-lg font-bold mt-6 mb-4">
                        Información personal
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                        <div>
                            <label class="font-medium">
                                RH
                            </label>

                            <Select v-model="formularioConductor.rh" :options="[
                                'O+',
                                'O-',
                                'A+',
                                'A-',
                                'B+',
                                'B-',
                                'AB+',
                                'AB-'
                            ]" class="w-full" />
                        </div>

                        <div>
                            <label class="font-medium">
                                Fecha cumpleaños
                            </label>

                            <DatePicker v-model="formularioConductor.fecha_cumpleanos" showIcon class="w-full" />
                        </div>

                    </div>

                    <!-- FOTO -->

                    <h3 class="text-lg font-bold mt-6 mb-4">
                        Fotografía
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <!-- FOTO ACTUAL -->

                        <div>

                            <label class="font-medium block mb-2">
                                Foto actual
                            </label>

                            <img v-if="vehiculo.conductor_activo.foto_conductor"
                                :src="`/${vehiculo.conductor_activo.foto_conductor}`"
                                class="w-48 h-48 object-cover rounded-xl border" />

                            <div v-else class="w-48 h-48 border rounded-xl flex items-center justify-center">
                                Sin foto
                            </div>

                        </div>

                        <!-- FOTO NUEVA -->

                        <div>

                            <label class="font-medium block mb-2">
                                Nueva foto
                            </label>

                            <input type="file" accept=".jpg,.jpeg,.png,.webp" @change="cargarFotoConductor"
                                class="w-full" />

                            <img v-if="previewConductor" :src="previewConductor"
                                class="mt-4 w-48 h-48 object-cover rounded-xl border" />

                        </div>

                    </div>

                    <!-- DOTACIÓN -->

                    <h3 class="text-lg font-bold mt-6 mb-4">
                        Dotación
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                        <div>
                            <label class="font-medium">
                                Camisa
                            </label>

                            <Select v-model="formularioConductor.camisa" :options="tallasCamisa" class="w-full" />
                        </div>

                        <div>
                            <label class="font-medium">
                                Pantalón
                            </label>

                            <Select v-model="formularioConductor.pantalon" :options="tallasPantalon" class="w-full" />
                        </div>

                        <div>
                            <label class="font-medium">
                                Botas
                            </label>

                            <Select v-model="formularioConductor.botas" :options="tallasBotas" class="w-full" />
                        </div>

                    </div>

                    <!-- OBSERVACIONES -->

                    <h3 class="text-lg font-bold mt-6 mb-4">
                        Observaciones
                    </h3>

                    <Textarea v-model="formularioConductor.observaciones" rows="4" class="w-full" />

                    <!-- FOOTER -->

                    <template #footer>

                        <Button label="Cancelar" severity="secondary" @click="mostrarModalConductor = false" />

                        <Button label="Guardar" icon="pi pi-save" severity="success" @click="
                            console.log('CLICK GUARDAR');
                        guardarConductor();
                        " />

                    </template>

                </Dialog>
               <!-- PROPIETARIO -->

                <div v-if="currentTab === 'propietario'">

                    <div v-if="vehiculo.propietario_activo" class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                        <!-- FOTO -->

                        <div class="bg-white rounded-2xl shadow border p-6 flex flex-col items-center">

                            <img :src="vehiculo.propietario_activo.foto_propietario
                                    ? '/' + vehiculo.propietario_activo.foto_propietario
                                    : '/images/user-placeholder.png'
                                " class="w-40 h-40 rounded-full object-cover border-4 border-slate-200" />

                            <h3 class="mt-4 text-xl font-bold text-slate-800 text-center">
                                {{ vehiculo.propietario_activo.nombres }}
                                {{ vehiculo.propietario_activo.apellidos }}
                            </h3>

                            <p class="text-slate-500 text-sm">
                                Propietario actual
                            </p>

                          <button @click="editarPropietario()"
                                class="mt-4 px-4 py-2 bg-emerald-600 text-white rounded-lg">
                                Editar propietario
                            </button>
                           <Dialog v-model:visible="mostrarModalPropietario" modal header="Editar propietario"
                                :style="{ width: '900px' }">

                                <h3 class="text-lg font-bold mb-4">
                                    Datos personales
                                </h3>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                                    <div>
                                        <label class="font-medium">
                                            Nombres
                                        </label>

                                        <InputText v-model="formularioPropietario.nombres" class="w-full" />
                                    </div>

                                    <div>
                                        <label class="font-medium">
                                            Apellidos
                                        </label>

                                        <InputText v-model="formularioPropietario.apellidos" class="w-full" />
                                    </div>

                                    <div>
                                        <label class="font-medium">
                                            Cédula
                                        </label>

                                        <InputText v-model="formularioPropietario.cedula" maxlength="10"
                                            class="w-full" />
                                    </div>

                                    <div>
                                        <label class="font-medium">
                                            Lugar expedición
                                        </label>

                                        <InputText v-model="formularioPropietario.lugar_expedicion" class="w-full" />
                                    </div>

                                </div>

                                <h3 class="text-lg font-bold mt-6 mb-4">
                                    Contacto
                                </h3>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                                    <div>
                                        <label class="font-medium">
                                            Email
                                        </label>

                                        <InputText v-model="formularioPropietario.email" class="w-full" />
                                    </div>

                                    <div>
                                        <label class="font-medium">
                                            Celular
                                        </label>

                                        <InputText v-model="formularioPropietario.celular" maxlength="10" class="w-full" />
                                    </div>

                                    <div>
                                        <label class="font-medium">
                                            WhatsApp
                                        </label>

                                        <InputText v-model="formularioPropietario.whatsapp" maxlength="10" class="w-full" />
                                    </div>

                                </div>

                                <h3 class="text-lg font-bold mt-6 mb-4">
                                    Información personal
                                </h3>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                                    <div>
                                        <label class="font-medium">
                                            RH
                                        </label>

                                        <Select v-model="formularioPropietario.rh" :options="[
                                            'O+',
                                            'O-',
                                            'A+',
                                            'A-',
                                            'B+',
                                            'B-',
                                            'AB+',
                                            'AB-'
                                        ]" class="w-full" />
                                    </div>

                                    <div>
                                        <label class="font-medium">
                                            Fecha cumpleaños
                                        </label>

                                        <DatePicker v-model="formularioPropietario.fecha_cumpleanos" showIcon
                                            class="w-full" />
                                    </div>

                                </div>

                                <h3 class="text-lg font-bold mt-6 mb-4">
                                    Fotografía
                                </h3>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                                    <div>

                                        <label class="font-medium block mb-2">
                                            Foto actual
                                        </label>

                                        <img v-if="vehiculo.propietario_activo.foto_propietario"
                                            :src="`/${vehiculo.propietario_activo.foto_propietario}`"
                                            class="w-48 h-48 object-cover rounded-xl border" />

                                    </div>

                                    <div>

                                        <label class="font-medium block mb-2">
                                            Nueva foto
                                        </label>

                                        <input type="file" accept=".jpg,.jpeg,.png,.webp"
                                            @change="cargarFotoPropietario" />

                                        <img v-if="previewPropietario" :src="previewPropietario"
                                            class="mt-4 w-48 h-48 object-cover rounded-xl border" />

                                    </div>

                                </div>

                                <h3 class="text-lg font-bold mt-6 mb-4">
                                    Observaciones
                                </h3>

                                <Textarea v-model="formularioPropietario.observaciones" rows="4" class="w-full" />

                                <template #footer>

                                    <Button label="Cancelar" severity="secondary"
                                        @click="mostrarModalPropietario = false" />

                                    <Button label="Guardar" icon="pi pi-save" severity="success"
                                        @click="guardarPropietario" />

                                </template>

                            </Dialog>
                        </div>

                        <!-- DATOS -->

                        <div class="lg:col-span-2">

                            <div class="bg-white rounded-2xl shadow border p-6">

                                <h2 class="text-lg font-bold text-slate-800 mb-6">
                                    Información del propietario
                                </h2>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                                    <div>
                                        <label class="text-xs uppercase text-slate-500">
                                            Nombres
                                        </label>

                                        <div class="font-medium text-slate-800">
                                            {{
                                                vehiculo.propietario_activo.nombres
                                            }}
                                        </div>
                                    </div>

                                    <div>
                                        <label class="text-xs uppercase text-slate-500">
                                            Apellidos
                                        </label>

                                        <div class="font-medium text-slate-800">
                                            {{
                                                vehiculo.propietario_activo.apellidos
                                            }}
                                        </div>
                                    </div>

                                    <div>
                                        <label class="text-xs uppercase text-slate-500">
                                            Cédula
                                        </label>

                                        <div class="font-medium text-slate-800">
                                            {{
                                                vehiculo.propietario_activo.cedula
                                            }}
                                        </div>
                                    </div>

                                    <div>
                                        <label class="text-xs uppercase text-slate-500">
                                            Lugar expedición
                                        </label>

                                        <div class="font-medium text-slate-800">
                                            {{
                                                vehiculo.propietario_activo
                                                    .lugar_expedicion || '-'
                                            }}
                                        </div>
                                    </div>

                                    <div>
                                        <label class="text-xs uppercase text-slate-500">
                                            Email
                                        </label>

                                        <div class="font-medium text-slate-800">
                                            {{
                                                vehiculo.propietario_activo.email || '-'
                                            }}
                                        </div>
                                    </div>

                                    <div>
                                        <label class="text-xs uppercase text-slate-500">
                                            RH
                                        </label>

                                        <div class="font-medium text-slate-800">
                                            {{
                                                vehiculo.propietario_activo.rh || '-'
                                            }}
                                        </div>
                                    </div>

                                    <div>
                                        <label class="text-xs uppercase text-slate-500">
                                            Fecha cumpleaños
                                        </label>

                                        <div class="font-medium text-slate-800">
                                            {{
                                                vehiculo.propietario_activo
                                                    .fecha_cumpleanos || '-'
                                            }}
                                        </div>
                                    </div>

                                    <div>
                                        <label class="text-xs uppercase text-slate-500">
                                            Celular
                                        </label>

                                        <div class="font-medium text-slate-800">
                                            {{
                                                vehiculo.propietario_activo.celular || '-'
                                            }}
                                        </div>
                                    </div>

                                    <div>
                                        <label class="text-xs uppercase text-slate-500">
                                            WhatsApp
                                        </label>

                                        <div class="font-medium text-slate-800">
                                            {{
                                                vehiculo.propietario_activo.whatsapp || '-'
                                            }}
                                        </div>
                                    </div>

                                </div>

                                <div class="mt-6">

                                    <label class="text-xs uppercase text-slate-500">
                                        Observaciones
                                    </label>

                                    <div class="mt-2 p-4 rounded-xl bg-slate-50 text-slate-700">
                                        {{
                                            vehiculo.propietario_activo
                                                .observaciones || 'Sin observaciones'
                                        }}
                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                    <div v-else class="bg-yellow-50 border border-yellow-200 rounded-xl p-6 text-yellow-800">
                        Este vehículo no tiene propietario asignado.
                    </div>

                </div>



               <!-- HISTORIAL -->

                <div v-if="currentTab === 'historial'">

                    <div class="relative border-l-4 border-emerald-500 ml-4">

                        <div v-for="auditoria in historialCompleto" :key="auditoria.id"
                            class="mb-8 ml-6 relative">

                            <!-- PUNTO -->

                            <div
                                class="absolute -left-[34px] top-1 w-5 h-5 rounded-full bg-emerald-500 border-4 border-white shadow">
                            </div>

                            <!-- TARJETA -->

                            <div
                                class="bg-white border border-slate-200 rounded-2xl p-4 shadow-sm hover:shadow-md transition">

                                <div class="flex justify-between items-start">

                                    <div>

                                      <h3 class="font-bold text-slate-800">
                                            {{ auditoria.entidad }}
                                        </h3>

                                        <p class="text-sm text-slate-500">
                                            {{ auditoria.accion }}
                                        </p>

                                    </div>

                                    <span class="text-xs text-slate-500">
                                        {{
                                            new Date(
                                                auditoria.fecha_cambio
                                            ).toLocaleString('es-CO')
                                        }}
                                    </span>

                                </div>

                                <div class="mt-3">

                                    <details>

                                        <summary class="cursor-pointer text-emerald-600 font-medium">
                                            Ver cambios
                                        </summary>

                                        <div class="mt-4 space-y-3">

                                            <div v-for="(valor, campo) in auditoria.datos_nuevos" :key="campo"
                                                class="bg-slate-50 rounded-xl p-3">

                                                <div class="font-semibold text-slate-700 capitalize">
                                                    {{ campo }}
                                                </div>

                                                <div class="grid grid-cols-2 gap-4 mt-2">

                                                    <div>

                                                        <div class="text-xs text-red-500 uppercase">
                                                            Antes
                                                        </div>

                                                      <div v-if="
                                                            campo === 'foto_conductor' ||
                                                            campo === 'foto_propietario'
                                                        ">

                                                            <img v-if="
                                                                auditoria
                                                                    .datos_anteriores?.[
                                                                campo
                                                                ]
                                                            " :src="`/${auditoria
                .datos_anteriores?.[
            campo
            ]
            }`" class="w-32 h-32 object-cover rounded-xl border" />

                                                            <span v-else>
                                                                Sin foto
                                                            </span>

                                                        </div>

                                                        <div v-else class="text-slate-700">
                                                            {{
                                                                auditoria
                                                            .datos_anteriores?.[
                                                            campo
                                                            ] ?? '-'
                                                            }}
                                                        </div>

                                                    </div>

                                                  <div v-if="
                                                        campo === 'foto_conductor' ||
                                                        campo === 'foto_propietario'
                                                    ">

                                                        <img v-if="valor" :src="`/${valor}`"
                                                            class="w-32 h-32 object-cover rounded-xl border" />

                                                        <span v-else>
                                                            Sin foto
                                                        </span>

                                                    </div>

                                                    <div v-else class="text-slate-700">
                                                        {{ valor }}
                                                    </div>

                                                </div>

                                            </div>

                                        </div>

                                    </details>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>
            </div>
        </div>
    </div>
</template>
