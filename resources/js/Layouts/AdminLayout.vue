<script setup>

import Logo from '../../assets/branding/logo_gc.png';

import { usePage } from '@inertiajs/vue3';

const page = usePage();
import { ref } from 'vue';
import { Link } from '@inertiajs/vue3'
const sidebarOpen = ref(false);

</script>
<template>

    <div class="min-h-screen flex bg-slate-100">

        <!-- Sidebar -->
            <aside
                :class="[
                    'fixed lg:relative z-50 lg:z-auto w-72 bg-slate-900 text-white min-h-screen flex flex-col shadow-2xl transition-transform duration-300',
                    sidebarOpen
                        ? 'translate-x-0'
                        : '-translate-x-full lg:translate-x-0'
                ]"
            >
            <div
                v-if="sidebarOpen"
                @click="sidebarOpen = false"
                class="fixed inset-0 bg-black/50 z-40 lg:hidden"
            ></div>
            <!-- Logo -->
            <div
                class="h-24 flex items-center justify-center border-b border-slate-800"
            >

                <img
                    :src="Logo"
                    alt="Gran Cargo SAS"
                    class="h-16 object-contain"
                />

            </div>

            <!-- Usuario -->
            <div class="px-6 py-6 border-b border-slate-800">

                <div class="flex items-center gap-4">

                    <div
                        class="w-14 h-14 rounded-2xl bg-slate-700 flex items-center justify-center text-xl font-bold"
                    >
                        A
                    </div>

                    <div>

                        <p class="font-semibold">
                            Administrador
                        </p>

                        <div class="flex items-center gap-2 mt-1">

                            <div
                                class="w-2 h-2 rounded-full bg-emerald-400"
                            ></div>

                            <span class="text-sm text-slate-400">
                                En línea
                            </span>

                        </div>

                    </div>

                </div>

            </div>

            <!-- Navegación -->
            <nav class="flex-1 p-4 space-y-2">

                <!-- Dashboard -->
                <a
                    href="/dashboard"
                    :class="[
                        'flex items-center gap-3 px-4 py-3 rounded-2xl transition',
                        page.url === '/dashboard'
                            ? 'bg-slate-800 text-white'
                            : 'hover:bg-slate-800'
                    ]"
                >

                    <i class="pi pi-home"></i>

                    <span>Dashboard</span>

                </a>



                <!-- Gestión Vehicular -->

                <a
                    href="/vehiculos"
                    :class="[
                        'flex items-center gap-3 px-4 py-3 rounded-2xl transition',
                        page.url.startsWith('/vehiculos')
                            ? 'bg-slate-800 text-white'
                            : 'hover:bg-slate-800'
                    ]"
                >
                <i class="pi pi-truck"></i>
                        <span>Gestión Vehicular</span>

                    </a>
                <a
                    href="#"
                    :class="[
                        'flex items-center gap-3 px-4 py-3 rounded-2xl transition',
                        page.url.startsWith('#')
                            ? 'bg-slate-800 text-white'
                            : 'hover:bg-slate-800'
                    ]"
                >
                   <i class="pi pi-send"></i>
                        <span>Programación de Rutas</span>

                    </a>

              

                <!-- Configuración -->
                <a
                    href="/configuracion"
                    :class="[
                        'flex items-center gap-3 px-4 py-3 rounded-2xl transition',
                        page.url === '/configuracion'
                            ? 'bg-slate-800 text-white'
                            : 'hover:bg-slate-800'
                    ]"
                >

                    <i class="pi pi-cog"></i>

                    <span>Configuración</span>

                </a>

            </nav>

            <!-- Footer -->
            <div
                class="p-6 border-t border-slate-800"
            >

                <button
                    class="w-full bg-slate-800 hover:bg-slate-700 transition rounded-2xl py-3"
                >
                    <Link :href="route('logout')" method="post" as="button"
                        class="w-full bg-slate-800 hover:bg-slate-700 transition rounded-2xl py-3">
                        Cerrar sesión
                    </Link>
                </button>

                <p class="text-center text-xs text-slate-500 mt-4">
                    Gran Cargo SAS v1.0
                </p>

            </div>

        </aside>

        <!-- Contenido -->
        <div class="flex-1 flex flex-col">

            <!-- Topbar -->
            <header
                class="h-20 bg-white border-b border-slate-200 flex items-center justify-between px-8"
            >
                <button
                    @click="sidebarOpen = !sidebarOpen"
                    class="lg:hidden mr-4 bg-slate-100 p-3 rounded-2xl"
                >

                    <i class="pi pi-bars text-slate-700"></i>

                </button>
                <div>

                    <h2 class="text-2xl font-bold text-slate-800">
                        Sistema Administrativo
                    </h2>

                    <p class="text-sm text-slate-500">
                        Plataforma de gestión operativa
                    </p>

                </div>

                <!-- Estado -->
                <div class="flex items-center gap-6">

                    <div class="text-right">

                        <p class="text-sm text-slate-400">
                            Última sincronización
                        </p>

                        <p class="font-semibold text-slate-700">
                            Hace 5 minutos
                        </p>

                    </div>

                    <div
                        class="bg-emerald-100 text-emerald-700 px-4 py-2 rounded-2xl text-sm font-semibold"
                    >
                        Sistema operativo
                    </div>

                </div>

            </header>

            <!-- Main -->
            <main class="flex-1 p-8 overflow-y-auto">

                <slot />

            </main>

        </div>

    </div>

</template>