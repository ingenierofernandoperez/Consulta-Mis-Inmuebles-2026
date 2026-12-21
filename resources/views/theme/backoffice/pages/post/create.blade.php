@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Noticias')

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/backoffice/vendors/select2/select2.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/backoffice/vendors/select2/select2-materialize.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/backoffice/css/pages/form-select2.min.css') }}">
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.post.index') }}" style="color:black;">Noticias</a></li>
    <li class="breadcrumb-item active">Ingresar</li>
@endsection

@section('dropdowns')
    <li tabindex="0"><a class="grey-text text-darken-2" href="{{ route('backoffice.post.create') }}">Ingresar</a></li>
    <li tabindex="0"><a class="grey-text text-darken-2" href="{{ route('backoffice.post.import') }}">Importar</a></li>
    <li tabindex="0"><a class="grey-text text-darken-2" href="{{ route('backoffice.post.export') }}">Exportar</a></li>
    <li tabindex="0"><a class="grey-text text-darken-2" href="{{ route('backoffice.post.generate') }}">Pdf</a></li>
    <li class="divider" tabindex="-1"></li>
    <li tabindex="0"><a class="grey-text text-darken-2" href="{{ route('backoffice.post.restore') }}">Restaurar</a></li>
@endsection

@section('content')
<div class="cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'note_add',
        'title' => 'Publicar Nueva Noticia',
        'subtitle' => 'Redacta título, extracto, contenido enriquecido, imagen de portada y fuente.',
        'actions' => [
            ['label' => 'Listado de Noticias', 'url' => route('backoffice.post.index'), 'icon' => 'arrow_back'],
        ],
    ])
