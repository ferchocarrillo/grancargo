<script setup>

import { reactive } from 'vue'

const props = defineProps({

    form: Object

})

/*
|--------------------------------------------------------------------------
| DOCUMENTOS VEHICULO
|--------------------------------------------------------------------------
*/

const documentos = reactive([

    {
        key: 'tarjeta_propiedad',
        nombre: 'Tarjeta Propiedad',
        color: 'border-blue-500',
        vencimiento: false
    },

    {
        key: 'soat',
        nombre: 'SOAT',
        color: 'border-green-500',
        vencimiento: true
    },

    {
        key: 'rtm',
        nombre: 'Revisión Tecnomecánica',
        color: 'border-yellow-500',
        vencimiento: true
    },

    {
        key: 'poliza',
        nombre: 'Póliza',
        color: 'border-red-500',
        vencimiento: true
    }

])

/*
|--------------------------------------------------------------------------
| MANEJO ARCHIVOS
|--------------------------------------------------------------------------
*/

function handleFile(event, key) {

    const file = event.target.files[0]

    if (!file) return

    /*
    |--------------------------------------------------------------------------
    | GUARDAR ARCHIVO
    |--------------------------------------------------------------------------
    */

    props.form[key + '_archivo'] = file

    /*
    |--------------------------------------------------------------------------
    | DETECTAR TIPO
    |--------------------------------------------------------------------------
    */

    const isImage =
        file.type.startsWith('image/')

    const isPdf =
        file.type === 'application/pdf'

    /*
    |--------------------------------------------------------------------------
    | IMAGEN
    |--------------------------------------------------------------------------
    */

    if (isImage) {

        props.form[key + '_preview'] =
            URL.createObjectURL(file)

        props.form[key + '_tipo'] =
            'imagen'

    }

    /*
    |--------------------------------------------------------------------------
    | PDF
    |--------------------------------------------------------------------------
    */

    else if (isPdf) {

        props.form[key + '_preview'] = null

        props.form[key + '_tipo'] =
            'pdf'

    }

}
function calcularEstado(documento) {

    const archivo =
        props.form[documento.key + '_archivo']

    if (documento.key === 'tarjeta_propiedad') {

        return {
            texto: archivo ? 'OK' : 'FALTANTE',
            clase: archivo
                ? 'text-green-600'
                : 'text-red-600'
        }
    }

    const fechaBase =
        props.form[documento.key + '_fecha_expedicion']

    if (!archivo) {

        return {
            texto: 'FALTANTE',
            clase: 'text-red-600'
        }
    }

    if (!fechaBase) {

        return {
            texto: 'SIN FECHA',
            clase: 'text-yellow-600'
        }
    }

    const hoy = new Date()

    let fecha = new Date(fechaBase)

    fecha.setHours(0, 0, 0, 0)

    fecha.setFullYear(
        fecha.getFullYear() + 1
    )

    const dias = Math.ceil(
        (fecha - hoy) /
        (1000 * 60 * 60 * 24)
    )

    if (dias < -1) {
        return {
            texto: 'VENCIDO',
            clase: 'text-red-600'
        }
    }

    if (dias <= 30) {
        return {
            texto: 'POR VENCER',
            clase: 'text-yellow-600'
        }
    }

    return {
        texto: 'VIGENTE',
        clase: 'text-green-600'
    }
}
function diasRestantes(documento) {

    const fechaBase =
        props.form[documento.key + '_fecha_expedicion']

    if (!fechaBase) {
        return null
    }

    const hoy = new Date()

    hoy.setHours(0, 0, 0, 0)

    let fecha = new Date(fechaBase)

    fecha.setHours(0, 0, 0, 0)

    fecha.setFullYear(
        fecha.getFullYear() + 1
    )

    return Math.floor(
        (fecha - hoy) /
        (1000 * 60 * 60 * 24) + 1
    )
}
</script>

