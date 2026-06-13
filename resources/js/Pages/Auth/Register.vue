<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
});

const submit = () => {
    form.post(route('register'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};
</script>

<template>

    <GuestLayout>

        <Head title="Registro" />

        <!-- Encabezado -->
        <div class="mb-8 text-center">

            <h2 class="text-3xl font-bold text-slate-800">
                Crear cuenta
            </h2>

            <p class="mt-2 text-slate-500">
                Accede al sistema administrativo
            </p>

        </div>

        <!-- Formulario -->
        <form @submit.prevent="submit">

            <!-- Nombre -->
            <div>

                <InputLabel
                    for="name"
                    value="Nombre completo"
                    class="text-slate-700 "
                />

                <TextInput
                    id="name"
                    type="text"
                    class="mt-2 block w-full rounded-xl border border-slate-300 bg-white text-black focus:border-blue-500 focus:ring-blue-500"
                    v-model="form.name"
                    required
                    autofocus
                    autocomplete="name"
                />

                <InputError
                    class="mt-2"
                    :message="form.errors.name"
                />

            </div>

            <!-- Email -->
            <div class="mt-5">

                <InputLabel
                    for="email"
                    value="Correo electrónico"
                    class="text-slate-700"
                />

                <TextInput
                    id="email"
                    type="email"
                    class="mt-2 block w-full rounded-xl border border-slate-300 bg-white text-black focus:border-blue-500 focus:ring-blue-500"
                    v-model="form.email"
                    required
                    autocomplete="username"
                />

                <InputError
                    class="mt-2"
                    :message="form.errors.email"
                />

            </div>

            <!-- Password -->
            <div class="mt-5">

                <InputLabel
                    for="password"
                    value="Contraseña"
                    class="text-slate-700"
                />

                <TextInput
                    id="password"
                    type="password"
                    class="mt-2 block w-full rounded-xl border border-slate-300 bg-white text-black focus:border-blue-500 focus:ring-blue-500"
                    v-model="form.password"
                    required
                    autocomplete="new-password"
                />

                <InputError
                    class="mt-2"
                    :message="form.errors.password"
                />

            </div>

            <!-- Confirmar -->
            <div class="mt-5">

                <InputLabel
                    for="password_confirmation"
                    value="Confirmar contraseña"
                    class="text-slate-700"
                />

                <TextInput
                    id="password_confirmation"
                    type="password"
                    class="mt-2 block w-full rounded-xl border border-slate-300 bg-white text-black focus:border-blue-500 focus:ring-blue-500"
                    v-model="form.password_confirmation"
                    required
                    autocomplete="new-password"
                />

                <InputError
                    class="mt-2"
                    :message="form.errors.password_confirmation"
                />

            </div>

            <!-- Footer -->
            <div class="mt-8 flex items-center justify-between">

                <Link
                    :href="route('login')"
                    class="text-sm text-slate-500 hover:text-slate-700"
                >
                    ¿Ya tienes cuenta?
                </Link>

                <PrimaryButton
                    class="rounded-xl bg-slate-900 px-6 py-3 text-white hover:bg-slate-800"
                    :class="{ 'opacity-25': form.processing }"
                    :disabled="form.processing"
                >
                    Registrarse
                </PrimaryButton>

            </div>

        </form>

    </GuestLayout>

</template>