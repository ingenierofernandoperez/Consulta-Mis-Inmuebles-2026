@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Estratos de Inmuebles')

@section('head')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.stratum.index') }}" style="color:black;">Estratos</a></li>
    <li class="breadcrumb-item active">Editar</li>
@endsection

@section('dropdowns')
    <li tabindex="1"><a class="grey-text text-darken-2" href="{{ route('backoffice.stratum.create') }}">Crear</a></li>
    <li tabindex="2"><a class="grey-text text-darken-2" href="{{ route('backoffice.stratum.show', $stratum) }}">Mostrar</a></li>
    <li tabindex="3"><a class="grey-text text-darken-2" href="{{ route('backoffice.stratum.import') }}">Importar</a></li>
    <li tabindex="4"><a class="grey-text text-darken-2" href="{{ route('backoffice.stratum.export') }}">Exportar</a></li>
    <li tabindex="5"><a class="grey-text text-darken-2" href="#!">Pdf</a></li>
    <li class="divider" tabindex="-1"></li>
    <li tabindex="6"><a class="grey-text text-darken-2" href="#!">Restaurar</a></li>
@endsection

@section('content')
<div class="section">
	<div id="basic-form" class="section">
		<div class="row">
			<div class="col s12 m12 l12">
				<div class="card">
					<div class="card-content">
                        <form class="row" method="post" action="{{ route('backoffice.stratum.update', $stratum) }}">
                            {{ csrf_field() }}
                            {{ method_field('PUT') }}
						    <fieldset class="border p-2">
                                <legend class="w-auto"><h6 class="green-text">&nbsp;&nbsp;&nbsp;{{ __(' Datos de Estrato ') }}&nbsp;&nbsp;&nbsp;</h6></legend>
                                <div class="row">
                                    <div class="input-field col s12 m10 l4">
                                        <input id="name" type="text" name="name" value="{{ $stratum->name }}">
                                        <label for="name">{{ __('Estrato *') }}</label>
                                        @if ($errors->has('name'))
                                            <span class="invalid-feedback" stratum="alert">
                                                <strong style="color:red;">{{ $errors->first('name') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l4">
                                        <input id="slug" type="text" name="slug" value="{{ $stratum->slug }}">
                                        <label for="slug">{{ __('Prefijo *') }}</label>
                                        @if ($errors->has('slug'))
                                            <span class="invalid-feedback" stratum="alert">
                                                <strong style="color:red;">{{ $errors->first('slug') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l4">
                                        <input id="number" type="text" name="number" value="{{ $stratum->number }}">
                                        <label for="number">{{ __('Número *') }}</label>
                                        @if ($errors->has('number'))
                                            <span class="invalid-feedback" stratum="alert">
                                                <strong style="color:red;">{{ $errors->first('number') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="input-field col s12 m10 l12">
                                        <button class="btn waves-effect waves-light right" type="submit">Editar
                                            <i class="material-icons right">send</i>
                                        </button>
                                    </div>
                                </div>
                            </fieldset>
                        </form>
	              	</div>
				</div>
			</div>
        </div>
	</div>
</div>
<form method="post" action="{{ route('backoffice.stratum.destroy', $stratum) }}" name="delete_form">
	{{ csrf_field() }}
	{{ method_field('DELETE') }}
</form>
@endsection

@section('foot')
    <script type="text/javascript">
        function enviar_formulario()
        {
            swal({
                title: "Deseas eliminar este estrato?",
                text: "Esta acción no se puede deshacer",
                type: "warning",
                showCancelButton: true,
                confirmButtonText: "Si, continuar",
                cancelButtonText: "No, cancelar",
            }).then((result) => {
                if(result.value) {
                    document.delete_form.submit();
                }else{
                    swal(
                        'Operación cancelada',
                        'Registro no eliminado',
                        'error'
                    )
                }
            });
        }
        </script>
@endsection
