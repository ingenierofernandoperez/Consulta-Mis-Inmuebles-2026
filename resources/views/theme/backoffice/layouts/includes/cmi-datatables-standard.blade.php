{{-- ============================================================================
     CMI GLOBAL DATATABLES STANDARDIZER & CORPORATE PDF / PRINT REPORT ENGINE
     Estandariza TODOS los botones de DataTables (existentes y futuros) y eleva
     automáticamente todos los reportes PDF e impresión a formato oficial CMI.
     ============================================================================ --}}
<script>
(function () {
    if (window.__cmiDtStandardLoaded) return;
    window.__cmiDtStandardLoaded = true;

    var CMI_META = {
        company: 'CONSULTA MIS INMUEBLES S.A.S.',
        nit: 'NIT 901.575.056-8',
        address: 'Cra 3 # 8-39 Edificio El Escorial Of. T6 · Ibagué, Tolima',
        contact: 'WhatsApp: +57 320 305 2255 · www.consultamisinmuebles.com',
        logoUrl: @json(asset('assets/logo.png')),
        userName: @json(optional(auth()->user())->fullname ?: optional(auth()->user())->name ?: 'Administrador')
    };

    // 1. Pre-cargar logo corporativo a DataURL Base64 para incrustarlo en todos los PDFs
    window.__CMI_LOGO_B64 = null;
    (function preloadLogo() {
        try {
            var img = new Image();
            img.crossOrigin = 'anonymous';
            img.onload = function () {
                try {
                    var c = document.createElement('canvas');
                    c.width = img.naturalWidth || 160;
                    c.height = img.naturalHeight || 160;
                    var ctx = c.getContext('2d');
                    ctx.drawImage(img, 0, 0);
                    window.__CMI_LOGO_B64 = c.toDataURL('image/png');
                } catch (e) {}
            };
            img.src = CMI_META.logoUrl;
        } catch (e) {}
    })();

    function getCleanReportTitle() {
        var bc = document.querySelector('.cmi-bc-title');
        var raw = (bc && bc.textContent) ? bc.textContent.trim() : (document.title || 'Reporte General');
        return raw.replace(/^M[óo]dulo:\s*/i, '').trim() || 'Reporte General';
    }

    function getSlugFileName(title) {
        var slug = title.toLowerCase()
            .normalize('NFD').replace(/[\u0300-\u036f]/g, '')
            .replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');
        var d = new Date();
        var pad = function (n) { return n < 10 ? '0' + n : '' + n; };
        return 'CMI-' + (slug || 'reporte') + '-' + d.getFullYear() + '-' + pad(d.getMonth() + 1) + '-' + pad(d.getDate());
    }

    function getFormattedNow() {
        var d = new Date();
        var pad = function (n) { return n < 10 ? '0' + n : '' + n; };
        return pad(d.getDate()) + '/' + pad(d.getMonth() + 1) + '/' + d.getFullYear()
            + ' ' + pad(d.getHours()) + ':' + pad(d.getMinutes());
    }

    // Determina índices de columnas visibles excluyendo "Acción" / "Acciones"
    function getExportableColumnIndexes(dt) {
        var cols = [];
        try {
            dt.columns(':visible').every(function (idx) {
                var header = $(this.header()).text().trim().toLowerCase();
                if (header === 'acción' || header === 'accion' || header === 'acciones' || header === 'actions') {
                    return;
                }
                cols.push(idx);
            });
        } catch (e) {}
        return cols.length > 0 ? cols : ':visible';
    }

    // 2. Mejorar globalmente pdfHtml5, excelHtml5, csvHtml5, copyHtml5 y print
    function patchDataTablesExtensions() {
        if (typeof jQuery === 'undefined' || !jQuery.fn || !jQuery.fn.dataTable || !jQuery.fn.dataTable.ext || !jQuery.fn.dataTable.ext.buttons) {
            return;
        }
        var btns = jQuery.fn.dataTable.ext.buttons;

        // ---- PDF CORPORATIVO OFICIAL CMI ----
        if (btns.pdfHtml5 && !btns.pdfHtml5.__cmiPatched) {
            var origPdfAction = btns.pdfHtml5.action;
            btns.pdfHtml5.__cmiPatched = true;
            btns.pdfHtml5.action = function (e, dt, node, config) {
                var reportTitle = getCleanReportTitle();
                var colIdxs = getExportableColumnIndexes(dt);
                var colCount = Array.isArray(colIdxs) ? colIdxs.length : 5;

                var cfg = jQuery.extend(true, {}, config);
                cfg.title = '';
                cfg.filename = getSlugFileName(reportTitle);
                cfg.pageSize = cfg.pageSize || 'LETTER';
                cfg.orientation = colCount >= 6 ? 'landscape' : 'portrait';
                cfg.exportOptions = jQuery.extend(true, {}, cfg.exportOptions || {}, {
                    columns: colIdxs,
                    format: {
                        body: function (data) {
                            if (typeof data !== 'string') return data;
                            return data.replace(/<[^>]+>/g, ' ').replace(/\s+/g, ' ').trim();
                        }
                    }
                });

                var userCustomize = cfg.customize;
                cfg.customize = function (doc) {
                    if (typeof userCustomize === 'function') {
                        try { userCustomize(doc); } catch (err) {}
                    }

                    var emittedAt = getFormattedNow();
                    var searchVal = '';
                    try { searchVal = dt.search() || ''; } catch (err) {}

                    // Localizar el nodo de la tabla generada por DataTables
                    var tableNode = null;
                    for (var i = 0; i < doc.content.length; i++) {
                        if (doc.content[i] && doc.content[i].table) {
                            tableNode = doc.content[i];
                            break;
                        }
                    }

                    var rowCount = 0;
                    if (tableNode && tableNode.table && tableNode.table.body) {
                        var body = tableNode.table.body;
                        rowCount = Math.max(0, body.length - 1);
                        var numCols = body[0] ? body[0].length : 1;

                        // Estilizar fila de encabezados
                        if (body[0]) {
                            for (var c = 0; c < body[0].length; c++) {
                                var hCell = typeof body[0][c] === 'object' ? body[0][c] : { text: String(body[0][c] || '') };
                                hCell.fillColor = '#14532d';
                                hCell.color = '#ffffff';
                                hCell.bold = true;
                                hCell.fontSize = 8.5;
                                hCell.alignment = c === 0 ? 'center' : 'left';
                                hCell.margin = [5, 6, 5, 6];
                                body[0][c] = hCell;
                            }
                        }

                        // Estilizar filas de datos con zebra suave
                        for (var r = 1; r < body.length; r++) {
                            var bg = (r % 2 === 0) ? '#f8fafc' : '#ffffff';
                            for (var k = 0; k < body[r].length; k++) {
                                var dCell = typeof body[r][k] === 'object' ? body[r][k] : { text: String(body[r][k] || '') };
                                dCell.fillColor = bg;
                                dCell.color = '#1e293b';
                                dCell.fontSize = 8;
                                dCell.alignment = k === 0 ? 'center' : 'left';
                                dCell.margin = [5, 5, 5, 5];
                                body[r][k] = dCell;
                            }
                        }

                        // Calcular anchos proporcionales al 100% de la hoja
                        var widths = [];
                        for (var w = 0; w < numCols; w++) {
                            var hTxt = (body[0] && body[0][w] && body[0][w].text) ? String(body[0][w].text).toLowerCase() : '';
                            if (w === 0 && (hTxt === '#' || hTxt === 'id')) {
                                widths.push(32);
                            } else {
                                widths.push('*');
                            }
                        }
                        tableNode.table.widths = widths;
                        tableNode.table.headerRows = 1;
                        tableNode.layout = {
                            hLineWidth: function (i, node) { return (i === 0 || i === 1 || i === node.table.body.length) ? 1 : 0.4; },
                            vLineWidth: function () { return 0.35; },
                            hLineColor: function (i) { return i <= 1 ? '#14532d' : '#cbd5e1'; },
                            vLineColor: function () { return '#e2e8f0'; }
                        };
                    }

                    doc.pageMargins = [30, 88, 30, 58];
                    doc.defaultStyle = { fontSize: 8.5, color: '#0f172a' };

                    // Marca de agua central translúcida en TODAS las páginas (igual a la papelería oficial)
                    if (window.__CMI_LOGO_B64) {
                        var isLand = cfg.orientation === 'landscape';
                        var wmW = isLand ? 340 : 320;
                        var pageW = isLand ? 792 : 612;
                        var pageH = isLand ? 612 : 792;
                        doc.background = function () {
                            return {
                                image: window.__CMI_LOGO_B64,
                                width: wmW,
                                opacity: 0.10,
                                absolutePosition: {
                                    x: Math.round((pageW - wmW) / 2),
                                    y: Math.round((pageH - wmW) / 2)
                                }
                            };
                        };
                    }

                    // Membrete corporativo oficial repetido en todas las páginas
                    doc.header = function () {
                        var lineEnd = cfg.orientation === 'landscape' ? 732 : 552;
                        var brandCols = [];
                        if (window.__CMI_LOGO_B64) {
                            brandCols.push({ image: window.__CMI_LOGO_B64, width: 46, margin: [0, 0, 10, 0] });
                        }
                        brandCols.push({
                            width: 'auto',
                            stack: [
                                {
                                    text: [
                                        { text: 'CONSULTA ', bold: true, fontSize: 13.5, color: '#4d7c3f' },
                                        { text: 'MIS INMUEBLES S.A.S', bold: false, fontSize: 13.5, color: '#2f3538' }
                                    ]
                                },
                                { text: 'TU NUEVO COMIENZO EMPIEZA HOY !', fontSize: 7.5, bold: true, color: '#d4a62a', alignment: 'right', margin: [0, 1, 0, 0] },
                                { text: 'NIT  901575056-8', fontSize: 7, color: '#555555', alignment: 'right', margin: [0, 1, 0, 0] }
                            ]
                        });

                        return {
                            margin: [30, 14, 30, 6],
                            stack: [
                                {
                                    columns: [
                                        { width: '*', columns: brandCols },
                                        {
                                            width: 175,
                                            alignment: 'right',
                                            stack: [
                                                { text: 'REPORTE OFICIAL', bold: true, fontSize: 8.5, color: '#4d7c3f' },
                                                { text: reportTitle, bold: true, fontSize: 8.2, color: '#0f172a', margin: [0, 2, 0, 0] },
                                                { text: 'Emitido: ' + emittedAt, fontSize: 7.2, color: '#64748b', margin: [0, 2, 0, 0] }
                                            ]
                                        }
                                    ]
                                },
                                {
                                    canvas: [{ type: 'line', x1: 0, y1: 6, x2: lineEnd, y2: 6, lineWidth: 1.2, lineColor: '#4d7c3f' }]
                                }
                            ]
                        };
                    };

                    // Pie de página corporativo oficial idéntico al formato institucional con paginación
                    doc.footer = function (currentPage, pageCount) {
                        var lineEnd = cfg.orientation === 'landscape' ? 732 : 552;
                        return {
                            margin: [30, 4, 30, 10],
                            stack: [
                                {
                                    canvas: [{ type: 'line', x1: 0, y1: 0, x2: lineEnd, y2: 0, lineWidth: 0.8, lineColor: '#334155' }]
                                },
                                { text: 'Carrera 3 # 8-39 Edificio El Escorial Oficina T6. Barrio La Pola. Ibagué, Colombia', alignment: 'center', fontSize: 7.2, color: '#111827', margin: [0, 4, 0, 0] },
                                { text: 'WhatsApp +57 320 305 2255', alignment: 'center', fontSize: 7.2, color: '#111827', margin: [0, 1, 0, 0] },
                                {
                                    margin: [0, 2, 0, 0],
                                    columns: [
                                        { text: 'www.consultamisinmuebles.com', fontSize: 7.2, color: '#4d7c3f', decoration: 'underline', alignment: 'left' },
                                        { text: 'Página ' + currentPage + ' de ' + pageCount, fontSize: 7.5, bold: true, color: '#0f172a', alignment: 'center' },
                                        { text: 'info@consultamisinmuebles.com', fontSize: 7.2, color: '#4d7c3f', decoration: 'underline', alignment: 'right' }
                                    ]
                                }
                            ]
                        };
                    };

                    // Banda resumen ejecutiva antes de la tabla
                    var metaBanner = {
                        margin: [0, 0, 0, 10],
                        table: {
                            widths: ['*', 'auto'],
                            body: [[
                                {
                                    text: 'Módulo: ' + reportTitle + (searchVal ? ('   |   Filtro aplicado: "' + searchVal + '"') : ''),
                                    bold: true, fontSize: 9, color: '#0f291e', fillColor: '#ecfdf5', margin: [8, 6, 8, 6]
                                },
                                {
                                    text: 'Registros exportados: ' + rowCount,
                                    bold: true, fontSize: 8.5, color: '#166534', fillColor: '#ecfdf5', alignment: 'right', margin: [8, 6, 8, 6]
                                }
                            ]]
                        },
                        layout: {
                            hLineWidth: function () { return 0.6; },
                            vLineWidth: function () { return 0.6; },
                            hLineColor: function () { return '#bbf7d0'; },
                            vLineColor: function () { return '#bbf7d0'; }
                        }
                    };

                    doc.content = tableNode ? [metaBanner, tableNode] : [metaBanner];
                };

                return origPdfAction.call(this, e, dt, node, cfg);
            };
        }

        // ---- IMPRESIÓN CORPORATIVA LIMPIA ----
        if (btns.print && !btns.print.__cmiPatched) {
            var origPrintAction = btns.print.action;
            btns.print.__cmiPatched = true;
            btns.print.action = function (e, dt, node, config) {
                var reportTitle = getCleanReportTitle();
                var colIdxs = getExportableColumnIndexes(dt);
                var cfg = jQuery.extend(true, {}, config);
                cfg.title = '';
                cfg.exportOptions = jQuery.extend(true, {}, cfg.exportOptions || {}, { columns: colIdxs });
                cfg.customize = function (win) {
                    var $body = jQuery(win.document.body);
                    $body.css({ 'font-family': 'Arial, sans-serif', 'font-size': '10pt', 'color': '#0f172a', 'padding': '20px' });
                    $body.find('img').remove();
                    $body.prepend(
                        '<div style="display:flex;justify-content:space-between;align-items:center;border-bottom:2px solid #15803d;padding-bottom:10px;margin-bottom:16px;">'
                        + '<div style="display:flex;align-items:center;gap:12px;">'
                        + '<img src="' + CMI_META.logoUrl + '" style="height:44px;width:auto;">'
                        + '<div><div style="font-size:14px;font-weight:900;color:#0f291e;">' + CMI_META.company + '</div>'
                        + '<div style="font-size:10px;color:#475569;">' + CMI_META.nit + ' · ' + CMI_META.address + '</div>'
                        + '<div style="font-size:10px;color:#15803d;font-weight:700;">' + CMI_META.contact + '</div></div></div>'
                        + '<div style="text-align:right;font-size:10px;color:#334155;">'
                        + '<div style="font-weight:900;color:#15803d;font-size:11px;">' + reportTitle + '</div>'
                        + '<div>Emitido: ' + getFormattedNow() + '</div>'
                        + '<div>Por: ' + CMI_META.userName + '</div></div></div>'
                    );
                    $body.find('table').css({ 'width': '100%', 'border-collapse': 'collapse', 'font-size': '9.5pt' });
                    $body.find('table thead th').css({ 'background': '#14532d', 'color': '#ffffff', 'padding': '7px 8px', 'text-align': 'left', 'border': '1px solid #14532d' });
                    $body.find('table tbody td').css({ 'padding': '6px 8px', 'border': '1px solid #cbd5e1' });
                };
                return origPrintAction.call(this, e, dt, node, cfg);
            };
        }

        // ---- EXCEL / CSV / COPY SIN COLUMNA ACCIONES ----
        ['excelHtml5', 'csvHtml5', 'copyHtml5'].forEach(function (key) {
            if (btns[key] && !btns[key].__cmiPatched) {
                var orig = btns[key].action;
                btns[key].__cmiPatched = true;
                btns[key].action = function (e, dt, node, config) {
                    var reportTitle = getCleanReportTitle();
                    var cfg = jQuery.extend(true, {}, config);
                    if (!cfg.filename) cfg.filename = getSlugFileName(reportTitle);
                    cfg.exportOptions = jQuery.extend(true, {}, cfg.exportOptions || {}, {
                        columns: getExportableColumnIndexes(dt)
                    });
                    return orig.call(this, e, dt, node, cfg);
                };
            }
        });
    }

    // 3. Estandarizador visual de TODOS los botones de DataTables y filas .divAcciones
    function standardizeToolbarButtons(root) {
        var scope = root || document;
        var buttons = scope.querySelectorAll('.dt-buttons .dt-button');
        buttons.forEach(function (btn) {
            if (btn.getAttribute('data-cmi-std') === '1') return;
            var rawText = (btn.textContent || '').replace(/\s+/g, ' ').trim();
            var low = rawText.toLowerCase();
            var cls = 'cmi-dtb-neutral';
            var icon = '';
            var label = rawText;

            if (low.indexOf('ingresar') !== -1 || low.indexOf('nuevo') !== -1 || low.indexOf('nueva') !== -1 || low.indexOf('crear') !== -1) {
                cls = 'cmi-dtb-create';
                icon = 'add_circle';
                label = rawText.replace(/^\+\s*/, '');
            } else if (low === 'pdf' || low.indexOf('pdf') !== -1) {
                cls = 'cmi-dtb-pdf';
                icon = 'picture_as_pdf';
                label = 'PDF';
            } else if (low === 'excel' || low.indexOf('exportar') !== -1 || low.indexOf('excel') !== -1) {
                cls = 'cmi-dtb-excel';
                icon = 'grid_on';
                label = low.indexOf('exportar') !== -1 ? 'Exportar Excel' : 'Excel';
            } else if (low === 'csv' || low.indexOf('csv') !== -1) {
                cls = 'cmi-dtb-csv';
                icon = 'description';
                label = 'CSV';
            } else if (low.indexOf('importar') !== -1) {
                cls = 'cmi-dtb-import';
                icon = 'cloud_upload';
                label = 'Importar';
            } else if (low.indexOf('imprimir') !== -1) {
                cls = 'cmi-dtb-print';
                icon = 'print';
                label = 'Imprimir';
            } else if (low.indexOf('copiar') !== -1) {
                cls = 'cmi-dtb-copy';
                icon = 'content_copy';
                label = 'Copiar';
            } else if (low.indexOf('visibilidad') !== -1 || low.indexOf('column') !== -1) {
                cls = 'cmi-dtb-neutral';
                icon = 'view_column';
                label = 'Columnas';
            } else if (low.indexOf('fila') !== -1 || low.indexOf('mostrar') !== -1 || btn.classList.contains('buttons-page-length')) {
                cls = 'cmi-dtb-neutral';
                icon = 'format_list_numbered';
                // Conservar texto dinámico de pageLength
            }

            btn.classList.add(cls);
            btn.setAttribute('data-cmi-std', '1');
            if (icon) {
                // Evitar destruir el caret interno de dropdowns de colvis/pageLength
                var span = btn.querySelector('span');
                if (btn.classList.contains('buttons-page-length') || btn.classList.contains('buttons-colvis')) {
                    if (!btn.querySelector('i.material-icons')) {
                        var ic = document.createElement('i');
                        ic.className = 'material-icons';
                        ic.textContent = icon;
                        btn.insertBefore(ic, btn.firstChild);
                    }
                    if (btn.classList.contains('buttons-colvis') && span) {
                        span.textContent = 'Columnas';
                    }
                } else {
                    btn.innerHTML = '<i class="material-icons">' + icon + '</i><span>' + label + '</span>';
                }
            }
        });
    }

    function standardizeRowActions(root) {
        var scope = root || document;
        var items = scope.querySelectorAll('.divAcciones a, .divAcciones button');
        items.forEach(function (el) {
            if (el.getAttribute('data-cmi-row-std') === '1') return;
            var txt = (el.textContent || '').trim().toLowerCase();
            if (el.querySelector('i.material-icons')) {
                el.setAttribute('data-cmi-row-std', '1');
                return;
            }
            if (txt === 'ver' || txt === 'detalle') {
                el.classList.add('cmi-row-view');
                el.innerHTML = '<i class="material-icons">visibility</i><span>Ver</span>';
            } else if (txt === 'editar') {
                el.classList.add('cmi-row-edit');
                el.innerHTML = '<i class="material-icons">edit</i><span>Editar</span>';
            } else if (txt === 'eliminar' || el.classList.contains('botonEliminar')) {
                el.classList.add('cmi-row-del');
                el.innerHTML = '<i class="material-icons">delete</i><span>Eliminar</span>';
            } else if (txt === 'restaurar' || el.classList.contains('botonRestaurar')) {
                el.classList.add('cmi-row-restore');
                el.innerHTML = '<i class="material-icons">restore</i><span>Restaurar</span>';
            }
            el.setAttribute('data-cmi-row-std', '1');
        });
    }

    // Ejecutar parches de inmediato (antes de DOMContentLoaded)
    patchDataTablesExtensions();

    if (typeof jQuery !== 'undefined') {
        jQuery(document).on('preInit.dt', function () {
            patchDataTablesExtensions();
        });
        jQuery(document).on('init.dt draw.dt buttons-action.dt column-visibility.dt length.dt', function (e, settings) {
            var wrap = settings && settings.nTableWrapper ? settings.nTableWrapper : document;
            standardizeToolbarButtons(wrap);
            standardizeRowActions(wrap);
        });
        jQuery(function () {
            patchDataTablesExtensions();
            standardizeToolbarButtons(document);
            standardizeRowActions(document);
            setTimeout(function () {
                standardizeToolbarButtons(document);
                standardizeRowActions(document);
            }, 600);
        });
    }
})();
</script>
