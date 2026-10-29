@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Usuarios')

@section('head')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.user.index') }}">Usuarios</a></li>
    <li class="breadcrumb-item active">Pdf</li>
@endsection

@section('dropdowns')
    <li tabindex="0"><a class="grey-text text-darken-2" href="{{ route('backoffice.user.create') }}">Crear</a></li>
    <li tabindex="0"><a class="grey-text text-darken-2" href="{{ route('backoffice.user.import') }}">Importar</a></li>
    <li tabindex="0"><a class="grey-text text-darken-2" href="{{ route('backoffice.user.export') }}">Exportar</a></li>
    <li tabindex="0"><a class="grey-text text-darken-2" href="{{ route('backoffice.user.generate') }}">Pdf</a></li>
    <li class="divider" tabindex="-1"></li>
    <li tabindex="0"><a class="grey-text text-darken-2" href="{{ route('backoffice.user.restore') }}">Restaurar</a></li>
@endsection

@section('content')
<div class="section">
	<div id="basic-form" class="section">
		<div class="row">
			<div class="col s8">
				<div class="card">
					<div class="card-content">
						<div class="row">

		              	</div>
	              	</div>
				</div>
			</div>
            <div class="col s4">
				<div class="card">
					<div class="card-content">
						<div class="row">

		              	</div>
	              	</div>
				</div>
			</div>
		</div>
	</div>
</div>
@endsection

@section('foot')
@endsection
