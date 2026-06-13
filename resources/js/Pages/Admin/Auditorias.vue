<script setup>

defineProps({
    auditorias: Array
})
</script>

<template>

    <div class="p-6">

        <h1 class="text-2xl font-bold mb-6 bg-slate-800 text-slate-300">
            Historial de Auditorías
        </h1>

        <div class="bg-slate-800 rounded-2xl shadow overflow-hidden">

            <table class="min-w-full">

                <thead class="bg-slate-100 text-slate-500 uppercase text-sm leading-normal">

                    <tr>

                        <th class="px-4 py-3 text-left">
                            Fecha
                        </th>

                        <th class="px-4 py-3 text-left">
                            Placa
                        </th>

                        <th class="px-4 py-3 text-left">
                            Registro
                        </th>

                        <th class="px-4 py-3 text-left">
                            Acción
                        </th>

                        <th class="px-4 py-3 text-left">
                            Campos modificados
                        </th>

                        <th class="px-4 py-3 text-left">
                            Motivo
                        </th>

                    </tr>

                </thead>

                <tbody>

                    <tr v-for="auditoria in auditorias" :key="auditoria.id" class="border-t">

                        <td class="px-4 py-3 text-slate-200">
                            {{ auditoria.fecha_cambio }}
                        </td>

                        <td class="px-4 py-3 text-slate-200 font-semibold">
                            {{ auditoria.placa }}
                        </td>

                        <td class="px-4 py-3 text-slate-200">
                            {{ auditoria.tipo }}
                        </td>

                        <td class="px-4 py-3 text-slate-200">
                            {{ auditoria.accion }}
                        </td>

                        <td class="px-4 py-3 text-amber-300">
                            {{ auditoria.campos_modificados }}
                        </td>

                        <td class="px-4 py-3 text-slate-200">
                            {{ auditoria.motivo }}
                        </td>

                    </tr>

                </tbody>

            </table>

        </div>

    </div>

</template>