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
            <a href="{{ route('backoffice.user.profile_edit_password') }}" class="collection-item">Modificar contraseña</a>
		@if(isset($user) && $user->has_role(config('app.player_role')) && Route::has('backoffice.player.invoice'))
			<a href="{{ route('backoffice.player.invoice', $user) }}" class="collection-item">Facturas</a>
		@endif
		@if(isset($user) && $user->has_role(config('app.secretario_role')))
			<a href="{{ route('backoffice.user.index') }}" class="collection-item">Usuarios</a>
		@endif
		@if(isset($user) && $user->has_role(config('app.agente_role')))
			@if(Route::has('backoffice.property.index'))
				<a href="{{ route('backoffice.property.index') }}" class="collection-item">Mis Inmuebles</a>
			@endif
			@if(Route::has('backoffice.agente.appointments.show'))
				<a href="{{ route('backoffice.agente.appointments.show', $user) }}" class="collection-item">Eventos</a>
			@endif
			@if(Route::has('backoffice.agente.schedule.assign'))
				<a href="{{ route('backoffice.agente.schedule.assign', $user) }}" class="collection-item">Gestión de Horarios</a>
			@endif
		@endif
	@endif
	@if(auth()->check() && Auth::user()->has_role(config('app.administrador_role')))
		<a href="{{ route('backoffice.user.assign_role', $user) }}" class="collection-item">Asignar roles</a>
		<a href="{{ route('backoffice.user.assign_permission', $user) }}" class="collection-item">Asignar permisos</a>
        <a href="{{ route('backoffice.user.assign_position', $user) }}" class="collection-item">Asignar cargos</a>
		<a href="{{ route('backoffice.user.assign_speciality', $user) }}" class="collection-item">Asignar especialidad</a>
	@endif
</div>
