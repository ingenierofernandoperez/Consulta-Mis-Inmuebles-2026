<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Recibo de Caja {{ $cashreceipt->id }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
        }
        .receipt-wrapper {
            margin-bottom: 30px;
            page-break-inside: avoid;
        }
        .header {
            width: 100%;
            display: table;
            margin-bottom: 10px;
        }
        .logo-container {
            display: table-cell;
            width: 50%;
            vertical-align: top;
        }
        .logo-container img {
            max-width: 250px;
        }
        .company-info {
            display: table-cell;
            width: 50%;
            text-align: right;
            vertical-align: top;
            font-size: 14px;
            color: #0b5d1e;
            font-weight: bold;
            line-height: 1.3;
        }
        .company-info span {
            color: #000;
            font-weight: normal;
        }
        .receipt-body {
            border: 2px solid #000;
            border-radius: 15px;
            padding: 15px 20px;
            margin-bottom: 10px;
        }
        .row-item {
            width: 100%;
            display: table;
            margin-bottom: 15px;
            font-size: 14px;
            color: #0b5d1e;
            font-weight: bold;
        }
        .label-cell {
            display: table-cell;
            width: 1%;
            white-space: nowrap;
            padding-right: 10px;
            vertical-align: bottom;
        }
        .value-cell {
            display: table-cell;
            border-bottom: 1px solid #000;
            color: #000;
            font-weight: normal;
            vertical-align: bottom;
        }
        
        .totals-container {
            width: 100%;
            display: table;
            margin-top: 20px;
            margin-bottom: 10px;
        }
        .total-box-wrapper {
            display: table-cell;
            width: 25%;
            text-align: center;
            vertical-align: middle;
        }
        .total-label {
            color: #0b5d1e;
            font-weight: bold;
            margin-bottom: 5px;
            font-size: 14px;
        }
        .amount-box {
            border: 2px solid #000;
            padding: 7px 0;
            border-radius: 10px;
            color: #000;
            width: 90%;
            margin: 0 auto;
            text-align: center;
            font-size: 14px;
        }
        
        .signature-section {
            margin-top: 30px;
            text-align: center;
            font-weight: bold;
            color: #0b5d1e;
        }
        .signature-line {
            display: inline-block;
            border-bottom: 1px solid #000;
            width: 250px;
            margin-left: 10px;
        }
        .footer {
            text-align: center;
            margin-top: 5px;
            font-weight: bold;
            font-size: 14px;
        }
        .footer .web {
            color: #0b5d1e;
        }
    </style>
</head>
<body>

    @php
        $fecha = \Carbon\Carbon::parse($cashreceipt->date);
    @endphp

    @for ($i = 0; $i < 2; $i++)
    <div class="receipt-wrapper">
        <div class="header">
            <div class="logo-container">
                <img src="https://consultamisinmuebles.com/images/agencies/long_logo/901575056-8.png" alt="Inmobiliaria">
            </div>
            <div class="company-info">
                Dirección: <span>Cra 3 #8-39 Edificio El Escorial</span><br>
                <span>Oficina T-6, Ibagué - Tolima.</span><br>
                Celular: <span>3203052255</span><br>
                Email: <span>inmobiliaria@consultamisinmuebles.com</span><br>
                NIT: <span>901.575.056-8</span>
            </div>
        </div>

        <div class="receipt-body">
            <div class="row-item">
                <div class="label-cell">RECIBÍ DE:</div>
                <div class="value-cell">{{ $cashreceipt->received_from }}</div>
            </div>
            
            <div class="row-item">
                <div class="label-cell">C.C.:</div>
                <div class="value-cell">{{ $cashreceipt->document_number }}</div>
            </div>
            
            <div class="row-item">
                <div class="label-cell">POR CONCEPTO DE:</div>
                <div class="value-cell">{{ $cashreceipt->concept }}</div>
            </div>
            <div class="row-item">
                <div class="label-cell"></div>
                <div class="value-cell">&nbsp;</div>
            </div>

            <div class="totals-container">
                <div class="total-box-wrapper">
                    <div class="total-label">FECHA</div>
                    <div class="amount-box">{{ $fecha->format('Y-m-d') }}</div>
                </div>
                <div class="total-box-wrapper">
                    <div class="total-label">TOTAL</div>
                    <div class="amount-box">$ {{ number_format($cashreceipt->total, 0, ',', '.') }}</div>
                </div>
                <div class="total-box-wrapper">
                    <div class="total-label">ABONO</div>
                    <div class="amount-box">$ {{ number_format($cashreceipt->payment, 0, ',', '.') }}</div>
                </div>
                <div class="total-box-wrapper">
                    <div class="total-label">SALDO</div>
                    <div class="amount-box">$ {{ number_format($cashreceipt->balance, 0, ',', '.') }}</div>
                </div>
            </div>

            <div class="signature-section">
                FIRMA AUTORIZADA, <div class="signature-line"></div>
            </div>
        </div>

        <div class="footer">
            <span class="web">Sitio Web:</span> www.consultamisinmuebles.com
        </div>
    </div>

    @endfor

</body>
</html>
