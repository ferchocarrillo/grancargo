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
                    Nuevo Registro
                </h1>

                <p class="mt-2 text-slate-500">
                    Captura de información operativa
                </p>

            </div>

            <div
                class="bg-amber-100 text-amber-700 px-4 py-2 rounded-2xl text-sm font-semibold"
            >
                Pendiente sincronización
            </div>

        </div>

        <!-- Formulario -->
        <div
            class="bg-white rounded-3xl shadow-sm border border-slate-100 p-8"
        >

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <!-- Tipo -->
                <div>

                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Tipo de operación
                    </label>

                    <select
                        class="w-full rounded-2xl border border-slate-300 px-4 py-3"
                    >
                        <option>Seleccione</option>
                        <option>Registro Operativo</option>
                        <option>Inspección</option>
                        <option>Novedad</option>
                    </select>

                </div>

                <!-- Responsable -->
                <div>

                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Responsable
                    </label>

                    <input
                        type="text"
                        placeholder="Nombre responsable"
                        class="w-full rounded-2xl border border-slate-300 px-4 py-3"
                    />

                </div>

                <!-- Ciudad -->
                <div>

                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Ciudad
                    </label>

                    <input
                        type="text"
                        placeholder="Ciudad"
                        class="w-full rounded-2xl border border-slate-300 px-4 py-3"
                    />

                </div>

                <!-- Prioridad -->
                <div>

                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Prioridad
                    </label>

                    <select
                        class="w-full rounded-2xl border border-slate-300 px-4 py-3"
                    >
                        <option>Baja</option>
                        <option>Media</option>
                        <option>Alta</option>
                    </select>

                </div>

            </div>

            <!-- Observaciones -->
            <div class="mt-6">

                <label class="block text-sm font-semibold text-slate-700 mb-2">
                    Observaciones
                </label>

                <textarea
                    rows="6"
                    placeholder="Ingrese observaciones..."
                    class="w-full rounded-2xl border border-slate-300 px-4 py-3"
                ></textarea>

            </div>

            <!-- Adjuntos -->
            <div class="mt-6">

                <label class="block text-sm font-semibold text-slate-700 mb-2">
                    Adjuntos
                </label>

                <div
                    class="border-2 border-dashed border-slate-300 rounded-3xl p-10 text-center"
                >

                    <p class="text-slate-500">
                        Arrastre archivos aquí o haga clic para cargar
                    </p>

                </div>

            </div>

            <!-- Estado -->
            <div
                class="mt-8 bg-slate-50 border border-slate-200 rounded-3xl p-6"
            >

                <h3 class="text-lg font-bold text-slate-800">
                    Estado de sincronización
                </h3>

                <div class="mt-4 grid md:grid-cols-3 gap-6">

                    <div>

                        <p class="text-sm text-slate-400">
                            Estado
                        </p>

                        <p class="font-semibold text-amber-600">
                            Pendiente
                        </p>

                    </div>

                    <div>

                        <p class="text-sm text-slate-400">
                            Último guardado
                        </p>

                        <p class="font-semibold text-slate-700">
                            Hace 1 minuto
                        </p>

                    </div>

                    <div>

                        <p class="text-sm text-slate-400">
                            Conectividad
                        </p>

                        <p class="font-semibold text-emerald-600">
                            En línea
                        </p>

                    </div>

                </div>

            </div>

            <!-- Botones -->
            <div class="mt-8 flex justify-end gap-4">

                <button
                    class="border border-slate-300 px-6 py-3 rounded-2xl"
                >
                    Guardar borrador
                </button>

                <button
                    class="bg-slate-900 hover:bg-slate-800 text-white px-6 py-3 rounded-2xl"
                >
                    Enviar registro
                </button>

            </div>

        </div>

    </div>

</template>