<template>

    <div class="space-y-10">

        <!-- ====================================================== -->
        <!-- FOTO VEHICULO -->
        <!-- ====================================================== -->

        <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm">

            <div class="space-y-5">

                <div>

                    <h2 class="text-2xl font-bold text-slate-800">
                        Foto Vehículo
                    </h2>

                    <p class="text-slate-500 mt-1">
                        Imagen principal del vehículo
                    </p>

                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">

                    <!-- INPUT -->

                    <div>

                        <label
                            class="flex flex-col items-center justify-center w-full h-56 border-2 border-dashed border-slate-300 rounded-3xl cursor-pointer hover:border-emerald-500 transition bg-slate-50">

                            <div class="flex flex-col items-center justify-center pt-5 pb-6">

                                <span class="text-5xl">

                                    📷

                                </span>

                                <p class="mt-4 text-sm text-slate-500">
                                    Click para cargar imagen o PDF
                                </p>

                            </div>

                            <input type="file" class="hidden" accept="image/*,.pdf"
                                @change="handleFile($event, 'foto_vehiculo')">

                        </label>

                    </div>

                    <!-- PREVIEW -->

                    <div
                        class="h-56 rounded-3xl overflow-hidden border border-slate-200 bg-slate-100 flex items-center justify-center">

                        <!-- IMAGEN -->

                        <img v-if="
                            form.foto_vehiculo_preview
                            &&
                            form.foto_vehiculo_tipo === 'imagen'
                        " :src="form.foto_vehiculo_preview" class="w-full h-full object-cover">

                        <!-- PDF -->

                        <div v-else-if="
                            form.foto_vehiculo_tipo === 'pdf'
                        " class="flex flex-col items-center justify-center text-center p-4">

                            <span class="text-6xl">

                                📄

                            </span>

                            <span class="mt-4 text-sm font-semibold text-slate-700">
                                PDF Cargado
                            </span>

                        </div>

                        <!-- VACIO -->

                        <span v-else class="text-slate-400 text-2xl font-semibold">
                            Sin Archivo
                        </span>

                    </div>

                </div>

            </div>

        </div>

        <!-- ====================================================== -->
        <!-- DOCUMENTACION -->
        <!-- ====================================================== -->

        <div>

            <div class="mb-6">

                <h2 class="text-2xl font-bold text-slate-800">
                    Documentación Vehículo
                </h2>

                <p class="text-slate-500 mt-1">
                    Gestión documental del vehículo
                </p>

            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">

                <!-- CARD -->

                <div v-for="documento in documentos" :key="documento.key"
                    class="bg-white rounded-3xl shadow-sm border overflow-hidden" :class="documento.color">

                    <div class="p-5 space-y-5">

                        <!-- TITULO -->

                        <div>

                            <h3 class="text-lg font-bold text-slate-800">
                                {{ documento.nombre }}
                            </h3>

                        </div>

                        <!-- ESTADO -->
                        <div v-if="documento.vencimiento">

                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Estado
                                <span class="mt-2 text-sm font-medium text-blue-600">
                                    calculado automáticamente
                                </span>
                            </label>

                        </div>

                        <div v-else class="h-[45px]"></div>

                        <!-- VENCIMIENTO -->

                        <div>

                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                {{
                                    documento.key === 'soat' ||
                                        documento.key === 'rtm' ||
                                        documento.key === 'poliza'
                                        ? 'Fecha Expedición'
                                        : 'Fecha Vigencia'
                                }}
                            </label>

                            <input v-if="
                                documento.key === 'soat' ||
                                documento.key === 'rtm' ||
                                documento.key === 'poliza'
                            " v-model="props.form[documento.key + '_fecha_expedicion']" type="date"
                                class="w-full rounded-2xl border border-slate-300 px-4 py-3 text-slate-700" />

                            <!-- TARJETA PROPIEDAD -->

                            <div v-if="documento.key === 'tarjeta_propiedad'" class="mt-3">

                                <div :class="[
                                    'font-semibold text-sm',
                                    calcularEstado(documento).clase
                                ]">
                                    {{ calcularEstado(documento).texto }}
                                </div>

                                <!-- espacio equivalente al contador -->

                                <div class="h-[50px]"></div>

                            </div>

                            <!-- DOCUMENTOS CON VENCIMIENTO -->

                            <div v-else-if="documento.vencimiento" class="mt-3">

                                <div :class="[
                                    'font-semibold text-sm',
                                    calcularEstado(documento).clase
                                ]">
                                    {{ calcularEstado(documento).texto }}
                                </div>

                                <div v-if="diasRestantes(documento) !== null" class="text-xs text-slate-500 mt-1">

                                    <span v-if="diasRestantes(documento) >= 0">
                                        Faltan
                                        {{ diasRestantes(documento) }}
                                        días
                                    </span>

                                    <span v-else>
                                        Vencido hace
                                        {{ Math.abs(diasRestantes(documento)) }}
                                        días
                                    </span>

                                </div>

                            </div>
                            <!-- ESPACIO RESERVADO -->

                            <div v-else class="h-[110px]"></div>

                        </div>

                        <!-- ARCHIVO -->

                        <div>

                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Documento
                            </label>

                            <input type="file" accept="image/*,.pdf"
                                class="w-full rounded-2xl border text-black border-slate-300 px-4 py-3"
                                @change="handleFile($event, documento.key)">

                        </div>

                        <!-- PREVIEW -->

                        <div
                            class="h-56 rounded-3xl overflow-hidden border border-slate-200 bg-slate-100 flex items-center justify-center">

                            <!-- IMAGEN -->

                            <img v-if="
                                props.form[documento.key + '_preview']
                                &&
                                props.form[documento.key + '_tipo'] === 'imagen'
                            " :src="props.form[documento.key + '_preview']" class="w-full h-full object-cover">

                            <!-- PDF -->

                            <div v-else-if="
                                props.form[documento.key + '_tipo'] === 'pdf'
                            " class="flex flex-col items-center justify-center text-center p-4">

                                <span class="text-6xl">

                                    📄

                                </span>

                                <span class="mt-4 text-sm font-semibold text-slate-700">
                                    PDF Cargado
                                </span>

                            </div>

                            <!-- VACIO -->

                            <span v-else class="text-slate-400 text-2xl font-semibold">
                                Sin Archivo
                            </span>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</template>