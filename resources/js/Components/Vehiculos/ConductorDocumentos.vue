<script setup>

import { reactive } from 'vue'

const props = defineProps({

    form: Object

})

/*
|--------------------------------------------------------------------------
| DOCUMENTOS CONDUCTOR
|--------------------------------------------------------------------------
*/

const documentos = reactive([

    {
        key: 'cedula',
        nombre: 'Cédula',
        color: 'border-blue-500',
        vencimiento: false,
        extra: true
    },

    {
        key: 'licencia_conduccion',
        nombre: 'Licencia Conducción',
        color: 'border-green-500',
        vencimiento: true,
        espacio: true
    },

    {
        key: 'seguridad_social',
        nombre: 'Seguridad Social',
        color: 'border-yellow-500',
        vencimiento: true
    },

    {
        key: 'arl',
        nombre: 'ARL',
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

    props.form[key + '_archivo'] = file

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

    // TARJETA DE PROPIEDAD

    if (documento.key === 'tarjeta_propiedad') {

        return {
            texto: archivo ? 'OK' : 'FALTANTE',
            clase: archivo
                ? 'text-green-600'
                : 'text-red-600'
        }

    }

    if (!archivo) {

        return {
            texto: 'FALTANTE',
            clase: 'text-red-600'
        }

    }

    if (!documento.vencimiento) {

        return {
            texto: 'VIGENTE',
            clase: 'text-green-600'
        }

    }

    /*
    |--------------------------------------------------------------------------
    | LICENCIA DE CONDUCCIÓN
    | La fecha registrada es de expedición.
    | El vencimiento se calcula según la edad.
    |--------------------------------------------------------------------------
    */

    if (documento.key === 'licencia_conduccion') {

        const fechaCaducidad =
            obtenerFechaCaducidadLicencia()

        if (!fechaCaducidad) {

            return {
                texto: 'SIN FECHA',
                clase: 'text-yellow-600'
            }

        }

        if (fechaCaducidad === 'NO_AUTORIZADO') {

            return {
                texto: 'NO AUTORIZADO',
                clase: 'text-red-600'
            }

        }

        const hoy = new Date()

        hoy.setHours(0, 0, 0, 0)

        fechaCaducidad.setHours(
            0, 0, 0, 0
        )

        const dias =
            Math.ceil(
                (fechaCaducidad - hoy)
                / (1000 * 60 * 60 * 24)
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

    const vencimiento =
        documento.key === 'seguridad_social'
            ? props.form.seguridad_social_fecha_pago
            : documento.key === 'arl'
                ? props.form.arl_fecha_pago
                : props.form[documento.key + '_vencimiento']

    if (!vencimiento) {

        return {
            texto: 'SIN FECHA',
            clase: 'text-yellow-600'
        }

    }

    const hoy = new Date()

    hoy.setHours(0, 0, 0, 0)

    let fecha =
        new Date(vencimiento)

    fecha.setHours(0, 0, 0, 0)

    /*
    |--------------------------------------------------------------------------
    | SEGURIDAD SOCIAL Y ARL
    | La fecha registrada es el inicio de vigencia.
    | Se suma 1 mes para obtener la fecha de vencimiento.
    |--------------------------------------------------------------------------
    */

    if (
        documento.key === 'seguridad_social' ||
        documento.key === 'arl'
    ) {

        fecha.setMonth(
            fecha.getMonth() + 1
        )

    }

    const dias =
        Math.ceil(
            (fecha - hoy)
            / (1000 * 60 * 60 * 24)
        )

    if (dias < -1) {

        return {
            texto: 'VENCIDO',
            clase: 'text-red-600'
        }

    }

    const alertaDias =
        (
            documento.key === 'seguridad_social' ||
            documento.key === 'arl'
        )
            ? 5
            : 30

    if (dias <= alertaDias) {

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

    const vencimiento =
        documento.key === 'seguridad_social'
            ? props.form.seguridad_social_fecha_pago
            : documento.key === 'arl'
                ? props.form.arl_fecha_pago
                : props.form[documento.key + '_vencimiento']

    if (!vencimiento) {

        return null

    }

    const hoy = new Date()
    hoy.setHours(0, 0, 0, 0)

    let fecha = new Date(vencimiento)
    fecha.setHours(0, 0, 0, 0)

    /*
    |--------------------------------------------------------------------------
    | SEGURIDAD SOCIAL Y ARL
    |--------------------------------------------------------------------------
    */

    if (
        documento.key === 'seguridad_social' ||
        documento.key === 'arl'
    ) {

        fecha.setMonth(
            fecha.getMonth() + 1
        )

    }

    return Math.floor(
        (fecha - hoy) / (1000 * 60 * 60 * 24) + 1
    )

}
function obtenerFechaCaducidadLicencia() {

    if (
        !props.form.conductor_fecha_cumpleanos ||
        !props.form.licencia_conduccion_fecha_expedicion
    ) {

        return null

    }


    const nacimiento =
        new Date(props.form.conductor_fecha_cumpleanos)

    const expedicion =
        new Date(props.form.licencia_conduccion_fecha_expedicion)



    const hoy = new Date()

    let edad =
        hoy.getFullYear() -
        nacimiento.getFullYear()

    const mes =
        hoy.getMonth() -
        nacimiento.getMonth()

    if (
        mes < 0 ||
        (
            mes === 0 &&
            hoy.getDate() < nacimiento.getDate()
        )
    ) {

        edad--

    }

    if (edad >= 80) {

        return 'NO_AUTORIZADO'

    }
    

    const vencimiento =
        new Date(expedicion)

    vencimiento.setFullYear(
        vencimiento.getFullYear() +
        (edad >= 60 ? 1 : 3)
    )

    return vencimiento

}

function edadConductor() {

    if (!props.form.conductor_fecha_cumpleanos) {

        return null

    }

    const nacimiento =
        new Date(props.form.conductor_fecha_cumpleanos)

    const hoy = new Date()

    let edad =
        hoy.getFullYear() -
        nacimiento.getFullYear()

    const mes =
        hoy.getMonth() -
        nacimiento.getMonth()

    if (
        mes < 0 ||
        (
            mes === 0 &&
            hoy.getDate() < nacimiento.getDate()
        )
    ) {

        edad--

    }

    return edad

}

function caducidadLicencia() {

    if (
        !props.form.conductor_fecha_cumpleanos ||
        !props.form.licencia_conduccion_fecha_expedicion
    ) {

        return null

    }

    const nacimiento =
        new Date(props.form.conductor_fecha_cumpleanos)

    const expedicion =
        new Date(props.form.licencia_conduccion_fecha_expedicion)

    const hoy = new Date()

    let edad =
        hoy.getFullYear() -
        nacimiento.getFullYear()

    const mes =
        hoy.getMonth() -
        nacimiento.getMonth()

    if (
        mes < 0 ||
        (
            mes === 0 &&
            hoy.getDate() < nacimiento.getDate()
        )
    ) {

        edad--

    }

    /*
    |--------------------------------------------------------------------------
    | MAYORES DE 80
    |--------------------------------------------------------------------------
    */

    if (edad >= 80) {

        return {
            estado: 'NO_AUTORIZADO'
        }

    }

    /*
    |--------------------------------------------------------------------------
    | FECHA CADUCIDAD
    |--------------------------------------------------------------------------
    */

    const vencimiento =
        new Date(expedicion)

    vencimiento.setFullYear(
        vencimiento.getFullYear() +
        (edad >= 60 ? 1 : 3)
    )

    const diferencia =
        vencimiento - hoy

    const diasTotales =
        Math.floor(
            diferencia /
            (1000 * 60 * 60 * 24)
        )

    const años =
        Math.floor(diasTotales / 365)

    const meses =
        Math.floor(
            (diasTotales % 365) / 30
        )

    const dias =
        Math.floor(
            (diasTotales % 365) % 30
        )

    return {

        estado: 'AUTORIZADO',

        texto:
            años > 0
                ? `${años} años, ${meses} meses`
                : meses > 0
                    ? `${meses} meses, ${dias} días`
                    : `${dias} días`

    }

}
</script>

<template>

    <div class="space-y-10">

        <!-- ====================================================== -->
        <!-- FOTO CONDUCTOR -->
        <!-- ====================================================== -->

        <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm">

            <div class="space-y-5">

                <div>

                    <h2 class="text-2xl font-bold text-slate-800">
                        Foto Conductor
                    </h2>

                    <p class="text-slate-500 mt-1">
                        Imagen principal del conductor
                    </p>

                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">

                    <!-- INPUT -->

                    <div>

                        <label
                            class="flex flex-col items-center justify-center w-full h-56 border-2 border-dashed border-slate-300 rounded-3xl cursor-pointer hover:border-emerald-500 transition bg-slate-50">

                            <div class="flex flex-col items-center justify-center pt-5 pb-6">

                                <span class="text-5xl">

                                    👨‍✈️

                                </span>

                                <p class="mt-4 text-sm text-slate-500">
                                    Click para cargar imagen o PDF
                                </p>

                            </div>

                            <input type="file" class="hidden" accept="image/*,.pdf"
                                @change="handleFile($event, 'foto_conductor')">

                        </label>

                    </div>

                    <!-- PREVIEW -->

                    <div
                        class="h-56 rounded-3xl overflow-hidden border border-slate-200 bg-slate-100 flex items-center justify-center">

                        <!-- IMAGEN -->

                        <img v-if="
                            props.form.foto_conductor_preview
                            &&
                            props.form.foto_conductor_tipo === 'imagen'
                        " :src="props.form.foto_conductor_preview" class="w-full h-full object-cover">

                        <!-- PDF -->

                        <div v-else-if="
                            props.form.foto_conductor_tipo === 'pdf'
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
                    Documentación Conductor
                </h2>

                <p class="text-slate-500 mt-1">
                    Gestión documental del conductor
                </p>

            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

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

                        <!-- EXTRA CEDULA -->

                        <template v-if="documento.extra">

                            <!-- NUMERO -->

                            <div>

                                <label class="block text-sm font-semibold text-slate-700 mb-2">
                                    Número
                                </label>

                                <input v-model="props.form.cedula_numero" @input="
                                    props.form.cedula_numero =
                                    props.form.cedula_numero
                                        .replace(/\D/g, '')
                                        .slice(0, 11)
                                    " type="text" minlength="7" maxlength="11" placeholder="Número de cédula"
                                    class="w-full rounded-2xl border border-slate-300 px-4 py-3 text-black" />

                            </div>


                            <!-- FECHA -->

                            <div>

                                <label class="block text-sm font-semibold text-slate-700 mb-2">
                                    Fecha Expedición
                                </label>

                                <input v-model="props.form.cedula_fecha_expedicion" type="date"
                                    :max="new Date().toISOString().split('T')[0]"
                                    class="w-full rounded-2xl border border-slate-300 px-4 py-3 text-black" />

                            </div>
                            <div class="h-[20px]"></div>

                        </template>
                        <template v-else-if="documento.espacio">

                            <div>

                                <label class="block text-sm font-semibold text-slate-700 mb-2">
                                    Número Licencia
                                </label>

                                <input :value="props.form.cedula_numero" readonly type="text"
                                    class="w-full rounded-2xl border border-slate-300 px-4 py-3 bg-slate-100 text-slate-600">

                            </div>

                            <div class="h-[-10px]"></div>

                        </template>
                        <!-- ESTADO -->

                        <div>

                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Estado <span class="mt-2 text-sm font-medium text-blue-600"> calculado
                                    automáticamente</span>
                            </label>



                        </div>
                        <div :class="[
                            'font-semibold text-sm',
                            calcularEstado(documento).clase
                        ]">
                            {{ calcularEstado(documento).texto }}
                        </div>

                        <div v-if="
                            documento.vencimiento &&
                            documento.key !== 'licencia_conduccion' &&
                            diasRestantes(documento) !== null
                        " class="text-xs text-slate-500 mt-1">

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
                        <div v-if="
                            documento.key === 'licencia_conduccion' &&
                            caducidadLicencia()
                        " class="text-xs text-slate-500 mt-1">

                            <span v-if="
                                caducidadLicencia().estado ===
                                'AUTORIZADO'
                            ">

                                Caduca en:
                                {{ caducidadLicencia().texto }}

                            </span>

                            <span v-else class="text-red-600 font-semibold">

                                Conductor no autorizado

                            </span>

                        </div>
                        <!-- FECHA -->

                        <div v-if="documento.vencimiento">

                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                {{
                                    documento.key === 'licencia_conduccion'
                                        ? 'Fecha Expedición'
                                        : 'Fecha Pago'
                                }}
                            </label>

                            <!-- LICENCIA -->

                            <!-- LICENCIA -->

                            <input v-if="
                                documento.key ===
                                'licencia_conduccion'
                            " v-model="props.form
            .licencia_conduccion_fecha_expedicion
        " type="date" class="w-full rounded-2xl border text-black border-slate-300 px-4 py-3 text-slate-700">

                            <!-- SEGURIDAD SOCIAL -->

                            <input v-else-if="
                                documento.key ===
                                'seguridad_social'
                            " v-model="props.form
            .seguridad_social_fecha_pago
        " type="date" class="w-full rounded-2xl border text-black border-slate-300 px-4 py-3 text-slate-700">

                            <!-- ARL -->

                            <input v-else-if="
                                documento.key ===
                                'arl'
                            " v-model="props.form
            .arl_fecha_pago
        " type="date" class="w-full rounded-2xl border text-black border-slate-300 px-4 py-3 text-slate-700">

                        </div>

                        <!-- ESPACIO -->

                        <div v-if="
                            !documento.vencimiento
                            &&
                            !documento.extra
                        " class="h-[78px]"></div>

                        <!-- ARCHIVO -->

                        <div>

                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Documento
                            </label>

                            <input type="file" accept="image/*,.pdf"
                                class="w-full rounded-2xl text-black border border-slate-300 px-4 py-3"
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

                            <span v-else class="text-slate-400  text-2xl font-semibold">
                                Sin Archivo
                            </span>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</template>