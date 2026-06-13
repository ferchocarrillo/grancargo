<script setup>

import { useForm } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'

defineOptions({
    layout: AdminLayout
})

const props = defineProps({

    rol: Object,

    permissions: Object

})

const form = useForm({

    permissions: [...props.rol.permissions]

})

const submit = () => {

    form.put(
        route(
            'roles.update',
            props.rol.id
        )
    )

}

</script>

<template>

    <div class="space-y-6">

        <div>

            <h1 class="text-3xl font-bold text-slate-800">
                {{ rol.name }}
            </h1>

            <p class="text-slate-500 mt-2">
                Administración de permisos del rol
            </p>

        </div>

        <form @submit.prevent="submit" class="space-y-6">

            <div v-for="(grupo, modulo) in permissions" :key="modulo"
                class="bg-white rounded-2xl border border-slate-200 shadow-sm">

                <div class="px-6 py-4 border-b border-slate-200">

                    <h3 class="text-lg font-semibold text-slate-800 capitalize">
                        {{ modulo }}
                    </h3>

                </div>

                <div class="p-6 grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-3">

                    <label v-for="permiso in grupo" :key="permiso.id"
                        class="flex items-center gap-3 p-3 rounded-lg hover:bg-slate-50">

                        <input v-model="form.permissions" :value="permiso.name" type="checkbox"
                            class="rounded border-slate-300">

                        <span class="text-slate-700">
                            {{ permiso.name }}
                        </span>

                    </label>

                </div>

            </div>

            <div class="flex justify-end">

                <button type="submit" class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-xl">
                    Guardar Cambios
                </button>

            </div>

        </form>

    </div>

</template>