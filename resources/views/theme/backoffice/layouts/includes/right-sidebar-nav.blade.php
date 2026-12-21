<aside id="right-sidebar-nav">
    <div id="slide-out-right" class="slide-out-right-sidenav sidenav rightside-navigation" style="width:320px;background:#f8fafc;">
        <div style="background:linear-gradient(135deg,#091712,#14532d);color:#fff;padding:18px 18px 16px;display:flex;align-items:center;justify-content:space-between;">
            <div>
                <div style="font-size:14.5px;font-weight:800;display:flex;align-items:center;gap:6px;">
                    <i class="material-icons" style="color:#86efac;font-size:20px;">widgets</i> Centro Rápido CMI
                </div>
                <div style="font-size:11.5px;color:#bbf7d0;margin-top:2px;">Accesos directos y mantenimiento</div>
            </div>
            <a href="javascript:void(0);" class="sidenav-close" style="color:#fff;display:inline-flex;padding:4px;"><i class="material-icons">close</i></a>
        </div>

        <div style="padding:16px;">
            <div style="font-size:11px;font-weight:800;text-transform:uppercase;letter-spacing:.07em;color:#64748b;margin-bottom:10px;">Creación Rápida</div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:18px;">
                <a href="{{ route('backoffice.property.create') }}" style="background:#fff;border:1px solid #e2e8f0;border-radius:11px;padding:12px 10px;text-align:center;text-decoration:none;color:#0f172a;display:flex;flex-direction:column;align-items:center;gap:5px;font-size:12px;font-weight:700;">
                    <i class="material-icons" style="color:#15803d;font-size:22px;">add_circle</i>
                    <span>Nuevo Inmueble</span>
                </a>
                <a href="{{ route('backoffice.juridica.contrataciones.create') }}" style="background:#fff;border:1px solid #e2e8f0;border-radius:11px;padding:12px 10px;text-align:center;text-decoration:none;color:#0f172a;display:flex;flex-direction:column;align-items:center;gap:5px;font-size:12px;font-weight:700;">
                    <i class="material-icons" style="color:#b45309;font-size:22px;">gavel</i>
                    <span>Nueva Contratación</span>
                </a>
                <a href="{{ route('backoffice.juridica.documentos.index') }}" style="background:#fff;border:1px solid #e2e8f0;border-radius:11px;padding:12px 10px;text-align:center;text-decoration:none;color:#0f172a;display:flex;flex-direction:column;align-items:center;gap:5px;font-size:12px;font-weight:700;">
                    <i class="material-icons" style="color:#1d4ed8;font-size:22px;">description</i>
                    <span>Modelos Jurídicos</span>
                </a>
                <a href="{{ route('backoffice.juridica.firmas.create') }}" style="background:#fff;border:1px solid #e2e8f0;border-radius:11px;padding:12px 10px;text-align:center;text-decoration:none;color:#0f172a;display:flex;flex-direction:column;align-items:center;gap:5px;font-size:12px;font-weight:700;">
                    <i class="material-icons" style="color:#0f766e;font-size:22px;">border_color</i>
                    <span>Solicitar Firma</span>
                </a>
                <a href="{{ route('backoffice.inventory.create') }}" style="background:#fff;border:1px solid #e2e8f0;border-radius:11px;padding:12px 10px;text-align:center;text-decoration:none;color:#0f172a;display:flex;flex-direction:column;align-items:center;gap:5px;font-size:12px;font-weight:700;">
                    <i class="material-icons" style="color:#4d7c3f;font-size:22px;">assignment_turned_in</i>
                    <span>Nuevo Inventario</span>
                </a>
                <a href="{{ route('backoffice.notification.create') }}" style="background:#fff;border:1px solid #e2e8f0;border-radius:11px;padding:12px 10px;text-align:center;text-decoration:none;color:#0f172a;display:flex;flex-direction:column;align-items:center;gap:5px;font-size:12px;font-weight:700;">
                    <i class="material-icons" style="color:#6d28d9;font-size:22px;">add_alert</i>
                    <span>Notificación</span>
                </a>
            </div>

            <div style="font-size:11px;font-weight:800;text-transform:uppercase;letter-spacing:.07em;color:#64748b;margin-bottom:8px;">Revistas y Catálogos 3D</div>
            <div style="background:#fff;border:1px solid #e2e8f0;border-radius:12px;overflow:hidden;margin-bottom:18px;">
                <a href="{{ route('frontoffice.catalogo.arriendos') }}" target="_blank" style="display:flex;align-items:center;gap:10px;padding:9px 13px;color:#0f172a;text-decoration:none;font-size:12.5px;font-weight:600;border-bottom:1px solid #f1f5f9;">
                    <i class="material-icons" style="color:#15803d;font-size:18px;">import_contacts</i> Revista 3D · Arriendos
                </a>
                <a href="{{ route('frontoffice.catalogo.ventas') }}" target="_blank" style="display:flex;align-items:center;gap:10px;padding:9px 13px;color:#0f172a;text-decoration:none;font-size:12.5px;font-weight:600;border-bottom:1px solid #f1f5f9;">
                    <i class="material-icons" style="color:#1d4ed8;font-size:18px;">import_contacts</i> Revista 3D · Ventas
                </a>
                <a href="{{ route('frontoffice.catalogo.servicios') }}" target="_blank" style="display:flex;align-items:center;gap:10px;padding:9px 13px;color:#0f172a;text-decoration:none;font-size:12.5px;font-weight:600;border-bottom:1px solid #f1f5f9;">
                    <i class="material-icons" style="color:#d97706;font-size:18px;">star</i> Catálogo 3D · Servicios
                </a>
                <a href="{{ route('frontoffice.manual.ingresar-inmueble') }}" target="_blank" style="display:flex;align-items:center;gap:10px;padding:9px 13px;color:#0f172a;text-decoration:none;font-size:12.5px;font-weight:600;">
                    <i class="material-icons" style="color:#6d28d9;font-size:18px;">import_contacts</i> Manual 3D · Ingresar Inmueble
                </a>
            </div>

            <div style="font-size:11px;font-weight:800;text-transform:uppercase;letter-spacing:.07em;color:#64748b;margin-bottom:8px;">Accesos por Área</div>
            <div style="background:#fff;border:1px solid #e2e8f0;border-radius:12px;overflow:hidden;margin-bottom:18px;">
                <a href="{{ route('backoffice.property.index') }}" style="display:flex;align-items:center;gap:10px;padding:9px 13px;color:#0f172a;text-decoration:none;font-size:12.5px;font-weight:600;border-bottom:1px solid #f1f5f9;">
                    <i class="material-icons" style="color:#15803d;font-size:18px;">location_city</i> Portafolio de Inmuebles
                </a>
                <a href="{{ route('backoffice.speciality.index') }}" style="display:flex;align-items:center;gap:10px;padding:9px 13px;color:#0f172a;text-decoration:none;font-size:12.5px;font-weight:600;border-bottom:1px solid #f1f5f9;">
                    <i class="material-icons" style="color:#15803d;font-size:18px;">school</i> Especialidades
                </a>
                <a href="{{ route('backoffice.bank.index') }}" style="display:flex;align-items:center;gap:10px;padding:9px 13px;color:#0f172a;text-decoration:none;font-size:12.5px;font-weight:600;border-bottom:1px solid #f1f5f9;">
                    <i class="material-icons" style="color:#1d4ed8;font-size:18px;">account_balance</i> Bancos Colombia
                </a>
                <a href="{{ route('backoffice.paymentgateway.index') }}" style="display:flex;align-items:center;gap:10px;padding:9px 13px;color:#0f172a;text-decoration:none;font-size:12.5px;font-weight:600;border-bottom:1px solid #f1f5f9;">
                    <i class="material-icons" style="color:#0369a1;font-size:18px;">credit_card</i> Pasarelas de Pago
                </a>
                <a href="{{ route('backoffice.popup_banner.index') }}" style="display:flex;align-items:center;gap:10px;padding:9px 13px;color:#0f172a;text-decoration:none;font-size:12.5px;font-weight:600;">
                    <i class="material-icons" style="color:#7c3aed;font-size:18px;">announcement</i> Banner Emergente
                </a>
            </div>

            <div style="font-size:11px;font-weight:800;text-transform:uppercase;letter-spacing:.07em;color:#64748b;margin-bottom:8px;">Sistema y Soporte</div>
            <div style="display:flex;flex-direction:column;gap:8px;">
                <a href="{{ url('/depurar') }}" style="display:flex;align-items:center;justify-content:center;gap:7px;padding:10px 12px;border-radius:10px;background:#fef3c7;color:#92400e;border:1px solid #fde68a;font-size:12.5px;font-weight:800;text-decoration:none;">
                    <i class="material-icons" style="font-size:18px;">cached</i> Limpiar y Depurar Caché
                </a>
                <a href="https://wa.me/573203052255?text=Hola%2C%20necesito%20soporte%20en%20el%20panel%20administrativo%20de%20Consulta%20Mis%20Inmuebles." target="_blank" rel="noopener" style="display:flex;align-items:center;justify-content:center;gap:7px;padding:10px 12px;border-radius:10px;background:#dcfce7;color:#166534;border:1px solid #bbf7d0;font-size:12.5px;font-weight:800;text-decoration:none;">
                    <i class="material-icons" style="font-size:18px;">headset_mic</i> Soporte WhatsApp (+57 320 305 2255)
                </a>
            </div>
        </div>
    </div>
</aside>
