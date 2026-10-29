<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <title>{{ $inmueble->title.' - '.config('app.name') }}</title>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="{{ $inmueble->title.'. '.$inmueble->description }}"/>
    {{--<meta name="keywords" content="{{ $inmueble->status->name.' '.$inmueble->category->name.' '.$inmueble->neighborhood->neighborhood_name.' '.$inmueble->city->city_name.', '.$inmueble->state->state_name.' - '.$inmueble->country->country_name }}"/>--}}
    <meta name="author" content="Ingeniero Fernando Pérez"/>
    <meta name="copyright" content="Ingeniero Fernando Pérez"/>
    <meta name="robots" content="all, index, follow"/>
    <meta name="revisit-after" content="4 days"/>
    <meta name="rating" content="General"/>
    <meta name="language" content="es"/>
    <meta name="classification" content="Business"/>
    <meta property="og:locale" content="es_ES"/>
    <meta property="og:type" content="website"/>
    <meta property="og:site_name" content="{{ config('app.name') }}"/>
    <meta property="og:title" content="{{ $inmueble->title.' - '.config('app.name') }}"/>
    <meta property="og:description" content="{{ $inmueble->title.'. '.$inmueble->description }}"/>
    <meta property="og:url" content="{{ url('detalle-de-inmueble', $recentProperty) }}"/>
    <meta property="og:type" content="website"/>
    <meta property="og:image" content="{{ url('properties/photos/'.$inmueble->code.'/'.'main/'.$inmueble->main_photo) }}"/>
    <meta name="theme-color" content="#6EB04F">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @include('theme.frontoffice.layouts.includes.head')
