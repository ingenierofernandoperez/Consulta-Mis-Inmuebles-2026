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
    function translatePageLengthLabel(btn) {
        if (!btn) return;
        var span = btn.querySelector('span');
        var target = span || btn;
        var txt = (target.textContent || '').replace(/\s+/g, ' ').trim();
        var m = txt.match(/^Show\s+(\d+)\s+rows?$/i);
        if (m) {
            target.textContent = 'Mostrar ' + m[1] + ' filas';
        } else if (/^Show\s+all(?:\s+rows?)?$/i.test(txt)) {
            target.textContent = 'Mostrar todos';
        } else if (/^Mostrar\s+todas\s+las\s+filas$/i.test(txt)) {
            target.textContent = 'Mostrar todos';
        }
    }

    function standardizeToolbarButtons(root) {
        var scope = root || document;
        var buttons = scope.querySelectorAll('.dt-buttons .dt-button');
        buttons.forEach(function (btn) {
            // Siempre traducir pageLength (incluso después de cambiar la cantidad de filas)
            if (btn.classList.contains('buttons-page-length')) {
                translatePageLengthLabel(btn);
            }
            if (btn.getAttribute('data-cmi-std') === '1') return;
            var rawText = (btn.textContent || '').replace(/\s+/g, ' ').trim();
            var low = rawText.toLowerCase();
            var cls = 'cmi-dtb-neutral';
            var icon = '';
            var label = rawText;

            if (low.indexOf('ingresar') !== -1 || low.indexOf('nuevo') !== -1 || low.indexOf('nueva') !== -1 || low.indexOf('crear') !== -1 || low.indexOf('registrar') !== -1) {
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
                label = 'Excel';
            } else if (low === 'csv' || low.indexOf('csv') !== -1) {
                cls = 'cmi-dtb-csv';
                icon = 'description';
                label = 'CSV';
            } else if (low.indexOf('importar') !== -1) {
                cls = 'cmi-dtb-import';
                icon = 'cloud_upload';
                label = 'Importar';
            } else if (low.indexOf('imprimir') !== -1 || low === 'print') {
                cls = 'cmi-dtb-print';
                icon = 'print';
                label = 'Imprimir';
            } else if (low.indexOf('copiar') !== -1 || low === 'copy') {
                cls = 'cmi-dtb-copy';
                icon = 'content_copy';
                label = 'Copiar';
            } else if (low.indexOf('papelera') !== -1 || low.indexOf('restaurar') !== -1) {
                cls = 'cmi-dtb-trash';
                icon = 'restore';
                label = 'Papelera';
            } else if (low.indexOf('recargar') !== -1) {
                cls = 'cmi-dtb-reload';
                icon = 'refresh';
                label = 'Recargar';
            } else if (low.indexOf('limpiar') !== -1) {
                cls = 'cmi-dtb-clear';
                icon = 'clear_all';
                label = 'Limpiar';
            } else if (low.indexOf('visibilidad') !== -1 || low.indexOf('column') !== -1 || btn.classList.contains('buttons-colvis')) {
                cls = 'cmi-dtb-neutral';
                icon = 'view_column';
                label = 'Columnas';
            } else if (low.indexOf('fila') !== -1 || low.indexOf('mostrar') !== -1 || low.indexOf('show ') !== -1 || btn.classList.contains('buttons-page-length')) {
                cls = 'cmi-dtb-neutral';
                icon = 'format_list_numbered';
                translatePageLengthLabel(btn);
            }

            btn.classList.remove('cmi-dtb-neutral', 'cmi-dtb-create', 'cmi-dtb-pdf', 'cmi-dtb-excel', 'cmi-dtb-csv', 'cmi-dtb-import', 'cmi-dtb-print', 'cmi-dtb-copy', 'cmi-dtb-reload', 'cmi-dtb-trash', 'cmi-dtb-clear');
            btn.classList.add(cls);
            btn.setAttribute('data-cmi-std', '1');
            if (icon) {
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
                    if (btn.classList.contains('buttons-page-length')) {
                        translatePageLengthLabel(btn);
                    }
                } else {
                    btn.innerHTML = '<i class="material-icons">' + icon + '</i><span>' + label + '</span>';
                }
            }
        });
    }

    function applySemanticRowPill(el) {
        if (!el || el.getAttribute('data-cmi-row-std') === '1') return;
        var icEl = el.querySelector('i.material-icons');
        var icName = icEl ? (icEl.textContent || '').trim().toLowerCase() : '';
        var rawTxt = (el.textContent || '').replace(icName, '').replace(/\s+/g, ' ').trim().toLowerCase();
        var titleLow = (el.getAttribute('title') || '').trim().toLowerCase();
        var clsList = el.className || '';

        // Limpiar clases heredadas inconsistentes de Materialize/DataTables en botones de fila
        el.classList.remove('dt-button', 'text-black', 'text-white', 'white-text', 'black-text', 'btn', 'btn-small', 'waves-effect', 'waves-light', 'blue', 'amber', 'red', 'teal', 'green', 'orange', 'purple', 'indigo', 'darken-1', 'darken-2', 'darken-3', 'lighten-1');
        if (el.style) {
            el.style.padding = '';
            el.style.marginRight = '';
        }

        // Clasificación semántica unificada para TODOS los módulos
        if (el.classList.contains('botonRestaurar') || rawTxt === 'restaurar' || icName === 'restore' || titleLow.indexOf('restaurar') !== -1) {
            el.classList.add('cmi-row-restore');
            el.innerHTML = '<i class="material-icons">restore</i><span>Restaurar</span>';
        } else if (el.classList.contains('botonEliminar') || rawTxt === 'eliminar' || icName === 'delete' || icName === 'delete_outline' || titleLow.indexOf('eliminar') !== -1 || titleLow.indexOf('papelera') !== -1) {
            el.classList.add('cmi-row-del');
            el.innerHTML = '<i class="material-icons">delete</i>' + (rawTxt === 'eliminar' || !icName ? '<span>Eliminar</span>' : '');
        } else if (rawTxt === 'ver' || rawTxt === 'detalle' || icName === 'remove_red_eye' || icName === 'visibility' || titleLow.indexOf('ver ') === 0 || titleLow === 'ver') {
            el.classList.add('cmi-row-view');
            el.innerHTML = '<i class="material-icons">visibility</i>' + (rawTxt === 'ver' || rawTxt === 'detalle' || !icName ? '<span>Ver</span>' : '');
        } else if (rawTxt === 'editar' || icName === 'edit' || titleLow.indexOf('editar') !== -1) {
            el.classList.add('cmi-row-edit');
            el.innerHTML = '<i class="material-icons">edit</i>' + (rawTxt === 'editar' || !icName ? '<span>Editar</span>' : '');
        } else if (rawTxt === 'pdf' || icName === 'picture_as_pdf' || icName === 'print' || titleLow.indexOf('imprimir') !== -1 || titleLow.indexOf('comprobante') !== -1 || titleLow.indexOf('pdf') !== -1) {
            el.classList.add('cmi-row-print');
            el.innerHTML = '<i class="material-icons">' + (icName === 'print' ? 'print' : 'picture_as_pdf') + '</i>' + (rawTxt === 'pdf' ? '<span>PDF</span>' : '');
        } else if (icName === 'public' || icName === 'open_in_new' || icName === 'contact_mail' || icName === 'verified_user' || titleLow.indexOf('sitio web') !== -1 || titleLow.indexOf('carnet') !== -1) {
            el.classList.add('cmi-row-info');
            if (icName) el.innerHTML = '<i class="material-icons">' + icName + '</i>';
        } else if (icName === 'settings' || icName === 'border_color' || icName === 'tune' || titleLow.indexOf('configurar') !== -1 || titleLow.indexOf('firmar') !== -1) {
            el.classList.add('cmi-row-amber');
            if (icName) el.innerHTML = '<i class="material-icons">' + icName + '</i>';
        } else if (icName === 'assessment' || icName === 'bar_chart' || icName === 'help_outline' || icName === 'security' || icName === 'description' || titleLow.indexOf('resultado') !== -1 || titleLow.indexOf('pregunta') !== -1) {
            el.classList.add('cmi-row-purple');
            var safeIc = icName === 'bar_chart' ? 'assessment' : icName;
            if (safeIc) el.innerHTML = '<i class="material-icons">' + safeIc + '</i>';
        } else if (icName === 'check' && el.hasAttribute('disabled')) {
            el.classList.add('cmi-row-muted');
            el.innerHTML = '<i class="material-icons">check_circle</i>';
        } else if (icName === 'check' || el.classList.contains('btnQuickStatus')) {
            el.classList.add('cmi-row-view');
            el.innerHTML = '<i class="material-icons">check_circle</i>';
        }
        el.setAttribute('data-cmi-row-std', '1');
    }

    function standardizeRowActions(root) {
        var scope = root || document;

        // 1. Estandarizar todos los botones dentro de .divAcciones (texto, iconos legacy o .btn-small)
        scope.querySelectorAll('.divAcciones a, .divAcciones button').forEach(function (el) {
            applySemanticRowPill(el);
        });

        // 2. Estandarizar tablas legacy que imprimen iconos sueltos sin .divAcciones en la última columna
        scope.querySelectorAll('table.dataTable tbody tr').forEach(function (tr) {
            var lastTd = tr.lastElementChild;
            if (!lastTd || lastTd.getAttribute('data-cmi-bare-std') === '1') return;
            if (lastTd.querySelector('.divAcciones, .cmi-tbl-actions, .prop-act-btn, .notif-action-btns, .pb-actions')) {
                lastTd.setAttribute('data-cmi-bare-std', '1');
                return;
            }
            var bareLinks = Array.from(lastTd.children).filter(function (ch) {
                return (ch.tagName === 'A' || ch.tagName === 'BUTTON') && ch.querySelector('i.material-icons');
            });
            if (bareLinks.length >= 2) {
                var box = document.createElement('div');
                box.className = 'divAcciones';
                bareLinks.forEach(function (lnk) {
                    var ic = lnk.querySelector('i.material-icons');
                    if (ic && ic.getAttribute('title') && !lnk.getAttribute('title')) {
                        lnk.setAttribute('title', ic.getAttribute('title'));
                    }
                    box.appendChild(lnk);
                    applySemanticRowPill(lnk);
                });
                lastTd.appendChild(box);
            }
            lastTd.setAttribute('data-cmi-bare-std', '1');
        });
    }

    // Diccionario maestro 100% Español para TODOS los DataTables (garantiza CERO textos en inglés como "Show 15 rows")
    var CMI_SPANISH_LANG = {
        sProcessing: 'Procesando...',
        sLengthMenu: 'Mostrar _MENU_ registros',
        sZeroRecords: 'No se encontraron resultados',
        sEmptyTable: 'Ningún dato disponible en esta tabla',
        sInfo: 'Mostrando _START_ a _END_ de _TOTAL_ registros',
        sInfoEmpty: 'Mostrando 0 a 0 de 0 registros',
        sInfoFiltered: '(filtrado de un total de _MAX_ registros)',
        sSearch: 'Buscar:',
        sLoadingRecords: 'Cargando...',
        oPaginate: {
            sFirst: 'Primero',
            sLast: 'Último',
            sNext: 'Siguiente',
            sPrevious: 'Anterior'
        },
        buttons: {
            copy: 'Copiar',
            colvis: 'Columnas',
            print: 'Imprimir',
            copyTitle: 'Copiado al portapapeles',
            copySuccess: { _: '%d filas copiadas al portapapeles', 1: '1 fila copiada al portapapeles' },
            pageLength: { _: 'Mostrar %d filas', '-1': 'Mostrar todos' }
        }
    };

    // 4. Constructor estándar reusable window.cmiDataTableConfig(opts) para módulos modernos
    window.cmiDataTableConfig = function (opts) {
        opts = opts || {};
        var baseButtons = [
            { extend: 'pdfHtml5', className: 'dt-button cmi-dtb-pdf', text: 'PDF' },
            { extend: 'excelHtml5', className: 'dt-button cmi-dtb-excel', text: 'Excel' },
            { extend: 'csvHtml5', className: 'dt-button cmi-dtb-csv', text: 'CSV' },
            { extend: 'print', className: 'dt-button cmi-dtb-print', text: 'Imprimir' },
            { extend: 'copyHtml5', className: 'dt-button cmi-dtb-copy', text: 'Copiar' },
            'colvis',
            'pageLength'
        ];
        if (opts.createUrl) {
            baseButtons.unshift({
                text: opts.createLabel || 'Ingresar',
                className: 'dt-button cmi-dtb-create',
                action: function () { window.location.href = opts.createUrl; }
            });
        }
        return jQuery.extend(true, {
            responsive: true,
            processing: true,
            serverSide: true,
            dom: 'Bfrtip',
            pageLength: opts.pageLength || 15,
            lengthMenu: [[10, 15, 25, 50, 100, -1], ['10', '15', '25', '50', '100', 'Todos']],
            buttons: opts.buttons || baseButtons,
            language: jQuery.extend(true, {}, CMI_SPANISH_LANG)
        }, opts);
    };

    // 4B. NORMALIZADOR MAESTRO GLOBAL: intercepta TODOS los .DataTable() / .dataTable() de la plataforma
    // para que TODOS muestren EXACTAMENTE el mismo set completo, orden, español y diseño de botones!
    function findModuleActionLink(keywords, includeHero) {
        var dd = document.getElementById('dropdown1');
        if (dd) {
            var links = dd.querySelectorAll('a[href]');
            for (var i = 0; i < links.length; i++) {
                var txt = (links[i].textContent || '').trim().toLowerCase();
                var href = links[i].getAttribute('href') || '';
                if (!href || href === '#') continue;
                for (var k = 0; k < keywords.length; k++) {
                    if (txt.indexOf(keywords[k]) !== -1) {
                        return { text: (links[i].textContent || '').trim(), href: href };
                    }
                }
            }
        }
        if (includeHero) {
            var heroLinks = document.querySelectorAll('.cmi-bo-hero a[href]');
            for (var h = 0; h < heroLinks.length; h++) {
                var a = heroLinks[h];
                var hHref = a.getAttribute('href') || '';
                if (!hHref || hHref === '#' || a.getAttribute('target') === '_blank') continue;
                var cloneTxt = (a.textContent || '').replace(/\s+/g, ' ').trim();
                // Quitar texto del icono Material Icons si está dentro del enlace
                var ic = a.querySelector('i.material-icons');
                if (ic) cloneTxt = cloneTxt.replace((ic.textContent || '').trim(), '').trim();
                var hLow = cloneTxt.toLowerCase();
                for (var m = 0; m < keywords.length; m++) {
                    if (hLow.indexOf(keywords[m]) !== -1 || (keywords[m] === 'ingresar' && a.classList.contains('cmi-bo-btn-primary'))) {
                        return { text: cloneTxt, href: hHref };
                    }
                }
            }
        }
        return null;
    }

    function buildUnifiedButtons(rawButtons, tableEl) {
        var createBtn = null;
        var importBtn = null;
        var trashBtn = null;
        var customBtns = [];
        var isDashboardOrRestore = /\/(administracion|restore)\b/i.test(window.location.pathname || '');
        var isPrimaryTable = !isDashboardOrRestore && (!tableEl || document.querySelectorAll('table.dataTable, table#users, table.display, table.pb-table').length <= 2);

        var list = Array.isArray(rawButtons) ? rawButtons : [];
        list.forEach(function (b) {
            if (!b) return;
            if (typeof b === 'string') return;
            var ext = String(b.extend || '').toLowerCase();
            var txt = String(b.text || '').replace(/<[^>]+>/g, '').trim().toLowerCase();

            // Ignorar exportadores estándar y botones redundantes (se agregan unificados abajo)
            if (
                ext === 'pdfhtml5' || ext === 'pdf' ||
                ext === 'excelhtml5' || ext === 'excel' ||
                ext === 'csvhtml5' || ext === 'csv' ||
                ext === 'copyhtml5' || ext === 'copy' ||
                ext === 'print' || ext === 'colvis' || ext === 'pagelength' ||
                txt === 'pdf' || txt === 'excel' || txt === 'csv' ||
                txt === 'imprimir' || txt === 'copiar' || txt === 'exportar' ||
                txt.indexOf('exportar excel') !== -1 || txt.indexOf('visibilidad') !== -1 ||
                txt.indexOf('columnas') !== -1 || txt.indexOf('filas') !== -1
            ) {
                return;
            }

            if (!trashBtn && (txt === 'papelera' || txt === 'restaurar')) {
                trashBtn = jQuery.extend(true, {}, b, {
                    text: 'Papelera',
                    className: 'dt-button cmi-dtb-trash'
                });
                return;
            }

            if (!createBtn && (txt.indexOf('ingresar') !== -1 || txt.indexOf('nuevo') !== -1 || txt.indexOf('nueva') !== -1 || txt.indexOf('crear') !== -1 || txt.indexOf('registrar') !== -1)) {
                createBtn = jQuery.extend(true, {}, b, {
                    text: (b.text || 'Ingresar').replace(/<[^>]+>/g, '').replace(/^\+\s*/, '').trim(),
                    className: 'dt-button cmi-dtb-create'
                });
                return;
            }
            if (!importBtn && txt.indexOf('importar') !== -1) {
                importBtn = jQuery.extend(true, {}, b, {
                    text: 'Importar',
                    className: 'dt-button cmi-dtb-import'
                });
                return;
            }
            customBtns.push(b);
        });

        // Si el módulo principal tiene enlace Ingresar/Nuevo o Importar en #dropdown1 o .cmi-bo-hero y no lo incluyó en buttons, agregarlo automáticamente
        if (isPrimaryTable) {
            if (!createBtn) {
                var ddCreate = findModuleActionLink(['ingresar', 'nuevo ', 'nueva ', 'crear ', 'registrar '], true);
                if (ddCreate) {
                    createBtn = {
                        text: ddCreate.text,
                        className: 'dt-button cmi-dtb-create',
                        action: function () { window.location.href = ddCreate.href; }
                    };
                }
            }
            if (!importBtn) {
                var ddImport = findModuleActionLink(['importar'], true);
                if (ddImport) {
                    importBtn = {
                        text: 'Importar',
                        className: 'dt-button cmi-dtb-import',
                        action: function () { window.location.href = ddImport.href; }
                    };
                }
            }
        }

        // Guardar acción de Papelera en el nodo tabla para ubicarla al final tras Limpiar (sin duplicarla)
        if (tableEl && trashBtn && typeof trashBtn.action === 'function') {
            tableEl.__cmiTrashAction = trashBtn.action;
        }

        var extBtns = (jQuery.fn && jQuery.fn.dataTable && jQuery.fn.dataTable.ext && jQuery.fn.dataTable.ext.buttons)
            ? jQuery.fn.dataTable.ext.buttons
            : {};

        var master = [];
        if (createBtn) master.push(createBtn);
        if (extBtns.pdfHtml5) master.push({ extend: 'pdfHtml5', text: 'PDF', className: 'dt-button cmi-dtb-pdf' });
        if (extBtns.excelHtml5) master.push({ extend: 'excelHtml5', text: 'Excel', className: 'dt-button cmi-dtb-excel' });
        if (extBtns.csvHtml5) master.push({ extend: 'csvHtml5', text: 'CSV', className: 'dt-button cmi-dtb-csv' });
        if (extBtns.print) master.push({ extend: 'print', text: 'Imprimir', className: 'dt-button cmi-dtb-print' });
        if (extBtns.copyHtml5) master.push({ extend: 'copyHtml5', text: 'Copiar', className: 'dt-button cmi-dtb-copy' });
        if (importBtn) master.push(importBtn);
        customBtns.forEach(function (cb) { master.push(cb); });
        if (extBtns.colvis) master.push({ extend: 'colvis', text: 'Columnas', className: 'dt-button cmi-dtb-neutral' });
        if (extBtns.pageLength) master.push({ extend: 'pageLength', className: 'dt-button cmi-dtb-neutral' });

        return master;
    }

    function installGlobalDataTableUnifier() {
        if (typeof jQuery === 'undefined' || !jQuery.fn) return;
        ['DataTable', 'dataTable'].forEach(function (fnName) {
            var orig = jQuery.fn[fnName];
            if (typeof orig !== 'function' || orig.__cmiUnified) return;

            var wrapped = function (opts) {
                // Solo normalizar cuando se inicializa una tabla nueva (no en llamadas getter $(el).DataTable() sobre tabla existente)
                var isInit = (opts && typeof opts === 'object') || (!opts && this.length && !jQuery.fn.DataTable.isDataTable(this[0]));
                if (isInit && jQuery.fn.dataTable && jQuery.fn.dataTable.Buttons) {
                    patchDataTablesExtensions();
                    var cfg = jQuery.extend(true, {}, opts || {});
                    // Forzar barra unificada 'Bfrtip' (sin selector l duplicado porque ya va en botón pageLength)
                    cfg.dom = 'Bfrtip';
                    if (!cfg.lengthMenu) {
                        cfg.lengthMenu = [[10, 15, 25, 50, 100, -1], ['10', '15', '25', '50', '100', 'Todos']];
                    }
                    // Garantizar 100% Español en TODAS las tablas (incluso si tienen language inline o ninguno o CDN roto)
                    if (!cfg.language) {
                        cfg.language = jQuery.extend(true, {}, CMI_SPANISH_LANG);
                    } else if (cfg.language.url) {
                        if (/cdn\.datatables\.net/i.test(String(cfg.language.url))) {
                            cfg.language.url = @json(asset('assets/backoffice/js/scripts/es_es.json'));
                        }
                        cfg.language.buttons = jQuery.extend(true, {}, CMI_SPANISH_LANG.buttons, cfg.language.buttons || {});
                    } else {
                        cfg.language = jQuery.extend(true, {}, CMI_SPANISH_LANG, cfg.language);
                    }
                    cfg.buttons = buildUnifiedButtons(cfg.buttons, this[0]);
                    return orig.call(this, cfg);
                }
                return orig.apply(this, arguments);
            };
            // Copiar propiedades estáticas de $.fn.dataTable / $.fn.DataTable (ext, Api, isDataTable, etc.)
            for (var k in orig) {
                if (Object.prototype.hasOwnProperty.call(orig, k)) {
                    wrapped[k] = orig[k];
                }
            }
            wrapped.prototype = orig.prototype;
            wrapped.__cmiUnified = true;
            jQuery.fn[fnName] = wrapped;
        });
    }

    // 5. Inyectar funciones adicionales unificadas (Recargar, Limpiar Filtros, Papelera) en TODOS los DataTables
    function injectExtraToolbarActions(wrap, dtInstance) {
        if (!wrap) return;
        var bar = wrap.querySelector('.dt-buttons');
        if (!bar || bar.getAttribute('data-cmi-extras') === '1') return;
        bar.setAttribute('data-cmi-extras', '1');

        // Botón Recargar (AJAX sin refrescar página)
        var btnReload = document.createElement('button');
        btnReload.type = 'button';
        btnReload.className = 'dt-button cmi-dtb-reload';
        btnReload.setAttribute('data-cmi-std', '1');
        btnReload.title = 'Actualizar registros sin recargar la página';
        btnReload.innerHTML = '<i class="material-icons">refresh</i><span>Recargar</span>';
        btnReload.addEventListener('click', function () {
            if (dtInstance && dtInstance.ajax && dtInstance.ajax.url()) {
                dtInstance.ajax.reload(null, false);
                if (window.Swal && Swal.fire) {
                    Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: 'Tabla actualizada', showConfirmButton: false, timer: 1400 });
                }
            } else {
                window.location.reload();
            }
        });
        bar.appendChild(btnReload);

        // Botón Limpiar Filtros / Búsqueda
        var btnClear = document.createElement('button');
        btnClear.type = 'button';
        btnClear.className = 'dt-button cmi-dtb-clear';
        btnClear.setAttribute('data-cmi-std', '1');
        btnClear.title = 'Limpiar búsqueda y restaurar columnas visibles';
        btnClear.innerHTML = '<i class="material-icons">clear_all</i><span>Limpiar</span>';
        btnClear.addEventListener('click', function () {
            if (dtInstance) {
                dtInstance.search('').columns().search('');
                try { dtInstance.columns().visible(true); } catch (e) {}
                dtInstance.draw();
            }
        });
        bar.appendChild(btnClear);

        // Si el módulo tiene enlace "Restaurar" / "Papelera" en #dropdown1, en .cmi-bo-hero o en la config original, añadir botón directo Papelera
        var tblNode = wrap.querySelector('table.dataTable');
        var trashLink = findModuleActionLink(['restaurar', 'papelera'], true);
        if (!bar.querySelector('.cmi-dtb-trash')) {
            if (tblNode && typeof tblNode.__cmiTrashAction === 'function') {
                var btnTrashAct = document.createElement('button');
                btnTrashAct.type = 'button';
                btnTrashAct.className = 'dt-button cmi-dtb-trash';
                btnTrashAct.setAttribute('data-cmi-std', '1');
                btnTrashAct.title = 'Ver registros eliminados y restaurar';
                btnTrashAct.innerHTML = '<i class="material-icons">restore</i><span>Papelera</span>';
                btnTrashAct.addEventListener('click', function (ev) { tblNode.__cmiTrashAction(ev, dtInstance, btnTrashAct, {}); });
                bar.appendChild(btnTrashAct);
            } else if (trashLink && !/\/(administracion|restore)\b/i.test(window.location.pathname || '')) {
                var btnTrash = document.createElement('a');
                btnTrash.href = trashLink.href;
                btnTrash.className = 'dt-button cmi-dtb-trash';
                btnTrash.setAttribute('data-cmi-std', '1');
                btnTrash.title = 'Ver registros eliminados y restaurar';
                btnTrash.innerHTML = '<i class="material-icons">restore</i><span>Papelera</span>';
                bar.appendChild(btnTrash);
            }
        }
    }

    // 6. Auto-Modernización del Encabezado para los 60+ módulos legacy (sin .cmi-bo-hero)
    function upgradeLegacyHeader() {
        var bc = document.getElementById('breadcrumbs-wrapper');
        if (!bc || bc.getAttribute('data-cmi-upgraded') === '1') return;
        if (document.querySelector('.cmi-bo-hero')) return; // Ya tiene hero moderno

        bc.classList.add('cmi-legacy-upgraded');
        bc.setAttribute('data-cmi-upgraded', '1');

        // Extraer accesos rápidos de Ingresar y Restaurar del dropdown #dropdown1
        var dd = document.getElementById('dropdown1');
        var inner = bc.querySelector('.cmi-bc-inner');
        if (!dd || !inner) return;

        var createHref = null, restoreHref = null;
        dd.querySelectorAll('a[href]').forEach(function (a) {
            var t = (a.textContent || '').trim().toLowerCase();
            var h = a.getAttribute('href') || '';
            if (!h || h === '#') return;
            if (!createHref && (t === 'ingresar' || t.indexOf('nuevo') !== -1 || t.indexOf('crear') !== -1)) createHref = h;
            if (!restoreHref && t.indexOf('restaurar') !== -1) restoreHref = h;
        });

        var actionsParent = dd.parentElement;
        if (actionsParent && (createHref || restoreHref)) {
            var wrap = document.createElement('div');
            wrap.className = 'cmi-bc-quick-wrap';
            if (createHref) {
                var aC = document.createElement('a');
                aC.href = createHref;
                aC.className = 'cmi-bc-quick-btn';
                aC.innerHTML = '<i class="material-icons">add_circle</i><span>Ingresar</span>';
                wrap.appendChild(aC);
            }
            if (restoreHref) {
                var aR = document.createElement('a');
                aR.href = restoreHref;
                aR.className = 'cmi-bc-quick-btn is-amber';
                aR.innerHTML = '<i class="material-icons">restore</i><span>Papelera</span>';
                wrap.appendChild(aR);
            }
            actionsParent.insertBefore(wrap, actionsParent.firstChild);
            actionsParent.style.display = 'flex';
            actionsParent.style.alignItems = 'center';
            actionsParent.style.gap = '8px';
            actionsParent.style.flexWrap = 'wrap';
        }
    }

    // 7. Compatibilidad universal SweetAlert2 v11 para módulos legacy que revisan `result.value` o llaman `swal(...)`
    function patchSweetAlert2Compat() {
        if (typeof window.Swal === 'undefined' || !window.Swal.fire) return;
        if (!window.Swal.__cmiPatched) {
            var origFire = window.Swal.fire.bind(window.Swal);
            window.Swal.fire = function () {
                var p = origFire.apply(window.Swal, arguments);
                if (p && typeof p.then === 'function') {
                    return p.then(function (res) {
                        if (res && typeof res === 'object' && res.isConfirmed && typeof res.value === 'undefined') {
                            res.value = true;
                        }
                        return res;
                    });
                }
                return p;
            };
            window.Swal.__cmiPatched = true;
        }
        // Bridge global window.swal (SweetAlert v1 -> SweetAlert2 v11)
        if (typeof window.swal === 'undefined') {
            window.swal = function (arg1, arg2, arg3) {
                if (typeof arg1 === 'object' && arg1 !== null) {
                    var cfg = Object.assign({}, arg1);
                    if (cfg.type && !cfg.icon) {
                        cfg.icon = cfg.type;
                        delete cfg.type;
                    }
                    delete cfg.closeOnConfirm;
                    delete cfg.showLoaderOnConfirm;
                    if (!cfg.confirmButtonColor) cfg.confirmButtonColor = '#15803d';
                    if (!cfg.cancelButtonColor) cfg.cancelButtonColor = '#64748b';
                    return window.Swal.fire(cfg);
                }
                return window.Swal.fire({
                    title: arg1 || '',
                    text: arg2 || '',
                    icon: arg3 || 'info',
                    confirmButtonColor: '#15803d'
                });
            };
        }
    }

    // 7B. Modernizador automático de TODAS las vistas SHOW legacy (.section.users-view y fichas de detalle)
    function upgradeLegacyShowViews() {
        var uv = document.querySelector('#main .section.users-view');
        if (!uv || uv.getAttribute('data-cmi-show-upgraded') === '1') return;
        uv.setAttribute('data-cmi-show-upgraded', '1');

        // 1. Limpiar encabezado legacy (&nbsp;, "@" de demo) y dar pill al ID
        var mediaBody = uv.querySelector('.card-panel .media-body');
        if (mediaBody) {
            var heading = mediaBody.querySelector('.media-heading');
            if (heading) {
                heading.querySelectorAll('span').forEach(function (sp) {
                    var t = (sp.textContent || '').replace(/\u00a0/g, ' ').trim();
                    if (t === '@') {
                        sp.style.display = 'none';
                    } else {
                        sp.textContent = t;
                    }
                });
            }
            var idSpan = mediaBody.querySelector('.users-view-id');
            if (idSpan && idSpan.previousElementSibling) {
                var lbl = (idSpan.previousElementSibling.textContent || '').replace(/\u00a0/g, ' ').trim();
                var val = (idSpan.textContent || '').replace(/\u00a0/g, ' ').trim();
                var pill = document.createElement('span');
                pill.className = 'cmi-show-id-pill';
                pill.innerHTML = '<i class="material-icons" style="font-size:14px;">fingerprint</i><span>' + lbl + ' ' + val + '</span>';
                idSpan.previousElementSibling.remove();
                idSpan.replaceWith(pill);
            }
        }

        // 2. Fallback limpio si la imagen default no existe
        uv.querySelectorAll('img').forEach(function (img) {
            img.addEventListener('error', function () {
                if (this.getAttribute('data-cmi-fb') === '1') return;
                this.setAttribute('data-cmi-fb', '1');
                this.src = CMI_META.logoUrl;
                this.style.objectFit = 'contain';
                this.style.padding = '8px';
            });
            if (img.complete && img.naturalWidth === 0) {
                img.setAttribute('data-cmi-fb', '1');
                img.src = CMI_META.logoUrl;
                img.style.objectFit = 'contain';
                img.style.padding = '8px';
            }
        });

        // 3. Reemplazar botones rotos (app-email.html) y agregar Volver + Imprimir Ficha
        var qBtns = uv.querySelector('.quick-action-btns');
        var listUrl = null;
        var bcLinks = document.querySelectorAll('#breadcrumbs-wrapper ol.breadcrumbs li a[href]');
        if (bcLinks.length >= 2) {
            listUrl = bcLinks[bcLinks.length - 1].getAttribute('href');
        }
        if (qBtns) {
            qBtns.querySelectorAll('a[href*="app-email.html"]').forEach(function (dead) { dead.remove(); });
            if (!qBtns.querySelector('.cmi-show-print-btn')) {
                var btnPrt = document.createElement('button');
                btnPrt.type = 'button';
                btnPrt.className = 'btn-small blue-grey darken-3 white-text cmi-show-print-btn';
                btnPrt.innerHTML = '<i class="material-icons">print</i><span>Imprimir Ficha</span>';
                btnPrt.addEventListener('click', function () { window.print(); });
                qBtns.insertBefore(btnPrt, qBtns.firstChild);
            }
            if (listUrl && !qBtns.querySelector('.cmi-show-back-btn')) {
                var btnBack = document.createElement('a');
                btnBack.href = listUrl;
                btnBack.className = 'btn-small blue-grey lighten-1 white-text cmi-show-back-btn';
                btnBack.innerHTML = '<i class="material-icons">arrow_back</i><span>Volver</span>';
                qBtns.insertBefore(btnBack, qBtns.firstChild);
            }
            // Añadir íconos a Editar / Eliminar si no los tienen
            qBtns.querySelectorAll('a').forEach(function (a) {
                if (a.querySelector('i.material-icons')) return;
                var txt = (a.textContent || '').trim().toLowerCase();
                if (txt === 'editar') {
                    a.classList.add('green', 'darken-3', 'white-text');
                    a.innerHTML = '<i class="material-icons">edit</i><span>Editar</span>';
                } else if (txt === 'eliminar') {
                    a.classList.add('red', 'darken-2', 'white-text');
                    a.innerHTML = '<i class="material-icons">delete</i><span>Eliminar</span>';
                }
            });
        }

        // 4. Agrupar tarjetas de auditoría + información en el Grid Ejecutivo de 2 columnas
        var directCards = Array.from(uv.children).filter(function (el) {
            return el.classList && el.classList.contains('card');
        });
        if (directCards.length >= 2) {
            var metaCard = directCards[0];
            var infoCard = directCards[1];

            // Agregar encabezado elegante a la tarjeta de auditoría si no tiene h6
            var metaContent = metaCard.querySelector('.card-content');
            if (metaContent && !metaContent.querySelector('h6')) {
                var hMeta = document.createElement('h6');
                hMeta.className = 'cmi-show-section-hdr';
                hMeta.innerHTML = '<i class="material-icons">history</i><span>Auditoría y Estado</span>';
                metaContent.insertBefore(hMeta, metaContent.firstChild);
            }

            // Modernizar encabezado de la tarjeta de información
            var infoHdr = infoCard.querySelector('h6');
            if (infoHdr) {
                infoHdr.classList.add('cmi-show-section-hdr');
                var ic = infoHdr.querySelector('i.material-icons');
                if (ic && (ic.textContent || '').trim() === 'error_outline') {
                    ic.textContent = 'info';
                }
            }

            var grid = document.createElement('div');
            grid.className = 'cmi-show-dossier-grid';
            uv.insertBefore(grid, metaCard);
            grid.appendChild(metaCard);
            grid.appendChild(infoCard);
        }

        // 5. Interceptar formularios DELETE legacy en vistas show para que respondan con Toast y redirijan (en vez de mostrar JSON crudo)
        document.querySelectorAll('form[method="post"], form[method="POST"]').forEach(function (frm) {
            var methodInp = frm.querySelector('input[name="_method"][value="DELETE"]');
            if (!methodInp || frm.getAttribute('data-cmi-del-hooked') === '1') return;
            frm.setAttribute('data-cmi-del-hooked', '1');
            var origSubmit = frm.submit.bind(frm);
            frm.submit = function () {
                var actionUrl = frm.getAttribute('action');
                var token = (frm.querySelector('input[name="_token"]') || {}).value || $('meta[name="csrf-token"]').attr('content');
                if (!actionUrl || typeof jQuery === 'undefined') {
                    return origSubmit();
                }
                jQuery.ajax({
                    url: actionUrl,
                    type: 'DELETE',
                    headers: { 'X-CSRF-TOKEN': token, 'Accept': 'application/json' },
                    success: function (resp) {
                        var msg = (resp && resp.message) ? resp.message : 'Registro eliminado correctamente.';
                        Swal.fire({ icon: 'success', title: 'Eliminado', text: msg, confirmButtonColor: '#15803d', timer: 1800, showConfirmButton: false })
                            .then(function () {
                                window.location.href = listUrl || document.referrer || '/administracion';
                            });
                    },
                    error: function (xhr) {
                        var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'No fue posible eliminar el registro.';
                        Swal.fire({ icon: 'error', title: 'Error', text: msg, confirmButtonColor: '#b91c1c' });
                    }
                });
            };
        });
    }

    // 8. Disparador automático para rutas legacy /print (?auto_print=1) y /generate (?auto_pdf=1)
    function checkAutoExportTrigger(wrap) {
        if (window.__cmiAutoExportFired) return;
        var params = new URLSearchParams(window.location.search || '');
        if (params.get('auto_pdf') === '1') {
            var pdfBtn = (wrap || document).querySelector('.dt-buttons .cmi-dtb-pdf');
            if (pdfBtn) {
                window.__cmiAutoExportFired = true;
                setTimeout(function () { pdfBtn.click(); }, 700);
            }
        } else if (params.get('auto_print') === '1') {
            var prtBtn = (wrap || document).querySelector('.dt-buttons .cmi-dtb-print');
            if (prtBtn) {
                window.__cmiAutoExportFired = true;
                setTimeout(function () { prtBtn.click(); }, 700);
            }
        }
    }

    // Ejecutar parches de inmediato (antes de DOMContentLoaded)
    patchDataTablesExtensions();
    installGlobalDataTableUnifier();
    patchSweetAlert2Compat();

    if (typeof jQuery !== 'undefined') {
        jQuery(document).on('preInit.dt', function () {
            patchDataTablesExtensions();
        });
        jQuery(document).on('init.dt draw.dt buttons-action.dt column-visibility.dt length.dt', function (e, settings) {
            var wrap = settings && settings.nTableWrapper ? settings.nTableWrapper : document;
            var dtApi = settings ? new jQuery.fn.dataTable.Api(settings) : null;
            standardizeToolbarButtons(wrap);
            injectExtraToolbarActions(wrap, dtApi);
            standardizeRowActions(wrap);
            if (e.type === 'draw') checkAutoExportTrigger(wrap);
        });
        jQuery(function () {
            patchDataTablesExtensions();
            patchSweetAlert2Compat();
            upgradeLegacyHeader();
            upgradeLegacyShowViews();
            standardizeToolbarButtons(document);
            standardizeRowActions(document);
            setTimeout(function () {
                upgradeLegacyHeader();
                upgradeLegacyShowViews();
                standardizeToolbarButtons(document);
                standardizeRowActions(document);
            }, 600);
        });
    }
})();
</script>
