<div class="cmi-bo-hero">
    <div class="cmi-bo-hero-left">
        <div class="cmi-bo-hero-icon">
            <i class="material-icons">{{ $icon ?? 'dashboard' }}</i>
        </div>
        <div>
            <h5>{{ $title ?? 'Módulo Administrativo' }}</h5>
            @if(!empty($subtitle))
                <p>{{ $subtitle }}</p>
            @endif
        </div>
    </div>
    @if(!empty($actions) && is_array($actions))
        <div class="cmi-bo-actions">
            @foreach($actions as $act)
                <a href="{{ $act['url'] }}"
                    class="cmi-bo-btn {{ !empty($act['primary']) ? 'cmi-bo-btn-primary' : '' }}"
                    @if(!empty($act['blank'])) target="_blank" rel="noopener noreferrer" @endif>
                    @if(!empty($act['icon']))
                        <i class="material-icons">{{ $act['icon'] }}</i>
                    @endif
                    <span>{{ $act['label'] }}</span>
                </a>
            @endforeach
        </div>
    @endif
</div>