</head>
<body class="page-sub-page page-listing-masonry page-search-results" id="page-top">
<div class="wrapper">
    <div class="navigation">
        <div class="secondary-navigation" style="background-color: #000000;">
            <div class="container">
                <div class="contact">
                    @include('theme.frontoffice.layouts.includes.contact')
                </div>
                <div class="user-area">
                    @include('theme.frontoffice.layouts.includes.actions')
                    @include('theme.frontoffice.layouts.includes.language-bar')
                </div>
            </div>
        </div>
        <div class="container">
            @include('theme.frontoffice.layouts.includes.header')
        </div>
    </div>
    <div id="page-content">
        {{--<div class="container">
            <ol class="breadcrumb">
                <li><a href="{{ url('/') }}">Inicio</a></li>
                <li class="active green-text">Detalle de Inmueble con Código {{ $inmueble->code }}</li>
            </ol>
        </div>--}}
        <div class="container">
            <div class="row">
                <!-- Results -->
                <div class="col-md-9 col-sm-9">
                    <section id="results">
                        <header><h1>Properties Listing</h1></header>
                        <section id="search-filter">
                            <figure><h3><i class="fa fa-search"></i>Search Results:</h3>
                                <span class="search-count">28</span>
                                <div class="sorting">
                                    <div class="form-group">
                                        <select name="sorting">
                                            <option value="">Sort By</option>
                                            <option value="1">Lowest price first</option>
                                            <option value="2">Highest price first</option>
                                            <option value="3">Date added</option>
                                        </select>
                                    </div><!-- /.form-group -->
                                </div>
                            </figure>
                        </section>
                        <section id="properties">
                        <div class="grid">
                        <div class="property masonry">
                            <div class="inner">
                                <a href="property-detail.html">
                                    <div class="property-image">
                                        <figure class="tag status">For Sale</figure>
                                        <figure class="type" title="Apartment"><img src="assets/img/property-types/apartment.png"  alt=""></figure>
                                        <div class="overlay">
                                            <div class="info">
                                                <div class="tag price">$ 11,000</div>
                                            </div>
                                        </div>
                                        <img alt="" src="assets/img/properties/property-09.jpg">
                                    </div>
                                </a>
                                <aside>
                                    <header>
                                        <a href="property-detail.html"><h3>3398 Lodgeville Road</h3></a>
                                        <figure>Golden Valley, MN 55427</figure>
                                    </header>
                                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Cras et dui vestibulum</p>
                                    <dl>
                                        <dt>Status:</dt>
                                        <dd>Sale</dd>
                                        <dt>Area:</dt>
                                        <dd>860 m<sup>2</sup></dd>
                                        <dt>Beds:</dt>
                                        <dd>3</dd>
                                        <dt>Baths:</dt>
                                        <dd>2</dd>
                                    </dl>
                                    <a href="property-detail.html" class="link-arrow">Read More</a>
                                </aside>
                            </div>
                        </div><!-- /.property -->
                        <div class="property masonry">
                            <div class="inner">
                                <a href="property-detail.html">
                                    <div class="property-image">
                                        <figure class="type" title="Villa"><img src="assets/img/property-types/villa.png"  alt=""></figure>
                                        <div class="overlay">
                                            <div class="info">
                                                <div class="tag price">$ 15,000</div>
                                            </div>
                                        </div>
                                        <img alt="" src="assets/img/properties/masonry-03.jpg">
                                    </div>
                                </a>
                                <aside>
                                    <header>
                                        <a href="property-detail.html"><h3>1179 Stroop Hill Road</h3></a>
                                        <figure>Atlanta, GA 30309 </figure>
                                    </header>
                                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Cras et dui vestibulum</p>
                                    <dl>
                                        <dt>Status:</dt>
                                        <dd>Sale</dd>
                                        <dt>Area:</dt>
                                        <dd>860 m<sup>2</sup></dd>
                                        <dt>Beds:</dt>
                                        <dd>3</dd>
                                        <dt>Baths:</dt>
                                        <dd>2</dd>
                                    </dl>
                                    <a href="property-detail.html" class="link-arrow">Read More</a>
                                </aside>
                            </div>
                        </div><!-- /.property -->
                        <div class="property masonry">
                            <div class="inner">
                                <a href="property-detail.html">
                                    <div class="property-image">
                                        <figure class="tag status">For Sale</figure>
                                        <figure class="type" title="Vineyard"><img src="assets/img/property-types/vineyard.png"  alt=""></figure>
                                        <div class="overlay">
                                            <div class="info">
                                                <div class="tag price">$ 39,000</div>
                                            </div>
                                        </div>
                                        <img alt="" src="assets/img/properties/property-02.jpg">
                                    </div>
                                </a>
                                <aside>
                                    <header>
                                        <a href="property-detail.html"><h3>1028 Henery Street</h3></a>
                                        <figure>Wichita, KS 67202 </figure>
                                    </header>
                                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Cras et dui vestibulum</p>
                                    <dl>
                                        <dt>Status:</dt>
                                        <dd>Sale</dd>
                                        <dt>Area:</dt>
                                        <dd>860 m<sup>2</sup></dd>
                                        <dt>Beds:</dt>
                                        <dd>3</dd>
                                        <dt>Baths:</dt>
                                        <dd>2</dd>
                                    </dl>
                                    <a href="property-detail.html" class="link-arrow">Read More</a>
                                </aside>
                            </div>
                        </div><!-- /.property -->
                        <div class="property masonry">
                            <div class="inner">
                                <a href="property-detail.html">
                                    <div class="property-image">
                                        <figure class="tag status">For Sale</figure>
                                        <figure class="ribbon">Sold</figure>
                                        <div class="overlay">
                                            <div class="info">
                                                <div class="tag price">$ 39,000</div>
                                            </div>
                                        </div>
                                        <img alt="" src="assets/img/properties/masonry-01.jpg">
                                    </div>
                                </a>
                                <aside>
                                    <header>
                                        <a href="property-detail.html"><h3>2035 Luke Lane</h3></a>
                                        <figure>Lawton, OK 73501 </figure>
                                    </header>
                                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Cras et dui vestibulum</p>
                                    <dl>
                                        <dt>Status:</dt>
                                        <dd>Sale</dd>
                                        <dt>Area:</dt>
                                        <dd>860 m<sup>2</sup></dd>
                                        <dt>Beds:</dt>
                                        <dd>3</dd>
                                        <dt>Baths:</dt>
                                        <dd>2</dd>
                                    </dl>
                                    <a href="property-detail.html" class="link-arrow">Read More</a>
                                </aside>
                            </div>
                        </div><!-- /.property -->
                        <div class="property masonry">
                            <div class="inner">
                                <a href="property-detail.html">
                                    <div class="property-image">
                                        <div class="overlay">
                                            <div class="info">
                                                <div class="tag price">$ 76,000</div>
                                            </div>
                                        </div>
                                        <img alt="" src="assets/img/properties/property-07.jpg">
                                    </div>
                                </a>
                                <aside>
                                    <header>
                                        <a href="property-detail.html"><h3>4068 Diamond Street</h3></a>
                                        <figure>Charlotte, NC 28217 </figure>
                                    </header>
                                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Cras et dui vestibulum</p>
                                    <dl>
                                        <dt>Status:</dt>
                                        <dd>Sale</dd>
                                        <dt>Area:</dt>
                                        <dd>860 m<sup>2</sup></dd>
                                        <dt>Beds:</dt>
                                        <dd>3</dd>
                                        <dt>Baths:</dt>
                                        <dd>2</dd>
                                    </dl>
                                    <a href="property-detail.html" class="link-arrow">Read More</a>
                                </aside>
                            </div>
                        </div><!-- /.property -->
                        <div class="property masonry">
                            <div class="inner">
                                <a href="property-detail.html">
                                    <div class="property-image">
                                        <figure class="tag status">For Sale</figure>
                                        <figure class="type" title="Apartment"><img src="assets/img/property-types/apartment.png"  alt=""></figure>
                                        <div class="overlay">
                                            <div class="info">
                                                <div class="tag price">$ 99,000</div>
                                            </div>
                                        </div>
                                        <img alt="" src="assets/img/properties/masonry-02.jpg">
                                    </div>
                                </a>
                                <aside>
                                    <header>
                                        <a href="property-detail.html"><h3>2088 May Street</h3></a>
                                        <figure>Somerset, KY 42503 </figure>
                                    </header>
                                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Cras et dui vestibulum</p>
                                    <dl>
                                        <dt>Status:</dt>
                                        <dd>Sale</dd>
                                        <dt>Area:</dt>
                                        <dd>860 m<sup>2</sup></dd>
                                        <dt>Beds:</dt>
                                        <dd>3</dd>
                                        <dt>Baths:</dt>
                                        <dd>2</dd>
                                    </dl>
                                    <a href="property-detail.html" class="link-arrow">Read More</a>
                                </aside>
                            </div>
                        </div><!-- /.property -->
                        <div class="property masonry">
                            <div class="inner" data-scroll-reveal>
                                <a href="property-detail.html">
                                    <div class="property-image">
                                        <figure class="tag status">For Sale</figure>
                                        <figure class="ribbon">In Hold</figure>
                                        <div class="overlay">
                                            <div class="info">
                                                <div class="tag price">$ 16,000</div>
                                            </div>
                                        </div>
                                        <img alt="" src="assets/img/properties/property-05.jpg">
                                    </div>
                                </a>
                                <aside>
                                    <header>
                                        <a href="property-detail.html"><h3>2008 Collins Street</h3></a>
                                        <figure>Punxsutawney, PA 15767 </figure>
                                    </header>
                                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Cras et dui vestibulum</p>
                                    <dl>
                                        <dt>Status:</dt>
                                        <dd>Sale</dd>
                                        <dt>Area:</dt>
                                        <dd>860 m<sup>2</sup></dd>
                                    </dl>
                                    <a href="property-detail.html" class="link-arrow">Read More</a>
                                </aside>
                            </div>
                        </div><!-- /.property -->
                        <div class="property masonry">
                            <div class="inner" data-scroll-reveal>
                                <a href="property-detail.html">
                                    <div class="property-image">
                                        <figure class="type" title="Industrial Site"><img src="assets/img/property-types/industrial-site.png" alt=""></figure>
                                        <div class="overlay">
                                            <div class="info">
                                                <div class="tag price">$ 36,000</div>
                                            </div>
                                        </div>
                                        <img alt="" src="assets/img/properties/property-11.jpg">
                                    </div>
                                </a>
                                <aside>
                                    <header>
                                        <a href="property-detail.html"><h3>3736 Tavern Place</h3></a>
                                        <figure>Beckley, WV 25801 </figure>
                                    </header>
                                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Cras et dui vestibulum</p>
                                    <dl>
                                        <dt>Status:</dt>
                                        <dd>Sale</dd>
                                        <dt>Area:</dt>
                                        <dd>860 m<sup>2</sup></dd>
                                        <dt>Beds:</dt>
                                        <dd>3</dd>
                                    </dl>
                                    <a href="property-detail.html" class="link-arrow">Read More</a>
                                </aside>
                            </div>
                        </div><!-- /.property -->
                        <div class="property masonry">
                            <div class="inner" data-scroll-reveal>
                                <a href="property-detail.html">
                                    <div class="property-image">
                                        <figure class="tag status">For Sale</figure>
                                        <div class="overlay">
                                            <div class="info">
                                                <div class="tag price">$ 68,000</div>
                                            </div>
                                        </div>
                                        <img alt="" src="assets/img/properties/property-12.jpg">
                                    </div>
                                </a>
                                <aside>
                                    <header>
                                        <a href="property-detail.html"><h3>527 Daylene Drive</h3></a>
                                        <figure>Ann Arbor, MI 48104 </figure>
                                    </header>
                                    <p>Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia Curae.
                                        Integer ultricies enim ac eros interdum, a sodales nulla aliquet.
                                        Pellentesque rhoncus quam at pulvinar suscipit.
                                    </p>
                                    <dl>
                                        <dt>Status:</dt>
                                        <dd>Sale</dd>
                                        <dt>Area:</dt>
                                        <dd>860 m<sup>2</sup></dd>
                                        <dt>Beds:</dt>
                                        <dd>3</dd>
                                        <dt>Baths:</dt>
                                        <dd>2</dd>
                                    </dl>
                                    <a href="property-detail.html" class="link-arrow">Read More</a>
                                </aside>
                            </div>
                        </div><!-- /.property -->
                        <div class="property masonry">
                            <div class="inner" data-scroll-reveal>
                                <a href="property-detail.html">
                                    <div class="property-image">
                                        <div class="overlay">
                                            <div class="info">
                                                <div class="tag price">$ 198,000</div>
                                            </div>
                                        </div>
                                        <img alt="" src="assets/img/properties/property-06.jpg">
                                    </div>
                                </a>
                                <aside>
                                    <header>
                                        <a href="property-detail.html"><h3>3477 Austin Secret Lane</h3></a>
                                        <figure>Salt Lake City, UT 84111 </figure>
                                    </header>
                                    <p>Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia Curae
                                    </p>
                                    <dl>
                                        <dt>Status:</dt>
                                        <dd>Sale</dd>
                                        <dt>Area:</dt>
                                        <dd>860 m<sup>2</sup></dd>
                                        <dt>Beds:</dt>
                                        <dd>3</dd>
                                        <dt>Baths:</dt>
                                        <dd>2</dd>
                                    </dl>
                                    <a href="property-detail.html" class="link-arrow">Read More</a>
                                </aside>
                            </div>
                        </div><!-- /.property -->
                        <div class="property masonry">
                            <div class="inner" data-scroll-reveal>
                                <a href="property-detail.html">
                                    <div class="property-image">
                                        <div class="overlay">
                                            <div class="info">
                                                <div class="tag price">$ 19,000</div>
                                            </div>
                                        </div>
                                        <img alt="" src="assets/img/properties/property-08.jpg">
                                    </div>
                                </a>
                                <aside>
                                    <header>
                                        <a href="property-detail.html"><h3>3566 Bottom Lane</h3></a>
                                        <figure>Barker, NY 14012 </figure>
                                    </header>
                                    <p>Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia Curae;
                                        Integer ultricies enim ac eros interdum, a sodales nulla aliquet.
                                    </p>
                                    <dl>
                                        <dt>Status:</dt>
                                        <dd>Sale</dd>
                                        <dt>Area:</dt>
                                        <dd>860 m<sup>2</sup></dd>
                                    </dl>
                                    <a href="property-detail.html" class="link-arrow">Read More</a>
                                </aside>
                            </div>
                        </div><!-- /.property -->
                        <div class="property masonry">
                            <div class="inner" data-scroll-reveal>
                                <a href="property-detail.html">
                                    <div class="property-image">
                                        <figure class="tag status">For Sale</figure>
                                        <div class="overlay">
                                            <div class="info">
                                                <div class="tag price">$ 48,000</div>
                                            </div>
                                        </div>
                                        <img alt="" src="assets/img/properties/property-10.jpg">
                                    </div>
                                </a>
                                <aside>
                                    <header>
                                        <a href="property-detail.html"><h3>2931 Pearcy Avenue</h3></a>
                                        <figure>Milwaukee, WI 53223 </figure>
                                    </header>
                                    <p>Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia Curae;
                                        Integer ultricies enim ac eros interdum, a sodales nulla aliquet.
                                    </p>
                                    <dl>
                                        <dt>Status:</dt>
                                        <dd>Sale</dd>
                                        <dt>Area:</dt>
                                        <dd>860 m<sup>2</sup></dd>
                                    </dl>
                                    <a href="property-detail.html" class="link-arrow">Read More</a>
                                </aside>
                            </div>
                        </div><!-- /.property -->
                        <div class="property masonry">
                            <div class="inner" data-scroll-reveal>
                                <a href="property-detail.html">
                                    <div class="property-image">
                                        <figure class="tag status">For Sale</figure>
                                        <div class="overlay">
                                            <div class="info">
                                                <div class="tag price">$ 71,000</div>
                                            </div>
                                        </div>
                                        <img alt="" src="assets/img/properties/masonry-01.jpg">
                                    </div>
                                </a>
                                <aside>
                                    <header>
                                        <a href="property-detail.html"><h3>4816 Massachusetts Avenue</h3></a>
                                        <figure>Washington, DC 20036 </figure>
                                    </header>
                                    <p>Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia Curae;
                                        Integer ultricies enim ac eros interdum, a sodales nulla aliquet.
                                    </p>
                                    <dl>
                                        <dt>Status:</dt>
                                        <dd>Sale</dd>
                                        <dt>Area:</dt>
                                        <dd>860 m<sup>2</sup></dd>
                                    </dl>
                                    <a href="property-detail.html" class="link-arrow">Read More</a>
                                </aside>
                            </div>
                        </div><!-- /.property -->
                        <div class="property masonry">
                            <div class="inner" data-scroll-reveal>
                                <a href="property-detail.html">
                                    <div class="property-image">
                                        <div class="overlay">
                                            <div class="info">
                                                <div class="tag price">$ 69,000</div>
                                            </div>
                                        </div>
                                        <img alt="" src="assets/img/properties/property-02.jpg">
                                    </div>
                                </a>
                                <aside>
                                    <header>
                                        <a href="property-detail.html"><h3>2947 Bell Street</h3></a>
                                        <figure>New York, NY 10003 </figure>
                                    </header>
                                    <p>Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia Curae
                                    </p>
                                    <dl>
                                        <dt>Status:</dt>
                                        <dd>Sale</dd>
                                        <dt>Area:</dt>
                                        <dd>860 m<sup>2</sup></dd>
                                        <dt>Beds:</dt>
                                        <dd>3</dd>
                                        <dt>Baths:</dt>
                                        <dd>2</dd>
                                    </dl>
                                    <a href="property-detail.html" class="link-arrow">Read More</a>
                                </aside>
                            </div>
                        </div><!-- /.property -->
                        <div class="property masonry">
                            <div class="inner" data-scroll-reveal>
                                <a href="property-detail.html">
                                    <div class="property-image">
                                        <figure class="tag status">For Sale</figure>
                                        <div class="overlay">
                                            <div class="info">
                                                <div class="tag price">$ 160,000</div>
                                            </div>
                                        </div>
                                        <img alt="" src="assets/img/properties/property-04.jpg">
                                    </div>
                                </a>
                                <aside>
                                    <header>
                                        <a href="property-detail.html"><h3>946 Elk Street</h3></a>
                                        <figure>Los Angeles, CA 90017 </figure>
                                    </header>
                                    <p>Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia Curae
                                    </p>
                                    <dl>
                                        <dt>Status:</dt>
                                        <dd>Sale</dd>
                                        <dt>Area:</dt>
                                        <dd>860 m<sup>2</sup></dd>
                                        <dt>Beds:</dt>
                                        <dd>3</dd>
                                        <dt>Baths:</dt>
                                        <dd>2</dd>
                                    </dl>
                                    <a href="property-detail.html" class="link-arrow">Read More</a>
                                </aside>
                            </div>
                        </div><!-- /.property -->
                        <div class="property masonry">
                            <div class="inner" data-scroll-reveal>
                                <a href="property-detail.html">
                                    <div class="property-image">
                                        <div class="overlay">
                                            <div class="info">
                                                <div class="tag price">$ 55,000</div>
                                            </div>
                                        </div>
                                        <img alt="" src="assets/img/properties/property-07.jpg">
                                    </div>
                                </a>
                                <aside>
                                    <header>
                                        <a href="property-detail.html"><h3>4425 Coal Road</h3></a>
                                        <figure>Lock Haven, PA 17745 </figure>
                                    </header>
                                    <p>Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia Curae
                                    </p>
                                    <dl>
                                        <dt>Status:</dt>
                                        <dd>Sale</dd>
                                        <dt>Area:</dt>
                                        <dd>860 m<sup>2</sup></dd>
                                        <dt>Beds:</dt>
                                        <dd>3</dd>
                                        <dt>Baths:</dt>
                                        <dd>2</dd>
                                    </dl>
                                    <a href="property-detail.html" class="link-arrow">Read More</a>
                                </aside>
                            </div>
                        </div><!-- /.property -->
                        <div class="property masonry">
                            <div class="inner" data-scroll-reveal>
                                <a href="property-detail.html">
                                    <div class="property-image">
                                        <div class="overlay">
                                            <div class="info">
                                                <div class="tag price">$ 57,000</div>
                                            </div>
                                        </div>
                                        <img alt="" src="assets/img/properties/masonry-02.jpg">
                                    </div>
                                </a>
                                <aside>
                                    <header>
                                        <a href="property-detail.html"><h3>4091 Parkway Street</h3></a>
                                        <figure>Los Angeles, CA 90017 </figure>
                                    </header>
                                    <p>Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia Curae
                                    </p>
                                    <dl>
                                        <dt>Status:</dt>
                                        <dd>Sale</dd>
                                        <dt>Area:</dt>
                                        <dd>860 m<sup>2</sup></dd>
                                        <dt>Beds:</dt>
                                        <dd>3</dd>
                                        <dt>Baths:</dt>
                                        <dd>2</dd>
                                    </dl>
                                    <a href="property-detail.html" class="link-arrow">Read More</a>
                                </aside>
                            </div>
                        </div><!-- /.property -->
                        <div class="property masonry">
                            <div class="inner" data-scroll-reveal>
                                <a href="property-detail.html">
                                    <div class="property-image">
                                        <div class="overlay">
                                            <div class="info">
                                                <div class="tag price">$ 126,000</div>
                                            </div>
                                        </div>
                                        <img alt="" src="assets/img/properties/property-06.jpg">
                                    </div>
                                </a>
                                <aside>
                                    <header>
                                        <a href="property-detail.html"><h3>3619 Elliott Street</h3></a>
                                        <figure>Salisbury, NH 03268 </figure>
                                    </header>
                                    <p>Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia Curae
                                    </p>
                                    <dl>
                                        <dt>Status:</dt>
                                        <dd>Sale</dd>
                                        <dt>Area:</dt>
                                        <dd>860 m<sup>2</sup></dd>
                                    </dl>
                                    <a href="property-detail.html" class="link-arrow">Read More</a>
                                </aside>
                            </div>
                        </div><!-- /.property -->
                        <div class="property masonry">
                            <div class="inner" data-scroll-reveal>
                                <a href="property-detail.html">
                                    <div class="property-image">
                                        <div class="overlay">
                                            <div class="info">
                                                <div class="tag price">$ 36,000</div>
                                            </div>
                                        </div>
                                        <img alt="" src="assets/img/properties/property-11.jpg">
                                    </div>
                                </a>
                                <aside>
                                    <header>
                                        <a href="property-detail.html"><h3>3736 Tavern Place</h3></a>
                                        <figure>Beckley, WV 25801 </figure>
                                    </header>
                                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Cras et dui vestibulum</p>
                                    <dl>
                                        <dt>Status:</dt>
                                        <dd>Sale</dd>
                                        <dt>Area:</dt>
                                        <dd>860 m<sup>2</sup></dd>
                                        <dt>Beds:</dt>
                                        <dd>3</dd>
                                    </dl>
                                    <a href="property-detail.html" class="link-arrow">Read More</a>
                                </aside>
                            </div>
                        </div><!-- /.property -->
                        <div class="property masonry">
                            <div class="inner" data-scroll-reveal>
                                <a href="property-detail.html">
                                    <div class="property-image">
                                        <div class="overlay">
                                            <div class="info">
                                                <div class="tag price">$ 68,000</div>
                                            </div>
                                        </div>
                                        <img alt="" src="assets/img/properties/property-12.jpg">
                                    </div>
                                </a>
                                <aside>
                                    <header>
                                        <a href="property-detail.html"><h3>527 Daylene Drive</h3></a>
                                        <figure>Ann Arbor, MI 48104 </figure>
                                    </header>
                                    <p>Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia Curae.
                                        Integer ultricies enim ac eros interdum, a sodales nulla aliquet.
                                        Pellentesque rhoncus quam at pulvinar suscipit.
                                    </p>
                                    <dl>
                                        <dt>Status:</dt>
                                        <dd>Sale</dd>
                                        <dt>Area:</dt>
                                        <dd>860 m<sup>2</sup></dd>
                                        <dt>Beds:</dt>
                                        <dd>3</dd>
                                        <dt>Baths:</dt>
                                        <dd>2</dd>
                                    </dl>
                                    <a href="property-detail.html" class="link-arrow">Read More</a>
                                </aside>
                            </div>
                        </div><!-- /.property -->
                        <div class="property masonry">
                            <div class="inner" data-scroll-reveal>
                                <a href="property-detail.html">
                                    <div class="property-image">
                                        <div class="overlay">
                                            <div class="info">
                                                <div class="tag price">$ 198,000</div>
                                            </div>
                                        </div>
                                        <img alt="" src="assets/img/properties/property-06.jpg">
                                    </div>
                                </a>
                                <aside>
                                    <header>
                                        <a href="property-detail.html"><h3>3477 Austin Secret Lane</h3></a>
                                        <figure>Salt Lake City, UT 84111 </figure>
                                    </header>
                                    <p>Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia Curae
                                    </p>
                                    <dl>
                                        <dt>Status:</dt>
                                        <dd>Sale</dd>
                                        <dt>Area:</dt>
                                        <dd>860 m<sup>2</sup></dd>
                                        <dt>Beds:</dt>
                                        <dd>3</dd>
                                        <dt>Baths:</dt>
                                        <dd>2</dd>
                                    </dl>
                                    <a href="property-detail.html" class="link-arrow">Read More</a>
                                </aside>
                            </div>
                        </div><!-- /.property -->
                        <div class="property masonry">
                            <div class="inner" data-scroll-reveal>
                                <a href="property-detail.html">
                                    <div class="property-image">
                                        <div class="overlay">
                                            <div class="info">
                                                <div class="tag price">$ 19,000</div>
                                            </div>
                                        </div>
                                        <img alt="" src="assets/img/properties/property-08.jpg">
                                    </div>
                                </a>
                                <aside>
                                    <header>
                                        <a href="property-detail.html"><h3>3566 Bottom Lane</h3></a>
                                        <figure>Barker, NY 14012 </figure>
                                    </header>
                                    <p>Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia Curae;
                                        Integer ultricies enim ac eros interdum, a sodales nulla aliquet.
                                    </p>
                                    <dl>
                                        <dt>Status:</dt>
                                        <dd>Sale</dd>
                                        <dt>Area:</dt>
                                        <dd>860 m<sup>2</sup></dd>
                                    </dl>
                                    <a href="property-detail.html" class="link-arrow">Read More</a>
                                </aside>
                            </div>
                        </div><!-- /.property -->
                        <div class="property masonry">
                            <div class="inner" data-scroll-reveal>
                                <a href="property-detail.html">
                                    <div class="property-image">
                                        <div class="overlay">
                                            <div class="info">
                                                <div class="tag price">$ 48,000</div>
                                            </div>
                                        </div>
                                        <img alt="" src="assets/img/properties/property-10.jpg">
                                    </div>
                                </a>
                                <aside>
                                    <header>
                                        <a href="property-detail.html"><h3>2931 Pearcy Avenue</h3></a>
                                        <figure>Milwaukee, WI 53223 </figure>
                                    </header>
                                    <p>Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia Curae;
                                        Integer ultricies enim ac eros interdum, a sodales nulla aliquet.
                                    </p>
                                    <dl>
                                        <dt>Status:</dt>
                                        <dd>Sale</dd>
                                        <dt>Area:</dt>
                                        <dd>860 m<sup>2</sup></dd>
                                    </dl>
                                    <a href="property-detail.html" class="link-arrow">Read More</a>
                                </aside>
                            </div>
                        </div><!-- /.property -->
                        <div class="property masonry">
                            <div class="inner" data-scroll-reveal>
                                <a href="property-detail.html">
                                    <div class="property-image">
                                        <div class="overlay">
                                            <div class="info">
                                                <div class="tag price">$ 71,000</div>
                                            </div>
                                        </div>
                                        <img alt="" src="assets/img/properties/masonry-01.jpg">
                                    </div>
                                </a>
                                <aside>
                                    <header>
                                        <a href="property-detail.html"><h3>4816 Massachusetts Avenue</h3></a>
                                        <figure>Washington, DC 20036 </figure>
                                    </header>
                                    <p>Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia Curae;
                                        Integer ultricies enim ac eros interdum, a sodales nulla aliquet.
                                    </p>
                                    <dl>
                                        <dt>Status:</dt>
                                        <dd>Sale</dd>
                                        <dt>Area:</dt>
                                        <dd>860 m<sup>2</sup></dd>
                                    </dl>
                                    <a href="property-detail.html" class="link-arrow">Read More</a>
                                </aside>
                            </div>
                        </div><!-- /.property -->
                        <div class="property masonry">
                            <div class="inner" data-scroll-reveal>
                                <a href="property-detail.html">
                                    <div class="property-image">
                                        <div class="overlay">
                                            <div class="info">
                                                <div class="tag price">$ 69,000</div>
                                            </div>
                                        </div>
                                        <img alt="" src="assets/img/properties/property-02.jpg">
                                    </div>
                                </a>
                                <aside>
                                    <header>
                                        <a href="property-detail.html"><h3>2947 Bell Street</h3></a>
                                        <figure>New York, NY 10003 </figure>
                                    </header>
                                    <p>Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia Curae
                                    </p>
                                    <dl>
                                        <dt>Status:</dt>
                                        <dd>Sale</dd>
                                        <dt>Area:</dt>
                                        <dd>860 m<sup>2</sup></dd>
                                        <dt>Beds:</dt>
                                        <dd>3</dd>
                                        <dt>Baths:</dt>
                                        <dd>2</dd>
                                    </dl>
                                    <a href="property-detail.html" class="link-arrow">Read More</a>
                                </aside>
                            </div>
                        </div><!-- /.property -->
                        <div class="property masonry">
                            <div class="inner" data-scroll-reveal>
                                <a href="property-detail.html">
                                    <div class="property-image">
                                        <div class="overlay">
                                            <div class="info">
                                                <div class="tag price">$ 160,000</div>
                                            </div>
                                        </div>
                                        <img alt="" src="assets/img/properties/property-04.jpg">
                                    </div>
                                </a>
                                <aside>
                                    <header>
                                        <a href="property-detail.html"><h3>946 Elk Street</h3></a>
                                        <figure>Los Angeles, CA 90017 </figure>
                                    </header>
                                    <p>Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia Curae
                                    </p>
                                    <dl>
                                        <dt>Status:</dt>
                                        <dd>Sale</dd>
                                        <dt>Area:</dt>
                                        <dd>860 m<sup>2</sup></dd>
                                        <dt>Beds:</dt>
                                        <dd>3</dd>
                                        <dt>Baths:</dt>
                                        <dd>2</dd>
                                    </dl>
                                    <a href="property-detail.html" class="link-arrow">Read More</a>
                                </aside>
                            </div>
                        </div><!-- /.property -->
                        <div class="property masonry">
                            <div class="inner" data-scroll-reveal>
                                <a href="property-detail.html">
                                    <div class="property-image">
                                        <div class="overlay">
                                            <div class="info">
                                                <div class="tag price">$ 55,000</div>
                                            </div>
                                        </div>
                                        <img alt="" src="assets/img/properties/property-07.jpg">
                                    </div>
                                </a>
                                <aside>
                                    <header>
                                        <a href="property-detail.html"><h3>4425 Coal Road</h3></a>
                                        <figure>Lock Haven, PA 17745 </figure>
                                    </header>
                                    <p>Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia Curae
                                    </p>
                                    <dl>
                                        <dt>Status:</dt>
                                        <dd>Sale</dd>
                                        <dt>Area:</dt>
                                        <dd>860 m<sup>2</sup></dd>
                                        <dt>Beds:</dt>
                                        <dd>3</dd>
                                        <dt>Baths:</dt>
                                        <dd>2</dd>
                                    </dl>
                                    <a href="property-detail.html" class="link-arrow">Read More</a>
                                </aside>
                            </div>
                        </div><!-- /.property -->
                        <div class="property masonry">
                            <div class="inner" data-scroll-reveal>
                                <a href="property-detail.html">
                                    <div class="property-image">
                                        <div class="overlay">
                                            <div class="info">
                                                <div class="tag price">$ 57,000</div>
                                            </div>
                                        </div>
                                        <img alt="" src="assets/img/properties/masonry-02.jpg">
                                    </div>
                                </a>
                                <aside>
                                    <header>
                                        <a href="property-detail.html"><h3>4091 Parkway Street</h3></a>
                                        <figure>Los Angeles, CA 90017 </figure>
                                    </header>
                                    <p>Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia Curae
                                    </p>
                                    <dl>
                                        <dt>Status:</dt>
                                        <dd>Sale</dd>
                                        <dt>Area:</dt>
                                        <dd>860 m<sup>2</sup></dd>
                                        <dt>Beds:</dt>
                                        <dd>3</dd>
                                        <dt>Baths:</dt>
                                        <dd>2</dd>
                                    </dl>
                                    <a href="property-detail.html" class="link-arrow">Read More</a>
                                </aside>
                            </div>
                        </div><!-- /.property -->
                        <div class="property masonry">
                            <div class="inner" data-scroll-reveal>
                                <a href="property-detail.html">
                                    <div class="property-image">
                                        <div class="overlay">
                                            <div class="info">
                                                <div class="tag price">$ 126,000</div>
                                            </div>
                                        </div>
                                        <img alt="" src="assets/img/properties/property-06.jpg">
                                    </div>
                                </a>
                                <aside>
                                    <header>
                                        <a href="property-detail.html"><h3>3619 Elliott Street</h3></a>
                                        <figure>Salisbury, NH 03268 </figure>
                                    </header>
                                    <p>Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia Curae
                                    </p>
                                    <dl>
                                        <dt>Status:</dt>
                                        <dd>Sale</dd>
                                        <dt>Area:</dt>
                                        <dd>860 m<sup>2</sup></dd>
                                    </dl>
                                    <a href="property-detail.html" class="link-arrow">Read More</a>
                                </aside>
                            </div>
                        </div><!-- /.property -->
                        <div class="property masonry">
                            <div class="inner" data-scroll-reveal>
                                <a href="property-detail.html">
                                    <div class="property-image">
                                        <div class="overlay">
                                            <div class="info">
                                                <div class="tag price">$ 68,000</div>
                                            </div>
                                        </div>
                                        <img alt="" src="assets/img/properties/property-12.jpg">
                                    </div>
                                </a>
                                <aside>
                                    <header>
                                        <a href="property-detail.html"><h3>527 Daylene Drive</h3></a>
                                        <figure>Ann Arbor, MI 48104 </figure>
                                    </header>
                                    <p>Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia Curae.
                                        Integer ultricies enim ac eros interdum, a sodales nulla aliquet.
                                        Pellentesque rhoncus quam at pulvinar suscipit.
                                    </p>
                                    <dl>
                                        <dt>Status:</dt>
                                        <dd>Sale</dd>
                                        <dt>Area:</dt>
                                        <dd>860 m<sup>2</sup></dd>
                                        <dt>Beds:</dt>
                                        <dd>3</dd>
                                        <dt>Baths:</dt>
                                        <dd>2</dd>
                                    </dl>
                                    <a href="property-detail.html" class="link-arrow">Read More</a>
                                </aside>
                            </div>
                        </div><!-- /.property -->
                        <div class="property masonry">
                            <div class="inner" data-scroll-reveal>
                                <a href="property-detail.html">
                                    <div class="property-image">
                                        <div class="overlay">
                                            <div class="info">
                                                <div class="tag price">$ 198,000</div>
                                            </div>
                                        </div>
                                        <img alt="" src="assets/img/properties/property-06.jpg">
                                    </div>
                                </a>
                                <aside>
                                    <header>
                                        <a href="property-detail.html"><h3>3477 Austin Secret Lane</h3></a>
                                        <figure>Salt Lake City, UT 84111 </figure>
                                    </header>
                                    <p>Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia Curae
                                    </p>
                                    <dl>
                                        <dt>Status:</dt>
                                        <dd>Sale</dd>
                                        <dt>Area:</dt>
                                        <dd>860 m<sup>2</sup></dd>
                                        <dt>Beds:</dt>
                                        <dd>3</dd>
                                        <dt>Baths:</dt>
                                        <dd>2</dd>
                                    </dl>
                                    <a href="property-detail.html" class="link-arrow">Read More</a>
                                </aside>
                            </div>
                        </div><!-- /.property -->
                        <div class="property masonry">
                            <div class="inner" data-scroll-reveal>
                                <a href="property-detail.html">
                                    <div class="property-image">
                                        <div class="overlay">
                                            <div class="info">
                                                <div class="tag price">$ 19,000</div>
                                            </div>
                                        </div>
                                        <img alt="" src="assets/img/properties/property-08.jpg">
                                    </div>
                                </a>
                                <aside>
                                    <header>
                                        <a href="property-detail.html"><h3>3566 Bottom Lane</h3></a>
                                        <figure>Barker, NY 14012 </figure>
                                    </header>
                                    <p>Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia Curae;
                                        Integer ultricies enim ac eros interdum, a sodales nulla aliquet.
                                    </p>
                                    <dl>
                                        <dt>Status:</dt>
                                        <dd>Sale</dd>
                                        <dt>Area:</dt>
                                        <dd>860 m<sup>2</sup></dd>
                                    </dl>
                                    <a href="property-detail.html" class="link-arrow">Read More</a>
                                </aside>
                            </div>
                        </div><!-- /.property -->
                        <div class="property masonry">
                            <div class="inner" data-scroll-reveal>
                                <a href="property-detail.html">
                                    <div class="property-image">
                                        <div class="overlay">
                                            <div class="info">
                                                <div class="tag price">$ 48,000</div>
                                            </div>
                                        </div>
                                        <img alt="" src="assets/img/properties/property-10.jpg">
                                    </div>
                                </a>
                                <aside>
                                    <header>
                                        <a href="property-detail.html"><h3>2931 Pearcy Avenue</h3></a>
                                        <figure>Milwaukee, WI 53223 </figure>
                                    </header>
                                    <p>Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia Curae;
                                        Integer ultricies enim ac eros interdum, a sodales nulla aliquet.
                                    </p>
                                    <dl>
                                        <dt>Status:</dt>
                                        <dd>Sale</dd>
                                        <dt>Area:</dt>
                                        <dd>860 m<sup>2</sup></dd>
                                    </dl>
                                    <a href="property-detail.html" class="link-arrow">Read More</a>
                                </aside>
                            </div>
                        </div><!-- /.property -->
                        <div class="property masonry">
                            <div class="inner" data-scroll-reveal>
                                <a href="property-detail.html">
                                    <div class="property-image">
                                        <div class="overlay">
                                            <div class="info">
                                                <div class="tag price">$ 71,000</div>
                                            </div>
                                        </div>
                                        <img alt="" src="assets/img/properties/masonry-01.jpg">
                                    </div>
                                </a>
                                <aside>
                                    <header>
                                        <a href="property-detail.html"><h3>4816 Massachusetts Avenue</h3></a>
                                        <figure>Washington, DC 20036 </figure>
                                    </header>
                                    <p>Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia Curae;
                                        Integer ultricies enim ac eros interdum, a sodales nulla aliquet.
                                    </p>
                                    <dl>
                                        <dt>Status:</dt>
                                        <dd>Sale</dd>
                                        <dt>Area:</dt>
                                        <dd>860 m<sup>2</sup></dd>
                                    </dl>
                                    <a href="property-detail.html" class="link-arrow">Read More</a>
                                </aside>
                            </div>
                        </div><!-- /.property -->
                        <div class="property masonry">
                            <div class="inner" data-scroll-reveal>
                                <a href="property-detail.html">
                                    <div class="property-image">
                                        <div class="overlay">
                                            <div class="info">
                                                <div class="tag price">$ 69,000</div>
                                            </div>
                                        </div>
                                        <img alt="" src="assets/img/properties/property-02.jpg">
                                    </div>
                                </a>
                                <aside>
                                    <header>
                                        <a href="property-detail.html"><h3>2947 Bell Street</h3></a>
                                        <figure>New York, NY 10003 </figure>
                                    </header>
                                    <p>Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia Curae
                                    </p>
                                    <dl>
                                        <dt>Status:</dt>
                                        <dd>Sale</dd>
                                        <dt>Area:</dt>
                                        <dd>860 m<sup>2</sup></dd>
                                        <dt>Beds:</dt>
                                        <dd>3</dd>
                                        <dt>Baths:</dt>
                                        <dd>2</dd>
                                    </dl>
                                    <a href="property-detail.html" class="link-arrow">Read More</a>
                                </aside>
                            </div>
                        </div><!-- /.property -->
                        <div class="property masonry">
                            <div class="inner" data-scroll-reveal>
                                <a href="property-detail.html">
                                    <div class="property-image">
                                        <div class="overlay">
                                            <div class="info">
                                                <div class="tag price">$ 160,000</div>
                                            </div>
                                        </div>
                                        <img alt="" src="assets/img/properties/property-04.jpg">
                                    </div>
                                </a>
                                <aside>
                                    <header>
                                        <a href="property-detail.html"><h3>946 Elk Street</h3></a>
                                        <figure>Los Angeles, CA 90017 </figure>
                                    </header>
                                    <p>Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia Curae
                                    </p>
                                    <dl>
                                        <dt>Status:</dt>
                                        <dd>Sale</dd>
                                        <dt>Area:</dt>
                                        <dd>860 m<sup>2</sup></dd>
                                        <dt>Beds:</dt>
                                        <dd>3</dd>
                                        <dt>Baths:</dt>
                                        <dd>2</dd>
                                    </dl>
                                    <a href="property-detail.html" class="link-arrow">Read More</a>
                                </aside>
                            </div>
                        </div><!-- /.property -->
                        <div class="property masonry">
                            <div class="inner" data-scroll-reveal>
                                <a href="property-detail.html">
                                    <div class="property-image">
                                        <div class="overlay">
                                            <div class="info">
                                                <div class="tag price">$ 55,000</div>
                                            </div>
                                        </div>
                                        <img alt="" src="assets/img/properties/property-07.jpg">
                                    </div>
                                </a>
                                <aside>
                                    <header>
                                        <a href="property-detail.html"><h3>4425 Coal Road</h3></a>
                                        <figure>Lock Haven, PA 17745 </figure>
                                    </header>
                                    <p>Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia Curae
                                    </p>
                                    <dl>
                                        <dt>Status:</dt>
                                        <dd>Sale</dd>
                                        <dt>Area:</dt>
                                        <dd>860 m<sup>2</sup></dd>
                                        <dt>Beds:</dt>
                                        <dd>3</dd>
                                        <dt>Baths:</dt>
                                        <dd>2</dd>
                                    </dl>
                                    <a href="property-detail.html" class="link-arrow">Read More</a>
                                </aside>
                            </div>
                        </div><!-- /.property -->
                        <div class="property masonry">
                            <div class="inner" data-scroll-reveal>
                                <a href="property-detail.html">
                                    <div class="property-image">
                                        <div class="overlay">
                                            <div class="info">
                                                <div class="tag price">$ 57,000</div>
                                            </div>
                                        </div>
                                        <img alt="" src="assets/img/properties/masonry-02.jpg">
                                    </div>
                                </a>
                                <aside>
                                    <header>
                                        <a href="property-detail.html"><h3>4091 Parkway Street</h3></a>
                                        <figure>Los Angeles, CA 90017 </figure>
                                    </header>
                                    <p>Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia Curae
                                    </p>
                                    <dl>
                                        <dt>Status:</dt>
                                        <dd>Sale</dd>
                                        <dt>Area:</dt>
                                        <dd>860 m<sup>2</sup></dd>
                                        <dt>Beds:</dt>
                                        <dd>3</dd>
                                        <dt>Baths:</dt>
                                        <dd>2</dd>
                                    </dl>
                                    <a href="property-detail.html" class="link-arrow">Read More</a>
                                </aside>
                            </div>
                        </div><!-- /.property -->
                        <div class="property masonry">
                            <div class="inner" data-scroll-reveal>
                                <a href="property-detail.html">
                                    <div class="property-image">
                                        <div class="overlay">
                                            <div class="info">
                                                <div class="tag price">$ 126,000</div>
                                            </div>
                                        </div>
                                        <img alt="" src="assets/img/properties/property-06.jpg">
                                    </div>
                                </a>
                                <aside>
                                    <header>
                                        <a href="property-detail.html"><h3>3619 Elliott Street</h3></a>
                                        <figure>Salisbury, NH 03268 </figure>
                                    </header>
                                    <p>Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia Curae
                                    </p>
                                    <dl>
                                        <dt>Status:</dt>
                                        <dd>Sale</dd>
                                        <dt>Area:</dt>
                                        <dd>860 m<sup>2</sup></dd>
                                    </dl>
                                    <a href="property-detail.html" class="link-arrow">Read More</a>
                                </aside>
                            </div>
                        </div><!-- /.property -->

                        </div><!-- /js-masonry-->
                            <!-- Pagination -->
                            <div class="center">
                                <ul class="pagination">
                                    <li class="active"><a href="#">1</a></li>
                                    <li><a href="#">2</a></li>
                                    <li><a href="#">3</a></li>
                                    <li><a href="#">4</a></li>
                                    <li><a href="#">5</a></li>
                                </ul><!-- /.pagination-->
                            </div><!-- /.center-->
                        </section><!-- /#properties-->
                    </section><!-- /#results -->
                </div><!-- /.col-md-9 -->
                <!-- end Results -->

                <!-- sidebar -->
                <div class="col-md-3 col-sm-3">
                    <section id="sidebar">
                        <aside id="edit-search">
                            <header><h3>Search Properties</h3></header>
                            <form role="form" id="form-sidebar" class="form-search" action="properties-listing.html">
                                <div class="form-group">
                                    <select name="type">
                                        <option value="">Status</option>
                                        <option value="1">Rent</option>
                                        <option value="2">Sale</option>
                                    </select>
                                </div><!-- /.form-group -->
                                <div class="form-group">
                                    <select name="country">
                                        <option value="">Country</option>
                                        <option value="1">France</option>
                                        <option value="2">Great Britain</option>
                                        <option value="3">Spain</option>
                                        <option value="4">Russia</option>
                                        <option value="5">United States</option>
                                    </select>
                                </div><!-- /.form-group -->
                                <div class="form-group">
                                    <select name="city">
                                        <option value="">City</option>
                                        <option value="1">New York</option>
                                        <option value="2">Los Angeles</option>
                                        <option value="3">Chicago</option>
                                        <option value="4">Houston</option>
                                        <option value="5">Philadelphia</option>
                                    </select>
                                </div><!-- /.form-group -->
                                <div class="form-group">
                                    <select name="district">
                                        <option value="">District</option>
                                        <option value="1">Manhattan</option>
                                        <option value="2">The Bronx</option>
                                        <option value="3">Brooklyn</option>
                                        <option value="4">Queens</option>
                                        <option value="5">Staten Island</option>
                                    </select>
                                </div><!-- /.form-group -->
                                <div class="form-group">
                                    <select name="property-type">
                                        <option value="">Property Type</option>
                                        <option value="1">Apartment</option>
                                        <option value="2">Condominium</option>
                                        <option value="3">Cottage</option>
                                        <option value="4">Flat</option>
                                        <option value="5">House</option>
                                    </select>
                                </div><!-- /.form-group -->
                                <div class="form-group">
                                    <div class="price-range">
                                        <input id="price-input" type="text" name="price" value="1000;299000">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <button type="submit" class="btn btn-default">Search Now</button>
                                </div><!-- /.form-group -->
                            </form><!-- /#form-map -->
                        </aside><!-- /#edit-search -->
                        <aside id="featured-properties">
                            <header><h3>Featured Properties</h3></header>
                            <div class="property small">
                                <a href="property-detail.html">
                                    <div class="property-image">
                                        <img alt="" src="assets/img/properties/property-06.jpg">
                                    </div>
                                </a>
                                <div class="info">
                                    <a href="property-detail.html"><h4>2186 Rinehart Road</h4></a>
                                    <figure>Doral, FL 33178 </figure>
                                    <div class="tag price">$ 72,000</div>
                                </div>
                            </div><!-- /.property -->
                            <div class="property small">
                                <a href="property-detail.html">
                                    <div class="property-image">
                                        <img alt="" src="assets/img/properties/property-09.jpg">
                                    </div>
                                </a>
                                <div class="info">
                                    <a href="property-detail.html"><h4>2479 Murphy Court</h4></a>
                                    <figure>Minneapolis, MN 55402</figure>
                                    <div class="tag price">$ 36,000</div>
                                </div>
                            </div><!-- /.property -->
                            <div class="property small">
                                <a href="property-detail.html">
                                    <div class="property-image">
                                        <img alt="" src="assets/img/properties/property-03.jpg">
                                    </div>
                                </a>
                                <div class="info">
                                    <a href="property-detail.html"><h4>1949 Tennessee Avenue</h4></a>
                                    <figure>Minneapolis, MN 55402</figure>
                                    <div class="tag price">$ 128,600</div>
                                </div>
                            </div><!-- /.property -->
                        </aside><!-- /#featured-properties -->
                        <aside id="our-guides">
                            <header><h3>Our Guides</h3></header>
                            <a href="#" class="universal-button">
                                <figure class="fa fa-home"></figure>
                                <span>Buying Guide</span>
                                <span class="arrow fa fa-angle-right"></span>
                            </a><!-- /.universal-button -->
                            <a href="#" class="universal-button">
                                <figure class="fa fa-umbrella"></figure>
                                <span>Right Insurance for You</span>
                                <span class="arrow fa fa-angle-right"></span>
                            </a><!-- /.universal-button -->
                        </aside><!-- /#our-guide -->
                    </section><!-- /#sidebar -->
                </div><!-- /.col-md-3 -->
                <!-- end Sidebar -->
            </div><!-- /.row -->
        </div>
    </div>
    @include('theme.frontoffice.layouts.includes.page-footer')
</div>

@include('theme.frontoffice.layouts.includes.foot')
<!--[if gt IE 8]>
<script type="text/javascript" src="assets/js/ie.js"></script>
<![endif]-->
<script type="text/javascript">
    var propertyId = 0;
    google.maps.event.addDomListener(window, 'load', initMap(propertyId));
    $(window).load(function(){
        initializeOwl(false);
    });
    function display() {
        window.print();
    }
</script>
</body>
</html>
