@extends('theme.frontoffice.layouts.template')

@section('title', 'Simulador de Compra de Cartera Hipotecaria | Consulta Mis Inmuebles')

@section('meta')
<meta name="description" content="Calcula tu ahorro al cambiar de banco con nuestro simulador de compra de cartera hipotecaria. Conoce la nueva cuota mensual y el ahorro total en intereses." />
<meta name="keywords" content="simulador compra de cartera, compra de cartera hipotecaria, calcular ahorro hipoteca, mejorar tasa de interes vivienda" />
<meta property="og:title" content="Simulador de Compra de Cartera Hipotecaria | Consulta Mis Inmuebles" />
<meta property="og:description" content="Calcula tu ahorro al cambiar de banco con nuestro simulador de compra de cartera hipotecaria. Conoce la nueva cuota mensual y el ahorro total en intereses." />
<meta name="twitter:title" content="Simulador de Compra de Cartera Hipotecaria | Consulta Mis Inmuebles" />
<meta name="twitter:description" content="Calcula tu ahorro al cambiar de banco con nuestro simulador de compra de cartera hipotecaria. Conoce la nueva cuota mensual y el ahorro total en intereses." />
@endsection

@section('content')
<!-- Breadcrumb -->
<div class="container">
    <ol class="breadcrumb">
        <li><a href="{{ url('/') }}">Inicio</a></li>
        <li class="active">Simulador Compra de Cartera</li>
    </ol>
</div>
<!-- end Breadcrumb -->

<div class="container">
    <header><h1 class="green-text">Simulador Compra de Cartera</h1></header>
    <div class="row">
        <div class="col-md-8 col-md-offset-2">
            <div class="box" style="padding: 30px; background: #fff; border: 1px solid #e1e1e1; margin-bottom: 50px; border-radius: 5px;">
                <p>Descubre cuánto puedes ahorrar mensualmene mejorando la tasa de interés actual de tu crédito hipotecario o leasing.</p>
                
                <div class="form-group">
                    <label for="saldo_actual">Saldo actual de la deuda ($):</label>
                    <input type="number" id="saldo_actual" class="form-control" placeholder="Ej: 150000000">
                </div>
                
                <div class="form-group">
                    <label for="plazo_restante">Plazo restante (Meses):</label>
                    <input type="number" id="plazo_restante" class="form-control" value="120" min="12">
                </div>

                <div class="form-group">
                    <label for="tasa_actual">Tasa de interés actual (EA %):</label>
                    <input type="number" id="tasa_actual" class="form-control" value="15.0" step="0.1">
                </div>
                
                <div class="form-group">
                    <label for="tasa_nueva">Nueva tasa de interés (EA %):</label>
                    <input type="number" id="tasa_nueva" class="form-control" value="11.5" step="0.1">
                </div>
                
                <button onclick="calcularCartera()" class="btn btn-default" style="background-color: #0f5132; color: #fff; border: none; padding: 10px 20px; font-weight: bold;">Simular Compra de Cartera</button>
                
                <div id="resultado_cartera" style="margin-top: 25px; padding: 20px; background: #e6f0ff; border-radius: 5px; display: none;">
                    <h3 class="green-text" style="margin-top: 0;">Resultados de Simulación</h3>
                    <p><strong>Cuota mensual actual aproximada:</strong> $<span id="res_cuota_actual"></span></p>
                    <p><strong>Nueva cuota mensual aproximada:</strong> $<span id="res_cuota_nueva"></span></p>
                    <hr>
                    <h4 class="green-text" style="font-weight: bold;">¡Ahorro Mensual: $<span id="res_ahorro"></span>!</h4>
                    <p><strong>Ahorro Total en intereses:</strong> $<span id="res_ahorro_total"></span></p>
                    <small style="color: #666;">* Valores de referencia sujetos a políticas de la entidad financiera. No incluye seguros ni costos de traslado.</small>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function calcularCartera() {
    var saldo = parseFloat(document.getElementById('saldo_actual').value);
    var plazoMeses = parseInt(document.getElementById('plazo_restante').value);
    var tasaActual = parseFloat(document.getElementById('tasa_actual').value);
    var tasaNueva = parseFloat(document.getElementById('tasa_nueva').value);
    
    if (isNaN(saldo) || saldo <= 0) {
        alert("Por favor ingrese un saldo válido.");
        return;
    }
    
    var tasaMensualActual = (Math.pow(1 + (tasaActual / 100), 1 / 12) - 1);
    var tasaMensualNueva = (Math.pow(1 + (tasaNueva / 100), 1 / 12) - 1);
    
    var factorActual = Math.pow(1 + tasaMensualActual, plazoMeses);
    var cuotaActual = saldo * (tasaMensualActual * factorActual) / (factorActual - 1);
    
    var factorNueva = Math.pow(1 + tasaMensualNueva, plazoMeses);
    var cuotaNueva = saldo * (tasaMensualNueva * factorNueva) / (factorNueva - 1);
    
    var ahorroMensual = cuotaActual - cuotaNueva;
    var ahorroTotal = ahorroMensual * plazoMeses;
    
    document.getElementById('res_cuota_actual').innerText = Math.round(cuotaActual).toLocaleString('es-CO');
    document.getElementById('res_cuota_nueva').innerText = Math.round(cuotaNueva).toLocaleString('es-CO');
    
    if(ahorroMensual > 0) {
        document.getElementById('res_ahorro').innerText = Math.round(ahorroMensual).toLocaleString('es-CO');
        document.getElementById('res_ahorro_total').innerText = Math.round(ahorroTotal).toLocaleString('es-CO');
    } else {
        document.getElementById('res_ahorro').innerText = "0 (La tasa actual es mejor o igual)";
        document.getElementById('res_ahorro_total').innerText = "0";
    }
    
    document.getElementById('resultado_cartera').style.display = 'block';
}
</script>
@endsection
