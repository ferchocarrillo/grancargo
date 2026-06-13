<script setup>

import AdminLayout from '../../Layouts/AdminLayout.vue'
import { Link } from '@inertiajs/vue3'

defineOptions({
    layout: AdminLayout
})

defineProps({
    kpis: Object,
    auditorias: Array
})

</script>

<template>

    <div class="space-y-8">

        <!-- ENCABEZADO -->
        <div>

            <h1 class="text-4xl font-bold text-slate-800">
                Dashboard Ejecutivo
            </h1>

            <p class="mt-2 text-slate-500">
                Estado general de la operación Gran Cargo SAS
            </p>

        </div>

        <!-- KPIs PRINCIPALES -->
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">

            <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-100">

                <p class="text-slate-400">
                    Vehículos Activos
                </p>

                <h2 class="text-5xl font-bold mt-4 text-slate-800">
                    {{ kpis.vehiculos }}
                </h2>

            </div>

            <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-100">

                <p class="text-slate-400">
                    Conductores Activos
                </p>

                <h2 class="text-5xl font-bold mt-4 text-slate-800">
                    {{ kpis.conductores }}
                </h2>

            </div>

            <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-100">

                <p class="text-slate-400">
                    Documentos Vencidos
                </p>

                <h2 class="text-5xl font-bold mt-4 text-red-500">
                    {{ kpis.documentos_vencidos }}
                </h2>

            </div>

            <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-100">

                <p class="text-slate-400">
                    Documentos por Vencer
                </p>

                <h2 class="text-5xl font-bold mt-4 text-amber-500">
                    {{ kpis.documentos_por_vencer }}
                </h2>

            </div>

        </div>

        <!-- SEGUNDA FILA -->
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">

            <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-100">

                <p class="text-slate-400">
                    Vehículos sin Conductor
                </p>

                <h2 class="text-5xl font-bold mt-4 text-red-500">
                    {{ kpis.vehiculos_sin_conductor }}
                </h2>

            </div>

            <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-100">

                <p class="text-slate-400">
                    Vehículos sin Propietario
                </p>

                <h2 class="text-5xl font-bold mt-4 text-red-500">
                    {{ kpis.vehiculos_sin_propietario }}
                </h2>

            </div>

            <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-100">

                <p class="text-slate-400">
                    Propietarios Activos
                </p>

                <h2 class="text-5xl font-bold mt-4 text-slate-800">
                    {{ kpis.propietarios }}
                </h2>

            </div>

            <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-100">

                <p class="text-slate-400">
                    Estado Operativo
                </p>

                <h2 class="text-3xl font-bold mt-6 text-emerald-500">
                    Normal
                </h2>

            </div>

        </div>

        <!-- PROGRAMACIONES Y EJECUCIONES -->
        <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">

            <!-- PROGRAMACIONES -->
            <div class="bg-white rounded-3xl p-8 shadow-sm border border-slate-100">

                <div class="flex items-center justify-between">

                    <h3 class="text-xl font-bold text-slate-800">
                        Programaciones Operativas
                    </h3>

                    <i class="pi pi-calendar text-slate-400 text-2xl"></i>

                </div>

                <div class="flex flex-col items-center justify-center py-12">

                    <i class="pi pi-calendar text-7xl text-slate-200"></i>

                    <p class="mt-6 text-slate-500 font-medium">
                        Módulo en construcción
                    </p>

                    <p class="text-sm text-slate-400 mt-2">
                        Próximamente se mostrarán las programaciones operativas
                    </p>

                </div>

            </div>

            <!-- EJECUCIONES -->
            <div class="bg-white rounded-3xl p-8 shadow-sm border border-slate-100">

                <div class="flex items-center justify-between">

                    <h3 class="text-xl font-bold text-slate-800">
                        Ejecuciones Operativas
                    </h3>

                    <i class="pi pi-truck text-slate-400 text-2xl"></i>

                </div>

                <div class="flex flex-col items-center justify-center py-12">

                    <i class="pi pi-truck text-7xl text-slate-200"></i>

                    <p class="mt-6 text-slate-500 font-medium">
                        Módulo en construcción
                    </p>

                    <p class="text-sm text-slate-400 mt-2">
                        Próximamente se mostrarán las ejecuciones operativas
                    </p>

                </div>

            </div>

        </div>

        <!-- AUDITORIAS -->
        <!-- AUDITORÍAS -->
        <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-100">

            <div class="flex items-center justify-between mb-6">

                <h3 class="text-xl font-bold text-slate-800">
                    Últimas Auditorías
                </h3>

                <i class="pi pi-history text-slate-400 text-xl"></i>

            </div>

            <div v-if="auditorias.length" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4">

                <div v-for="auditoria in auditorias.slice(0, 4)" :key="auditoria.id"
                    class="bg-slate-50 border border-slate-100 rounded-2xl p-4 hover:shadow-md transition">

                    <div class="flex items-start justify-between">

                        <i class="pi pi-check-circle text-emerald-500 text-lg"></i>

                        <span class="text-xs text-slate-400">
                            {{ auditoria.fecha_cambio }}
                        </span>

                    </div>

                    <p class="font-semibold text-slate-800 mt-3 line-clamp-2">
                        {{ auditoria.accion }}
                    </p>

                    <p v-if="auditoria.motivo" class="text-sm text-slate-500 mt-2 line-clamp-3">
                        {{ auditoria.motivo }}
                    </p>

                </div>

            </div>

            <div v-if="auditorias.length" class="mt-6 flex justify-center">

                <Link :href="route('auditorias.index')"
                    class="inline-flex items-center gap-2 text-blue-600 hover:text-blue-800 font-medium">

                Ver historial completo

                <i class="pi pi-arrow-right"></i>

                </Link>

            </div>

            <div v-else class="text-center py-10 text-slate-400">

                <i class="pi pi-history text-4xl mb-3 block"></i>

                No existen auditorías registradas

            </div>

        </div>

    </div>

</template>