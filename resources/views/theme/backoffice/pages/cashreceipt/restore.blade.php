@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Recibos de Caja')

@section('head')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.cashreceipt.index') }}" style="color:black;">Recibos de Caja</a></li>
    <li class="breadcrumb-item active">Restaurar</li>
@endsection

@section('dropdowns')
    <li tabindex="0"><a class="grey-text text-darken-2" href="{{ route('backoffice.cashreceipt.create') }}">Crear</a></li>
@endsection

@section('content')
<div class="section">
	<div id="basic-form" class="section">
		<div class="row">
			<div class="col s12 m12 l12">
				<div class="card">
					<div class="card-content">
                        <table class="striped">
                            <thead>
                                <tr>
                                    <th>Id</th>
                                    <th>Recibí de</th>
                                    <th>Acción</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($receipts as $receipt)
                                    <tr>
                                        <td>{{ $receipt->id }}</td>
                                        <td>{{ $receipt->received_from }}</td>
                                        <td>
                                            <form action="{{ route('backoffice.cashreceipt.make_restore', $receipt->id) }}" method="POST">
                                                {{ csrf_field() }}
                                                <button type="submit" class="btn btn-small green">Restaurar</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
	              	</div>
				</div>
			</div>
        </div>
	</div>
</div>
@endsection

@section('foot')
@endsection
