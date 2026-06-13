export const reglasDocumentos = {

    tarjeta_propiedad: {

        campoFecha: null,

    },

    soat: {

        campoFecha: 'Fecha expedición',

    },

    rtm: {

        campoFecha: 'Fecha expedición',

    },

    poliza: {

        campoFecha: 'Fecha expedición',

    },

    licencia_conduccion: {

        campoFecha: 'Fecha expedición',

    },

    seguridad_social: {

        campoFecha: 'Fecha pago',

    },

    arl: {

        campoFecha: 'Fecha pago',

    },

    cedula_conductor: {

        campoFecha: 'Fecha expedición',

    },

    cedula_propietario: {

        campoFecha: null,

    },

};

export function reglaDocumento(tipo) {

    return reglasDocumentos[tipo] || {};
}

export function tieneFechaExpedicion(tipo) {

    return reglaDocumento(tipo)
        .tieneExpedicion;
}

export function tieneFechaVencimiento(tipo) {

    return reglaDocumento(tipo)
        .tieneVencimiento;
}

export function textoFecha(documento) {

    if (!documento) {
        return "Documento";
    }

    if (
        tieneFechaExpedicion(
            documento.tipo_documento
        )
    ) {
        return "Fecha expedición";
    }

    if (
        tieneFechaVencimiento(
            documento.tipo_documento
        )
    ) {
        return "Fecha vencimiento";
    }

    return "Documento";
}

export function etiquetaFechaRenovacion(tipo) {

    return (
        reglasDocumentos[tipo]?.campoFecha
        ?? null
    );

}
