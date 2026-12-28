<div class="search-box-wrapper">
    <div class="search-box-inner">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-3 col-md-offset-9 col-sm-4 col-sm-offset-8">
                    <div class="search-box map">
                        <form role="form" id="form-map" class="form-map form-search" action="{{ route('frontoffice.consulta-de-inmuebles.search') }}" method="GET">
                            <h2><strong class="green-text" style="font-size: 20px;">Consultar Inmueble</strong></h2>
                            <div class="form-group">
                                <input type="text" class="form-control" id="code" name="code" placeholder="Código">
                            </div>
                            <div class="form-group">
                                <select name="status_id">
                                    <option value="">Servicio</option>
                                    @foreach ($status as $statu)
                                        <option value="{{ $statu->id }}">{{ $statu->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <select name="category_id">
                                    <option value="">Categoría</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <select name="country_id">
                                    <option value="">País</option>
                                    @foreach ($countries as $country)
                                        <option value="{{ $country->country_code }}">{{ $country->country_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <select name="state_id">
                                    <option value="">Departamento</option>
                                    @foreach ($states as $state)
                                        <option value="{{ $state->state_code }}">{{ $state->state_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <select name="city_id"
                                    data-placeholder-empty="Selecciona un departamento..."
                                    data-placeholder-loaded="Todas las ciudades">
                                    <option value="">Selecciona un departamento...</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <div class="price-range">
                                    <input id="price-input" type="text" name="price" value="1000;299000">
                                </div>
                            </div>
                            <div class="form-group">
                                <button type="submit" class="btn btn-default">Consultar Ahora</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
