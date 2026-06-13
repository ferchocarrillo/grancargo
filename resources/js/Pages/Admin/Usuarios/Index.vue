<script setup>

import { Link, router } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'

defineOptions({
    layout: AdminLayout
})

defineProps({
    usuarios: Array
})

const desactivarUsuario = (usuario) => {

    if (
        !confirm(
            `¿Desea desactivar el usuario ${usuario.name}?`
        )
    ) {
        return
    }

    router.delete(
        route(
            'usuarios.destroy',
            usuario.id
        )
    )

}

</script>

<template>

    <div class="space-y-6">

        <div class="flex items-center justify-between">

            <div>

              <h1 class="text-3xl font-bold text-black">
                    Usuarios
                </h1>

                <p class="text-slate-500 mt-2">
                    Administración de usuarios y roles
                </p>

            </div>

            <Link :href="route('usuarios.create')" class="px-4 py-2 bg-blue-600 text-white rounded-lg">
                Nuevo Usuario
            </Link>

        </div>

        <div class="bg-slate-800 rounded-2xl overflow-hidden shadow">

            <table class="w-full">

                <thead class="bg-slate-700 text-slate-300">

                    <tr>

                        <th class="text-left p-4">
                            Nombre
                        </th>

                        <th class="text-left p-4">
                            Correo
                        </th>

                        <th class="text-left p-4">
                            Rol
                        </th>

                        <th class="text-left p-4">
                            Estado
                        </th>

                        <th class="text-left p-4">
                            Acciones
                        </th>

                    </tr>

                </thead>

                <tbody>

                    <tr v-for="usuario in usuarios" :key="usuario.id" class="border-t border-slate-700">

                        <td class="p-4 text-slate-200">
                            {{ usuario.name }}
                        </td>

                        <td class="p-4 text-slate-200">
                            {{ usuario.email }}
                        </td>

                        <td class="p-4 text-slate-200">
                            {{ usuario.rol }}
                        </td>

                        <td class="p-4">

                            <span v-if="usuario.activo" class="px-2 py-1 rounded bg-emerald-600 text-white text-xs">
                                Activo
                            </span>

                            <span v-else class="px-2 py-1 rounded bg-red-600 text-white text-xs">
                                Inactivo
                            </span>

                        </td>

                        <td class="p-4">

                            <div class="flex gap-4">

                                <Link :href="route(
                                    'usuarios.edit',
                                    usuario.id
                                )" class="text-blue-400 hover:text-blue-300">
                                    Editar
                                </Link>

                                <button @click="desactivarUsuario(usuario)" class="text-red-400 hover:text-red-300">
                                    Desactivar
                                </button>

                            </div>

                        </td>

                    </tr>

                </tbody>

            </table>

        </div>

    </div>

</template>