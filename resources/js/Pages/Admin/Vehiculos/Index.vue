<script setup>
import { ref, computed } from 'vue'
import { FilterMatchMode } from '@primevue/core/api'

const filters = ref({

    global: {
        value: null,
        matchMode: FilterMatchMode.CONTAINS
    }

});
import AdminLayout from '@/Layouts/AdminLayout.vue'
import { Link } from '@inertiajs/vue3'
import Button from 'primevue/button'
import DataTable from 'primevue/datatable'
import Column from 'primevue/column'
import Tag from 'primevue/tag'
import Card from 'primevue/card'
import Dialog from 'primevue/dialog'
import Select from 'primevue/select'
import DatePicker from 'primevue/datepicker'
import InputText from 'primevue/inputtext';

defineOptions({
    layout: AdminLayout
})

const props = defineProps({

    vehiculos: Array,

    stats: Object,

    marcas: Array,

    tiposVehiculo: Array,

    propietarios: Array,

    conductores: Array,

});


const mostrarModalExportacion = ref(false);

const formularioExportacion = ref({

    tipo: 'vehiculos',

    placa: null,

    marca: null,

    tipo_vehiculo: null,

    propietario_id: null,

    conductor_id: null,

    estado: null,

    estado_documental: null,

    alertas: null,

    fecha_desde: null,

    fecha_hasta: null,

});
const tiposReporte = [

    {
        label: 'Vehículos',
        value: 'vehiculos'
    },

    {
        label: 'Documentos',
        value: 'documentos'
    },

    {
        label: 'Auditorías',
        value: 'auditorias'
    },

    {
        label: 'Historial de cambios',
        value: 'historial'
    },

];

const estadosVehiculo = [

    {
        label: 'Todos',
        value: null
    },

    {
        label: 'Activos',
        value: 'activo'
    },

    {
        label: 'Inactivos',
        value: 'inactivo'
    },

];
function exportarReporte() {

    const params = new URLSearchParams();

    Object.entries(
        formularioExportacion.value
    ).forEach(([key, value]) => {

        if (
            value !== null &&
            value !== '' &&
            value !== undefined
        ) {

            params.append(
                key,
                value
            );

        }

    });

    window.open(

        route('reportes.exportar') +
        '?' +
        params.toString(),

        '_blank'

    );

    limpiarFiltrosExportacion();

    mostrarModalExportacion.value = false;

}

function limpiarFiltrosExportacion() {

    formularioExportacion.value = {

        tipo: 'vehiculos',

        placa: null,

        marca: null,

        tipo_vehiculo: null,

        propietario_id: null,

        conductor_id: null,

        estado: null,

        estado_documental: null,

        alertas: null,

        fecha_desde: null,

        fecha_hasta: null,

    };

}
function cerrarModalExportacion() {

    limpiarFiltrosExportacion();

    mostrarModalExportacion.value = false;

}

const tiposAlerta = [

    {
        label: 'Todos',
        value: null
    },

    {
        label: 'Con alertas',
        value: 'CON_ALERTAS'
    },

    {
        label: 'Sin alertas',
        value: 'SIN_ALERTAS'
    },

    {
        label: 'Vencidos',
        value: 'VENCIDOS'
    },

    {
        label: 'Por vencer',
        value: 'POR_VENCER'
    }

];
const estadosDocumentales = [

    {
        label: 'Todos',
        value: null
    },

    {
        label: 'Documentación completa',
        value: 'COMPLETA'
    },

    {
        label: 'Documentación vencida',
        value: 'VENCIDA'
    },

    {
        label: 'Pendiente',
        value: 'FALTANTE'
    }

];

</script>

