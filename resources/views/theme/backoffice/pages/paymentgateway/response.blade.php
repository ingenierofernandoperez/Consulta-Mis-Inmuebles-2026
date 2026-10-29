@extends('theme.backoffice.layouts.admin')

@section('title', 'Respuesta de Pago')

@section('head')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.cashreceipt.index') }}" style="color:black;">Recibos de Caja</a></li>
    <li class="breadcrumb-item active">Estado de Pago</li>
@endsection

@section('content')
<div class="section">
    <div class="row">
        <div class="col s12 m8 offset-m2">
            <div class="card center-align" style="padding: 40px;">
                
                <i class="material-icons" style="font-size: 60px; color: #0b5d1e;">info_outline</i>
                <h4>Estado de tu transacción</h4>
                
                <p style="font-size: 16px;">Hemos recibido la respuesta de tu banco.</p>
                <p>Referencia de ePayco: <strong>{{ $ref_payco ?? 'N/A' }}</strong></p>

                <div style="margin-top: 30px;">
                    <p class="grey-text">Si el pago fue aprobado, el saldo de tu recibo se actualizará en los próximos minutos.</p>
                    <a href="{{ route('backoffice.cashreceipt.index') }}" class="btn waves-effect waves-light" style="margin-top: 15px;">Volver a mis recibos</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('foot')
@endsection
