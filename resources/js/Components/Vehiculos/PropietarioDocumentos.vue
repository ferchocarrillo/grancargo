<script setup>

const props = defineProps({

    form: Object

})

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

</script>

<template>

    <div class="space-y-10">

        <!-- ====================================================== -->
        <!-- DOCUMENTOS -->
        <!-- ====================================================== -->

        <div
            class="grid grid-cols-1 lg:grid-cols-2 gap-6"
        >

            <!-- ====================================================== -->
            <!-- FOTO PROPIETARIO -->
            <!-- ====================================================== -->

            <div
                class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm"
            >

                <div class="space-y-5">

                    <div>

                        <h2
                            class="text-2xl font-bold text-slate-800"
                        >
                            Foto Propietario
                        </h2>

                        <p
                            class="text-slate-500 mt-1"
                        >
                            Imagen principal del propietario
                        </p>

                    </div>

                    <!-- INPUT -->

                    <label
                        class="flex flex-col items-center justify-center w-full h-56 border-2 border-dashed border-slate-300 rounded-3xl cursor-pointer hover:border-emerald-500 transition bg-slate-50"
                    >

                        <div
                            class="flex flex-col items-center justify-center pt-5 pb-6"
                        >

                            <span class="text-5xl">

                                👤

                            </span>

                            <p
                                class="mt-4 text-sm text-slate-500"
                            >
                                Click para cargar imagen o PDF
                            </p>

                        </div>

                        <input
                            type="file"
                            class="hidden"
                            accept="image/*,.pdf"
                            @change="handleFile($event, 'foto_propietario')"
                        >

                    </label>

                    <!-- PREVIEW -->

                    <div
                        class="h-72 rounded-3xl overflow-hidden border border-slate-200 bg-slate-100 flex items-center justify-center"
                    >

                        <!-- IMAGEN -->

                        <img
                            v-if="
                                props.form.foto_propietario_preview
                                &&
                                props.form.foto_propietario_tipo === 'imagen'
                            "
                            :src="props.form.foto_propietario_preview"
                            class="w-full h-full object-cover"
                        >

                        <!-- PDF -->

                        <div
                            v-else-if="
                                props.form.foto_propietario_tipo === 'pdf'
                            "
                            class="flex flex-col items-center justify-center text-center p-4"
                        >

                            <span class="text-6xl">

                                📄

                            </span>

                            <span
                                class="mt-4 text-sm font-semibold text-slate-700"
                            >
                                PDF Cargado
                            </span>

                        </div>

                        <!-- VACIO -->

                        <span
                            v-else
                            class="text-slate-400 text-2xl font-semibold"
                        >
                            Sin Archivo
                        </span>

                    </div>

                </div>

            </div>

            <!-- ====================================================== -->
            <!-- FOTO CEDULA -->
            <!-- ====================================================== -->

            <div
                class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm"
            >

                <div class="space-y-5">

                    <div>

                        <h2
                            class="text-2xl font-bold text-slate-800"
                        >
                            Foto Cédula
                        </h2>

                        <p
                            class="text-slate-500 mt-1"
                        >
                            Documento de identificación
                        </p>

                    </div>

                    <!-- INPUT -->

                    <label
                        class="flex flex-col items-center justify-center w-full h-56 border-2 border-dashed border-slate-300 rounded-3xl cursor-pointer hover:border-emerald-500 transition bg-slate-50"
                    >

                        <div
                            class="flex flex-col items-center justify-center pt-5 pb-6"
                        >

                            <span class="text-5xl">

                                🪪

                            </span>

                            <p
                                class="mt-4 text-sm text-slate-500"
                            >
                                Click para cargar imagen o PDF
                            </p>

                        </div>

                        <input
                            type="file"
                            class="hidden"
                            accept="image/*,.pdf"
                            @change="handleFile($event, 'cedula_propietario')"
                        >

                    </label>

                    <!-- PREVIEW -->

                    <div
                        class="h-72 rounded-3xl overflow-hidden border border-slate-200 bg-slate-100 flex items-center justify-center"
                    >

                        <!-- IMAGEN -->

                        <img
                            v-if="
                                props.form.cedula_propietario_preview
                                &&
                                props.form.cedula_propietario_tipo === 'imagen'
                            "
                            :src="props.form.cedula_propietario_preview"
                            class="w-full h-full object-cover"
                        >

                        <!-- PDF -->

                        <div
                            v-else-if="
                                props.form.cedula_propietario_tipo === 'pdf'
                            "
                            class="flex flex-col items-center justify-center text-center p-4"
                        >

                            <span class="text-6xl">

                                📄

                            </span>

                            <span
                                class="mt-4 text-sm font-semibold text-slate-700"
                            >
                                PDF Cargado
                            </span>

                        </div>

                        <!-- VACIO -->

                        <span
                            v-else
                            class="text-slate-400 text-2xl font-semibold"
                        >
                            Sin Archivo
                        </span>

                    </div>

                </div>

            </div>

        </div>

    </div>

</template>