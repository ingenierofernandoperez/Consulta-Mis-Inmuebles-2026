@extends('theme.frontoffice.layouts.template')

@section('title', 'Simulador de Crédito Hipotecario en Colombia | Consulta Mis Inmuebles')

@section('meta')
<meta name="description" content="Calcula la cuota mensual de tu crédito hipotecario en Colombia. Simula tu préstamo de vivienda con diferentes tasas de interés y plazos." />
<meta name="keywords" content="simulador credito hipotecario, credito de vivienda colombia, calcular cuota hipoteca, prestamo vivienda" />
<meta property="og:title" content="Simulador de Crédito Hipotecario en Colombia | Consulta Mis Inmuebles" />
<meta property="og:description" content="Calcula la cuota mensual de tu crédito hipotecario en Colombia. Simula tu préstamo de vivienda con diferentes tasas de interés y plazos." />
<meta name="twitter:title" content="Simulador de Crédito Hipotecario en Colombia | Consulta Mis Inmuebles" />
<meta name="twitter:description" content="Calcula la cuota mensual de tu crédito hipotecario en Colombia. Simula tu préstamo de vivienda con diferentes tasas de interés y plazos." />
@endsection

@section('content')
<!-- Breadcrumb -->
<div class="container">
    <ol class="breadcrumb">
        <li><a href="{{ url('/') }}">Inicio</a></li>
        <li class="active">Simulador de Crédito Hipotecario</li>
    </ol>
</div>
<!-- end Breadcrumb -->

<div class="container">
    <header><h1 class="green-text">Simulador de Crédito Hipotecario</h1></header>
    <div class="row">
        <div class="col-md-8 col-md-offset-2">
            <div class="box" style="padding: 30px; background: #fff; border: 1px solid #e1e1e1; margin-bottom: 50px; border-radius: 5px;">
                <p>Calcula el valor de la cuota mensual de tu crédito hipotecario (Financiación hasta el 70%).</p>

                <div class="form-group">
                    <label for="valor_inmueble">Valor del inmueble ($):</label>
                    <input type="number" id="valor_inmueble" class="form-control" placeholder="Ej: 300000000">
                </div>

                <div class="form-group">
                    <label for="tasa_interes">Tasa de interés efectiva anual (%):</label>
                    <input type="number" id="tasa_interes" class="form-control" value="12" step="0.1">
                </div>

                <div class="form-group">
                    <label for="plazo">Plazo (Años):</label>
                    <input type="number" id="plazo" class="form-control" value="15" max="30" min="5">
                </div>

                <button onclick="calcularHipotecario()" class="btn btn-default" style="background-color: #0f5132; color: #fff; border: none; padding: 10px 20px; font-weight: bold;">Simular Crédito</button>

                <div id="resultado_hipotecario" style="margin-top: 25px; padding: 20px; background: #e6f0ff; border-radius: 5px; display: none;">
                    <h3 class="green-text" style="margin-top: 0;">Resultados de Simulación</h3>
                    <p><strong>Valor a financiar (70%):</strong> $<span id="res_financiar"></span></p>
                    <p><strong>Cuota mensual aproximada:</strong> $<span id="res_cuota"></span></p>
                    <small style="color: #666;">* Valores de referencia sujetos a políticas de la entidad financiera. No incluye seguros.</small>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function calcularHipotecario() {
    var valor = parseFloat(document.getElementById('valor_inmueble').value);
    var tasaEA = parseFloat(document.getElementById('tasa_interes').value);
    var plazoAños = parseInt(document.getElementById('plazo').value);

    if (isNaN(valor) || valor <= 0) {
        alert("Por favor ingrese un valor de inmueble válido.");
        return;
    }

    // Hasta 70% para hipotecario
    var valorFinanciar = valor * 0.70;

    // Tasa Mensual (Aproximación simple: EA / 12 para simplificar la simulación o fórmula exacta: Math.pow(1+EA/100, 1/12) - 1)
    var tasaMensual = (Math.pow(1 + (tasaEA / 100), 1 / 12) - 1);
    var numeroPagos = plazoAños * 12;

    // Fórmula cuota fija: A = P * (r(1+r)^n) / ((1+r)^n - 1)
    var factor = Math.pow(1 + tasaMensual, numeroPagos);
    var cuotaMensual = valorFinanciar * (tasaMensual * factor) / (factor - 1);

    document.getElementById('res_financiar').innerText = Math.round(valorFinanciar).toLocaleString('es-CO');
    document.getElementById('res_cuota').innerText = Math.round(cuotaMensual).toLocaleString('es-CO');
    document.getElementById('resultado_hipotecario').style.display = 'block';
}
</script>
@endsection
