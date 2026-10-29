@extends('theme.frontoffice.layouts.template')

@section('title', 'Simulador de Leasing Habitacional en Colombia | Consulta Mis Inmuebles')

@section('meta')
<meta name="description" content="Simulador de leasing habitacional. Calcula el canon mensual y la opción de compra de tu vivienda financiada mediante leasing en Colombia." />
<meta name="keywords" content="simulador leasing habitacional, calcular leasing vivienda, canon mensual leasing, opcion de compra leasing" />
<meta property="og:title" content="Simulador de Leasing Habitacional en Colombia | Consulta Mis Inmuebles" />
<meta property="og:description" content="Simulador de leasing habitacional. Calcula el canon mensual y la opción de compra de tu vivienda financiada mediante leasing en Colombia." />
<meta name="twitter:title" content="Simulador de Leasing Habitacional en Colombia | Consulta Mis Inmuebles" />
<meta name="twitter:description" content="Simulador de leasing habitacional. Calcula el canon mensual y la opción de compra de tu vivienda financiada mediante leasing en Colombia." />
@endsection

@section('content')
<!-- Breadcrumb -->
<div class="container">
    <ol class="breadcrumb">
        <li><a href="{{ url('/') }}">Inicio</a></li>
        <li class="active">Simulador de Leasing Habitacional</li>
    </ol>
</div>
<!-- end Breadcrumb -->

<div class="container">
    <header><h1 class="green-text">Simulador de Leasing Habitacional</h1></header>
    <div class="row">
        <div class="col-md-8 col-md-offset-2">
            <div class="box" style="padding: 30px; background: #fff; border: 1px solid #e1e1e1; margin-bottom: 50px; border-radius: 5px;">
                <p>Calcula el canon mensual de tu leasing habitacional (Financiación hasta el 80%).</p>
                
                <div class="form-group">
                    <label for="valor_inmueble">Valor del inmueble ($):</label>
                    <input type="number" id="valor_inmueble" class="form-control" placeholder="Ej: 300000000">
                </div>
                
                <div class="form-group">
                    <label for="tasa_interes">Tasa de interés efectiva anual (%):</label>
                    <input type="number" id="tasa_interes" class="form-control" value="11.5" step="0.1">
                </div>
                
                <div class="form-group">
                    <label for="plazo">Plazo (Años):</label>
                    <input type="number" id="plazo" class="form-control" value="15" max="30" min="5">
                </div>

                <div class="form-group">
                    <label for="opcion_compra">Opción de compra al final (%):</label>
                    <input type="number" id="opcion_compra" class="form-control" value="10" max="30" min="0">
                </div>
                
                <button onclick="calcularLeasing()" class="btn btn-default" style="background-color: #0f5132; color: #fff; border: none; padding: 10px 20px; font-weight: bold;">Simular Leasing</button>
                
                <div id="resultado_leasing" style="margin-top: 25px; padding: 20px; background: #e6f0ff; border-radius: 5px; display: none;">
                    <h3 class="green-text" style="margin-top: 0;">Resultados de Simulación</h3>
                    <p><strong>Valor a financiar (80%):</strong> $<span id="res_financiar"></span></p>
                    <p><strong>Canon mensual aproximado:</strong> $<span id="res_cuota"></span></p>
                    <p><strong>Valor de Opción de Compra:</strong> $<span id="res_opcion"></span></p>
                    <small style="color: #666;">* Valores de referencia sujetos a políticas de la entidad financiera. No incluye seguros.</small>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function calcularLeasing() {
    var valor = parseFloat(document.getElementById('valor_inmueble').value);
    var tasaEA = parseFloat(document.getElementById('tasa_interes').value);
    var plazoAños = parseInt(document.getElementById('plazo').value);
    var opcionCompraPorc = parseFloat(document.getElementById('opcion_compra').value);
    
    if (isNaN(valor) || valor <= 0) {
        alert("Por favor ingrese un valor de inmueble válido.");
        return;
    }
    
    // Hasta 80% para leasing
    var valorFinanciar = valor * 0.80;
    var valorOpcionCompra = valorFinanciar * (opcionCompraPorc / 100);
    
    var tasaMensual = (Math.pow(1 + (tasaEA / 100), 1 / 12) - 1);
    var numeroPagos = plazoAños * 12;
    
    // Fórmula con valor residual (opción de compra):
    var factor = Math.pow(1 + tasaMensual, numeroPagos);
    var canonMensual = (valorFinanciar - (valorOpcionCompra / factor)) * (tasaMensual / (1 - (1 / factor)));
    
    document.getElementById('res_financiar').innerText = Math.round(valorFinanciar).toLocaleString('es-CO');
    document.getElementById('res_cuota').innerText = Math.round(canonMensual).toLocaleString('es-CO');
    document.getElementById('res_opcion').innerText = Math.round(valorOpcionCompra).toLocaleString('es-CO');
    document.getElementById('resultado_leasing').style.display = 'block';
}
</script>
@endsection
