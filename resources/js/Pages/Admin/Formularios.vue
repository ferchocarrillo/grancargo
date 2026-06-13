<script setup>

import AdminLayout from '../../Layouts/AdminLayout.vue';

defineOptions({
    layout: AdminLayout
});

const formularios = [
    {
        codigo: 'FRM-001',
        tipo: 'Registro Operativo',
        estado: 'Sincronizado',
        fecha: '2026-05-08',
    },
    {
        codigo: 'FRM-002',
        tipo: 'Inspección',
        estado: 'Pendiente',
        fecha: '2026-05-08',
    },
    {
        codigo: 'FRM-003',
        tipo: 'Novedad',
        estado: 'Sincronizado',
        fecha: '2026-05-07',
    },
];

</script>

<template>

    <div class="space-y-8">

        <!-- Header -->
        <div class="flex items-center justify-between">

            <div>

                <h1 class="text-4xl font-bold text-slate-800">
                    Formularios
                </h1>

                <p class="mt-2 text-slate-500">
                    Gestión y monitoreo de registros operativos
                </p>

            </div>

            <a
                href="/formularios/nuevo"
                class="bg-slate-900 hover:bg-slate-800 text-white px-6 py-3 rounded-2xl"
            >
                Nuevo Registro
            </a>

        </div>

        <!-- Tabla -->
        <div
            class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden"
        >

            <!-- Barra -->
            <div class="p-6 border-b border-slate-100 flex justify-between">

                <input
                    type="text"
                    placeholder="Buscar formulario..."
                    class="w-full md:w-80 rounded-2xl border border-slate-300 px-4 py-3"
                />

                <div class="flex gap-3">

                    <button
                        class="border border-slate-300 px-4 py-3 rounded-2xl"
                    >
                        Exportar Excel
                    </button>

                    <button
                        class="border border-slate-300 px-4 py-3 rounded-2xl"
                    >
                        Exportar PDF
                    </button>

                </div>

            </div>

            <!-- Tabla -->
            <table class="w-full">

                <thead class="bg-slate-50">

                    <tr>

                        <th class="text-left p-5 text-slate-500 font-semibold">
                            Código
                        </th>

                        <th class="text-left p-5 text-slate-500 font-semibold">
                            Tipo
                        </th>

                        <th class="text-left p-5 text-slate-500 font-semibold">
                            Estado
                        </th>

                        <th class="text-left p-5 text-slate-500 font-semibold">
                            Fecha
                        </th>

                        <th class="text-right p-5 text-slate-500 font-semibold">
                            Acciones
                        </th>

                    </tr>

                </thead>

                <tbody>

                    <tr
                        v-for="formulario in formularios"
                        :key="formulario.codigo"
                        class="border-t border-slate-100 hover:bg-slate-50"
                    >

                        <td class="p-5 font-semibold text-slate-700">
                            {{ formulario.codigo }}
                        </td>

                        <td class="p-5 text-slate-500">
                            {{ formulario.tipo }}
                        </td>

                        <td class="p-5">

                            <span
                                v-if="formulario.estado === 'Sincronizado'"
                                class="bg-emerald-100 text-emerald-700 px-3 py-1 rounded-xl text-sm"
                            >
                                {{ formulario.estado }}
                            </span>

                            <span
                                v-else
                                class="bg-amber-100 text-amber-700 px-3 py-1 rounded-xl text-sm"
                            >
                                {{ formulario.estado }}
                            </span>

                        </td>

                        <td class="p-5 text-slate-500">
                            {{ formulario.fecha }}
                        </td>

                        <td class="p-5 text-right">

                            <button
                                class="text-blue-600 hover:text-blue-700"
                            >
                                Ver detalle
                            </button>

                        </td>

                    </tr>

                </tbody>

            </table>

        </div>

    </div>

</template>