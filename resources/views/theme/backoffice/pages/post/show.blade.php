@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Noticias')

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/backoffice/css/custom/custom.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/backoffice/vendors/magnific-popup/magnific-popup.css') }}">
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" class="black-text">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.post.index') }}" class="black-text">Noticias</a></li>
    <li class="breadcrumb-item active">Mostrar</li>
@endsection

@section('dropdowns')
    <li tabindex="1"><a class="grey-text text-darken-2" href="{{ route('backoffice.post.create') }}">Ingresar</a></li>
    <li tabindex="2"><a class="grey-text text-darken-2" href="{{ route('backoffice.post.edit', $post->slug ?: $post->id) }}">Editar</a></li>
    <li tabindex="3"><a class="grey-text text-darken-2" href="{{ route('backoffice.post.import') }}">Importar</a></li>
    <li tabindex="4"><a class="grey-text text-darken-2" href="{{ route('backoffice.post.export') }}">Exportar</a></li>
    <li tabindex="5"><a class="grey-text text-darken-2" href="#!">Pdf</a></li>
    <li class="divider" tabindex="-1"></li>
    <li tabindex="6"><a class="grey-text text-darken-2" href="#!">Restaurar</a></li>
@endsection

@section('content')
<div class="cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'visibility',
        'title' => 'Detalle de Noticia',
        'subtitle' => 'Vista administrativa completa de la publicación y sus metadatos.',
        'actions' => [
            ['label' => 'Volver al Listado', 'url' => route('backoffice.post.index'), 'icon' => 'arrow_back'],
        ],
    ])
