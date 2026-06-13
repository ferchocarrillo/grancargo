<script setup>

import { Link } from '@inertiajs/vue3';

import Logo from '@/../assets/branding/logo_gc.png';

</script>

<template>

    <div
        class="min-h-screen flex items-center justify-center bg-slate-900 px-4"
    >

        <!-- Card -->
        <div
            class="w-full max-w-md bg-white rounded-3xl shadow-2xl p-8"
        >

            <!-- Logo -->
            <div class="text-center mb-8">

                <Link href="/">

                    <img
                        :src="Logo"
                        alt="Gran Cargo SAS"
                        class="mx-auto h-24 object-contain"
                    />

                    <p class="text-slate-500 mt-4">
                        Sistema Administrativo
                    </p>

                </Link>

            </div>

            <!-- Contenido -->
            <slot />

        </div>

    </div>

</template>