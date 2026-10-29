<div class="collection">
	<a href="{{ route('backoffice.user.show', $user) }}" class="collection-item active" style="background-color: black;">{{ $user->getFullNameAttribute() }}</a>
	@if(Auth::user()->has_any_role([
		config('app.administrador_role'),
		config('app.secretario_role'),
		config('app.agente_role'),
		config('app.cliente_role'),
		config('app.profesional_role')
	]))
			{{--<a href="{{ route('backoffice.user.show', $user) }}" class="collection-item">Mi Perfíl</a>--}}
            <a href="{{ route('backoffice.user.edit_password', $user) }}" class="collection-item">Modificar contraseña</a>
		@if(isset($user) && $user->has_role(config('app.player_role')))
			{{--<a href="{{ route('backoffice.likatol_data.index', $user) }}"  class="collection-item">Historial Liga</a>
			<a href="{{ route('backoffice.player.schedule', $user) }}" class="collection-item">Agendar evento</a>
			<a href="{{ route('backoffice.player.appointments', $user) }}" class="collection-item">Eventos</a>--}}
			<a href="{{ route('backoffice.player.invoice', $user) }}" class="collection-item">Facturas</a>
		@endif
		@if(isset($user) && $user->has_role(config('app.secretario_role')))
			<a href="{{ route('backoffice.user.index') }}" class="collection-item">Usuarios</a>
		@endif
		@if(isset($user) && $user->has_role(config('app.agente_role')))
			<a href="{{ route('backoffice.agente.appointments.show', $user) }}" class="collection-item">Eventos</a>
			<a href="{{ route('backoffice.agente.schedule.assign', $user) }}" class="collection-item">Gestión de Horarios</a>
		@endif
	@endif
	@if(auth()->check() && Auth::user()->has_role(config('app.administrador_role')))
		<a href="{{ route('backoffice.user.assign_role', $user) }}" class="collection-item">Asignar roles</a>
		<a href="{{ route('backoffice.user.assign_permission', $user) }}" class="collection-item">Asignar permisos<a/>
        <a href="{{ route('backoffice.user.assign_position', $user) }}" class="collection-item">Asignar cargos</a>
		<a href="{{ route('backoffice.user.assign_speciality', $user) }}" class="collection-item">Asignar especialidad<a/>
	@endif
</div>