<div class="section users-view black-text">
    <div class="card">
        <div class="row container d-flex justify-content-center">
            <div class="col s12 m12 l2">
                <div class="card">
                    <div class="display-flex media container d-flex justify-content-center">
                        <a href="javascript:void(0);" class="avatar">
                            <img src="{{ url('posts/images/'.$post->id.'/'.'main/'.$post->image) }}" class="thumbnail zoom" style="width:100% !important; height:135px !important;" />
                        </a>
                    </div>
                </div>
            </div>
            <div class="col s12 m12 l8">
                <div class="card">
					<div class="card-content">
                        <h7>
                            <p><span class="green-text">Título:</span> <span class="users-view-name black-text">{{ $post->title }}</span></p>
                            <p><span class="green-text">Subtítulo:</span> <span class="users-view-id black-text">{{ $post->subtitle }}</span></p>
                            <p><span class="green-text">Fecha:</span> <span class="users-view-id black-text">{{ $post->published() }}</span></p>
                            <p><span class="green-text">Autor:</span> <span class="users-view-id black-text">{{ optional($post->author)->fullname ?: 'Sin autor asignado' }}</span></p>

                        </h7>
                    </div>
                </div>
            </div>
            <div class="col s12 m12 l2">
                <div class="card">
                    <div class="display-flex media container d-flex justify-content-center">
                        <a href="javascript:void(0);" class="avatar">
                            @if (optional($post->author)->photo)
                                <img src="{{ url('/images/users/photos/'.$post->author->photo) }}" class="thumbnail zoom" style="width:100% !important; height:135px !important;" />
                            @else
                                <img src="{{ url('posts/images/image/image_default.png') }}" class="thumbnail zoom" style="width:100% !important; height:135px !important;" />
                            @endif
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="section users-view black-text">
    <div class="users-view">
        <div class="card">
            <div class="row container d-flex justify-content-center">
                <div class="col s12 m12 l12">
                    <fieldset class="border p-2 container d-flex justify-content-center">
                        <legend class="w-auto"><h6 class="black-text">&nbsp;&nbsp;<i class="material-icons">home</i> Información de la Noticia&nbsp;&nbsp;&nbsp;</h6></legend>
                        <div class="row container d-flex justify-content-center">
                            <div class="col s12 m12 l4">
                                <table class="striped responsive">
                                    <tbody class="black-text">
                                        <tr>
                                            <td class="green-text">Título:</td>
                                            <td>{{ $post->title }}</td>
                                        </tr>
                                        <tr>
                                            <td class="green-text">Subtítulo:</td>
                                            <td>{{ $post->subtitle }}</td>
                                        </tr>
                                        <tr>
                                            <td class="green-text">Fecha:</td>
                                            <td>{{ $post->published() }}</td>
                                        </tr>
                                        <tr>
                                            <td class="green-text">Autoría:</td>
                                            <td>{{ optional($post->author)->fullname ?: 'Sin autor' }}</td>
                                        </tr>
                                        <tr>
                                            <td class="green-text">Link:</td>
                                            <td>@if($post->link)<a href="{{ $post->link }}" target="_blank" rel="nofollow">{{ $post->link }}</a>@else — @endif</td>
                                        </tr>
                                        <tr>
                                            <td class="green-text">Activo:</td>
                                            <td>{{ $post->active }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="col s12 m12 l8">
                                <table class="striped responsive">
                                    <tbody class="black-text">
                                        <tr>
                                            <td class="green-text">Categoría:</td>
                                            <td>{{ optional($post->category_post)->name ?: 'Sin categoría' }}</td>
                                        </tr>
                                        <tr>
                                            <td class="green-text">Descripción:</td>
                                            <td>{!! $post->description !!}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </fieldset>
                </div>
                <div class="col s12 m12 l12">
                    <fieldset class="border p-2 container d-flex justify-content-center">
                        <legend class="w-auto">
                            <h6 class="black-text">
                                &nbsp;&nbsp;
                                <i class="material-icons">file_download</i>
                                Atributos de la Noticia
                                &nbsp;&nbsp;&nbsp;
                            </h6>
                        </legend>
                        <div class="row container d-flex justify-content-center">
                            <div class="col s12 m12 l12">
                                <table class="striped responsive">
                                    <tbody class="black-text">
                                        @forelse (($post->attribute_posts ?? collect()) as $attrPost)
                                            <tr class="col s12 m10 l4">
                                                <td class="green-text">
                                                    <input type="checkbox" class="filled-in" checked disabled />
                                                    <span class="black-text">
                                                        {{ $attrPost->name }}
                                                    </span>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td class="green-text">
                                                    <strong class="data-forced">
                                                        No se seleccionaron atributos de la noticia
                                                    </strong>
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </fieldset>
                </div>

                <div class="col s12 m12 l12">
                    <fieldset class="border p-2 container d-flex justify-content-center">
                        <legend class="w-auto"><h6 class="black-text">&nbsp;&nbsp;<i class="material-icons">attach_file</i> Documento Principal&nbsp;&nbsp;&nbsp;</h6></legend>
                        <div class="row container d-flex justify-content-center" style="text-align: center !important;">
                            <div class="col s12 m12 l12" style="text-align: center !important;">
                                <table class="striped responsive center" style="text-align: center !important;">
                                    <tbody class="black-text" style="text-align: center !important;">
                                        @if ($post->document != NULL)
                                            <iframe  src="{{ url('posts/documents/'.$post->id.'/'.$post->document) }}" frameborder="0" allowfullscreen="allowfullscreen" style="width:50% !important; height:400px !important; text-align: center !important;"></iframe>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </fieldset>
                </div>
                <div class="col s12 m12 l12">
                    <fieldset class="border p-2 container d-flex justify-content-center">
                        <legend class="w-auto"><h6 class="black-text">&nbsp;&nbsp;<i class="material-icons">attachment</i> Documentos Adjuntos&nbsp;&nbsp;&nbsp;</h6></legend>
                        <div class="row container d-flex justify-content-center">
                            <div class="col s12 m12 l12">
                                <table class="striped responsive">
                                    <tbody class="black-text">
                                        <div class="masonry-gallery-wrapper">
                                            <div class="popup-gallery">
                                                <div class="gallery-sizer"></div>
                                                    <div class="row">
                                                        <div class="col s12 m12 l12 list-order-by-asc-vertical container d-flex justify-content-center">
                                                            @php $count = 1; @endphp
                                                                @foreach ((glob(public_path('posts/documents/'.$post->id.'/*')) ?: []) as $document)
                                                                    <iframe  src="{{ url('posts/documents/'.$post->id.'/'.basename($document)) }}" frameborder="0" allowfullscreen="allowfullscreen" style="width:50% !important; height:400px !important; text-align: center !important;"></iframe>
                                                                @php $count = $count + 1; @endphp
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </fieldset>
                </div>
                <div class="col s12 m12 l12">
                    <fieldset class="border p-2 container d-flex justify-content-center">
                        <legend class="w-auto"><h6 class="black-text">&nbsp;&nbsp;<i class="material-icons">image</i> Foto Principal&nbsp;&nbsp;&nbsp;</h6></legend>
                        <div class="row container d-flex justify-content-center" style="text-align: center !important;">
                            <div class="col s12 m12 l12" style="text-align: center !important;">
                                <table class="striped responsive center" style="text-align: center !important;">
                                    <tbody class="black-text" style="text-align: center !important;">
                                        @if ($post->image != NULL)
                                        <img src="{{ url('posts/images/'.$post->id.'/'.'main/'.$post->image) }}" class="img-fluid" style="width:100% !important; height:600px !important; text-align: center !important;" />
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </fieldset>
                </div>
                <div class="col s12 m12 l12">
                    <fieldset class="border p-2 container d-flex justify-content-center">
                        <legend class="w-auto"><h6 class="black-text">&nbsp;&nbsp;<i class="material-icons">image</i> Fotos Adjuntas&nbsp;&nbsp;&nbsp;</h6></legend>
                        <div class="row container d-flex justify-content-center">
                            <div class="col s12 m12 l12">
                                <table class="striped responsive">
                                    <tbody class="black-text">
                                        <div class="masonry-gallery-wrapper">
                                            <div class="popup-gallery">
                                                <div class="gallery-sizer"></div>
                                                    <div class="row">
                                                        <div class="col s12 m12 l12 list-order-by-asc-vertical container d-flex justify-content-center">
                                                            @if(!is_null($post->images))
                                                                @php $count = 1; @endphp
                                                                    @foreach ((glob(public_path('posts/images/'.$post->id.'/others/*')) ?: []) as $photo)
                                                                        @php $pBase = basename($photo); @endphp
                                                                        <a href="{{ url('posts/images/'.$post->id.'/others/'.$pBase) }}" class="listOrderByAscVertical" alt="{{ $post->title }}" title="{{ $post->title }}">
                                                                            <img src="{{ url('posts/images/'.$post->id.'/others/'.$pBase) }}" class="img-fluid" alt="{{ $post->id.'('.$count.')' }}" style="margin:10px;width:100px !important;height:100px !important;object-fit:cover;" />
                                                                        </a>
                                                                    @php $count = $count + 1; @endphp
                                                                @endforeach
                                                            @else
                                                                <strong style="text-align:left !important;" class="data-forced">No se adjuntaron fotos del inmueble</strong>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </fieldset>
                </div>
                <div class="col s12 m12 l12">
                    <fieldset class="border p-2 container d-flex justify-content-center">
                        <legend class="w-auto"><h6 class="black-text">&nbsp;&nbsp;<i class="material-icons">ondemand_video</i> Video Principal&nbsp;&nbsp;&nbsp;</h6></legend>
                        <div class="row container d-flex justify-content-center" style="text-align: center !important;">
                            <div class="col s12 m12 l6" style="text-align: center !important;">
                                <table class="striped responsive center" style="text-align: center !important;">
                                    <tbody class="black-text" style="text-align: center !important;">
                                        @if (!is_null($post->video))
                                            <iframe  src="{{ url('posts/videos/'.$post->id.'/'.$post->video) }}" frameborder="0" allowfullscreen="allowfullscreen" style="width:50% !important; height:400px !important; text-align: center !important;"></iframe>
                                        @else
                                            <strong style="text-align:left !important;" class="data-forced">No se adjuntó el video prinicpal del inmueble</strong>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </fieldset>
                </div>
                <div class="col s12 m12 l12">
                    <fieldset class="border p-2 container d-flex justify-content-center">
                        <legend class="w-auto"><h6 class="black-text">&nbsp;&nbsp;<i class="material-icons">ondemand_video</i> Videos Adjuntos&nbsp;&nbsp;&nbsp;</h6></legend>
                        <div class="row container d-flex justify-content-center">
                            <div class="col s12 m12 l12">
                                <table class="striped responsive">
                                    <tbody class="black-text">
                                        <div class="masonry-gallery-wrapper">
                                            <div class="popup-gallery">
                                                <div class="gallery-sizer"></div>
                                                    <div class="row">
                                                        <div class="col s12 m12 l12 list-order-by-asc-vertical container d-flex justify-content-center">
                                                            @if(!is_null($post->videos))
                                                                @php $count = 1; @endphp
                                                                    @foreach ((glob(public_path('posts/videos/'.$post->id.'/*')) ?: []) as $video)
                                                                        <iframe src="{{ url('posts/videos/'.$post->id.'/'.basename($video)) }}" frameborder="0" allowfullscreen="allowfullscreen" style="width:50% !important; height:400px !important; text-align: center !important;"></iframe>
                                                                    @php $count = $count + 1; @endphp
                                                                @endforeach
                                                            @else
                                                                <strong style="text-align:left !important;" class="data-forced">No se adjuntaron videos del inmueble</strong>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </fieldset>
                </div>
                <div class="col s12 m12 l12">
                    <fieldset class="border p-2 container d-flex justify-content-center">
                        <legend class="w-auto"><h6 class="black-text">&nbsp;&nbsp;<i class="material-icons">audiotrack</i> Audio Principal&nbsp;&nbsp;&nbsp;</h6></legend>
                        <div class="row container d-flex justify-content-center" style="text-align: center !important;">
                            <div class="col s12 m12 l12" style="text-align: center !important;">
                                <table class="striped responsive center" style="text-align: center !important;">
                                    <tbody class="black-text" style="text-align: center !important;">
                                        @if (!is_null($post->audio))
                                            <iframe  src="{{ url('posts/audios/'.$post->id.'/'.$post->audio) }}" frameborder="0" allowfullscreen="allowfullscreen" style="width:50% !important; height:400px !important; text-align: center !important;"></iframe>
                                        @else
                                            <strong style="text-align:left !important;" class="data-forced">No se adjuntó el audio prinicpal del inmueble</strong>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </fieldset>
                </div>
                <div class="col s12 m12 l12">
                    <fieldset class="border p-2 container d-flex justify-content-center">
                        <legend class="w-auto"><h6 class="black-text">&nbsp;&nbsp;<i class="material-icons">audiotrack</i> Audios Adjuntos&nbsp;&nbsp;&nbsp;</h6></legend>
                        <div class="row container d-flex justify-content-center">
                            <div class="col s12 m12 l12">
                                <table class="striped responsive">
                                    <tbody class="black-text">
                                        <div class="masonry-gallery-wrapper">
                                            <div class="popup-gallery">
                                                <div class="gallery-sizer"></div>
                                                    <div class="row">
                                                        <div class="col s12 m12 l12 list-order-by-asc-vertical container d-flex justify-content-center">
                                                            @php $count = 1; @endphp
                                                                @foreach ((glob(public_path('posts/audios/'.$post->id.'/*')) ?: []) as $audio)
                                                                    <iframe  src="{{ url('posts/audios/'.$post->id.'/'.basename($audio)) }}" frameborder="0" allowfullscreen="allowfullscreen" style="width:50% !important; height:400px !important; text-align: center !important;"></iframe>
                                                                @php $count = $count + 1; @endphp
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </fieldset>
                </div>
                <p>&nbsp;</p>
            </div>
        </div>
    </div>
</div>

</div>
@endsection

@section('foot')
<script type="text/javascript" charset="utf8" src="{{ asset('assets/js/clipboard.min.js') }}"></script>
<script type="text/javascript" charset="utf8" src="{{ asset('assets/backoffice/vendors/magnific-popup/jquery.magnific-popup.min.js') }}"></script>
<script type="text/javascript" charset="utf8" src="{{ asset('assets/backoffice/vendors/imagesloaded.pkgd.min.js') }}"></script>
<script type="text/javascript" charset="utf8" src="{{ asset('assets/js/scripts/media-gallery-page.min.js') }}"></script>
<script type="text/javascript" charset="utf8">
    var boton = document.getElementById("copiador");
    if (boton) {
        boton.addEventListener("click", copiarAlPortapapeles, false);
    }
    function copiarAlPortapapeles()
    {
        var enlace = document.getElementById("enlace");
        var inputFalso = document.createElement("input");
        inputFalso.setAttribute("value", enlace.innerHTML);
        document.body.appendChild(inputFalso);
        inputFalso.select();
        document.execCommand("copy");
        document.body.removeChild(inputFalso);
        alert("Copiado al portapapeles!");
    }
</script>
@endsection
