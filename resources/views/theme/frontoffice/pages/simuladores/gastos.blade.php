@extends('theme.frontoffice.layouts.template')

@section('title', 'Simulador de Gastos Notariales y de Registro | Consulta Mis Inmuebles')

@section('meta')
<meta name="description" content="Calcula los gastos de escrituración, derechos notariales, beneficencia y registro al comprar o vender un inmueble en Colombia." />
<meta name="keywords" content="simulador gastos notariales, calcular gastos de escrituracion, gastos de registro inmueble colombia, retencion en la fuente venta inmueble" />
<meta property="og:title" content="Simulador de Gastos Notariales y de Registro | Consulta Mis Inmuebles" />
<meta property="og:description" content="Calcula los gastos de escrituración, derechos notariales, beneficencia y registro al comprar o vender un inmueble en Colombia." />
<meta name="twitter:title" content="Simulador de Gastos Notariales y de Registro | Consulta Mis Inmuebles" />
<meta name="twitter:description" content="Calcula los gastos de escrituración, derechos notariales, beneficencia y registro al comprar o vender un inmueble en Colombia." />
@endsection

@section('content')
<!-- Breadcrumb -->
<div class="container">
    <ol class="breadcrumb">
        <li><a href="{{ url('/') }}">Inicio</a></li>
        <li class="active">Simulador de Gastos Notariales</li>
    </ol>
</div>
<!-- end Breadcrumb -->

<div class="container">
    <header><h1 class="green-text">Simulador de Gastos Notariales y de Registro</h1></header>
    <div class="row">
        <div class="col-md-8 col-md-offset-2">
            <div class="box" style="padding: 30px; background: #fff; border: 1px solid #e1e1e1; margin-bottom: 50px; border-radius: 5px;">
                <p>Calcula un aproximado de los gastos de escrituración y registro al comprar un inmueble nuevo o usado en Colombia.</p>
                
                <div class="form-group">
                    <label for="valor_venta">Valor comercial de venta del inmueble ($):</label>
                    <input type="number" id="valor_venta" class="form-control" placeholder="Ej: 200000000">
                </div>
                
                <div class="form-group">
                    <label for="tipo_inmueble">Tipo de inmueble:</label>
                    <select id="tipo_inmueble" class="form-control">
                        <option value="usado">Usado</option>
                        <option value="nuevo">Nuevo</option>
                    </select>
                </div>
                
                <button onclick="calcularGastos()" class="btn btn-default" style="background-color: #0f5132; color: #fff; border: none; padding: 10px 20px; font-weight: bold;">Simular Gastos</button>
                
                <div id="resultado_gastos" style="margin-top: 25px; padding: 20px; background: #e6f0ff; border-radius: 5px; display: none;">
                    <h3 class="green-text" style="margin-top: 0;">Resultados de Simulación</h3>
                    <p style="margin-bottom: 5px;"><strong>A cargo del Comprador (Aproximado):</strong></p>
                    <ul style="margin-bottom: 15px;">
                        <li>Gastos Notariales (50%): $<span id="res_notariado_comprador"></span></li>
                        <li>Impuesto de Beneficencia y Registro: $<span id="res_registro"></span></li>
                        <li><strong>Total Comprador: $<span id="res_total_comprador" style="color:#0f5132;"></span></strong></li>
                    </ul>

                    <p style="margin-bottom: 5px;"><strong>A cargo del Vendedor (Aproximado):</strong></p>
                    <ul style="margin-bottom: 15px;">
                        <li>Gastos Notariales (50%): $<span id="res_notariado_vendedor"></span></li>
                        <li>Retención en la fuente (1%): $<span id="res_retencion"></span></li>
                        <li><strong>Total Vendedor: $<span id="res_total_vendedor" style="color:#0f5132;"></span></strong></li>
                    </ul>
                    
                    <small style="color: #666;">* Los valores mostrados son aproximaciones referenciales (Notariado ~0.54% a dividir en 2, Registro ~1.67%). Las tarifas exactas pueden variar dependiendo de la notaría, la ciudad y si existen actos adicionales (como hipotecas, afectación a vivienda familiar, etc.). No se incluyen gastos de avalúo o estudio de títulos.</small>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function calcularGastos() {
    var valor = parseFloat(document.getElementById('valor_venta').value);
    var tipo = document.getElementById('tipo_inmueble').value;
    
    if (isNaN(valor) || valor <= 0) {
        alert("Por favor ingrese un valor de inmueble válido.");
        return;
    }
    
    // Tarifas aproximadas Colombia 2024
    // Gastos notariales: 0.54% del valor (se divide 50/50)
    var gastosNotarialesTotales = valor * 0.0054;
    var notariadoComprador = gastosNotarialesTotales / 2;
    var notariadoVendedor = gastosNotarialesTotales / 2;
    
    // Retención en la fuente (1% a cargo del vendedor para personas naturales, puede variar)
    var retencionVendedor = valor * 0.01;
    
    // Impuesto de beneficencia (1%) y Registro (0.67%) = ~1.67% a cargo del comprador. 
    var registroComprador = valor * 0.0167;
    
    var totalComprador = notariadoComprador + registroComprador;
    var totalVendedor = notariadoVendedor + retencionVendedor;
    
    document.getElementById('res_notariado_comprador').innerText = Math.round(notariadoComprador).toLocaleString('es-CO');
    document.getElementById('res_registro').innerText = Math.round(registroComprador).toLocaleString('es-CO');
    document.getElementById('res_total_comprador').innerText = Math.round(totalComprador).toLocaleString('es-CO');
    
    document.getElementById('res_notariado_vendedor').innerText = Math.round(notariadoVendedor).toLocaleString('es-CO');
    document.getElementById('res_retencion').innerText = Math.round(retencionVendedor).toLocaleString('es-CO');
    document.getElementById('res_total_vendedor').innerText = Math.round(totalVendedor).toLocaleString('es-CO');
    
    document.getElementById('resultado_gastos').style.display = 'block';
}
</script>
@endsection
