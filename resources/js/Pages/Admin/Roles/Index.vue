<script setup>

import AdminLayout from '@/Layouts/AdminLayout.vue'
import { Link } from '@inertiajs/vue3'

defineOptions({
    layout: AdminLayout
})

defineProps({
    roles: Array
})

</script>

<template>

    <div class="space-y-6">

        <div class="flex items-center justify-between">

            <div>

                <h1 class="text-3xl font-bold text-slate-800">
                    Roles
                </h1>

                <p class="text-slate-500 mt-2">
                    Administración de roles y permisos
                </p>

            </div>

        </div>

        <div class="bg-slate-800 rounded-2xl overflow-hidden shadow">

            <table class="w-full">

                <thead class="bg-slate-700 text-slate-300">

                    <tr>

                        <th class="text-left p-4">
                            Rol
                        </th>

                        <th class="text-left p-4">
                            Usuarios
                        </th>

                        <th class="text-left p-4">
                            Permisos
                        </th>

                        <th class="text-left p-4">
                            Acciones
                        </th>

                    </tr>

                </thead>

                <tbody>

                    <tr v-for="rol in roles" :key="rol.id" class="border-t border-slate-700">

                        <td class="p-4 text-slate-200 font-medium">
                            {{ rol.name }}
                        </td>

                        <td class="p-4 text-slate-200">
                            {{ rol.usuarios }}
                        </td>

                        <td class="p-4 text-slate-200">
                            {{ rol.permisos }}
                        </td>

                        <td class="p-4">

                          <Link :href="route(
                                'roles.edit',
                                rol.id
                            )" class="text-blue-400 hover:text-blue-300">
                                Editar
                            </Link>

                        </td>

                    </tr>

                </tbody>

            </table>

        </div>

    </div>

</template>