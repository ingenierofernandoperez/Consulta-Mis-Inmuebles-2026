<?php

return [
    'year' => 2026,
    'smmlv' => 1750905,
    'auxilio_transporte' => 249095,
    'uvt' => 52374,
    'uvb' => 12110,
    'ipc_arriendo' => 5.10, // IPC 2025 certificado DANE — tope Ley 820 de 2003 Art. 20 para 2026

    // Topes Vivienda (Ley 546 de 1999 / Ley 1955 de 2019)
    'vip_smmlv' => 90,
    'vis_smmlv' => 135,
    'vis_aglomeracion_smmlv' => 150,

    // Financiación legal máxima (Decreto 1068 de 2015 / Ley 546 de 1999)
    'ltv_hipotecario_novis' => 70,
    'ltv_hipotecario_vis' => 80,
    'ltv_leasing_max' => 80,
    'cuota_ingreso_max_novis' => 30,
    'cuota_ingreso_max_vis' => 40,

    // Impuesto de Timbre Inmuebles (Art. 519 Par. 3 E.T. · Ley 2277 de 2022)
    'timbre_tramo1_uvt' => 20000,
    'timbre_tramo2_uvt' => 50000,
    'timbre_tarifa1' => 1.5,
    'timbre_tarifa2' => 3.0,
    'timbre_base_tramo2_uvt' => 450,

    // Ganancia Ocasional y Retención (Estatuto Tributario · Ley 2277 de 2022)
    'ganancia_ocasional_rate' => 15.0,
    'exencion_vivienda_uvt' => 5000, // Art. 311-1 E.T.
    'retencion_pn' => 1.0,           // Art. 398 E.T. Persona Natural activo fijo
    'retencion_pj' => 2.5,           // Persona Jurídica / activos movibles

    // Gastos Notariales y Registro (Resolución SNR 2026 + Ley 223 de 1995)
    'notaria_derechos_con_iva' => 0.00357, // 3 por mil + 19% IVA
    'notaria_copias_base' => 165000,       // Hojas de seguridad, copias y autenticación aprox.
    'orip_registro_rate' => 0.0067,        // Derechos de registro ORIP promedio progresivo
    'impuesto_registro_default' => 0.01,   // 1% Tolima / Ibagué / Bogotá / Antioquia / Valle

    // Arrendamiento (Ley 820 de 2003)
    'arriendo_tope_comercial_pct' => 1.0,  // Art. 18 Ley 820/2003: máx 1% valor comercial
    'indemnizacion_meses' => 3,            // Arts. 22 y 24 Ley 820/2003: 3 meses
    'requisitos_multiplicador' => 2.0,     // Ingresos mínimos aseguradoras: 2x canon + admón

    'whatsapp_phone' => '573203052255',
];
