<script setup>

const props = defineProps({

    form: Object

})
function soloLetras(event, campo) {

    props.form[campo] =
        event.target.value.replace(
            /[^a-zA-ZáéíóúÁÉÍÓÚñÑ\s]/g,
            ''
        )

}

function emailValido() {

    if (!props.form.propietario_email) {

        return true

    }

    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(
        props.form.propietario_email
    )

}
</script>

<template>

    <div class="space-y-8">

        <!-- TITULO -->

        <div>

            <h2
                class="text-2xl font-bold text-slate-800"
            >
                Información Propietario
            </h2>

            <p
                class="text-slate-500 mt-1"
            >
                Datos del propietario del vehículo
            </p>

        </div>
       <div class="mb-6">

            <label class="flex items-center gap-3">

                <input v-model="props.form.propietario_es_conductor" type="checkbox">

                <span class="font-medium text-slate-700">
                    El propietario es el mismo conductor
                </span>

            </label>

        </div>

        <!-- GRID -->

        <div
            class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6"
        >

            <!-- NOMBRES -->

            <div>

                <label
                    class="block text-sm font-semibold text-slate-700 mb-2"
                >
                    Nombres
                </label>

            <input
                v-model="props.form.propietario_nombres"
                @keypress="
                    !/[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]/.test($event.key)
                        && $event.preventDefault()
                "
                type="text"
                class="w-full rounded-2xl border border-slate-300 px-4 py-3 text-black"
            />

            </div>

            <!-- APELLIDOS -->

            <div>

                <label
                    class="block text-sm font-semibold text-slate-700 mb-2"
                >
                    Apellidos
                </label>

                <input
                    v-model="props.form.propietario_apellidos"
                    @keypress="
                        !/[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]/.test($event.key)
                            && $event.preventDefault()
                    "
                    type="text"
                    class="w-full rounded-2xl border border-slate-300 px-4 py-3 text-black"
                />

            </div>

            <!-- EMAIL -->

            <div>

                <label
                    class="block text-sm font-semibold text-slate-700 mb-2"
                >
                    Correo electrónico
                </label>

                <input
                    v-model="props.form.propietario_email"
                    type="email"
                    class="w-full rounded-2xl border border-slate-300 px-4 py-3 text-black"
                >
                <p
                    v-if="
                        props.form.propietario_email &&
                        !emailValido()
                    "
                    class="mt-2 text-sm text-red-600"
                >
                    Correo electrónico inválido
                </p>
            </div>

            <!-- CEDULA -->

            <div>

                <label
                    class="block text-sm font-semibold text-slate-700 mb-2"
                >
                    Cédula
                </label>

                <input
                    v-model="props.form.propietario_cedula"
                    @input="
                        props.form.propietario_cedula =
                        props.form.propietario_cedula
                            .replace(/\D/g, '')
                            .slice(0, 11)
                    "
                    type="text"
                    minlength="7"
                    maxlength="11"
                    class="w-full rounded-2xl border border-slate-300 px-4 py-3 text-black"
                >

            </div>

            <!-- LUGAR EXPEDICION -->

            <div>

                <label
                    class="block text-sm font-semibold text-slate-700 mb-2"
                >
                    Lugar expedición
                </label>

                <input
                    v-model="props.form.propietario_lugar_expedicion"
                    type="text"
                    class="w-full rounded-2xl border border-slate-300 px-4 py-3 text-black"
                >

            </div>

            <!-- CELULAR -->

            <div>

                <label
                    class="block text-sm font-semibold text-slate-700 mb-2"
                >
                    Celular
                </label>

                <input
                    v-model="props.form.propietario_celular"
                    @input="
                        props.form.propietario_celular =
                        props.form.propietario_celular
                            .replace(/\D/g, '')
                            .slice(0, 10)
                    "
                    type="text"
                    maxlength="10"
                    class="w-full rounded-2xl border border-slate-300 px-4 py-3 text-black"
                >

            </div>

            <!-- WHATSAPP -->

            <div>

                <label
                    class="block text-sm font-semibold text-slate-700 mb-2"
                >
                    WhatsApp
                </label>

                <input
                    v-model="props.form.propietario_whatsapp"
                    @input="
                        props.form.propietario_whatsapp =
                        props.form.propietario_whatsapp
                            .replace(/\D/g, '')
                            .slice(0, 10)
                    "
                    type="text"
                    maxlength="10"
                    class="w-full rounded-2xl border border-slate-300 px-4 py-3 text-black"
                >

            </div>

            <!-- RH -->

            <div>

                <label
                    class="block text-sm font-semibold text-slate-700 mb-2"
                >
                    RH
                </label>

                <select
                    v-model="props.form.propietario_rh"
                    class="w-full rounded-2xl border border-slate-300 px-4 py-3 text-black"
                >

                    <option value="">
                        Seleccione
                    </option>

                    <option value="O+">O+</option>
                    <option value="O-">O-</option>
                    <option value="A+">A+</option>
                    <option value="A-">A-</option>
                    <option value="B+">B+</option>
                    <option value="B-">B-</option>
                    <option value="AB+">AB+</option>
                    <option value="AB-">AB-</option>

                </select>

            </div>

            <!-- FECHA NACIMIENTO -->

            <div>

                <label
                    class="block text-sm font-semibold text-slate-700 mb-2"
                >
                    Fecha nacimiento
                </label>

              <input v-model="props.form.propietario_fecha_cumpleanos" type="date"
                    :max="new Date().toISOString().split('T')[0]"
                    class="w-full rounded-2xl border border-slate-300 px-4 py-3 text-black" />

            </div>

        </div>

    </div>

</template>