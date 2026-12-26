@php
    $cfg = $card['config'];
    $assets = $card['assets'];
    $isLongName = mb_strlen($card['fullname'], 'UTF-8') > 21;
@endphp
<div class="pdf-pair-block">
    @if(!empty($showCaption))
        <div class="pdf-pair-caption">
            Colaborador: {{ $card['fullname'] }} · {{ $card['doc_display'] }} · Código {{ $card['emp_code'] }}
        </div>
    @endif
    <table class="pdf-pair-table">
        <tr>
            {{-- ================= ANVERSO (FRONTAL) ================= --}}
            <td style="width:50%;">
                <div class="pdf-face-label">Anverso (Frente)</div>
                <div class="pdf-cut-guide">
                    <div class="cmi-id-card">
                        <img src="{{ $assets['front_header_svg'] }}" class="cmi-front-bg" alt="">

                        <div class="cmi-front-brand">
                            <table class="cmi-front-brand-tbl">
                                <tr>
                                    <td style="width:11mm;">
                                        <div class="cmi-logo-halo">
                                            @if(!empty($assets['logo_data_uri']))
                                                <img src="{{ $assets['logo_data_uri'] }}" alt="Logo">
                                            @endif
                                        </div>
                                    </td>
                                    <td style="padding-left:1.5mm;">
                                        <div class="cmi-brand-name">{{ $cfg['company_name'] }}</div>
                                        <div class="cmi-brand-tagline">{{ $cfg['tagline'] }}</div>
                                        <div class="cmi-brand-nit">{{ $cfg['nit'] }}</div>
                                    </td>
                                </tr>
                            </table>
                        </div>

                        <div class="cmi-avatar-ring">
                            <div class="cmi-avatar-inner">
                                <img src="{{ $card['photo_data_uri'] }}" alt="{{ $card['fullname'] }}">
                            </div>
                        </div>

                        <div class="cmi-front-identity">
                            <div class="cmi-person-name {{ $isLongName ? 'is-long' : '' }}">{{ $card['fullname'] }}</div>
                            <div class="cmi-person-title">{{ $card['primary_title'] }}</div>
                            @if(!empty($card['secondary_badge']))
                                <div class="cmi-person-role-pill">{{ $card['secondary_badge'] }}</div>
                            @endif
                        </div>

                        <div class="cmi-front-body">
                            <table class="cmi-front-body-tbl">
                                <tr>
                                    <td style="width:37.6mm;padding-right:1.2mm;">
                                        <div class="cmi-info-row">
                                            <span class="cmi-info-lbl">Identificación / ID</span>
                                            <span class="cmi-info-val">{{ $card['doc_display'] }} · {{ $card['emp_code'] }}</span>
                                        </div>
                                        <div class="cmi-info-row">
                                            <span class="cmi-info-lbl">Celular Corporativo</span>
                                            <span class="cmi-info-val">{{ $card['phone'] }}</span>
                                        </div>
                                        <div class="cmi-info-row">
                                            <span class="cmi-info-lbl">Correo Corporativo</span>
                                            <span class="cmi-info-val">{{ $card['email'] }}</span>
                                        </div>
                                        <div class="cmi-info-row" style="margin-bottom:0;">
                                            <span class="cmi-info-lbl">Sede / Ciudad</span>
                                            <span class="cmi-info-val">{{ $card['location'] }}</span>
                                        </div>
                                    </td>
                                    <td style="width:20mm;text-align:center;">
                                        <div class="cmi-qr-box">
                                            @if(!empty($card['qr_data_uri']))
                                                <img src="{{ $card['qr_data_uri'] }}" alt="QR">
                                            @endif
                                            <div class="cmi-qr-lbl">Verificar ID</div>
                                        </div>
                                    </td>
                                </tr>
                            </table>
                        </div>

                        <div class="cmi-front-webstrip">
                            <span>{{ $card['website'] }}</span>
                        </div>
                        <div class="cmi-front-bottom-bar"></div>
                    </div>
                </div>
            </td>

            {{-- ================= REVERSO (ESPALDA) ================= --}}
            <td style="width:50%;">
                <div class="pdf-face-label">Reverso (Respaldo Legal)</div>
                <div class="pdf-cut-guide">
                    <div class="cmi-id-card">
                        <div class="cmi-back-topbar">
                            <span>Credencial Oficial · {{ $cfg['nit'] }}</span>
                        </div>

                        <div class="cmi-back-legal">
                            <table class="cmi-legal-tbl">
                                <tr>
                                    <td class="cmi-legal-dot">&#8226;</td>
                                    <td>{{ $cfg['legal_bullet_1'] }}</td>
                                </tr>
                                <tr>
                                    <td class="cmi-legal-dot">&#8226;</td>
                                    <td>{{ $cfg['legal_bullet_2'] }}</td>
                                </tr>
                                <tr>
                                    <td class="cmi-legal-dot">&#8226;</td>
                                    <td>{{ $cfg['legal_bullet_3'] }}</td>
                                </tr>
                            </table>
                        </div>

                        <div class="cmi-back-meta">
                            <div class="cmi-back-meta-line">
                                Expedición: <strong>{{ $card['issued_date'] }}</strong> &nbsp;|&nbsp; Vigencia: <strong>{{ $card['expire_date'] }}</strong>
                            </div>
                            <div class="cmi-back-meta-line">
                                Código: <strong>{{ $card['emp_code'] }}</strong> &nbsp;|&nbsp; Estado: <strong style="color:#15803d;">{{ $card['active'] ? 'ACTIVO' : 'INACTIVO' }}</strong>
                            </div>
                        </div>

                        <div class="cmi-back-signature">
                            @if(!empty($assets['signature_data_uri']))
                                <img src="{{ $assets['signature_data_uri'] }}" class="cmi-sig-img" alt="Firma">
                            @endif
                            <div class="cmi-sig-rule"></div>
                            <div class="cmi-sig-name">{{ $cfg['signer_name'] }}</div>
                            <div class="cmi-sig-role">{{ $cfg['signer_title'] }}</div>
                        </div>

                        <div class="cmi-back-barcode">
                            @if(!empty($card['barcode_data_uri']))
                                <img src="{{ $card['barcode_data_uri'] }}" alt="Código de barras">
                            @endif
                            <div class="cmi-back-barcode-txt">{{ $card['emp_code'] }} · {{ $card['doc_number'] }}</div>
                        </div>

                        <img src="{{ $assets['back_footer_svg'] }}" class="cmi-back-bg" alt="">

                        <div class="cmi-back-footer-txt">
                            <div class="cmi-back-footer-brand">{{ $cfg['company_name'] }}</div>
                            <div class="cmi-back-footer-sub">{{ $cfg['website'] }} &nbsp;|&nbsp; {{ $cfg['company_phone'] }}</div>
                        </div>
                    </div>
                </div>
            </td>
        </tr>
    </table>
</div>
