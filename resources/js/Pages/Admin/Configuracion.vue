<script setup>

import { Link } from '@inertiajs/vue3'
import AdminLayout from '../../Layouts/AdminLayout.vue'

defineOptions({
    layout: AdminLayout
})

</script>

<template>

    <div class="space-y-8">

        <!-- Header -->
        <div>

            <h1 class="text-4xl font-bold text-slate-800">
                Configuración
            </h1>

            <p class="mt-2 text-slate-500">
                Parámetros generales del sistema
            </p>

        </div>

        <!-- Módulos -->
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-5 gap-6">

            <!-- Usuarios -->
            <Link :href="route('usuarios.index')"
                class="bg-white rounded-3xl p-6 shadow-sm border border-slate-100 hover:shadow-md hover:-translate-y-1 transition-all block">

                <div class="w-14 h-14 rounded-2xl bg-blue-100 flex items-center justify-center">

                    <i class="pi pi-users text-2xl text-blue-600"></i>

                </div>

                <h3 class="mt-6 text-2xl font-bold text-slate-800">
                    Usuarios
                </h3>

                <p class="mt-2 text-slate-500">
                    Administración de usuarios del sistema
                </p>

                <div class="mt-6 flex items-center gap-2 text-blue-600">

                    Administrar

                    <i class="pi pi-arrow-right"></i>

                </div>

            </Link>

            <!-- Roles -->
            <Link :href="route('roles.index')"
                class="bg-white rounded-3xl p-6 shadow-sm border border-slate-100 hover:shadow-md hover:-translate-y-1 transition-all block">

                <div class="w-14 h-14 rounded-2xl bg-emerald-100 flex items-center justify-center">

                    <i class="pi pi-shield text-2xl text-emerald-600"></i>

                </div>

                <h3 class="mt-6 text-2xl font-bold text-slate-800">
                    Roles y permisos 
                </h3>

                <p class="mt-2 text-slate-500">
                    Administración de roles y permisos
                </p>

                <div class="mt-6 flex items-center gap-2 text-emerald-600">

                    Administrar

                    <i class="pi pi-arrow-right"></i>

                </div>

            </Link>


            
            <!-- Sincronización -->
            <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-100">

                <div class="w-14 h-14 rounded-2xl bg-orange-100 flex items-center justify-center">

                    <i class="pi pi-sync text-2xl text-orange-600"></i>

                </div>

                <h3 class="mt-6 text-2xl font-bold text-slate-800">
                    Sincronización
                </h3>

                <p class="mt-2 text-slate-500">
                    Configuración offline y sincronización
                </p>

                <div class="mt-6 text-orange-600">

                    Próximamente

                </div>

            </div>
            <!-- Exportaciones -->
           <a :href="route('usuarios.exportar')"
                class="bg-white rounded-3xl p-6 shadow-sm border border-slate-100 hover:shadow-md hover:-translate-y-1 transition-all block">

                <div class="w-14 h-14 rounded-2xl bg-amber-100 flex items-center justify-center">

                    <i class="pi pi-download text-2xl text-amber-600"></i>

                </div>

                <h3 class="mt-6 text-2xl font-bold text-slate-800">
                    Exportar Usuarios
                </h3>

                <p class="mt-2 text-slate-500">
                    Descarga la base de usuarios del sistema
                </p>

                <div class="mt-6 flex items-center gap-2 text-amber-600">

                    Descargar Excel

                    <i class="pi pi-download"></i>

                </div>

            </a>

            <!-- Sistema -->
            <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-100">

                <div class="w-14 h-14 rounded-2xl bg-violet-100 flex items-center justify-center">

                    <i class="pi pi-cog text-2xl text-violet-600"></i>

                </div>

                <h3 class="mt-6 text-2xl font-bold text-slate-800">
                    Sistema
                </h3>

                <p class="mt-2 text-slate-500">
                    Parámetros generales de la plataforma
                </p>

                <div class="mt-6 text-violet-600">

                    Próximamente

                </div>

            </div>

        </div>

    </div>

</template>