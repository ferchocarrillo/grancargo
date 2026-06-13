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
</script>

<template>

    <div class="space-y-8">

        <!-- TITULO -->

        <div>

            <h2
                class="text-2xl font-bold text-slate-800"
            >
                Información Conductor
            </h2>

            <p
                class="text-slate-500 mt-1"
            >
                Datos personales y operativos
            </p>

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
                v-model="props.form.conductor_nombres"
                @input="
                    form.conductor_nombres =
                    form.conductor_nombres.replace(
                        /[^a-zA-ZáéíóúÁÉÍÓÚñÑ\s]/g,
                        ''
                    )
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
                v-model="props.form.conductor_apellidos"
                @input="
                    form.conductor_apellidos =
                    form.conductor_apellidos.replace(
                        /[^a-zA-ZáéíóúÁÉÍÓÚñÑ\s]/g,
                        ''
                    )
                "
                type="text"
                class="w-full rounded-2xl border border-slate-300 px-4 py-3 text-black"
            />


            </div>

            <!-- CELULAR -->

            <div>

                <label
                    class="block text-sm font-semibold text-slate-700 mb-2"
                >
                    Celular
                </label>

            <input
                v-model="props.form.conductor_celular"
                @input="
                    form.conductor_celular =
                    form.conductor_celular.replace(
                        /\D/g,
                        ''
                    )
                "
                type="text"
                maxlength="10"
                class="w-full rounded-2xl border border-slate-300 px-4 py-3 text-black"
            />

            </div>

            <!-- WHATSAPP -->

            <div>

                <label
                    class="block text-sm font-semibold text-slate-700 mb-2"
                >
                    WhatsApp
                </label>

                <input
                    v-model="props.form.conductor_whatsapp"
                    @input="
                        form.conductor_whatsapp =
                        form.conductor_whatsapp.replace(
                            /\D/g,
                            ''
                        )
                    "
                    type="text"
                    maxlength="10"
                    class="w-full rounded-2xl border border-slate-300 px-4 py-3 text-black"
                />

            </div>

            <!-- RH -->

            <div>

                <label
                    class="block text-sm font-semibold text-slate-700 mb-2"
                >
                    RH
                </label>

                <select
                    v-model="props.form.conductor_rh"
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

              <input v-model="props.form.conductor_fecha_cumpleanos" type="date"
                    :max="new Date().toISOString().split('T')[0]"
                    class="w-full rounded-2xl border border-slate-300 px-4 py-3 text-black" />
            </div>
        </div>
<!-- TALLAS -->

<div
    class="grid grid-cols-1 md:grid-cols-3 gap-6"
>

    <!-- CAMISA -->

    <div>

        <label
            class="block text-sm font-semibold text-slate-700 mb-2"
        >
            Camisa
        </label>

        <select
            v-model="props.form.camisa"
            class="w-full rounded-2xl border border-slate-300 px-4 py-3 text-black"
        >
            <option value="">Seleccione</option>

            <option>XS</option>
            <option>S</option>
            <option>M</option>
            <option>L</option>
            <option>XL</option>
            <option>2XL</option>
            <option>3XL</option>
            <option>4XL</option>

        </select>

    </div>

    <!-- PANTALON -->

    <div>

        <label
            class="block text-sm font-semibold text-slate-700 mb-2"
        >
            Pantalón
        </label>

        <select
            v-model="props.form.pantalon"
            class="w-full rounded-2xl border border-slate-300 px-4 py-3 text-black"
        >
            <option value="">Seleccione</option>

            <option
                v-for="i in 21"
                :key="i"
                :value="i + 27"
            >
                {{ i + 27 }}
            </option>

        </select>

    </div>

    <!-- BOTAS -->

    <div>

        <label
            class="block text-sm font-semibold text-slate-700 mb-2"
        >
            Botas
        </label>

        <select
            v-model="props.form.botas"
            class="w-full rounded-2xl border border-slate-300 px-4 py-3 text-black"
        >
            <option value="">Seleccione</option>

            <option
                v-for="i in 21"
                :key="i"
                :value="i + 27"
            >
                {{ i + 27 }}
            </option>

        </select>

    </div>

</div>
  </div>
</template>