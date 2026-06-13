<script setup>

const props = defineProps({

    form: Object

})

function formatearPlaca(event) {

    let valor = event.target.value
        .toUpperCase()
        .replace(/[^A-Z0-9]/g, '')
        .substring(0, 6)

    if (valor.length > 3) {

        valor =
            valor.substring(0, 3) +
            '-' +
            valor.substring(3)

    }

    props.form.placa = valor

}
</script>

<template>

    <div class="space-y-6">

        <div
            class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6"
        >

            <!-- PLACA -->

            <div>

                <label
                    class="block text-sm font-semibold text-slate-700 mb-2"
                >
                    Placa
                </label>

                <input
                    :value="form.placa"
                    @input="formatearPlaca"
                    type="text"
                    maxlength="7"
                    class="w-full rounded-2xl text-black border border-slate-300 px-4 py-3 uppercase"
                />

            </div>

            <!-- MARCA -->

            <div>

                <label
                    class="block text-sm font-semibold text-slate-700 mb-2"
                >
                    Marca
                </label>

                <select
                    v-model="form.marca"
                    class="w-full rounded-2xl border border-slate-300 px-4 py-3 text-black"
                >

                    <option value="">
                        Seleccione
                    </option>

                    <option>
                        Chevrolet
                    </option>

                    <option>
                        Dina
                    </option>

                    <option>
                        Ford
                    </option>

                    <option>
                        Foton
                    </option>

                    <option>
                        Freighliner
                    </option>

                    <option>
                        Internacional
                    </option>

                    <option>
                        Kenworth
                    </option>

                    <option>
                        Kodian
                    </option>

                </select>

            </div>

            <!-- MODELO -->

            <div>

                <label
                    class="block text-sm font-semibold text-slate-700 mb-2"
                >
                    Modelo
                </label>

                <input
                    v-model="form.modelo"
                    type="number"
                    min="1990"
                    :max="new Date().getFullYear()"
                    placeholder="Ej: 2018"
                    class="w-full rounded-2xl text-black border border-slate-300 px-4 py-3"
                >

            </div>

            <!-- TIPO -->

            <div>

                <label
                    class="block text-sm font-semibold text-slate-700 mb-2"
                >
                    Tipo Vehículo
                </label>

                <select
                    v-model="form.tipo_vehiculo"
                    class="w-full rounded-2xl border text-black border-slate-300 px-4 py-3"
                >

                    <option value="">
                        Seleccione
                    </option>

                    <option>
                        DOBLE TROQUE
                    </option>

                    <option>
                        SENCILLO
                    </option>

                </select>

            </div>

            <!-- ESTADO -->

            <div>

                <label
                    class="block text-sm font-semibold text-slate-700 mb-2"
                >
                    Estado
                </label>

                <select
                    v-model="form.activo"
                    class="w-full rounded-2xl border text-black border-slate-300 px-4 py-3"
                >

                    <option :value="1">
                        Activo
                    </option>

                    <option :value="0">
                        Inactivo
                    </option>

                </select>

            </div>

        </div>



    </div>

</template>