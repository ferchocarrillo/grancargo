<script setup>

import { ref, reactive, watch } from 'vue'
import { router } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import VehiculoForm from '@/Components/Vehiculos/VehiculoForm.vue'
import ConductorForm from '@/Components/Vehiculos/ConductorForm.vue'
import PropietarioForm from '@/Components/Vehiculos/PropietarioForm.vue'
import VehiculoDocumentos from '@/Components/Vehiculos/VehiculoDocumentos.vue'
import ConductorDocumentos from '@/Components/Vehiculos/ConductorDocumentos.vue'
import PropietarioDocumentos from '@/Components/Vehiculos/PropietarioDocumentos.vue'
import { computed } from 'vue'

defineOptions({
    layout: AdminLayout
})

/*
|--------------------------------------------------------------------------
| TAB ACTIVO
|--------------------------------------------------------------------------
*/

const currentTab = ref('vehiculo')

/*
|--------------------------------------------------------------------------
| FORMULARIO
|--------------------------------------------------------------------------
*/

const form = reactive({

    /*
    |--------------------------------------------------------------------------
    | DOCUMENTOS VEHICULO
    |--------------------------------------------------------------------------
    */

    tarjeta_propiedad_archivo: null,
    tarjeta_propiedad_preview: null,
    tarjeta_propiedad_tipo: null,


    soat_archivo: null,
    soat_preview: null,
    soat_tipo: null,
    soat_fecha_expedicion: '',

    rtm_archivo: null,
    rtm_preview: null,
    rtm_tipo: null,
    rtm_fecha_expedicion: '',

    poliza_archivo: null,
    poliza_preview: null,
    poliza_tipo: null,
    poliza_fecha_expedicion: '',

    foto_vehiculo_archivo: null,
    foto_vehiculo_preview: null,
    foto_vehiculo_tipo: null,

    /*
    |--------------------------------------------------------------------------
    | VEHICULO
    |--------------------------------------------------------------------------
    */

    placa: '',
    marca: '',
    modelo: '',
    tipo_vehiculo: '',
    activo: 1,
    observaciones: '',

    /*
    |--------------------------------------------------------------------------
    | CONDUCTOR
    |--------------------------------------------------------------------------
    */

    conductor_nombres: '',
    conductor_apellidos: '',
    conductor_celular: '',
    conductor_whatsapp: '',
    conductor_rh: '',
    conductor_fecha_cumpleanos: '',

    camisa: '',
    pantalon: '',
    botas: '',

    foto_conductor_archivo: null,
    foto_conductor_preview: null,
    foto_conductor_tipo: null,

    cedula_numero: '',
    cedula_fecha_expedicion: '',

    cedula_archivo: null,
    cedula_preview: null,
    cedula_tipo: null,


    licencia_conduccion_archivo: null,
    licencia_conduccion_preview: null,
    licencia_conduccion_tipo: null,
    licencia_conduccion_fecha_expedicion: '',

    seguridad_social_archivo: null,
    seguridad_social_preview: null,
    seguridad_social_tipo: null,
    seguridad_social_fecha_pago: '',

    arl_archivo: null,
    arl_preview: null,
    arl_tipo: null,
    arl_fecha_pago: '',

    /*
    |--------------------------------------------------------------------------
    | PROPIETARIO
    |--------------------------------------------------------------------------
    */
    propietario_es_conductor: false,
    propietario_nombres: '',
    propietario_apellidos: '',
    propietario_email: '',
    propietario_cedula: '',
    propietario_lugar_expedicion: '',
    propietario_celular: '',
    propietario_whatsapp: '',
    propietario_rh: '',
    propietario_fecha_cumpleanos: '',

    foto_propietario_archivo: null,
    foto_propietario_preview: null,
    foto_propietario_tipo: null,

    cedula_propietario_archivo: null,
    cedula_propietario_preview: null,
    cedula_propietario_tipo: null,


})

/*
|--------------------------------------------------------------------------
| CAMBIAR TAB
|--------------------------------------------------------------------------
*/

