<div class="card recent-buyers-card animate fadeUp">
    <div class="card-content">
        <h4 class="card-title mb-0">Agentes Inmobiliarios Recientes <i class="material-icons float-right">more_vert</i></h4>
        <p class="medium-small pt-2">Hoy</p>
        <ul class="collection mb-0">
            @foreach ($recentAgents as $recentAgent)
            <li class="collection-item avatar">

                @if ($recentAgent->photo != NULL)
                    <a href="{{ route('backoffice.user.profile', $user) }}" style="float:left;">
                        <img src="{{ url('images/users/photos/'.$recentAgent->photo) }}" class="circle" data-caption="{{ $user->fullname }}" alt="{{ $user->fullname }}" title="{{ $user->fullname }}" height="80" width="80" />
                    </a>
                @else
                    <a href="{{ route('backoffice.user.profile') }}">
                        <img src="{{ url('images/users/photos/photo_default.jpg') }}" class="circle" data-caption="{{ $user->fullname }}" alt="{{ $user->fullname }}" title="{{ $user->fullname }}" height="80" width="80" />
                    </a>
                @endif
                <p class="font-weight-600">{{ $recentAgent->fullname }}</p>
                <p class="medium-small">{{ $recentAgent->createdData() }}</p>
                <a href="#!" class="secondary-content"><i class="material-icons">star_border</i></a>
            </li>
            @endforeach
        </ul>
    </div>
</div>
