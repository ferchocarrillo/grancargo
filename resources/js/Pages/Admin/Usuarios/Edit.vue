<script setup>

import { useForm } from '@inertiajs/vue3'
import AdminLayout from '../../../Layouts/AdminLayout.vue'

defineOptions({
    layout: AdminLayout
})

const props = defineProps({

    usuario: Object,

    roles: Array

})

const form = useForm({

    name: props.usuario.name,

    email: props.usuario.email,

    rol: props.usuario.rol,

    activo: props.usuario.activo

})

const submit = () => {

    form.put(
        route(
            'usuarios.update',
            props.usuario.id
        )
    )

}

</script>

<template>

    <div class="max-w-3xl">

        <h1 class="text-3xl font-bold text-black mb-6">
            Editar Usuario
        </h1>

        <form @submit.prevent="submit" class="bg-slate-800 rounded-2xl p-6 space-y-5">

            <div>

                <label class="block mb-2 text-slate-300">
                    Nombre
                </label>

                <input v-model="form.name" type="text"
                    class="w-full rounded-lg bg-slate-700 border border-slate-600 text-slate-200 px-3 py-2">

            </div>

            <div>

                <label class="block mb-2 text-slate-300">
                    Correo
                </label>

                <input v-model="form.email" type="email"
                    class="w-full rounded-lg bg-slate-700 border border-slate-600 text-slate-200 px-3 py-2">

            </div>

            <div>

                <label class="block mb-2 text-slate-300">
                    Rol
                </label>

                <select v-model="form.rol"
                    class="w-full rounded-lg bg-slate-700 border border-slate-600 text-slate-200 px-3 py-2">

                    <option v-for="rol in roles" :key="rol.id" :value="rol.name">
                        {{ rol.name }}
                    </option>

                </select>

            </div>

            <div>

                <label class="flex items-center gap-2 text-slate-300">

                    <input v-model="form.activo" type="checkbox">

                    Usuario activo

                </label>

            </div>

            <div class="flex gap-3">

                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
                    Guardar Cambios
                </button>

            </div>

        </form>

    </div>

</template>