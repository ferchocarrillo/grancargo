<script setup>
import { Head, Link } from '@inertiajs/vue3'
import { ref, onMounted, onUnmounted, computed } from 'vue'

defineProps({
    canLogin: Boolean,
})

const images = [
    '/images/hero1.jpg',
    '/images/hero2.jpg',
    '/images/hero3.jpg',
    '/images/hero4.jpg',
]

const currentSlide = ref(0)

const backgroundImage = computed(() =>
    `url(${images[currentSlide.value]})`
)

let interval = null

onMounted(() => {
    interval = setInterval(() => {
        currentSlide.value =
            (currentSlide.value + 1) % images.length
    }, 5000)
})

onUnmounted(() => {
    clearInterval(interval)
})
</script>

<template>

    <Head title="GranCargo" />

    <div class="relative h-screen overflow-hidden">

        <!-- Fondo -->
        <div class="absolute inset-0 bg-cover bg-center transition-all duration-1000" :style="{ backgroundImage }" />

        <!-- Overlay -->
        <div class="absolute inset-0 bg-gradient-to-b from-black/40 via-black/50 to-black/75" />

        <!-- Contenido principal -->
        <div class="relative z-10 h-full flex flex-col items-center justify-center px-6 text-center">

            <!-- Logo -->
            <img src="/images/logo_gc.png" alt="GranCargo" class="w-48 md:w-60 lg:w-72 drop-shadow-2xl" />

            <!-- Título -->
            <h1 class="mt-4 text-white text-5xl md:text-7xl font-bold tracking-[10px]
                drop-shadow-[0_4px_20px_rgba(0,0,0,0.8)]">
                GRANCARGO
            </h1>

            <!-- Subtítulo -->
            <p class="mt-4 text-gray-200 text-lg md:text-xl tracking-[4px] drop-shadow-lg">
                Sistema Integral de Gestión de Transporte
            </p>

            <!-- Botón -->
            <div class="mt-8">

                <Link v-if="$page.props.auth.user" :href="route('dashboard')" class="bg-blue-600 hover:bg-blue-700 text-white
                    px-10 py-4 rounded-xl font-semibold transition
                    shadow-[0_0_25px_rgba(37,99,235,0.6)]">
                    Dashboard
                </Link>

                <Link v-else :href="route('login')" class="bg-blue-600 hover:bg-blue-700 text-white
                    px-10 py-4 rounded-xl font-semibold transition
                    shadow-[0_0_25px_rgba(37,99,235,0.6)]">
                    Iniciar Sesión
                </Link>

            </div>

            <!-- Indicadores -->
            <div class="flex gap-3 mt-16">

                <button v-for="(image, index) in images" :key="index" @click="currentSlide = index"
                    class="w-3 h-3 rounded-full transition-all duration-300" :class="currentSlide === index
                        ? 'bg-white scale-125'
                        : 'bg-white/40'" />

            </div>

        </div>

        <!-- Clientes -->
        <div class="absolute bottom-12 left-0 right-0 z-10 flex flex-col items-center">

            <p class="text-center text-white/80 text-xs uppercase tracking-[6px] mb-4">
                Clientes que confían en nosotros
            </p>

            <div class="flex justify-center items-center gap-12 md:gap-24 flex-wrap
                bg-white/5 backdrop-blur-sm
                border border-white/10
                px-8 py-4 rounded-2xl">

                <img src="/images/logo-asocalungo.png"
                    class="h-[55px] opacity-80 hover:opacity-100 transition duration-300" />

                <img src="/images/logo-colvemin.png"
                    class="h-[55px] opacity-80 hover:opacity-100 transition duration-300" />

                <img src="/images/logo-mina-sarco.png"
                    class="h-[55px] opacity-80 hover:opacity-100 transition duration-300" />

            </div>

        </div>

    </div>

</template>