<div class="section">
	<div id="basic-form" class="section">
		<div class="row">
			<div class="col s12 m12 l12">
				<div class="card">
					<div class="card-content">
                        <form class="row" method="post" action="{{ route('backoffice.post.store') }}" enctype="multipart/form-data">
                            {{ csrf_field() }}
                            <fieldset class="border p-2">
                                <legend class="w-auto"><h6 class="green-text">&nbsp;&nbsp;&nbsp;{{ __('Datos de la noticia') }}&nbsp;&nbsp;&nbsp;</h6></legend>
                                <div class="row">
                                    <div class="input-field col s12 m10 l2">
                                        <select id="categorypost_id" name="categorypost_id" class="select2 browser-default">
                                            <option value="" disabled="" selected="">{{ __('Selecciona') }}</option>
                                            @foreach($category_posts as $category_post)
                                                <option value="{{ $category_post->id }}">{{ $category_post->name }}</option>
                                            @endforeach
                                        </select>
                                        <label for="categorypost_id">{{ __('Categoría') }}<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('categorypost_id'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('categorypost_id') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l4">
                                        <input id="title" type="text" name="title"  value="{{ old('title') }}">
                                        <label for="title">{{ __('Título') }}<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('title'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('title') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l4">
                                        <input id="subtitle" type="text" name="subtitle" value="{{ old('subtitle') }}">
                                        <label for="subtitle">{{ __('Subtítulo') }}</label>
                                        @if ($errors->has('subtitle'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('subtitle') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <input id="published" type="date" name="published">
                                        <label for="published">{{ __('Fecha Publicación') }}<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('published'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong class="text-red">{{ $errors->first('published') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="row">
                                    <div class=" col s12 m12 l12" style="margin-bottom: 20px;">
                                        <label for="description" style="font-size: 1rem; color: #9e9e9e;">{{ __('Descripción') }}<strong class="data-forced"> *</strong></label><br /><br />
                                        <textarea id="description" name="description" class="ckeditor" cols="50" rows="10">{{ old('description') }}</textarea>
                                        @if ($errors->has('description'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('description') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="row">
                                    <div class=" col s12 m12 l12" style="margin-bottom: 20px;">
                                        <label for="extract" style="font-size: 1rem; color: #9e9e9e;">{{ __('Extracto') }}<strong class="data-forced"> *</strong></label><br /><br />
                                        <textarea id="extract" name="extract" class="ckeditor" cols="50" rows="10">{{ old('extract') }}</textarea>
                                        @if ($errors->has('extract'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('extract') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="input-field col s12 m10 l3">
                                        <input id="source" type="text" name="source" value="{{ old('source') }}">
                                        <label for="source">{{ __('Fuente') }}<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('source'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('source') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l3">
                                        <input id="link" type="text" name="link" value="{{ old('link') }}">
                                        <label for="link">{{ __('Link') }}</label>
                                        @if ($errors->has('link'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('link') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l3">
                                        <select id="author_id" name="author_id" disabled class="select2 browser-default">
                                            @foreach($authors as $author)
                                                <option value="{{ $author->id }}">{{ $author->fullname }}</option>
                                            @endforeach
                                        </select>
                                        <label for="author_id">{{ __('Autor(a)') }}<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('author_id'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('author_id') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l3">
                                        <span>{{ __('Activo') }} <strong class="data-forced"> *</strong><br />
                                            <label>
                                                <input type="radio" class="with-gap" id="active" name="active" value="Si">
                                                <span>{{ __('Si') }}</span>
                                            </label>
                                            <label>
                                                <input type="radio" class="with-gap" id="active" name="active" value="No">
                                                <span>{{ __('No') }}</span>
                                            </label>
                                        </span>
                                        @if ($errors->has('active'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('active') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </fieldset>

                            <fieldset class="border p-2">
                                <legend class="w-auto"><h6 class="green-text">&nbsp;&nbsp;&nbsp;{{ __(' Atributos de la Noticia ') }}&nbsp;&nbsp;&nbsp;</h6></legend>
                                <div class="row">
                                    <div class="input-field col s12 m10 l12">
                                        <ul class="collapsible">
                                            <li class="active">
                                                <div class="collapsible-body">
                                                    <span class="list-order-by-asc-vertical">
                                                        @foreach($attribute_posts as $attribute_post)
                                                            <label class="col s12 m10 l4 listOrderByAscVertical">
                                                                <input type="checkbox" class="filled-in" name="attribute_posts[]" value="{{ $attribute_post->id }}" />
                                                                <span class="black-text">{{ $attribute_post->name }}</span>
                                                            </label>
                                                        @endforeach
                                                    </span>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </fieldset>

                            <fieldset class="border p-2">
                                <legend class="w-auto"><h6 class="green-text">&nbsp;&nbsp;&nbsp;{{ __(' Documentos (Opcional) ') }}&nbsp;&nbsp;&nbsp;</h6></legend>
                                    <div class="file-field input-field col s12 m10 l3">
                                        <div class="btn">
                                            <span>{{ __('Cargar') }}</span>
                                            <input type="file" id="file" name="file" value="{{ old('file') }}" accept="application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document" data-default-file=".txt, .doc, .docx, .xls, .xlsx, .pdf" />
                                            <label for="file" class="text-white">{{ __('Documento Principal') }}</label>
                                        </div>
                                        <div class="file-path-wrapper">
                                            <input class="file-path validate" type="text">
                                        </div>
                                        @if ($errors->has('file'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('file') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                    <div class="file-field input-field col s12 m10 l3">
                                        <div class="btn">
                                            <span>{{ __('Cargar más') }}</span>
                                            <input type="file" id="files" name="files[]" value="{{ old('files') }}" accept="application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document" data-default-file=".txt,.doc,.docx,.xls,.xlsx,.pdf" multiple />
                                            <label for="files" class="text-white">{{ __('Documentos (Opcional)') }}</label>
                                        </div>
                                        <div class="file-path-wrapper">
                                            <input class="file-path validate" type="text">
                                        </div>
                                        @if ($errors->has('files'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('files') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                            </fieldset>

                            <fieldset class="border p-2">
                                <legend class="w-auto"><h6 class="green-text">&nbsp;&nbsp;&nbsp;{{ __(' Imágenes ') }}&nbsp;&nbsp;&nbsp;</h6></legend>
                                    <div class="file-field input-field col s12 m10 l3">
                                        <div class="btn">
                                            <span>{{ __('Cargar') }}</span>
                                            <input type="file" id="image" name="image" value="{{ old('image') }}" accept="image/*,.dng,.DNG" data-default-file=".jpeg,.png,.jpg,.gif,.bmp,.svg,.webp,.tiff,.wbmp,.dng" />
                                            <label for="image" class="text-white">{{ __('Imagen Principal') }}<strong class="data-forced"> *</strong></label>
                                        </div>
                                        <div class="file-path-wrapper">
                                            <input class="file-path validate" type="text">
                                        </div>
                                        @if ($errors->has('image'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('image') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                    <div class="file-field input-field col s12 m10 l3">
                                        <div class="btn">
                                            <span>{{ __('Cargar más') }}</span>
                                            <input type="file" id="images" name="images[]" value="{{ old('images') }}" accept="image/*,.dng,.DNG" data-default-file=".jpeg,.png,.jpg,.gif,.bmp,.svg,.webp,.tiff,.wbmp,.dng" multiple />
                                            <label for="images" class="text-white">{{ __('Imágenes (Opcional)') }}</label>
                                        </div>
                                        <div class="file-path-wrapper">
                                            <input class="file-path validate" type="text">
                                        </div>
                                        @if ($errors->has('images'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('images') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                            </fieldset>

                            <fieldset class="border p-2">
                                <legend class="w-auto"><h6 class="green-text">&nbsp;&nbsp;&nbsp;{{ __(' Videos (Opcional) ') }}&nbsp;&nbsp;&nbsp;</h6></legend>
                                <div class="file-field input-field col s12 m10 l3">
                                    <div class="btn">
                                        <span>{{ __('Cargar') }}</span>
                                        <input type="file" id="video" name="video" value="{{ old('video') }}" accept="video/*" data-default-file=".mp4,.avi,.mpg,.mpeg,.mkv,.flv,.mov,.wmv,.h.264,.xvid,.rm,.webm" />
                                        <label for="video" class="text-white">{{ __('Video Principal') }}</label>
                                    </div>
                                    <div class="file-path-wrapper">
                                        <input class="file-path validate" type="text">
                                    </div>
                                    @if ($errors->has('video'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong style="color:red;">{{ $errors->first('video') }}</strong>
                                        </span>
                                    @endif
                                </div>
                                <div class="file-field input-field col s12 m10 l3">
                                    <div class="btn">
                                        <span>{{ __('Cargar más') }}</span>
                                        <input type="file" id="videos" name="videos[]" value="{{ old('videos') }}" accept="video/*" data-default-file=".mp4,.avi,.mkv,.flv,.mov,.wmv,.h.264,.xvid,.rm" multiple />
                                        <label for="videos" class="text-white">{{ __('Videos (Opcional)') }}</label>
                                    </div>
                                    <div class="file-path-wrapper">
                                        <input class="file-path validate" type="text">
                                    </div>
                                    @if ($errors->has('videos'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong style="color:red;">{{ $errors->first('videos') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </fieldset>

                            <fieldset class="border p-2">
                                <legend class="w-auto"><h6 class="green-text">&nbsp;&nbsp;&nbsp;{{ __(' Audios (Opcional) ') }}&nbsp;&nbsp;&nbsp;</h6></legend>
                                <div class="file-field input-field col s12 m10 l3">
                                    <div class="btn">
                                        <span>{{ __('Cargar') }}</span>
                                        <input type="file" id="audio" name="audio" value="{{ old('audio') }}" accept="audio/*" data-default-file=".mp3,.wav,.aiff,.pcm,.flac,.alac,.wma,.ogg,.m4a" />
                                        <label for="audio" class="text-white">{{ __('Audio Principal') }}</label>
                                        </div>
                                        <div class="file-path-wrapper">
                                        <input class="file-path validate" type="text">
                                        </div>
                                    @if ($errors->has('audio'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong style="color:red;">{{ $errors->first('audio') }}</strong>
                                        </span>
                                    @endif
                                </div>
                                <div class="file-field input-field col s12 m10 l3">
                                    <div class="btn">
                                        <span>{{ __('Cargar más') }}</span>
                                        <input type="file" id="audios" name="audios[]" value="{{ old('audios') }}" accept="audio/*" data-default-file=".mp3,.wav,.aiff,.pcm,.flac,.alac,.wma,.ogg,.m4a" multiple />
                                        <label for="audios" class="text-white">{{ __('Audios (Opcional)') }}</label>
                                    </div>
                                    <div class="file-path-wrapper">
                                        <input class="file-path validate" type="text">
                                    </div>
                                    @if ($errors->has('audios'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong style="color:red;">{{ $errors->first('audios') }}</strong>
                                        </span>
                                    @endif
                                </div>

                                <div class="row">
                                    <div class="input-field col s12 m10 l12">
                                        <input type="hidden" id="author_id" name="author_id" value="{{ Auth::user()->id }}"/>
                                        <button class="btn waves-effect waves-light right" type="submit">Ingresar</button>
                                    </div>
                                </div>
                                @if ($errors->any())
                                    <div class="alert alert-danger">
                                        <ul>
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                            </fieldset>
                        </form>
	              	</div>
				</div>
			</div>
        </div>
	</div>
</div>

</div>
@endsection

@section('foot')
    <script>
        
    </script>

    <script type="text/javascript" src="{{ asset('assets/backoffice/vendors/select2/select2.full.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/backoffice/js/scripts/form-select2.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('states/states.js') }}"></script>
    <script type="text/javascript" src="{{ asset('cities/cities.js') }}"></script>
    <script type="text/javascript">
        $(function() {
            
            $(".select2").select2({
                dropdownAutoWidth: true,
                width: '100%'
            });
            $('.datepicker').datepicker({
                container: '#published',
                firstDay: true,
                autoClose: false,
                isOpen: true,
                format: 'dd/mm/yyyy',
                i18n: {
                    monthsFull: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'],
                    months: ["Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"],
                    monthsShort: ["Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"],
                    weekdays: ["Domingo","Lunes", "Martes", "Miércoles", "Jueves", "Viernes", "Sábado"],
                    weekdaysFull: ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'],
                    weekdaysShort: ["Domingo","Lunes", "Martes", "Miércoles", "Jueves", "Viernes", "Sábado"],
                    weekdaysAbbrev: ["D","L", "M", "M", "J", "V", "S"],
                    selectMonths: true,
                    selectYears: 100,
                    cancel: 'Cancelar',
                    done: 'OK',
                    today: 'Hoy',
                    clear: 'Limpiar',
                    close: 'Ok',
                    labelMonthNext: 'Siguiente mes',
                    labelMonthPrev: 'Mes anterior',
                    labelMonthSelect: 'Seleccionar mes',
                    labelYearSelect: 'Seleccionar año',
                    formatSubmit: 'yyyy-mm-dd'
                }
            });
        });
    </script>
@endsection
