<script setup>

import { useForm } from '@inertiajs/vue3'
import AdminLayout from '../../../Layouts/AdminLayout.vue'

defineOptions({
    layout: AdminLayout
})

const props = defineProps({
    roles: Array
})

const form = useForm({

    name: '',
    email: '',
    password: '',
    rol: '',
    activo: true

})

const submit = () => {

    form.post(
        route('usuarios.store')
    )

}

</script>

<template>

    <div class="max-w-3xl">

        <h1 class="text-3xl font-bold text-black mb-6">
            Nuevo Usuario
        </h1>

        <form @submit.prevent="submit" class="bg-slate-800 rounded-2xl p-6 space-y-5">

            <div>

                <label class="block mb-2 text-slate-300">
                    Nombre
                </label>

                <input v-model="form.name" type="text" class="w-full rounded-lg bg-slate-700 border border-slate-600 text-slate-200 px-3 py-2"">

            </div>

            <div>

                <label class="block mb-2 text-slate-300">
                    Correo
                </label>

                <input v-model="form.email" type="email" class="w-full rounded-lg bg-slate-700 border border-slate-600 text-slate-200 px-3 py-2"">

            </div>

            <div>

                <label class="block mb-2 text-slate-300">
                    Contraseña
                </label>

                <input v-model="form.password" type="password" class="w-full rounded-lg bg-slate-700 border border-slate-600 text-slate-200 px-3 py-2"">

            </div>

            <div>

                <label class="block mb-2 text-slate-300">
                    Rol
                </label>

                <select v-model="form.rol" class="w-full rounded-lg bg-slate-700 border border-slate-600 text-slate-200 px-3 py-2"">

                    <option value="">
                        Seleccione
                    </option>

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

            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg">
                Guardar
            </button>

        </form>

    </div>

</template>