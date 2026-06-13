<script setup>

import AdminLayout from '../../Layouts/AdminLayout.vue';

defineOptions({
    layout: AdminLayout
});

</script>

<template>

    <div class="space-y-8">

        <!-- Header -->
        <div class="flex items-center justify-between">

            <div>

                <h1 class="text-4xl font-bold text-slate-800">
                    Reportes
                </h1>

                <p class="mt-2 text-slate-500">
                    Análisis y generación de reportes operativos
                </p>

            </div>

            <div class="flex gap-4">

                <button
                    class="border border-slate-300 px-5 py-3 rounded-2xl"
                >
                    Exportar Excel
                </button>

                <button
                    class="bg-slate-900 hover:bg-slate-800 text-white px-5 py-3 rounded-2xl"
                >
                    Exportar PDF
                </button>

            </div>

        </div>

        <!-- Filtros -->
        <div
            class="bg-white rounded-3xl shadow-sm border border-slate-100 p-6"
        >

            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">

                <input
                    type="date"
                    class="rounded-2xl border border-slate-300 px-4 py-3"
                />

                <input
                    type="date"
                    class="rounded-2xl border border-slate-300 px-4 py-3"
                />

                <select
                    class="rounded-2xl border border-slate-300 px-4 py-3"
                >
                    <option>Todos los estados</option>
                    <option>Sincronizado</option>
                    <option>Pendiente</option>
                </select>

                <button
                    class="bg-slate-900 text-white rounded-2xl px-4 py-3"
                >
                    Generar reporte
                </button>

            </div>

        </div>

        <!-- KPIs -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            <div
                class="bg-white rounded-3xl p-6 shadow-sm border border-slate-100"
            >

                <p class="text-slate-400">
                    Registros procesados
                </p>

                <h2 class="text-5xl font-bold mt-4 text-slate-800">
                    842
                </h2>

            </div>

            <div
                class="bg-white rounded-3xl p-6 shadow-sm border border-slate-100"
            >

                <p class="text-slate-400">
                    Sincronizaciones exitosas
                </p>

                <h2 class="text-5xl font-bold mt-4 text-emerald-600">
                    97%
                </h2>

            </div>

            <div
                class="bg-white rounded-3xl p-6 shadow-sm border border-slate-100"
            >

                <p class="text-slate-400">
                    Pendientes
                </p>

                <h2 class="text-5xl font-bold mt-4 text-amber-500">
                    7
                </h2>

            </div>

        </div>

        <!-- Gráfica mock -->
        <div
            class="bg-white rounded-3xl shadow-sm border border-slate-100 p-8"
        >

            <div class="flex items-center justify-between mb-8">

                <div>

                    <h3 class="text-2xl font-bold text-slate-800">
                        Tendencia Operativa
                    </h3>

                    <p class="text-slate-500 mt-1">
                        Últimos 30 días
                    </p>

                </div>

            </div>

            <!-- Mock Chart -->
            <div class="h-80 flex items-end gap-4">

                <div class="flex-1 bg-slate-200 rounded-t-3xl h-32"></div>
                <div class="flex-1 bg-slate-300 rounded-t-3xl h-52"></div>
                <div class="flex-1 bg-slate-400 rounded-t-3xl h-44"></div>
                <div class="flex-1 bg-slate-500 rounded-t-3xl h-72"></div>
                <div class="flex-1 bg-slate-600 rounded-t-3xl h-56"></div>
                <div class="flex-1 bg-slate-700 rounded-t-3xl h-64"></div>

            </div>

        </div>

    </div>

</template>