<template>
    <div class="flex justify-between items-center mb-5">

        <div>

            <h1 class="text-3xl font-bold text-gray-800">
                Gestión Vehicular
            </h1>

            <p class="text-gray-500">
                Administración documental y operativa
            </p>

        </div>

        <div class="flex gap-2">

            <Button label="Exportar" icon="pi pi-file-excel" severity="success"
                @click="mostrarModalExportacion = true" />

            <Link :href="route('vehiculos.create')">

                <Button label="Nuevo Vehículo" icon="pi pi-plus-circle" severity="warning" />

            </Link>

        </div>

    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">

        <!-- VEHÍCULOS -->
        <Card class="shadow">

            <template #content>

                <div class="flex justify-between items-center">

                    <div>

                        <span class="text-white-500 text-sm">
                            Vehículos Registrados
                        </span>

                        <h2 class="text-3xl font-bold">
                            {{ stats?.total ?? 0 }}
                        </h2>

                    </div>

                    <i class="pi pi-truck text-4xl text-cyan-500"></i>

                </div>

            </template>

        </Card>

        <!-- DOCUMENTACIÓN COMPLETA -->
        <Card class="shadow">

            <template #content>

                <div class="flex justify-between items-center">

                    <div>

                        <span class="text-white-500 text-sm">
                            Documentación Completa
                        </span>

                        <h2 class="text-3xl font-bold">
                            {{ stats?.documentacionCompleta ?? 0 }}
                        </h2>

                    </div>

                    <i class="pi pi-check-circle text-4xl text-green-500"></i>

                </div>

            </template>

        </Card>
       <Dialog v-model:visible="mostrarModalExportacion" modal header="Exportar información"
            :style="{ width: '700px' }" @hide="limpiarFiltrosExportacion">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

              <!-- TIPO REPORTE -->

                <div>

                    <label class="font-medium">
                        Tipo de reporte
                    </label>

                    <Select v-model="formularioExportacion.tipo" :options="tiposReporte" optionLabel="label"
                        optionValue="value" class="w-full" />

                </div>

                <!-- ESTADO -->

                <div>

                    <label class="font-medium">
                        Estado
                    </label>

                    <Select v-model="formularioExportacion.estado" :options="estadosVehiculo" optionLabel="label"
                        optionValue="value" class="w-full" />

                </div>

              <div>

                    <label class="font-medium">
                        Estado documental
                    </label>

                    <Select v-model="formularioExportacion.estado_documental" :options="estadosDocumentales"
                        optionLabel="label" optionValue="value" class="w-full" />

                </div>
               

                    <div>

                        <label class="font-medium">
                            Alertas
                        </label>

                        <Select v-model="formularioExportacion.alertas" :options="tiposAlerta" optionLabel="label"
                            optionValue="value" class="w-full" />

                    </div>

                
                <!-- PLACA -->

                <div>

                    <label class="font-medium">
                        Placa
                    </label>

                    <InputText v-model="formularioExportacion.placa" class="w-full" placeholder="Ej: SXS-496" />

                </div>

                <!-- MARCA -->

                <div>

                    <label class="font-medium">
                        Marca
                    </label>

                    <Select v-model="formularioExportacion.marca" :options="marcas" class="w-full" filter showClear
                        placeholder="Todas las marcas" />

                </div>

                <!-- TIPO VEHICULO -->

                <div>

                    <label class="font-medium">
                        Tipo vehículo
                    </label>

                    <Select v-model="formularioExportacion.tipo_vehiculo" :options="tiposVehiculo" class="w-full" filter
                        showClear placeholder="Todos los tipos" />

                </div>

                <!-- PROPIETARIO -->

                <div>

                    <label class="font-medium">
                        Propietario
                    </label>

                    <Select v-model="formularioExportacion.propietario_id" :options="propietarios" optionLabel="nombre"
                        optionValue="id" class="w-full" filter showClear placeholder="Todos los propietarios" />

                </div>

                <!-- CONDUCTOR -->

                <div>

                    <label class="font-medium">
                        Conductor
                    </label>

                    <Select v-model="formularioExportacion.conductor_id" :options="conductores" optionLabel="nombre"
                        optionValue="id" class="w-full" filter showClear placeholder="Todos los conductores" />

                </div>

                <!-- FECHA DESDE -->

                <div>

                    <label class="font-medium">
                        Fecha desde
                    </label>

                    <DatePicker v-model="formularioExportacion.fecha_desde" showIcon class="w-full" />

                </div>

                <!-- FECHA HASTA -->

                <div>

                    <label class="font-medium">
                        Fecha hasta
                    </label>

                    <DatePicker v-model="formularioExportacion.fecha_hasta" showIcon class="w-full" />

                </div>

            </div>

            <template #footer>

                <Button label="Cancelar" severity="secondary" @click="cerrarModalExportacion" />

                <Button label="Exportar" icon="pi pi-file-excel" severity="success" @click="exportarReporte" />

            </template>

        </Dialog>
        <!-- EN REVISIÓN -->
        <Card class="shadow">

            <template #content>

                <div class="flex justify-between items-center">

                    <div>

                        <span class="text-white-500 text-sm">
                            Con Documentos Vencidos
                        </span>

                        <h2 class="text-3xl font-bold">
                            {{ stats?.documentosVencidos ?? 0 }}
                        </h2>

                        <i class="pi pi-calendar-times text-4xl text-orange-500"></i>
                    </div>


                </div>

            </template>

        </Card>

        <!-- DOCUMENTOS FALTANTES -->
        <Card class="shadow">

            <template #content>

                <div class="flex justify-between items-center">

                    <div>

                        <span class="text-white-500 text-sm">
                            Documentos Faltantes
                        </span>

                        <h2 class="text-3xl font-bold">
                            {{ stats?.documentosFaltantes ?? 0 }}
                        </h2>

                    </div>

                    <i class="pi pi-times-circle text-4xl text-red-500"></i>

                </div>

            </template>

        </Card>

    </div>

    <Card class="shadow">

        <template #title>

            Listado General

        </template>

        <template #content>
            <!-- BUSCADOR -->

            <div class="flex justify-end mb-4">

                <IconField>

                    <InputIcon class="pi pi-search" />

                    <InputText v-model="filters.global.value" placeholder="Buscar placa, propietario o conductor..."
                        class="w-full md:w-80" />

                </IconField>

            </div>

            <!-- TABLA -->

            <DataTable :value="vehiculos" v-model:filters="filters" :globalFilterFields="[

                'placa',
                'marca',
                'modelo',

                'propietario_activo.nombres',
                'propietario_activo.apellidos',

                'conductor_activo.nombres',
                'conductor_activo.apellidos'

            ]" paginator :rows="15" :rowsPerPageOptions="[15, 25, 50, 100]" stripedRows showGridlines
                responsiveLayout="scroll" class="p-datatable-sm">

                <!-- PLACA -->

                <Column field="placa" header="Placa" sortable>

                    <template #body="{ data }">

                        <span class="font-bold text-primary">
                            {{ data.placa }}
                        </span>

                    </template>

                </Column>

                <!-- MARCA -->

                <Column field="marca" header="Marca" sortable />

                <!-- MODELO -->

                <Column field="modelo" header="Modelo" sortable />

                <!-- PROPIETARIO -->

                <Column header="Propietario" sortable sortField="propietario_activo.nombres">

                    <template #body="{ data }">

                        <span v-if="data.propietario_activo">

                            {{ data.propietario_activo.nombres }}
                            {{ data.propietario_activo.apellidos }}

                        </span>

                        <span v-else class="text-gray-400">

                            Sin propietario

                        </span>

                    </template>

                </Column>

                <!-- CONDUCTOR -->

                <Column header="Conductor Activo" sortable sortField="conductor_activo.nombres">

                    <template #body="{ data }">

                        <span v-if="data.conductor_activo">

                            {{ data.conductor_activo.nombres }}
                            {{ data.conductor_activo.apellidos }}

                        </span>

                        <span v-else class="text-gray-400">

                            Sin conductor

                        </span>

                    </template>

                </Column>

                <!-- ESTADO DOCUMENTAL -->

                <Column header="Estado Documental" sortable sortField="estado_documental">

                    <template #body="{ data }">

                        <Tag v-if="data.estado_documental === 'COMPLETA'" severity="success"
                            value="DOCUMENTACIÓN COMPLETA" />

                        <Tag v-else-if="data.estado_documental === 'EN REVISION'" severity="warning"
                            value="EN REVISIÓN" />

                        <Tag v-else-if="data.estado_documental === 'VENCIDA'" severity="danger"
                            value="DOCUMENTACIÓN VENCIDA" />

                        <Tag v-else severity="secondary" value="PENDIENTE" />

                    </template>

                </Column>

                <!-- ALERTAS -->

                <Column header="Alertas" sortable sortField="detalle_alertas">

                    <template #body="{ data }">

                        <div v-if="
                            data.detalle_alertas &&
                            data.detalle_alertas.length
                        ">

                            <div class="
                        inline-block
                        px-3
                        py-1
                        rounded-lg
                        text-sm
                        font-bold
                        mb-2
                    " :class="{
                        'bg-red-900 text-red-200':
                            data.detalle_alertas.some(
                                a => a.includes('VENCIDO')
                            ),

                        'bg-yellow-900 text-yellow-200':
                            !data.detalle_alertas.some(
                                a => a.includes('VENCIDO')
                            ) &&
                            data.detalle_alertas.some(
                                a => a.includes('POR VENCER')
                            ),

                        'bg-orange-900 text-orange-200':
                            data.detalle_alertas.some(
                                a => a.includes('FALTANTE')
                            )
                    }">

                                {{ data.detalle_alertas.length }}
                                ALERTA(S)

                            </div>

                            <div v-for="(