function changeTab(tab) {

    currentTab.value = tab

}
const tabs = [
    'vehiculo',
    'conductor',
    'propietario'
]

function siguienteTab() {

    const index =
        tabs.indexOf(currentTab.value)

    if (index < tabs.length - 1) {

        currentTab.value =
            tabs[index + 1]

    }
    window.scrollTo({
        top: 0,
        behavior: 'smooth'
    });

}

function anteriorTab() {

    const index =
        tabs.indexOf(currentTab.value)

    if (index > 0) {

        currentTab.value =
            tabs[index - 1]

    }
    window.scrollTo({
        top: 0,
        behavior: 'smooth'
    });

}
const formularioCompleto = computed(() => {

    return (
        form.placa &&
        form.marca &&
        form.modelo &&
        form.tipo_vehiculo &&

        form.conductor_nombres &&
        form.conductor_apellidos &&
        form.cedula_numero &&
        form.conductor_celular &&

        form.propietario_nombres &&
        form.propietario_apellidos &&
        form.propietario_cedula
    )

})

function submit() {

    console.log(
        'SOAT:',
        form.soat_fecha_expedicion
    );

    console.log(
        'RTM:',
        form.rtm_fecha_expedicion
    );

    console.log(
        'POLIZA:',
        form.poliza_fecha_expedicion
    );

    router.post(
        '/vehiculos',
        form
    );

}
function copiarDatosConductor() {

    form.propietario_nombres =
        form.conductor_nombres

    form.propietario_apellidos =
        form.conductor_apellidos

    form.propietario_cedula =
        form.cedula_numero

    form.propietario_celular =
        form.conductor_celular

    form.propietario_whatsapp =
        form.conductor_whatsapp

    form.propietario_rh =
        form.conductor_rh

    form.propietario_fecha_cumpleanos =
        form.conductor_fecha_cumpleanos

    /*
    |--------------------------------------------------------------------------
    | FOTO PROPIETARIO
    |--------------------------------------------------------------------------
    */

    form.foto_propietario_archivo =
        form.foto_conductor_archivo

    form.foto_propietario_preview =
        form.foto_conductor_preview

    form.foto_propietario_tipo =
        form.foto_conductor_tipo

    /*
    |--------------------------------------------------------------------------
    | CÉDULA PROPIETARIO
    |--------------------------------------------------------------------------
    */

    form.cedula_propietario_archivo =
        form.cedula_archivo

    form.cedula_propietario_preview =
        form.cedula_preview

    form.cedula_propietario_tipo =
        form.cedula_tipo

}

watch(
    () => form.propietario_es_conductor,
    (valor) => {

        if (valor) {

            copiarDatosConductor()

        }

    }
)

watch(
    () => [
        form.conductor_nombres,
        form.conductor_apellidos,
        form.cedula_numero,
        form.conductor_celular,
        form.conductor_whatsapp,
        form.conductor_rh,
        form.conductor_fecha_cumpleanos,

        form.foto_conductor_archivo,
        form.foto_conductor_preview,
        form.foto_conductor_tipo,

        form.cedula_archivo,
        form.cedula_preview,
        form.cedula_tipo,
    ],
    () => {

        if (form.propietario_es_conductor) {

            copiarDatosConductor()

        }

    }
)


</script>

