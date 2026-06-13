<script setup>

import AdminLayout from '../../Layouts/AdminLayout.vue';

defineOptions({
    layout: AdminLayout
});

const usuarios = [
    {
        nombre: 'Carlos Rodríguez',
        rol: 'Administrador',
        estado: 'Activo',
        correo: 'carlos@grancargo.com'
    },
    {
        nombre: 'Laura Martínez',
        rol: 'Supervisor',
        estado: 'Activo',
        correo: 'laura@grancargo.com'
    },
    {
        nombre: 'Andrés Gómez',
        rol: 'Operador',
        estado: 'Inactivo',
        correo: 'andres@grancargo.com'
    },
];

</script>

<template>

    <div class="space-y-8">

        <!-- Header -->
        <div class="flex items-center justify-between">

            <div>

                <h1 class="text-4xl font-bold text-slate-800">
                    Usuarios
                </h1>

                <p class="mt-2 text-slate-500">
                    Gestión de usuarios y permisos
                </p>

            </div>

            <button
                class="bg-slate-900 hover:bg-slate-800 text-white px-5 py-3 rounded-2xl"
            >
                Nuevo Usuario
            </button>

        </div>

        <!-- Tabla -->
        <div
            class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden"
        >

            <!-- Barra -->
            <div class="p-6 border-b border-slate-100 flex justify-between">

                <input
                    type="text"
                    placeholder="Buscar usuario..."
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
                            Nombre
                        </th>

                        <th class="text-left p-5 text-slate-500 font-semibold">
                            Correo
                        </th>

                        <th class="text-left p-5 text-slate-500 font-semibold">
                            Rol
                        </th>

                        <th class="text-left p-5 text-slate-500 font-semibold">
                            Estado
                        </th>

                        <th class="text-right p-5 text-slate-500 font-semibold">
                            Acciones
                        </th>

                    </tr>

                </thead>

                <tbody>

                    <tr
                        v-for="usuario in usuarios"
                        :key="usuario.correo"
                        class="border-t border-slate-100 hover:bg-slate-50"
                    >

                        <td class="p-5 font-semibold text-slate-700">
                            {{ usuario.nombre }}
                        </td>

                        <td class="p-5 text-slate-500">
                            {{ usuario.correo }}
                        </td>

                        <td class="p-5">

                            <span
                                class="bg-blue-100 text-blue-700 px-3 py-1 rounded-xl text-sm"
                            >
                                {{ usuario.rol }}
                            </span>

                        </td>

                        <td class="p-5">

                            <span
                                class="bg-emerald-100 text-emerald-700 px-3 py-1 rounded-xl text-sm"
                            >
                                {{ usuario.estado }}
                            </span>

                        </td>

                        <td class="p-5 text-right">

                            <button
                                class="text-blue-600 hover:text-blue-700"
                            >
                                Editar
                            </button>

                        </td>

                    </tr>

                </tbody>

            </table>

        </div>

    </div>

</template>