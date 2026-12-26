<style>
    @page {
        size: A4 portrait;
        margin: 10mm 12mm;
    }
    body {
        margin: 0;
        padding: 0;
        font-family: 'DejaVu Sans', Arial, Helvetica, sans-serif;
        color: #0f172a;
        background: #ffffff;
    }
    .pdf-doc-head {
        width: 100%;
        border-bottom: 1.5px solid #14532d;
        padding-bottom: 5px;
        margin-bottom: 8mm;
    }
    .pdf-doc-head td {
        vertical-align: middle;
    }
    .pdf-doc-title {
        font-size: 11pt;
        font-weight: bold;
        color: #14532d;
    }
    .pdf-doc-sub {
        font-size: 7.5pt;
        color: #475569;
    }
    .pdf-pair-block {
        width: 100%;
        margin-bottom: 8mm;
        page-break-inside: avoid;
    }
    .pdf-pair-caption {
        font-size: 7.5pt;
        font-weight: bold;
        color: #14532d;
        margin-bottom: 2.5mm;
        padding-left: 2mm;
    }
    .pdf-pair-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }
    .pdf-pair-table > tbody > tr > td {
        vertical-align: top;
        text-align: center;
    }
    .pdf-face-label {
        font-size: 6.5pt;
        font-weight: bold;
        color: #64748b;
        letter-spacing: 0.8px;
        text-transform: uppercase;
        margin-bottom: 2mm;
    }
    .pdf-cut-guide {
        display: inline-block;
        padding: 2mm;
        border: 0.35mm dashed #94a3b8;
        border-radius: 3.5mm;
        background: #f8fafc;
    }

    /* ================= TARJETA CARNET VERTICAL (64mm x 102mm) ================= */
    .cmi-id-card {
        position: relative;
        width: 64mm;
        height: 102mm;
        background: #ffffff;
        border: 0.35mm solid #cbd5e1;
        border-radius: 3mm;
        overflow: hidden;
        text-align: left;
    }

    /* ---------- ANVERSO (FRENTE) ---------- */
    .cmi-front-bg {
        position: absolute;
        top: 0;
        left: 0;
        width: 64mm;
        height: 31mm;
        z-index: 1;
    }
    .cmi-front-brand {
        position: absolute;
        top: 2mm;
        left: 2.6mm;
        right: 2.6mm;
        z-index: 3;
    }
    .cmi-front-brand-tbl {
        width: 100%;
        border-collapse: collapse;
    }
    .cmi-front-brand-tbl td {
        vertical-align: middle;
    }
    .cmi-logo-halo {
        width: 7.4mm;
        height: 7.4mm;
        border-radius: 50%;
        background: #ffffff;
        padding: 0.9mm;
        border: 0.45mm solid #a3d95c;
        line-height: 0;
    }
    .cmi-logo-halo img {
        width: 7.4mm;
        height: 7.4mm;
        display: block;
    }
    .cmi-brand-name {
        font-size: 5.7pt;
        font-weight: bold;
        color: #ffffff;
        letter-spacing: 0.15px;
        line-height: 1.1;
    }
    .cmi-brand-tagline {
        font-size: 4.3pt;
        font-weight: bold;
        color: #fde047;
        letter-spacing: 0.15px;
        margin-top: 0.5mm;
    }
    .cmi-brand-nit {
        font-size: 4.2pt;
        color: #dcfce7;
        margin-top: 0.3mm;
    }

    .cmi-avatar-ring {
        position: absolute;
        top: 15.2mm;
        left: 20.5mm;
        width: 20.6mm;
        height: 20.6mm;
        border-radius: 50%;
        background: #a3d95c;
        padding: 1.2mm;
        z-index: 4;
        line-height: 0;
    }
    .cmi-avatar-inner {
        width: 19.2mm;
        height: 19.2mm;
        border-radius: 50%;
        background: #ffffff;
        padding: 0.7mm;
        line-height: 0;
    }
    .cmi-avatar-inner img {
        width: 19.2mm;
        height: 19.2mm;
        border-radius: 50%;
        display: block;
    }

    .cmi-front-identity {
        position: absolute;
        top: 39.2mm;
        left: 3mm;
        right: 3mm;
        text-align: center;
        z-index: 3;
    }
    .cmi-person-name {
        font-size: 8.6pt;
        font-weight: bold;
        color: #0f172a;
        text-transform: uppercase;
        line-height: 1.12;
    }
    .cmi-person-name.is-long {
        font-size: 7.4pt;
    }
    .cmi-person-title {
        font-size: 6pt;
        font-weight: bold;
        color: #1b5e20;
        text-transform: uppercase;
        letter-spacing: 0.35px;
        margin-top: 0.8mm;
    }
    .cmi-person-role-pill {
        display: inline-block;
        margin-top: 0.9mm;
        padding: 0.45mm 2.4mm;
        border-radius: 2.5mm;
        background: #ecfdf5;
        border: 0.25mm solid #86efac;
        color: #14532d;
        font-size: 4.7pt;
        font-weight: bold;
        text-transform: uppercase;
    }

    .cmi-front-body {
        position: absolute;
        top: 53.6mm;
        left: 3mm;
        right: 3mm;
        border-top: 0.3mm solid #e2e8f0;
        padding-top: 1.8mm;
        z-index: 3;
    }
    .cmi-front-left-col {
        width: 37.5mm;
    }
    .cmi-info-row {
        margin-bottom: 1.35mm;
        line-height: 1.12;
    }
    .cmi-info-lbl {
        font-size: 4.3pt;
        font-weight: bold;
        color: #1b5e20;
        text-transform: uppercase;
        display: block;
        margin-bottom: 0.25mm;
    }
    .cmi-info-val {
        font-size: 5.3pt;
        font-weight: bold;
        color: #1e293b;
        word-wrap: break-word;
        display: block;
    }
    /* QR anclado con posición fija a la derecha: nunca se desplaza ni recorta por correos largos */
    .cmi-qr-box {
        position: absolute;
        top: 55.6mm;
        right: 3mm;
        width: 17mm;
        background: #ffffff;
        border: 0.45mm solid #6eb04f;
        border-radius: 2mm;
        padding: 1.1mm;
        text-align: center;
        z-index: 5;
    }
    .cmi-qr-box img {
        width: 16.4mm;
        height: 16.4mm;
        display: block;
        margin: 0 auto;
    }
    .cmi-qr-lbl {
        font-size: 4.1pt;
        font-weight: bold;
        color: #14532d;
        letter-spacing: 0.25px;
        margin-top: 0.7mm;
        text-transform: uppercase;
    }
    /* Correo corporativo a ancho completo debajo del bloque superior para que nunca choque con el QR */
    .cmi-front-email-full {
        position: absolute;
        top: 79.4mm;
        left: 3mm;
        right: 3mm;
        background: #f8fafc;
        border: 0.25mm solid #e2e8f0;
        border-radius: 1.6mm;
        padding: 1.3mm 2mm;
        z-index: 4;
    }
    .cmi-front-email-full .cmi-info-val {
        font-size: 5.1pt;
    }

    .cmi-front-webstrip {
        position: absolute;
        bottom: 2.6mm;
        left: 0;
        right: 0;
        height: 6.4mm;
        background: #f0fdf4;
        border-top: 0.25mm solid #bbf7d0;
        text-align: center;
        padding-top: 1.3mm;
        z-index: 3;
    }
    .cmi-front-webstrip span {
        font-size: 5.2pt;
        font-weight: bold;
        color: #14532d;
    }
    .cmi-front-bottom-bar {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 2.6mm;
        background: #14532d;
        border-top: 0.65mm solid #6eb04f;
        z-index: 4;
    }

    /* ---------- REVERSO (ESPALDA) ---------- */
    .cmi-back-topbar {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 5.2mm;
        background: #14532d;
        border-top: 0.8mm solid #d4a62a;
        text-align: center;
        padding-top: 1.1mm;
        line-height: 1;
        z-index: 3;
    }
    .cmi-back-topbar span {
        font-size: 4.8pt;
        font-weight: bold;
        color: #ffffff;
        letter-spacing: 0.4px;
        text-transform: uppercase;
    }
    .cmi-back-legal {
        position: absolute;
        top: 7.8mm;
        left: 3.8mm;
        right: 3.8mm;
        z-index: 3;
    }
    .cmi-legal-tbl {
        width: 100%;
        border-collapse: collapse;
    }
    .cmi-legal-tbl td {
        vertical-align: top;
        padding-bottom: 1.1mm;
        font-size: 4.7pt;
        line-height: 1.22;
        color: #334155;
        text-align: justify;
    }
    .cmi-legal-dot {
        width: 2.4mm;
        color: #1b5e20;
        font-weight: bold;
        font-size: 5.6pt;
    }

    .cmi-back-meta {
        position: absolute;
        top: 37.6mm;
        left: 4mm;
        right: 4mm;
        background: #f0fdf4;
        border: 0.3mm solid #bbf7d0;
        border-radius: 2mm;
        padding: 1.3mm 2mm;
        text-align: center;
        z-index: 3;
    }
    .cmi-back-meta-line {
        font-size: 4.9pt;
        color: #14532d;
        line-height: 1.32;
    }
    .cmi-back-meta-line strong {
        color: #0f172a;
    }

    .cmi-back-signature {
        position: absolute;
        top: 47.4mm;
        left: 3.5mm;
        right: 3.5mm;
        text-align: center;
        z-index: 3;
    }
    .cmi-sig-img {
        max-width: 49mm;
        max-height: 14.2mm;
        display: block;
        margin: 0 auto 0.5mm auto;
    }
    .cmi-sig-rule {
        width: 45mm;
        border-top: 0.35mm solid #475569;
        margin: 0 auto 0.8mm auto;
    }
    .cmi-sig-name {
        font-size: 6.1pt;
        font-weight: bold;
        color: #14532d;
        line-height: 1.12;
    }
    .cmi-sig-role {
        font-size: 4.5pt;
        color: #475569;
        margin-top: 0.25mm;
    }

    .cmi-back-barcode {
        position: absolute;
        top: 70.2mm;
        left: 4mm;
        right: 4mm;
        text-align: center;
        z-index: 4;
    }
    .cmi-back-barcode img {
        width: 44mm;
        height: 7.6mm;
        display: block;
        margin: 0 auto;
    }
    .cmi-back-barcode-txt {
        font-size: 4.8pt;
        font-weight: bold;
        color: #0f172a;
        letter-spacing: 1.2px;
        margin-top: 0.8mm;
    }

    .cmi-back-bg {
        position: absolute;
        bottom: 0;
        left: 0;
        width: 64mm;
        height: 22mm;
        z-index: 1;
    }
    .cmi-back-footer-txt {
        position: absolute;
        bottom: 2.2mm;
        left: 3mm;
        right: 3mm;
        text-align: center;
        z-index: 3;
    }
    .cmi-back-footer-brand {
        font-size: 6pt;
        font-weight: bold;
        color: #ffffff;
        letter-spacing: 0.25px;
    }
    .cmi-back-footer-sub {
        font-size: 4.5pt;
        font-weight: bold;
        color: #fde047;
        margin-top: 0.5mm;
    }
    .page-break {
        page-break-after: always;
    }
</style>