<template>

    <div class="space-y-6">

        <!-- HEADER -->

        <div
            class="flex items-center justify-between"
        >

            <div>

                <h1
                    class="text-3xl font-bold text-slate-800"
                >
                    Registro Maestro Vehículo
                </h1>

                <p
                    class="text-slate-500 mt-1"
                >
                    Gestión documental y operativa
                </p>

            </div>

        </div>

        <!-- CARD -->

        <div
            class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden"
        >

            <!-- TABS -->

            <div
                class="border-b border-slate-200"
            >

                <div
                    class="flex flex-wrap"
                >

                    <!-- VEHICULO -->

                    <button
                        @click="changeTab('vehiculo')"
                        :class="[
                            'px-6 py-4 text-sm font-semibold transition',
                            currentTab === 'vehiculo'
                                ? 'border-b-2 border-emerald-600 text-emerald-600'
                                : 'text-slate-500 hover:text-slate-700'
                        ]"
                    >

                        Vehículo

                    </button>

                    <!-- CONDUCTOR -->

                    <button
                        @click="changeTab('conductor')"
                        :class="[
                            'px-6 py-4 text-sm font-semibold transition',
                            currentTab === 'conductor'
                                ? 'border-b-2 border-emerald-600 text-emerald-600'
                                : 'text-slate-500 hover:text-slate-700'
                        ]"
                    >

                        Conductor

                    </button>

                    <!-- PROPIETARIO -->

                    <button
                        @click="changeTab('propietario')"
                        :class="[
                            'px-6 py-4 text-sm font-semibold transition',
                            currentTab === 'propietario'
                                ? 'border-b-2 border-emerald-600 text-emerald-600'
                                : 'text-slate-500 hover:text-slate-700'
                        ]"
                    >

                        Propietario

                    </button>

                </div>

            </div>

            <!-- CONTENIDO -->

            <div class="p-8">

                <!-- ====================================================== -->
                <!-- TAB VEHICULO -->
                <!-- ====================================================== -->
                <div v-if="currentTab === 'vehiculo'">
                <VehiculoForm :form="form" />
                <VehiculoDocumentos :form="form" />
                </div>


    



                <!-- ====================================================== -->
                <!-- TAB CONDUCTOR -->
                <!-- ====================================================== -->

                <div v-if="currentTab === 'conductor'">

                    <ConductorForm :form="form" />
                    <ConductorDocumentos :form="form" />

                </div>

                <!-- ====================================================== -->
                <!-- TAB PROPIETARIO -->
                <!-- ====================================================== -->

                <div v-if="currentTab === 'propietario'">

                    <PropietarioForm :form="form" />
                    <PropietarioDocumentos :form="form" />
                </div>

                <!-- ====================================================== -->
                <!-- OBSERVACIONES GENERALES -->
                <!-- ====================================================== -->

                <div class="mt-10 border-t border-slate-200 pt-8">

                    <div class="space-y-4">

                        <div>

                            <h2
                                class="text-2xl font-bold text-slate-800"
                            >
                                Observaciones Generales
                            </h2>

                            <p
                                class="text-slate-500 mt-1 "
                            >
                                Información adicional del registro
                            </p>

                        </div>

                        <textarea
                            v-model="form.observaciones"
                            rows="6"
                            placeholder="Ingrese observaciones generales..."
                            class="w-full rounded-3xl border text-black border-slate-300 px-5 py-4 "
                        ></textarea>

                    </div>

                </div>
                <!-- ====================================================== -->
                <!-- BOTONES -->
                <!-- ====================================================== -->

              <div class="mt-10 border-t border-slate-200 pt-6 flex justify-between">

                    <div>

                        <button v-if="currentTab !== 'vehiculo'" type="button" @click="anteriorTab"
                            class="px-6 py-3 rounded-2xl border border-slate-300 text-slate-700 font-semibold hover:bg-slate-100 transition">
                            ← Anterior
                        </button>

                    </div>

                    <div class="flex gap-3">

                        <button type="button"
                            class="px-6 py-3 rounded-2xl border border-slate-300 text-slate-700 font-semibold hover:bg-slate-100 transition">
                            Cancelar
                        </button>

                        <button v-if="currentTab !== 'propietario'" type="button" @click="siguienteTab"
                            class="px-6 py-3 rounded-2xl bg-blue-600 text-white font-semibold hover:bg-blue-700 transition">
                            Siguiente →
                        </button>

                        <button v-if="currentTab === 'propietario' && formularioCompleto" type="button" @click="submit"
                            class="px-6 py-3 rounded-2xl bg-emerald-600 text-white font-semibold hover:bg-emerald-700 transition">
                            Guardar Registro
                        </button>

                    </div>

                </div>


            </div>

        </div>

    </div>

</template>