alerta,
    index
                    ) in data.detalle_alertas" :key="index" class="mb-1">

                                <div class="
                            inline-block
                            px-3
                            py-1
                            rounded-lg
                            text-sm
                            font-semibold
                        " :class="{

                            'bg-red-900 text-red-200 border border-red-700':
                                alerta.includes('VENCIDO'),

                            'bg-yellow-900 text-yellow-200 border border-yellow-700':
                                alerta.includes('POR VENCER'),

                            'bg-orange-900 text-orange-200 border border-orange-700':
                                alerta.includes('FALTANTE'),

                            'bg-gray-800 text-gray-200':
                                !alerta.includes('VENCIDO') &&
                                !alerta.includes('POR VENCER') &&
                                !alerta.includes('FALTANTE')

                        }">

                                    {{ alerta }}

                                </div>

                            </div>

                        </div>

                        <Tag v-else severity="success" value="SIN ALERTAS" />

                    </template>

                </Column>

                <!-- ESTADO -->

                <Column field="activo" header="Estado" sortable>

                    <template #body="{ data }">

                        <Tag v-if="data.activo" severity="success" value="ACTIVO" />

                        <Tag v-else severity="danger" value="INACTIVO" />

                    </template>

                </Column>

                <!-- ACCIONES -->

                <Column header="Acciones">

                    <template #body="{ data }">

                        <div class="flex gap-2">

                            <Link :href="route(
                                'vehiculos.show',
                                data.id
                            )">

                                <Button icon="pi pi-eye" severity="info" rounded text />

                            </Link>

                            <Link :href="route(
                                'vehiculos.edit',
                                data.id
                            )">

                                <Button icon="pi pi-pencil" severity="warning" rounded text />

                            </Link>

                        </div>

                    </template>

                </Column>

            </DataTable>

        </template>

    </Card>
</template>
