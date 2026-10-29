<?php
namespace App\Http\Controllers;
use App\Mail\MensajeDeContacto;
use App\Mail\MensajeParaAgente;
use App\Models\Agency;
use App\Models\Banner;
use App\Models\TypeBanner;
use App\Models\Category;
use App\Models\Zone;
use App\Models\Status;
use App\Models\Stratum;
use App\Models\Condition;
use App\Models\Country;
use App\Models\State;
use App\Models\City;
use App\Models\Index;
use App\Models\Company;
use App\Models\Contact;
use App\Models\Glossary;
use App\Models\Entity;
use App\Models\ExternalAttribute;
use App\Models\Gender;
use App\Models\IndustryAttribute;
use App\Models\InternalAttribute;
use App\Models\Neighborhood;
use App\Models\Property;
use App\Models\PropertyDetails;
use App\Models\Service;
use App\Models\TypeDocument;
use App\Models\TypeForm;
use App\Models\TypePeople;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Requests;
use App\Http\Requests\Index\StoreRequest;
use App\Http\Requests\Index\UpdateRequest;
use App\Mail\MensajeParaAgencia;
use App\Models\CategoryPost;
use App\Models\Post;
use App\Models\Product;
use App\Models\TypeProduct;
use App\Models\TypeService;
use Illuminate\Support\Facades\Session;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Barryvdh\DomPDF\Facade\Pdf;
use Dompdf\Dompdf;
use Dompdf\Options;

class IndexController extends Controller
{
    public function __construct()
    {
        $this->middleware('web');
    }

    public function viewany()
    {
        return true;
    }

    public function technicalSheet(Property $property, User $user, Agency $cmi, Index $index)
	{
        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);
        $options->set('defaultFont', 'ArialNarrow');
        $internal_attributes = InternalAttribute::all();
        $external_attributes = ExternalAttribute::all();
        $industry_attributes = IndustryAttribute::all();
        $entities = Entity::all();
		$pdf = Pdf::loadView('theme.frontoffice.pages.detalle-de-inmueble.inmueble', compact(
            [
                'property',
                'user',
                'cmi',
                'index',
                'internal_attributes',
                'external_attributes',
                'industry_attributes',
                'entities'
            ]))
		->setPaper('letter', 'portrait')
		->setOption('margin-top', 1)
		->setOption('margin-right', 1)
		->setOption('margin-bottom', 1)
		->setOption('margin-left', 1);
		$pdf->render();
		return $pdf->download('Inmueble de Consulta Mis Inmuebles S.A.S. - '.ucfirst('Código: '.$property->code.'.pdf'));
	}

    public function search(Request $request, Property $property, Index $index)
    {
        $properties = Property::where('active', 'Si')
        ->orderBy(DB::raw('RAND()'))
        ->get();
        $products = Product::where('active', 'Si')
        ->orderBy(DB::raw('RAND()'))
        ->get();
        $sale_properties = Property::where('active', 'Si')
        ->where('status_id', 2)
        ->orderBy('created_at', 'DESC')
        ->get();
        $renta_properties = Property::where('active', 'Si')
        ->where('status_id', 1)
        ->orderBy('created_at', 'DESC')
        ->get();
        $recentProperties = Property::where('active', 'Si')
        ->orderBy('created_at', 'DESC')
        ->get()
        ->take(3);
        $recentPosts = Post::where('active', 'Si')
        ->orderBy('created_at', 'DESC')
        ->get()
        ->take(3);
        $featuredProperties = Property::where('active', 'Si')
        ->orWhere('featured', 'Si')
        ->orderBy(DB::raw('RAND()'))
        ->get();
        $users = User::where('active', 'Si')
        ->orderBy('id', 'ASC')
        ->get();
        $services = Service::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $posts = Post::where('active', 'Si')
        ->orderBy('id', 'DESC')
        ->get();
        $cmi = Agency::where('active', 'Si')
        ->orWhere('id', '=', 1)
        ->first();
        $agencies = Agency::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $countries = Country::where('active', 'Si')
        ->orderBy('country_name', 'ASC')
        ->get();
        $states = State::where('active', 'Si')
        ->orderBy('state_name', 'ASC')
        ->get();
        $cities = City::where('active', 'Si')
        ->whereIn('city_code', function($query) {
            $query->select('city_code')->from('properties')->where('active', 'Si');
        })
        ->orderBy('city_name', 'ASC')
        ->get();
        $neighborhoods = Neighborhood::where('active', 'Si')
        ->orderBy('neighborhood_name', 'ASC')
        ->get();
        $products = Product::where('active', 'Si')
        ->orderBy(DB::raw('RAND()'))
        ->get();
        $sale_properties = Property::where('active', 'Si')
        ->where('status_id', 2)
        ->orderBy('created_at', 'DESC')
        ->get();
        $renta_properties = Property::where('active', 'Si')
        ->where('status_id', 1)
        ->orderBy('created_at', 'DESC')
        ->get();
        $recentProperties = Property::where('active', 'Si')
        ->orderBy('created_at', 'DESC')
        ->get()
        ->take(3);
        $recentPosts = Post::where('active', 'Si')
        ->orderBy('created_at', 'DESC')
        ->get()
        ->take(3);
        $featuredProperties = Property::where('active', 'Si')
        ->orWhere('featured', 'Si')
        ->orderBy(DB::raw('RAND()'))
        ->get();
        $users = User::where('active', 'Si')
        ->orderBy('id', 'ASC')
        ->get();
        $services = Service::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $posts = Post::where('active', 'Si')
        ->orderBy('id', 'DESC')
        ->get();
        $cmi = Agency::where('active', 'Si')
        ->orWhere('id', '=', 1)
        ->first();
        $agencies = Agency::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $countries = Country::where('active', 'Si')
        ->orderBy('country_name', 'ASC')
        ->get();
        $states = State::where('active', 'Si')
        ->orderBy('state_name', 'ASC')
        ->get();
        $cities = City::where('active', 'Si')
        ->whereIn('city_code', function($query) {
            $query->select('city_code')->from('properties')->where('active', 'Si');
        })
        ->orderBy('city_name', 'ASC')
        ->get();
        $neighborhoods = Neighborhood::where('active', 'Si')
        ->orderBy('neighborhood_name', 'ASC')
        ->get();
        $categories = Category::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $status = Status::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $zones = Zone::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $stratums = Stratum::where('active', 'Si')
        ->orderBy('id', 'ASC')
        ->get();
        $conditions = Condition::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $view = (isset($_GET['view'])) ? $_GET['view'] : null;
        $research = request('search');
        $searchs = Property::query()
            ->with([
                'category',
                'zone',
                'status',
                'stratum',
                'condition',
                'country',
                'state',
                'city'
            ])
            ->where('active', 'Si')
            ->when(request('category_id'), function ($query, $categoryId) {
                return $query->where('category_id', $categoryId);
            })
            ->when(request('status_id'), function ($query, $statusId) {
                return $query->where('status_id', $statusId);
            })
            ->when(request('condition_id'), function ($query, $conditionId) {
                return $query->where('condition_id', $conditionId);
            })
            ->when(request('stratum_id'), function ($query, $stratumId) {
                return $query->where('stratum_id', $stratumId);
            })
            ->when(request('zone_id'), function ($query, $zoneId) {
                return $query->where('zone_id', $zoneId);
            })
            ->when(request('country_id'), function ($query, $countryId) {
                return $query->where('country_code', $countryId);
            })
            ->when(request('state_id'), function ($query, $stateId) {
                return $query->where('state_code', $stateId);
            })
            ->when(request('city_id'), function ($query, $cityId) {
                return $query->where('city_code', $cityId);
            })
            ->when($research, function ($query, $research) {
                return $query->where(function($q) use ($research) {
                    $q->where('title', 'like', '%' . $research . '%')
                    ->orWhere('subtitle', 'like', '%' . $research . '%')
                    ->orWhere('code', 'like', '%' . $research . '%')
                    ->orWhere('address', 'like', '%' . $research . '%')
                    ->orWhereHas('category', function ($qc) use ($research) {
                        $qc->where('name', 'like', '%' . $research . '%');
                    });
                });
            })
            ->orderBy('id', 'DESC')
            ->paginate(20)
            ->withQueryString();
            return view('theme.frontoffice.pages.consulta-de-inmuebles.index', [
                'searchs' => $searchs,
                'cmi' => $cmi,
                'products' => $products,
                'properties' => $properties,
                'sale_properties' => $sale_properties,
                'renta_properties' => $renta_properties,
                'users' => $users,
                'agencies' => $agencies,
                'services' => $services,
                'posts' => $posts,
                'countries' => $countries,
                'states' => $states,
                'cities' => $cities,
                'neighborhoods' => $neighborhoods,
                'categories' => $categories,
                'status' => $status,
                'stratums' => $stratums,
                'conditions' => $conditions,
                'zones' => $zones,
                'recentProperties' => $recentProperties,
                'recentPosts' => $recentPosts,
                'featuredProperties' => $featuredProperties
            ]);
    }

    public function index(Request $request, Banner $banner, Property $property, Index $index)
    {
        $banners = Banner::where('active', 'Si')
        ->orderBy(DB::raw('RAND()'))
        ->get();
        $type_banners = TypeBanner::where('active', 'Si')
        ->get();
        $properties = Property::where('active', 'Si')
        ->orderBy(DB::raw('RAND()'))
        ->get();
        $products = Product::where('active', 'Si')
        ->orderBy(DB::raw('RAND()'))
        ->get();
        $glossaries = Glossary::where('glossaries.active', 'Si')
        ->join('type_glossaries', 'glossaries.type_glossary_id', '=', 'type_glossaries.id')
        ->orderBy('glossaries.name', 'ASC')
        ->get();
        $sale_properties = Property::where('active', 'Si')
        ->where('status_id', 2)
        ->orderBy('created_at', 'DESC')
        ->get();
        $renta_properties = Property::where('active', 'Si')
        ->where('status_id', 1)
        ->orderBy('created_at', 'DESC')
        ->get();
        $recentProperties = Property::where('active', 'Si')
        ->orderBy('created_at', 'ASC')
        ->get()
        ->take(3);
        $recentPosts = Post::where('active', 'Si')
        ->orderBy(DB::raw('RAND()'))
        ->get()
        ->take(3);
        $featuredProperties = Property::where('active', 'Si')
        ->orWhere('featured', 'Si')
        ->orderBy(DB::raw('RAND()'))
        ->get();
        $users = User::where('active', 'Si')
        ->orderBy('id', 'ASC')
        ->get();
        $services = Service::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $posts = Post::where('active', 'Si')
        ->orderBy('id', 'DESC')
        ->get();
        $cmi = Agency::where('active', 'Si')
        ->orWhere('id', '=', 1)
        ->first();
        $agencies = Agency::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $countries = Country::where('active', 'Si')
        ->orderBy('country_name', 'ASC')
        ->get();
        $states = State::where('active', 'Si')
        ->orderBy('state_name', 'ASC')
        ->get();
        $cities = City::where('active', 'Si')
        ->whereIn('city_code', function($query) {
            $query->select('city_code')->from('properties')->where('active', 'Si');
        })
        ->orderBy('city_name', 'ASC')
        ->get();
        $neighborhoods = Neighborhood::where('active', 'Si')
        ->orderBy('neighborhood_name', 'ASC')
        ->get();
        $categories = Category::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $status = Status::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $zones = Zone::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $stratums = Stratum::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $conditions = Condition::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $view = (isset($_GET['view'])) ? $_GET['view'] : null;
        return view('theme.frontoffice.pages.index.index', [
            'cmi' => $cmi,
            'type_banners' => $type_banners,
            'banners' => $banners,
            'products' => $products,
            'properties' => $properties,
            'sale_properties' => $sale_properties,
            'renta_properties' => $renta_properties,
            'users' => $users,
            'glossaries' => $glossaries,
            'agencies' => $agencies,
            'services' => $services,
            'posts' => $posts,
            'countries' => $countries,
            'states' => $states,
            'cities' => $cities,
            'neighborhoods' => $neighborhoods,
            'categories' => $categories,
            'conditions' => $conditions,
            'status' => $status,
            'stratums' => $stratums,
            'zones' => $zones,
            'recentProperties' => $recentProperties,
            'recentPosts' => $recentPosts,
            'featuredProperties' => $featuredProperties
        ]);
    }

    public function index_sales_properties(Property $property, Index $index)
    {
        $properties = Property::where('active', 'Si')
        ->orderBy(DB::raw('RAND()'))
        ->get();
        $sale_properties = Property::where('active', 'Si')
        ->where('status_id', 2)
        ->orderBy('created_at', 'DESC')
        ->get();
        $renta_properties = Property::where('active', 'Si')
        ->where('status_id', 1)
        ->orderBy('created_at', 'DESC')
        ->get();
        $recentProperties = Property::where('active', 'Si')
        ->orderBy('created_at', 'DESC')
        ->get()
        ->take(3);
        $recentPosts = Post::where('active', 'Si')
        ->orderBy('created_at', 'DESC')
        ->get()
        ->take(3);
        $featuredProperties = Property::where('active', 'Si')
        ->orWhere('featured', 'Si')
        ->orderBy(DB::raw('RAND()'))
        ->get();
        $users = User::where('active', 'Si')
        ->orderBy('id', 'ASC')
        ->get();
        $services = Service::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $posts = Post::where('active', 'Si')
        ->orderBy('id', 'DESC')
        ->get();
        $cmi = Agency::where('active', 'Si')
        ->orWhere('id', '=', 1)
        ->first();
        $agencies = Agency::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $countries = Country::where('active', 'Si')
        ->orderBy('country_name', 'ASC')
        ->get();
        $states = State::where('active', 'Si')
        ->orderBy('state_name', 'ASC')
        ->get();
        $cities = City::where('active', 'Si')
        ->whereIn('city_code', function($query) {
            $query->select('city_code')->from('properties')->where('active', 'Si');
        })
        ->orderBy('city_name', 'ASC')
        ->get();
        $neighborhoods = Neighborhood::where('active', 'Si')
        ->orderBy('neighborhood_name', 'ASC')
        ->get();
        $categories = Category::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $status = Status::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $view = (isset($_GET['view'])) ? $_GET['view'] : null;
        return view('theme.frontoffice.pages.inmuebles-en-venta.index', [
            'cmi' => $cmi,
            'properties' => $properties,
            'sale_properties' => $sale_properties,
            'renta_properties' => $renta_properties,
            'users' => $users,
            'agencies' => $agencies,
            'services' => $services,
            'posts' => $posts,
            'countries' => $countries,
            'states' => $states,
            'cities' => $cities,
            'neighborhoods' => $neighborhoods,
            'categories' => $categories,
            'status' => $status,
            'recentProperties' => $recentProperties,
            'recentPosts' => $recentPosts,
            'featuredProperties' => $featuredProperties
        ]);
    }

    public function index_rental_properties(Property $property, Index $index)
    {
        $properties = Property::where('active', 'Si')
        ->orderBy(DB::raw('RAND()'))
        ->get();
        $sale_properties = Property::where('active', 'Si')
        ->where('status_id', 2)
        ->orderBy('created_at', 'ASC')
        ->get();
        $renta_properties = Property::where('active', 'Si')
        ->where('status_id', 1)
        ->orderBy('created_at', 'ASC')
        ->get();
        $recentProperties = Property::where('active', 'Si')
        ->orderBy('created_at', 'DESC')
        ->get()
        ->take(3);
        $recentPosts = Post::where('active', 'Si')
        ->orderBy('created_at', 'DESC')
        ->get()
        ->take(3);
        $featuredProperties = Property::where('active', 'Si')
        ->orWhere('featured', 'Si')
        ->orderBy(DB::raw('RAND()'))
        ->get();
        $users = User::where('active', 'Si')
        ->orderBy('id', 'ASC')
        ->get();
        $services = Service::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $posts = Post::where('active', 'Si')
        ->orderBy('id', 'DESC')
        ->get();
        $cmi = Agency::where('active', 'Si')
        ->orWhere('id', '=', 1)
        ->first();
        $agencies = Agency::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $countries = Country::where('active', 'Si')
        ->orderBy('country_name', 'ASC')
        ->get();
        $states = State::where('active', 'Si')
        ->orderBy('state_name', 'ASC')
        ->get();
        $cities = City::where('active', 'Si')
        ->whereIn('city_code', function($query) {
            $query->select('city_code')->from('properties')->where('active', 'Si');
        })
        ->orderBy('city_name', 'ASC')
        ->get();
        $neighborhoods = Neighborhood::where('active', 'Si')
        ->orderBy('neighborhood_name', 'ASC')
        ->get();
        $categories = Category::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $status = Status::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $view = (isset($_GET['view'])) ? $_GET['view'] : null;
        return view('theme.frontoffice.pages.inmuebles-en-arriendo.index', [
            'cmi' => $cmi,
            'properties' => $properties,
            'sale_properties' => $sale_properties,
            'renta_properties' => $renta_properties,
            'users' => $users,
            'agencies' => $agencies,
            'services' => $services,
            'posts' => $posts,
            'countries' => $countries,
            'states' => $states,
            'cities' => $cities,
            'neighborhoods' => $neighborhoods,
            'categories' => $categories,
            'status' => $status,
            'recentProperties' => $recentProperties,
            'recentPosts' => $recentPosts,
            'featuredProperties' => $featuredProperties
        ]);
    }

    public function index_news_products(Product $product, Property $property, Index $index)
    {
        $properties = Property::where('active', 'Si')
        ->orderBy(DB::raw('RAND()'))
        ->get();
        $sale_properties = Property::where('active', 'Si')
        ->where('status_id', 2)
        ->orderBy('created_at', 'ASC')
        ->get();
        $renta_properties = Property::where('active', 'Si')
        ->where('status_id', 1)
        ->orderBy('created_at', 'ASC')
        ->get();
        $recentProperties = Property::where('active', 'Si')
        ->orderBy('created_at', 'DESC')
        ->get()
        ->take(3);
        $recentPosts = Post::where('active', 'Si')
        ->orderBy('created_at', 'DESC')
        ->get()
        ->take(3);
        $featuredProperties = Property::where('active', 'Si')
        ->orWhere('featured', 'Si')
        ->orderBy(DB::raw('RAND()'))
        ->get();
        $users = User::where('active', 'Si')
        ->orderBy('id', 'ASC')
        ->get();
        $services = Service::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $posts = Post::where('active', 'Si')
        ->orderBy('id', 'DESC')
        ->get();
        $cmi = Agency::where('active', 'Si')
        ->orWhere('id', '=', 1)
        ->first();
        $agencies = Agency::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $countries = Country::where('active', 'Si')
        ->orderBy('country_name', 'ASC')
        ->get();
        $states = State::where('active', 'Si')
        ->orderBy('state_name', 'ASC')
        ->get();
        $cities = City::where('active', 'Si')
        ->whereIn('city_code', function($query) {
            $query->select('city_code')->from('properties')->where('active', 'Si');
        })
        ->orderBy('city_name', 'ASC')
        ->get();
        $neighborhoods = Neighborhood::where('active', 'Si')
        ->orderBy('neighborhood_name', 'ASC')
        ->get();
        $categories = Category::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $status = Status::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $view = (isset($_GET['view'])) ? $_GET['view'] : null;
        return view('theme.frontoffice.pages.enseres-nuevos.index', [
            'cmi' => $cmi,
            'properties' => $properties,
            'sale_properties' => $sale_properties,
            'renta_properties' => $renta_properties,
            'users' => $users,
            'agencies' => $agencies,
            'services' => $services,
            'posts' => $posts,
            'countries' => $countries,
            'states' => $states,
            'cities' => $cities,
            'neighborhoods' => $neighborhoods,
            'categories' => $categories,
            'status' => $status,
            'recentProperties' => $recentProperties,
            'recentPosts' => $recentPosts,
            'featuredProperties' => $featuredProperties
        ]);
    }

    public function index_olds_products(Product $product, Property $property, Index $index)
    {
        $properties = Property::where('active', 'Si')
        ->orderBy(DB::raw('RAND()'))
        ->get();
        $sale_properties = Property::where('active', 'Si')
        ->where('status_id', 2)
        ->orderBy('created_at', 'ASC')
        ->get();
        $renta_properties = Property::where('active', 'Si')
        ->where('status_id', 1)
        ->orderBy('created_at', 'ASC')
        ->get();
        $recentProperties = Property::where('active', 'Si')
        ->orderBy('created_at', 'DESC')
        ->get()
        ->take(3);
        $recentPosts = Post::where('active', 'Si')
        ->orderBy('created_at', 'DESC')
        ->get()
        ->take(3);
        $featuredProperties = Property::where('active', 'Si')
        ->orWhere('featured', 'Si')
        ->orderBy(DB::raw('RAND()'))
        ->get();
        $users = User::where('active', 'Si')
        ->orderBy('id', 'ASC')
        ->get();
        $services = Service::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $posts = Post::where('active', 'Si')
        ->orderBy('id', 'DESC')
        ->get();
        $cmi = Agency::where('active', 'Si')
        ->orWhere('id', '=', 1)
        ->first();
        $agencies = Agency::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $countries = Country::where('active', 'Si')
        ->orderBy('country_name', 'ASC')
        ->get();
        $states = State::where('active', 'Si')
        ->orderBy('state_name', 'ASC')
        ->get();
        $cities = City::where('active', 'Si')
        ->whereIn('city_code', function($query) {
            $query->select('city_code')->from('properties')->where('active', 'Si');
        })
        ->orderBy('city_name', 'ASC')
        ->get();
        $neighborhoods = Neighborhood::where('active', 'Si')
        ->orderBy('neighborhood_name', 'ASC')
        ->get();
        $categories = Category::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $status = Status::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $view = (isset($_GET['view'])) ? $_GET['view'] : null;
        return view('theme.frontoffice.pages.enseres-usados.index', [
            'cmi' => $cmi,
            'properties' => $properties,
            'sale_properties' => $sale_properties,
            'renta_properties' => $renta_properties,
            'users' => $users,
            'agencies' => $agencies,
            'services' => $services,
            'posts' => $posts,
            'countries' => $countries,
            'states' => $states,
            'cities' => $cities,
            'neighborhoods' => $neighborhoods,
            'categories' => $categories,
            'status' => $status,
            'recentProperties' => $recentProperties,
            'recentPosts' => $recentPosts,
            'featuredProperties' => $featuredProperties
        ]);
    }

    public function create(Property $property, Index $index)
    {
        $view = (isset($_GET['view'])) ? $_GET['view'] : null;
        $this->authorize('create', $index);
        return view('theme.frontoffice.pages.detalle-de-inmueble.show');
    }

    public function detail(Property $property)
    {
        $propertyDetails = PropertyDetails::where('property_details.active', 'Si')
        ->where('property_details.property_id', ".$property.")
        ->get();
        $internal_attributes = InternalAttribute::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $external_attributes = ExternalAttribute::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $industry_attributes = IndustryAttribute::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $entities = Entity::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $recentProperties = Property::where('active', 'Si')
        ->orderBy('created_at', 'DESC')
        ->get()
        ->take(3);
        $featuredProperties = Property::where('active', 'Si')
        ->orWhere('featured', 'Si')
        ->orderBy(DB::raw('RAND()'))
        ->get()
        ->take(5);
        $categoryProperties = Category::where('active', 'Si')
        ->orderBy('created_at', 'DESC')
        ->get();
        $similarProperties = Property::select('id', 'slug', 'code', 'floors', 'bedrooms', 'bathrooms', 'garages', 'status_id', 'title', 'category_id', 'main_photo', 'country_code', 'state_code', 'city_code', 'sale_price', 'rental_price', 'swap_price')
        ->where('category_id', '=', $property->category_id)
        ->orWhere('status_id', '=', $property->status_id)
        ->orWhere('country_code', '=', $property->country_code)
        ->orWhere('state_code', '=', $property->state_code)
        ->orWhere('city_code', '=', $property->city_code)
        ->orWhere('active', 'Si')
        ->groupBy('id', 'slug', 'code', 'floors', 'bedrooms', 'bathrooms', 'garages', 'status_id', 'title', 'category_id', 'main_photo', 'country_code', 'state_code', 'city_code', 'sale_price', 'rental_price', 'swap_price')
        ->orderBy(DB::raw('RAND()'))
        ->get()
        ->take(5);
        $exclusiveProperties = Property::where('active', 'Si')
        ->orWhere('exclusive', 'Si')
        ->orderBy('created_at', 'DESC')
        ->get()
        ->take(5);
        $furnishedProperties = Property::where('active', 'Si')
        ->orWhere('furnished', 'Si')
        ->orderBy('created_at', 'DESC')
        ->get()
        ->take(5);
        $negotiableProperties = Property::where('active', 'Si')
        ->orWhere('negotiable', 'Si')
        ->orderBy('created_at', 'DESC')
        ->get()
        ->take(5);
        $agencies = Agency::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $countries = Country::where('active', 'Si')
        ->orderBy('country_name', 'ASC')
        ->get();
        $states = State::where('active', 'Si')
        ->orderBy('state_name', 'ASC')
        ->get();
        $cities = City::where('active', 'Si')
        ->whereIn('city_code', function($query) {
            $query->select('city_code')->from('properties')->where('active', 'Si');
        })
        ->orderBy('city_name', 'ASC')
        ->get();
        $neighborhoods = Neighborhood::where('active', 'Si')
        ->orderBy('neighborhood_name', 'ASC')
        ->get();
        $categories = Category::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $status = Status::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $conditions = Condition::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $stratums = Stratum::where('active', 'Si')
        ->orderBy('id', 'ASC')
        ->get();
        $users = User::where('active', 'Si')
        ->orderBy('fullname', 'ASC')
        ->get();
        $zones = Zone::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $cmi = Agency::where('active', 'Si')
        ->where('id', 1)
        ->first();
        $inmueble = Property::where('id', ".$property.")
        ->where('active', 'Si')
        ->firstOrFail();
        $view = (isset($_GET['view'])) ? $_GET['view'] : null;
        return view('theme.frontoffice.pages.detalle-de-inmueble.show', [
            'inmueble' => $property,
            'propertyDetails' => $propertyDetails,
            'internal_attributes' => $internal_attributes,
            'external_attributes' => $external_attributes,
            'industry_attributes' => $industry_attributes,
            'entities' => $entities,
            'recentProperties' => $recentProperties,
            'similarProperties' => $similarProperties,
            'featuredProperties' => $featuredProperties,
            'exclusiveProperties' => $exclusiveProperties,
            'furnishedProperties' => $furnishedProperties,
            'negotiableProperties' => $negotiableProperties,
            'categoryProperties' => $categoryProperties,
            'agencies' => $agencies,
            'countries' => $countries,
            'states' => $states,
            'cities' => $cities,
            'neighborhoods' => $neighborhoods,
            'categories' => $categories,
            'status' => $status,
            'conditions' => $conditions,
            'stratums' => $stratums,
            'zones' => $zones,
            'users' => $users,
            'cmi' => $cmi
        ]);
    }

    public function show(Property $property, Post $post, Product $product, Service $service, Index $index, Request $request)
    {
        $view = (isset($_GET['view'])) ? $_GET['view'] : null;
        $myProperties = Property::whereIn('agent_id', [$property->agent->id])
            ->where('active', 'Si')
            ->orderBy('id', 'DESC')
            ->get();
        $glossaries = Glossary::where('glossaries.active', 'Si')
        ->join('type_glossaries', 'glossaries.type_glossary_id', '=', 'type_glossaries.id')
        ->orderBy('glossaries.name', 'ASC')
        ->get();
        $propertyDetails = PropertyDetails::where('property_details.active', 'Si')
        ->where('property_details.property_id', ".$property.")
        ->get();
        $internal_attributes = InternalAttribute::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $external_attributes = ExternalAttribute::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $industry_attributes = IndustryAttribute::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $entities = Entity::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $recentProperties = Property::where('active', 'Si')
        ->orderBy('created_at', 'DESC')
        ->get()
        ->take(3);
        $recentPosts = Post::where('active', 'Si')
        ->orderBy('created_at', 'DESC')
        ->get()
        ->take(3);
        $featuredProperties = Property::where('active', 'Si')
        ->orWhere('featured', 'Si')
        ->orderBy(DB::raw('RAND()'))
        ->get()
        ->take(5);
        $categoryProperties = Category::where('active', 'Si')
        ->orderBy('created_at', 'DESC')
        ->get();
        $similarProperties = Property::select('id', 'slug', 'code', 'floors', 'bedrooms', 'bathrooms', 'garages', 'status_id', 'title', 'category_id', 'main_photo', 'country_code', 'state_code', 'city_code', 'sale_price', 'rental_price', 'swap_price')
        ->where('category_id', '=', $property->category_id)
        ->orWhere('status_id', '=', $property->status_id)
        ->orWhere('country_code', '=', $property->country_code)
        ->orWhere('state_code', '=', $property->state_code)
        ->orWhere('city_code', '=', $property->city_code)
        ->orWhere('active', 'Si')
        ->groupBy('id', 'slug', 'code', 'floors', 'bedrooms', 'bathrooms', 'garages', 'status_id', 'title', 'category_id', 'main_photo', 'country_code', 'state_code', 'city_code', 'sale_price', 'rental_price', 'swap_price')
        ->orderBy(DB::raw('RAND()'))
        ->get()
        ->take(6);
        $exclusiveProperties = Property::where('active', 'Si')
        ->orWhere('exclusive', 'Si')
        ->orderBy('created_at', 'DESC')
        ->get()
        ->take(5);
        $furnishedProperties = Property::where('active', 'Si')
        ->orWhere('furnished', 'Si')
        ->orderBy('created_at', 'DESC')
        ->get()
        ->take(5);
        $negotiableProperties = Property::where('active', 'Si')
        ->orWhere('negotiable', 'Si')
        ->orderBy('created_at', 'DESC')
        ->get()
        ->take(5);
        $agencies = Agency::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $countries = Country::where('active', 'Si')
        ->orderBy('country_name', 'ASC')
        ->get();
        $states = State::where('active', 'Si')
        ->orderBy('state_name', 'ASC')
        ->get();
        $cities = City::where('active', 'Si')
        ->whereIn('city_code', function($query) {
            $query->select('city_code')->from('properties')->where('active', 'Si');
        })
        ->orderBy('city_name', 'ASC')
        ->get();
        $neighborhoods = Neighborhood::where('active', 'Si')
        ->orderBy('neighborhood_name', 'ASC')
        ->get();
        $categories = Category::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $status = Status::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $conditions = Condition::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $stratums = Stratum::where('active', 'Si')
        ->orderBy('id', 'ASC')
        ->get();
        $users = User::where('active', 'Si')
        ->orderBy('fullname', 'ASC')
        ->get();
        $zones = Zone::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $cmi = Agency::where('active', 'Si')
        ->where('id', 1)
        ->first();
        $inmueble = Property::where('id', '=', ".$property.")
        ->where('active', 'Si')
        ->first();
        $producto = Product::where('id', '=', ".$product.")
        ->where('active', 'Si')
        ->first();
        $agente = Property::whereIn('agent_id', [$property->agent->id])
        ->where('active', 'Si')
        ->orderBy('id', 'DESC')
        ->first();
        $index = $index->store($request);
        return view('theme.frontoffice.pages.detalle-de-inmueble.show', [
            'inmueble' => $property,
            'producto' => $product,
            'agente' => $property->agent->id,
            'myProperties' => $myProperties,
            'propertyDetails' => $propertyDetails,
            'internal_attributes' => $internal_attributes,
            'external_attributes' => $external_attributes,
            'industry_attributes' => $industry_attributes,
            'entities' => $entities,
            'recentPosts' => $recentPosts,
            'recentProperties' => $recentProperties,
            'similarProperties' => $similarProperties,
            'featuredProperties' => $featuredProperties,
            'exclusiveProperties' => $exclusiveProperties,
            'furnishedProperties' => $furnishedProperties,
            'negotiableProperties' => $negotiableProperties,
            'categoryProperties' => $categoryProperties,
            'glossaries' => $glossaries,
            'agencies' => $agencies,
            'countries' => $countries,
            'states' => $states,
            'cities' => $cities,
            'neighborhoods' => $neighborhoods,
            'categories' => $categories,
            'status' => $status,
            'conditions' => $conditions,
            'stratums' => $stratums,
            'zones' => $zones,
            'users' => $users,
            'cmi' => $cmi
        ]);
    }

    public function show_property(Property $property, Post $post, Product $product, Service $service, Index $index, Request $request)
    {
        $view = (isset($_GET['view'])) ? $_GET['view'] : null;
        $myProperties = Property::whereIn('agent_id', [$property->agent->id])
            ->where('active', 'Si')
            ->orderBy('id', 'DESC')
            ->get();
        $propertyDetails = PropertyDetails::where('property_details.active', 'Si')
        ->where('property_details.property_id', ".$property.")
        ->get();
        $internal_attributes = InternalAttribute::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $external_attributes = ExternalAttribute::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $industry_attributes = IndustryAttribute::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $entities = Entity::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $recentProperties = Property::where('active', 'Si')
        ->orderBy('created_at', 'DESC')
        ->get()
        ->take(3);
        $recentPosts = Post::where('active', 'Si')
        ->orderBy('created_at', 'DESC')
        ->get()
        ->take(3);
        $featuredProperties = Property::where('active', 'Si')
        ->orWhere('featured', 'Si')
        ->orderBy(DB::raw('RAND()'))
        ->get()
        ->take(5);
        $categoryProperties = Category::where('active', 'Si')
        ->orderBy('created_at', 'DESC')
        ->get();
        $similarProperties = Property::select('id', 'slug', 'code', 'floors', 'bedrooms', 'bathrooms', 'garages', 'status_id', 'title', 'category_id', 'main_photo', 'country_code', 'state_code', 'city_code', 'sale_price', 'rental_price', 'swap_price')
        ->where('category_id', '=', $property->category_id)
        ->orWhere('status_id', '=', $property->status_id)
        ->orWhere('country_code', '=', $property->country_code)
        ->orWhere('state_code', '=', $property->state_code)
        ->orWhere('city_code', '=', $property->city_code)
        ->orWhere('active', 'Si')
        ->groupBy('id', 'slug', 'code', 'floors', 'bedrooms', 'bathrooms', 'garages', 'status_id', 'title', 'category_id', 'main_photo', 'country_code', 'state_code', 'city_code', 'sale_price', 'rental_price', 'swap_price')
        ->orderBy(DB::raw('RAND()'))
        ->get()
        ->take(6);
        $exclusiveProperties = Property::where('active', 'Si')
        ->orWhere('exclusive', 'Si')
        ->orderBy('created_at', 'DESC')
        ->get()
        ->take(5);
        $furnishedProperties = Property::where('active', 'Si')
        ->orWhere('furnished', 'Si')
        ->orderBy('created_at', 'DESC')
        ->get()
        ->take(5);
        $negotiableProperties = Property::where('active', 'Si')
        ->orWhere('negotiable', 'Si')
        ->orderBy('created_at', 'DESC')
        ->get()
        ->take(5);
        $agencies = Agency::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $countries = Country::where('active', 'Si')
        ->orderBy('country_name', 'ASC')
        ->get();
        $states = State::where('active', 'Si')
        ->orderBy('state_name', 'ASC')
        ->get();
        $cities = City::where('active', 'Si')
        ->whereIn('city_code', function($query) {
            $query->select('city_code')->from('properties')->where('active', 'Si');
        })
        ->orderBy('city_name', 'ASC')
        ->get();
        $neighborhoods = Neighborhood::where('active', 'Si')
        ->orderBy('neighborhood_name', 'ASC')
        ->get();
        $categories = Category::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $status = Status::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $conditions = Condition::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $stratums = Stratum::where('active', 'Si')
        ->orderBy('id', 'ASC')
        ->get();
        $users = User::where('active', 'Si')
        ->orderBy('fullname', 'ASC')
        ->get();
        $zones = Zone::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $cmi = Agency::where('active', 'Si')
        ->where('id', 1)
        ->first();
        $inmueble = Property::where('id', ".$property.")
        ->where('active', 'Si')
        ->first();
        $producto = Product::where('id', ".$product.")
        ->where('active', 'Si')
        ->first();
        $agente = Property::whereIn('agent_id', [$property->agent->id])
        ->where('active', 'Si')
        ->orderBy('id', 'DESC')
        ->first();
        $index = $index->store($request);
        return view('theme.frontoffice.pages.detalle-de-inmueble.show', [
            'inmueble' => $property,
            'producto' => $product,
            'agente' => $property->agent->id,
            'myProperties' => $myProperties,
            'propertyDetails' => $propertyDetails,
            'internal_attributes' => $internal_attributes,
            'external_attributes' => $external_attributes,
            'industry_attributes' => $industry_attributes,
            'entities' => $entities,
            'recentPosts' => $recentPosts,
            'recentProperties' => $recentProperties,
            'similarProperties' => $similarProperties,
            'featuredProperties' => $featuredProperties,
            'exclusiveProperties' => $exclusiveProperties,
            'furnishedProperties' => $furnishedProperties,
            'negotiableProperties' => $negotiableProperties,
            'categoryProperties' => $categoryProperties,
            'agencies' => $agencies,
            'countries' => $countries,
            'states' => $states,
            'cities' => $cities,
            'neighborhoods' => $neighborhoods,
            'categories' => $categories,
            'status' => $status,
            'conditions' => $conditions,
            'stratums' => $stratums,
            'zones' => $zones,
            'users' => $users,
            'cmi' => $cmi
        ]);
    }

    public function show_post(Post $post, Index $index, Property $property, Agency $cmi)
    {
        $view = (isset($_GET['view'])) ? $_GET['view'] : null;
        $myProperties = Post::whereIn('author_id', [$post->author->id])
            ->where('active', 'Si')
            ->orderBy('id', 'DESC')
            ->get();
        $internal_attributes = InternalAttribute::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $external_attributes = ExternalAttribute::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $industry_attributes = IndustryAttribute::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $entities = Entity::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $recentProperties = Property::where('active', 'Si')
        ->orderBy('created_at', 'DESC')
        ->get()
        ->take(3);
        $featuredProperties = Property::where('active', 'Si')
        ->orWhere('featured', 'Si')
        ->orderBy(DB::raw('RAND()'))
        ->get()
        ->take(5);
        $categoryProperties = Category::where('active', 'Si')
        ->orderBy('created_at', 'DESC')
        ->get();
        $similarProperties = Property::select('id', 'slug', 'code', 'floors', 'bedrooms', 'bathrooms', 'garages', 'status_id', 'title', 'category_id', 'main_photo', 'country_code', 'state_code', 'city_code', 'sale_price', 'rental_price', 'swap_price')
        ->where('category_id', '=', $property->category_id)
        ->orWhere('status_id', '=', $property->status_id)
        ->orWhere('country_code', '=', $property->country_code)
        ->orWhere('state_code', '=', $property->state_code)
        ->orWhere('city_code', '=', $property->city_code)
        ->orWhere('active', 'Si')
        ->groupBy('id', 'slug', 'code', 'floors', 'bedrooms', 'bathrooms', 'garages', 'status_id', 'title', 'category_id', 'main_photo', 'country_code', 'state_code', 'city_code', 'sale_price', 'rental_price', 'swap_price')
        ->orderBy(DB::raw('RAND()'))
        ->get()
        ->take(6);
        $exclusiveProperties = Property::where('active', 'Si')
        ->orWhere('exclusive', 'Si')
        ->orderBy('created_at', 'DESC')
        ->get()
        ->take(5);
        $furnishedProperties = Property::where('active', 'Si')
        ->orWhere('furnished', 'Si')
        ->orderBy('created_at', 'DESC')
        ->get()
        ->take(5);
        $negotiableProperties = Property::where('active', 'Si')
        ->orWhere('negotiable', 'Si')
        ->orderBy('created_at', 'DESC')
        ->get()
        ->take(5);
        $agencies = Agency::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $countries = Country::where('active', 'Si')
        ->orderBy('country_name', 'ASC')
        ->get();
        $states = State::where('active', 'Si')
        ->orderBy('state_name', 'ASC')
        ->get();
        $cities = City::where('active', 'Si')
        ->whereIn('city_code', function($query) {
            $query->select('city_code')->from('properties')->where('active', 'Si');
        })
        ->orderBy('city_name', 'ASC')
        ->get();
        $neighborhoods = Neighborhood::where('active', 'Si')
        ->orderBy('neighborhood_name', 'ASC')
        ->get();
        $categories = Category::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $status = Status::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $conditions = Condition::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $stratums = Stratum::where('active', 'Si')
        ->orderBy('id', 'ASC')
        ->get();
        $users = User::where('active', 'Si')
        ->orderBy('fullname', 'ASC')
        ->get();
        $zones = Zone::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $cmi = Agency::where('active', 'Si')
        ->orWhere('id', 1)
        ->first();
        $inmueble = Property::where('id', ".$property.")
        ->orWhere('active', 'Si')
        ->first();
        $noticia = Post::where('id', ".$post.")
        ->orWhere('active', 'Si')
        ->firstOrFail();
        $categoriesposts = CategoryPost::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $agente = Property::whereIn('agent_id', [$property->agent->id])
        ->where('active', 'Si')
        ->orderBy('id', 'DESC')
        ->first();
        return view('theme.frontoffice.pages.detalle-de-noticia.show', [
            'noticia' => $post,
            'categoriesposts' => $categoriesposts,
            'inmueble' => $property,
            'agente' => $property->agent->id,
            'myProperties' => $myProperties,
            'internal_attributes' => $internal_attributes,
            'external_attributes' => $external_attributes,
            'industry_attributes' => $industry_attributes,
            'entities' => $entities,
            'recentProperties' => $recentProperties,
            'similarProperties' => $similarProperties,
            'featuredProperties' => $featuredProperties,
            'exclusiveProperties' => $exclusiveProperties,
            'furnishedProperties' => $furnishedProperties,
            'negotiableProperties' => $negotiableProperties,
            'categoryProperties' => $categoryProperties,
            'agencies' => $agencies,
            'countries' => $countries,
            'states' => $states,
            'cities' => $cities,
            'neighborhoods' => $neighborhoods,
            'categories' => $categories,
            'status' => $status,
            'conditions' => $conditions,
            'stratums' => $stratums,
            'zones' => $zones,
            'users' => $users,
            'cmi' => $cmi
        ]);
    }

    public function show_service(Service $service, Index $index, Property $property, Agency $cmi)
    {
        $view = (isset($_GET['view'])) ? $_GET['view'] : null;
        $internal_attributes = InternalAttribute::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $external_attributes = ExternalAttribute::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $industry_attributes = IndustryAttribute::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $entities = Entity::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $recentProperties = Property::where('active', 'Si')
        ->orderBy('created_at', 'DESC')
        ->get()
        ->take(3);
        $featuredProperties = Property::where('active', 'Si')
        ->orWhere('featured', 'Si')
        ->orderBy(DB::raw('RAND()'))
        ->get()
        ->take(5);
        $categoryProperties = Category::where('active', 'Si')
        ->orderBy('created_at', 'DESC')
        ->get();
        $similarProperties = Property::select('id', 'slug', 'code', 'floors', 'bedrooms', 'bathrooms', 'garages', 'status_id', 'title', 'category_id', 'main_photo', 'country_code', 'state_code', 'city_code', 'sale_price', 'rental_price', 'swap_price')
        ->where('category_id', '=', $property->category_id)
        ->orWhere('status_id', '=', $property->status_id)
        ->orWhere('country_code', '=', $property->country_code)
        ->orWhere('state_code', '=', $property->state_code)
        ->orWhere('city_code', '=', $property->city_code)
        ->orWhere('active', 'Si')
        ->groupBy('id', 'slug', 'code', 'floors', 'bedrooms', 'bathrooms', 'garages', 'status_id', 'title', 'category_id', 'main_photo', 'country_code', 'state_code', 'city_code', 'sale_price', 'rental_price', 'swap_price')
        ->orderBy(DB::raw('RAND()'))
        ->get()
        ->take(6);
        $exclusiveProperties = Property::where('active', 'Si')
        ->orWhere('exclusive', 'Si')
        ->orderBy('created_at', 'DESC')
        ->get()
        ->take(5);
        $furnishedProperties = Property::where('active', 'Si')
        ->orWhere('furnished', 'Si')
        ->orderBy('created_at', 'DESC')
        ->get()
        ->take(5);
        $negotiableProperties = Property::where('active', 'Si')
        ->orWhere('negotiable', 'Si')
        ->orderBy('created_at', 'DESC')
        ->get()
        ->take(5);
        $agencies = Agency::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $countries = Country::where('active', 'Si')
        ->orderBy('country_name', 'ASC')
        ->get();
        $states = State::where('active', 'Si')
        ->orderBy('state_name', 'ASC')
        ->get();
        $cities = City::where('active', 'Si')
        ->whereIn('city_code', function($query) {
            $query->select('city_code')->from('properties')->where('active', 'Si');
        })
        ->orderBy('city_name', 'ASC')
        ->get();
        $neighborhoods = Neighborhood::where('active', 'Si')
        ->orderBy('neighborhood_name', 'ASC')
        ->get();
        $categories = Category::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $status = Status::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $conditions = Condition::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $stratums = Stratum::where('active', 'Si')
        ->orderBy('id', 'ASC')
        ->get();
        $users = User::where('active', 'Si')
        ->orderBy('fullname', 'ASC')
        ->get();
        $zones = Zone::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $cmi = Agency::where('active', 'Si')
        ->orWhere('id', 1)
        ->first();
        $inmueble = Property::where('id', ".$property.")
        ->orWhere('active', 'Si')
        ->first();
        $servicio = Service::where('id', ".$service.")
        ->orWhere('active', 'Si')
        ->firstOrFail();
        $categoriesservices = TypeService::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $agente = Property::whereIn('agent_id', [$property->agent->id])
        ->where('active', 'Si')
        ->orderBy('id', 'DESC')
        ->first();
        return view('theme.frontoffice.pages.detalle-de-servicio.show', [
            'servicio' => $service,
            'categoriesservices' => $categoriesservices,
            'inmueble' => $property,
            'agente' => $property->agent->id,
            'internal_attributes' => $internal_attributes,
            'external_attributes' => $external_attributes,
            'industry_attributes' => $industry_attributes,
            'entities' => $entities,
            'recentProperties' => $recentProperties,
            'similarProperties' => $similarProperties,
            'featuredProperties' => $featuredProperties,
            'exclusiveProperties' => $exclusiveProperties,
            'furnishedProperties' => $furnishedProperties,
            'negotiableProperties' => $negotiableProperties,
            'categoryProperties' => $categoryProperties,
            'agencies' => $agencies,
            'countries' => $countries,
            'states' => $states,
            'cities' => $cities,
            'neighborhoods' => $neighborhoods,
            'categories' => $categories,
            'status' => $status,
            'conditions' => $conditions,
            'stratums' => $stratums,
            'zones' => $zones,
            'users' => $users,
            'cmi' => $cmi
        ]);
    }

    public function show_agent(User $user, Service $service, Index $index, Property $property, Post $post, Agency $cmi)
    {
        $view = (isset($_GET['view'])) ? $_GET['view'] : null;
        $properties = Property::where('active', 'Si')
            ->orderBy('id', 'DESC')
            ->get();
        $internal_attributes = InternalAttribute::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $external_attributes = ExternalAttribute::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $industry_attributes = IndustryAttribute::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $entities = Entity::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $recentProperties = Property::where('active', 'Si')
        ->orderBy('created_at', 'DESC')
        ->get()
        ->take(3);
        $featuredProperties = Property::where('active', 'Si')
        ->orWhere('featured', 'Si')
        ->orderBy(DB::raw('RAND()'))
        ->get()
        ->take(5);
        $categoryProperties = Category::where('active', 'Si')
        ->orderBy('created_at', 'DESC')
        ->get();
        $similarProperties = Property::select('id', 'slug', 'code', 'floors', 'bedrooms', 'bathrooms', 'garages', 'status_id', 'title', 'category_id', 'main_photo', 'country_code', 'state_code', 'city_code', 'sale_price', 'rental_price', 'swap_price')
        ->where('category_id', '=', $property->category_id)
        ->orWhere('status_id', '=', $property->status_id)
        ->orWhere('country_code', '=', $property->country_code)
        ->orWhere('state_code', '=', $property->state_code)
        ->orWhere('city_code', '=', $property->city_code)
        ->orWhere('active', 'Si')
        ->groupBy('id', 'slug', 'code', 'floors', 'bedrooms', 'bathrooms', 'garages', 'status_id', 'title', 'category_id', 'main_photo', 'country_code', 'state_code', 'city_code', 'sale_price', 'rental_price', 'swap_price')
        ->orderBy(DB::raw('RAND()'))
        ->get()
        ->take(6);
        $exclusiveProperties = Property::where('active', 'Si')
        ->orWhere('exclusive', 'Si')
        ->orderBy('created_at', 'DESC')
        ->get()
        ->take(5);
        $furnishedProperties = Property::where('active', 'Si')
        ->orWhere('furnished', 'Si')
        ->orderBy('created_at', 'DESC')
        ->get()
        ->take(5);
        $negotiableProperties = Property::where('active', 'Si')
        ->orWhere('negotiable', 'Si')
        ->orderBy('created_at', 'DESC')
        ->get()
        ->take(5);
        $agencies = Agency::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $countries = Country::where('active', 'Si')
        ->orderBy('country_name', 'ASC')
        ->get();
        $states = State::where('active', 'Si')
        ->orderBy('state_name', 'ASC')
        ->get();
        $cities = City::where('active', 'Si')
        ->whereIn('city_code', function($query) {
            $query->select('city_code')->from('properties')->where('active', 'Si');
        })
        ->orderBy('city_name', 'ASC')
        ->get();
        $neighborhoods = Neighborhood::where('active', 'Si')
        ->orderBy('neighborhood_name', 'ASC')
        ->get();
        $categories = Category::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $status = Status::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $conditions = Condition::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $stratums = Stratum::where('active', 'Si')
        ->orderBy('id', 'ASC')
        ->get();
        $users = User::where('active', 'Si')
        ->orderBy('fullname', 'ASC')
        ->get();
        $zones = Zone::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $cmi = Agency::where('active', 'Si')
        ->orWhere('id', 1)
        ->first();
        $inmueble = Property::where('id', ".$property.")
        ->orWhere('active', 'Si')
        ->first();
        $servicio = Service::where('id', ".$service.")
        ->orWhere('active', 'Si')
        ->firstOrFail();
        $categoriesservices = TypeService::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $agente = Property::where('properties.agent_id', ".$user->id.")
        ->leftJoin('users', 'properties.agent_id', '=', 'users.id')
        ->where('users.active', 'Si')
        ->first();
        return view('theme.frontoffice.pages.detalle-de-agente.show', [
            'servicio' => $service,
            'categoriesservices' => $categoriesservices,
            'inmueble' => $inmueble,
            'inmuebles' => $properties,
            'agente' =>  $user->id,
            'internal_attributes' => $internal_attributes,
            'external_attributes' => $external_attributes,
            'industry_attributes' => $industry_attributes,
            'entities' => $entities,
            'recentProperties' => $recentProperties,
            'similarProperties' => $similarProperties,
            'featuredProperties' => $featuredProperties,
            'exclusiveProperties' => $exclusiveProperties,
            'furnishedProperties' => $furnishedProperties,
            'negotiableProperties' => $negotiableProperties,
            'categoryProperties' => $categoryProperties,
            'agencies' => $agencies,
            'countries' => $countries,
            'states' => $states,
            'cities' => $cities,
            'neighborhoods' => $neighborhoods,
            'categories' => $categories,
            'status' => $status,
            'conditions' => $conditions,
            'stratums' => $stratums,
            'zones' => $zones,
            'users' => $users,
            'cmi' => $cmi
        ]);
    }

    public function show_product(Product $product, Service $service, Index $index, Property $property, Agency $cmi)
    {
        $view = (isset($_GET['view'])) ? $_GET['view'] : null;
        $internal_attributes = InternalAttribute::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $external_attributes = ExternalAttribute::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $industry_attributes = IndustryAttribute::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $entities = Entity::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $recentProperties = Property::where('active', 'Si')
        ->orderBy('created_at', 'DESC')
        ->get()
        ->take(3);
        $featuredProperties = Property::where('active', 'Si')
        ->orWhere('featured', 'Si')
        ->orderBy(DB::raw('RAND()'))
        ->get()
        ->take(5);
        $categoryProperties = Category::where('active', 'Si')
        ->orderBy('created_at', 'DESC')
        ->get();
        $similarProperties = Property::select('id', 'slug', 'code', 'floors', 'bedrooms', 'bathrooms', 'garages', 'status_id', 'title', 'category_id', 'main_photo', 'country_code', 'state_code', 'city_code', 'sale_price', 'rental_price', 'swap_price')
        ->where('category_id', '=', $property->category_id)
        ->orWhere('status_id', '=', $property->status_id)
        ->orWhere('country_code', '=', $property->country_code)
        ->orWhere('state_code', '=', $property->state_code)
        ->orWhere('city_code', '=', $property->city_code)
        ->orWhere('active', 'Si')
        ->groupBy('id', 'slug', 'code', 'floors', 'bedrooms', 'bathrooms', 'garages', 'status_id', 'title', 'category_id', 'main_photo', 'country_code', 'state_code', 'city_code', 'sale_price', 'rental_price', 'swap_price')
        ->orderBy(DB::raw('RAND()'))
        ->get()
        ->take(6);
        $exclusiveProperties = Property::where('active', 'Si')
        ->orWhere('exclusive', 'Si')
        ->orderBy('created_at', 'DESC')
        ->get()
        ->take(5);
        $furnishedProperties = Property::where('active', 'Si')
        ->orWhere('furnished', 'Si')
        ->orderBy('created_at', 'DESC')
        ->get()
        ->take(5);
        $negotiableProperties = Property::where('active', 'Si')
        ->orWhere('negotiable', 'Si')
        ->orderBy('created_at', 'DESC')
        ->get()
        ->take(5);
        $agencies = Agency::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $countries = Country::where('active', 'Si')
        ->orderBy('country_name', 'ASC')
        ->get();
        $states = State::where('active', 'Si')
        ->orderBy('state_name', 'ASC')
        ->get();
        $cities = City::where('active', 'Si')
        ->whereIn('city_code', function($query) {
            $query->select('city_code')->from('properties')->where('active', 'Si');
        })
        ->orderBy('city_name', 'ASC')
        ->get();
        $neighborhoods = Neighborhood::where('active', 'Si')
        ->orderBy('neighborhood_name', 'ASC')
        ->get();
        $categories = Category::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $status = Status::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $conditions = Condition::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $stratums = Stratum::where('active', 'Si')
        ->orderBy('id', 'ASC')
        ->get();
        $users = User::where('active', 'Si')
        ->orderBy('fullname', 'ASC')
        ->get();
        $zones = Zone::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $cmi = Agency::where('active', 'Si')
        ->where('id', 1)
        ->first();
        $inmueble = Property::where('id', ".$property.")
        ->where('active', 'Si')
        ->first();
        $servicio = Service::where('id', ".$service.")
        ->where('active', 'Si')
        ->firstOrFail();
        $producto = Product::where('id', ".$product.")
        ->where('active', 'Si')
        ->firstOrFail();
        $categoriesproducts = TypeProduct::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $agente = Property::whereIn('agent_id', [$property->agent->id])
        ->where('active', 'Si')
        ->orderBy('id', 'DESC')
        ->first();
        return view('theme.frontoffice.pages.detalle-de-enser.show', [
            'servicio' => $service,
            'producto' => $product,
            'categoriesproducts' => $categoriesproducts,
            'inmueble' => $property,
            'agente' => $property->agent->id,
            'internal_attributes' => $internal_attributes,
            'external_attributes' => $external_attributes,
            'industry_attributes' => $industry_attributes,
            'entities' => $entities,
            'recentProperties' => $recentProperties,
            'similarProperties' => $similarProperties,
            'featuredProperties' => $featuredProperties,
            'exclusiveProperties' => $exclusiveProperties,
            'furnishedProperties' => $furnishedProperties,
            'negotiableProperties' => $negotiableProperties,
            'categoryProperties' => $categoryProperties,
            'agencies' => $agencies,
            'countries' => $countries,
            'states' => $states,
            'cities' => $cities,
            'neighborhoods' => $neighborhoods,
            'categories' => $categories,
            'status' => $status,
            'conditions' => $conditions,
            'stratums' => $stratums,
            'zones' => $zones,
            'users' => $users,
            'cmi' => $cmi
        ]);
    }

    public function showagent(User $user, Property $property)
    {
        $view = (isset($_GET['view'])) ? $_GET['view'] : null;
        $myProperties = Property::whereIn('agent_id', [$property->agent_id])
            ->where('active', 'Si')
            ->orderBy('id', 'DESC')
            ->get();
        $cmi = Agency::where('active', 'Si')
        ->orWhere('id', 1)
        ->firstOrFail();
        $inmueble = Property::where('agent_id', '=', ".$property->agent.")
        ->orWhere('active', 'Si')
        ->firstOrFail();
        $user = User::select('*')
        ->where('active', 'Si')
        ->where('slug', '=', ".$property->agent.")
        ->firstOrFail();
        return view('theme.frontoffice.pages.detalle-de-agente.show', [
            'inmueble' => $property,
            'agente' => $user,
            'myProperties' => $myProperties,
            'cmi' => $cmi
        ]);
    }

    public function blog()
    {
        $properties = Property::where('active', 'Si')
        ->orderBy(DB::raw('RAND()'))
        ->get();
        $recentProperties = Property::where('active', 'Si')
        ->orderBy('created_at', 'DESC')
        ->orderBy(DB::raw('RAND()'))
        ->get()
        ->take(3);
        $featuredProperties = Property::where('active', 'Si')
        ->orWhere('featured', 'Si')
        ->orderBy(DB::raw('RAND()'))
        ->get();
        $users = User::where('active', 'Si')
        ->orderBy('id', 'ASC')
        ->get();
        $services = Service::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $cmi = Agency::where('active', 'Si')
        ->orWhere('id', '=', 1)
        ->first();
        $agencies = Agency::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $countries = Country::where('active', 'Si')
        ->orderBy('country_name', 'ASC')
        ->get();
        $states = State::where('active', 'Si')
        ->orderBy('state_name', 'ASC')
        ->get();
        $cities = City::where('active', 'Si')
        ->whereIn('city_code', function($query) {
            $query->select('city_code')->from('properties')->where('active', 'Si');
        })
        ->orderBy('city_name', 'ASC')
        ->get();
        $neighborhoods = Neighborhood::where('active', 'Si')
        ->orderBy('neighborhood_name', 'ASC')
        ->get();
        $categories = Category::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $status = Status::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $zones = Zone::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $conditions = Condition::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $view = (isset($_GET['view'])) ? $_GET['view'] : null;
        return view('theme.frontoffice.pages.blog.index', [
            'cmi' => $cmi,
            'users' => $users,
            'agencies' => $agencies,
            'services' => $services,
            'countries' => $countries,
            'states' => $states,
            'cities' => $cities,
            'neighborhoods' => $neighborhoods,
            'categories' => $categories,
            'status' => $status,
            'zones' => $zones,
            'conditions' => $conditions,
            'properties' => $properties,
            'recentProperties' => $recentProperties,
            'featuredProperties' => $featuredProperties
        ]);
    }

    public function aboutus()
    {
        $properties = Property::where('active', 'Si')
        ->orderBy(DB::raw('RAND()'))
        ->get();
        $recentProperties = Property::where('active', 'Si')
        ->orderBy('created_at', 'DESC')
        ->orderBy(DB::raw('RAND()'))
        ->get()
        ->take(3);
        $recentPosts = Post::where('active', 'Si')
        ->orderBy('created_at', 'DESC')
        ->orderBy(DB::raw('RAND()'))
        ->get()
        ->take(3);
        $featuredProperties = Property::where('active', 'Si')
        ->orWhere('featured', 'Si')
        ->orderBy(DB::raw('RAND()'))
        ->get();
        $users = User::where('active', 'Si')
        ->orderBy('id', 'ASC')
        ->get();
        $services = Service::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $cmi = Agency::where('active', 'Si')
        ->orWhere('id', '=', 1)
        ->first();
        $agencies = Agency::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $countries = Country::where('active', 'Si')
        ->orderBy('country_name', 'ASC')
        ->get();
        $states = State::where('active', 'Si')
        ->orderBy('state_name', 'ASC')
        ->get();
        $cities = City::where('active', 'Si')
        ->whereIn('city_code', function($query) {
            $query->select('city_code')->from('properties')->where('active', 'Si');
        })
        ->orderBy('city_name', 'ASC')
        ->get();
        $neighborhoods = Neighborhood::where('active', 'Si')
        ->orderBy('neighborhood_name', 'ASC')
        ->get();
        $categories = Category::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $status = Status::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $view = (isset($_GET['view'])) ? $_GET['view'] : null;
        return view('theme.frontoffice.pages.nosotros.index', [
            'cmi' => $cmi,
            'users' => $users,
            'agencies' => $agencies,
            'services' => $services,
            'countries' => $countries,
            'states' => $states,
            'cities' => $cities,
            'neighborhoods' => $neighborhoods,
            'categories' => $categories,
            'status' => $status,
            'properties' => $properties,
            'recentProperties' => $recentProperties,
            'recentPosts' => $recentPosts,
            'featuredProperties' => $featuredProperties
        ]);
    }

    public function faq()
    {
        $properties = Property::where('active', 'Si')
        ->orderBy(DB::raw('RAND()'))
        ->get();
        $recentProperties = Property::where('active', 'Si')
        ->orderBy('created_at', 'DESC')
        ->orderBy(DB::raw('RAND()'))
        ->get()
        ->take(3);
        $featuredProperties = Property::where('active', 'Si')
        ->orWhere('featured', 'Si')
        ->orderBy(DB::raw('RAND()'))
        ->get();
        $users = User::where('active', 'Si')
        ->orderBy('id', 'ASC')
        ->get();
        $services = Service::where('active', 'Si')
        ->orderBy('id', 'ASC')
        ->get();
        $cmi = Agency::where('active', 'Si')
        ->orWhere('id', 1)
        ->first();
        $agencies = Agency::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $countries = Country::where('active', 'Si')
        ->orderBy('country_name', 'ASC')
        ->get();
        $states = State::where('active', 'Si')
        ->orderBy('state_name', 'ASC')
        ->get();
        $cities = City::where('active', 'Si')
        ->whereIn('city_code', function($query) {
            $query->select('city_code')->from('properties')->where('active', 'Si');
        })
        ->orderBy('city_name', 'ASC')
        ->get();
        $neighborhoods = Neighborhood::where('active', 'Si')
        ->orderBy('neighborhood_name', 'ASC')
        ->get();
        $categories = Category::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $status = Status::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $view = (isset($_GET['view'])) ? $_GET['view'] : null;
        return view('theme.frontoffice.pages.preguntas-frecuentes.index', [
            'cmi' => $cmi,
            'users' => $users,
            'agencies' => $agencies,
            'services' => $services,
            'countries' => $countries,
            'states' => $states,
            'cities' => $cities,
            'neighborhoods' => $neighborhoods,
            'categories' => $categories,
            'status' => $status,
            'properties' => $properties,
            'recentProperties' => $recentProperties,
            'featuredProperties' => $featuredProperties
        ]);
    }

    public function glossary()
    {
        $properties = Property::where('active', 'Si')
        ->orderBy(DB::raw('RAND()'))
        ->get();
        $glossaries = Glossary::select('glossaries.id', 'glossaries.slug', 'glossaries.name',
        'glossaries.description', 'glossaries.font', 'glossaries.link', 'type_glossaries.name AS type_glossary')
        ->where('glossaries.active', 'Si')
        ->join('type_glossaries', 'glossaries.type_glossary_id', '=', 'type_glossaries.id')
        ->orderBy('glossaries.name', 'ASC')
        ->paginate(10);
        $recentProperties = Property::where('active', 'Si')
        ->orderBy('created_at', 'DESC')
        ->orderBy(DB::raw('RAND()'))
        ->get()
        ->take(3);
        $featuredProperties = Property::where('active', 'Si')
        ->orWhere('featured', 'Si')
        ->orderBy(DB::raw('RAND()'))
        ->get();
        $users = User::where('active', 'Si')
        ->orderBy('id', 'ASC')
        ->get();
        $services = Service::where('active', 'Si')
        ->orderBy('id', 'ASC')
        ->get();
        $cmi = Agency::where('active', 'Si')
        ->where('id', 1)
        ->first();
        $agencies = Agency::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $countries = Country::where('active', 'Si')
        ->orderBy('country_name', 'ASC')
        ->get();
        $states = State::where('active', 'Si')
        ->orderBy('state_name', 'ASC')
        ->get();
        $cities = City::where('active', 'Si')
        ->whereIn('city_code', function($query) {
            $query->select('city_code')->from('properties')->where('active', 'Si');
        })
        ->orderBy('city_name', 'ASC')
        ->get();
        $neighborhoods = Neighborhood::where('active', 'Si')
        ->orderBy('neighborhood_name', 'ASC')
        ->get();
        $categories = Category::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $status = Status::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $view = (isset($_GET['view'])) ? $_GET['view'] : null;
        return view('theme.frontoffice.pages.glosario.index', [
            'cmi' => $cmi,
            'users' => $users,
            'glossaries' => $glossaries,
            'agencies' => $agencies,
            'services' => $services,
            'countries' => $countries,
            'states' => $states,
            'cities' => $cities,
            'neighborhoods' => $neighborhoods,
            'categories' => $categories,
            'status' => $status,
            'properties' => $properties,
            'recentProperties' => $recentProperties,
            'featuredProperties' => $featuredProperties,
        ]);
    }

    public function paginate(Request $request)
    {
        $glossaries = Glossary::select('glossaries.id', 'glossaries.slug', 'glossaries.name',
        'glossaries.description', 'glossaries.font', 'glossaries.link', 'type_glossaries.name AS type_glossary')
        ->where('glossaries.active', 'Si')
        ->join('type_glossaries', 'glossaries.type_glossary_id', '=', 'type_glossaries.id')
        ->orderBy('glossaries.name', 'ASC')
        ->paginate(5);
        //$view = (isset($_GET['view'])) ? $_GET['view'] : null;
        return view('glosario.partial.index', compact('glossaries'));
        //return response()->json($glossaries);
    }

    public function terms()
    {
        $properties = Property::where('active', 'Si')
        ->orderBy(DB::raw('RAND()'))
        ->get();
        $recentProperties = Property::where('active', 'Si')
        ->orderBy('created_at', 'DESC')
        ->orderBy(DB::raw('RAND()'))
        ->get()
        ->take(3);
        $featuredProperties = Property::where('active', 'Si')
        ->orWhere('featured', 'Si')
        ->orderBy(DB::raw('RAND()'))
        ->get();
        $users = User::where('active', 'Si')
        ->orderBy('id', 'ASC')
        ->get();
        $services = Service::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $cmi = Agency::where('active', 'Si')
        ->orWhere('id', 1)
        ->first();
        $agencies = Agency::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $countries = Country::where('active', 'Si')
        ->orderBy('country_name', 'ASC')
        ->get();
        $states = State::where('active', 'Si')
        ->orderBy('state_name', 'ASC')
        ->get();
        $cities = City::where('active', 'Si')
        ->whereIn('city_code', function($query) {
            $query->select('city_code')->from('properties')->where('active', 'Si');
        })
        ->orderBy('city_name', 'ASC')
        ->get();
        $neighborhoods = Neighborhood::where('active', 'Si')
        ->orderBy('neighborhood_name', 'ASC')
        ->get();
        $categories = Category::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $status = Status::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $view = (isset($_GET['view'])) ? $_GET['view'] : null;
        return view('theme.frontoffice.pages.terminos-y-condiciones.index', [
            'cmi' => $cmi,
            'users' => $users,
            'agencies' => $agencies,
            'services' => $services,
            'countries' => $countries,
            'states' => $states,
            'cities' => $cities,
            'neighborhoods' => $neighborhoods,
            'categories' => $categories,
            'status' => $status,
            'properties' => $properties,
            'recentProperties' => $recentProperties,
            'featuredProperties' => $featuredProperties
        ]);
    }

    public function habeas()
    {
        $properties = Property::where('active', 'Si')
        ->orderBy(DB::raw('RAND()'))
        ->get();
        $recentProperties = Property::where('active', 'Si')
        ->orderBy('created_at', 'DESC')
        ->orderBy(DB::raw('RAND()'))
        ->get()
        ->take(3);
        $featuredProperties = Property::where('active', 'Si')
        ->orWhere('featured', 'Si')
        ->orderBy(DB::raw('RAND()'))
        ->get();
        $users = User::where('active', 'Si')
        ->orderBy('id', 'ASC')
        ->get();
        $services = Service::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $cmi = Agency::where('active', 'Si')
        ->orWhere('id', 1)
        ->first();
        $agencies = Agency::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $countries = Country::where('active', 'Si')
        ->orderBy('country_name', 'ASC')
        ->get();
        $states = State::where('active', 'Si')
        ->orderBy('state_name', 'ASC')
        ->get();
        $cities = City::where('active', 'Si')
        ->whereIn('city_code', function($query) {
            $query->select('city_code')->from('properties')->where('active', 'Si');
        })
        ->orderBy('city_name', 'ASC')
        ->get();
        $neighborhoods = Neighborhood::where('active', 'Si')
        ->orderBy('neighborhood_name', 'ASC')
        ->get();
        $categories = Category::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $status = Status::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $view = (isset($_GET['view'])) ? $_GET['view'] : null;
        return view('theme.frontoffice.pages.proteccion-de-datos.index', [
            'cmi' => $cmi,
            'users' => $users,
            'agencies' => $agencies,
            'services' => $services,
            'countries' => $countries,
            'states' => $states,
            'cities' => $cities,
            'neighborhoods' => $neighborhoods,
            'categories' => $categories,
            'status' => $status,
            'properties' => $properties,
            'recentProperties' => $recentProperties,
            'featuredProperties' => $featuredProperties
        ]);
    }

    public function privacy()
    {
        $properties = Property::where('active', 'Si')
        ->orderBy(DB::raw('RAND()'))
        ->get();
        $recentProperties = Property::where('active', 'Si')
        ->orderBy('created_at', 'DESC')
        ->orderBy(DB::raw('RAND()'))
        ->get()
        ->take(3);
        $featuredProperties = Property::where('active', 'Si')
        ->orWhere('featured', 'Si')
        ->orderBy(DB::raw('RAND()'))
        ->get();
        $users = User::where('active', 'Si')
        ->orderBy('id', 'ASC')
        ->get();
        $services = Service::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $cmi = Agency::where('active', 'Si')
        ->orWhere('id', 1)
        ->first();
        $agencies = Agency::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $countries = Country::where('active', 'Si')
        ->orderBy('country_name', 'ASC')
        ->get();
        $states = State::where('active', 'Si')
        ->orderBy('state_name', 'ASC')
        ->get();
        $cities = City::where('active', 'Si')
        ->whereIn('city_code', function($query) {
            $query->select('city_code')->from('properties')->where('active', 'Si');
        })
        ->orderBy('city_name', 'ASC')
        ->get();
        $neighborhoods = Neighborhood::where('active', 'Si')
        ->orderBy('neighborhood_name', 'ASC')
        ->get();
        $categories = Category::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $status = Status::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $view = (isset($_GET['view'])) ? $_GET['view'] : null;
        return view('theme.frontoffice.pages.politicas-de-privacidad.index', [
            'cmi' => $cmi,
            'users' => $users,
            'agencies' => $agencies,
            'services' => $services,
            'countries' => $countries,
            'states' => $states,
            'cities' => $cities,
            'neighborhoods' => $neighborhoods,
            'categories' => $categories,
            'status' => $status,
            'properties' => $properties,
            'recentProperties' => $recentProperties,
            'featuredProperties' => $featuredProperties
        ]);
    }

    public function services()
    {
        $properties = Property::where('active', 'Si')
        ->orderBy(DB::raw('RAND()'))
        ->get();
        $recentProperties = Property::where('active', 'Si')
        ->orderBy('created_at', 'DESC')
        ->orderBy(DB::raw('RAND()'))
        ->get()
        ->take(3);
        $recentPosts = Post::where('active', 'Si')
        ->orderBy('created_at', 'DESC')
        ->orderBy(DB::raw('RAND()'))
        ->get()
        ->take(3);
        $featuredProperties = Property::where('active', 'Si')
        ->orWhere('featured', 'Si')
        ->orderBy(DB::raw('RAND()'))
        ->get();
        $users = User::where('active', 'Si')
        ->orderBy('id', 'ASC')
        ->get();
        $services = Service::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $cmi = Agency::where('active', 'Si')
        ->orWhere('id', 1)
        ->first();
        $agencies = Agency::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $countries = Country::where('active', 'Si')
        ->orderBy('country_name', 'ASC')
        ->get();
        $states = State::where('active', 'Si')
        ->orderBy('state_name', 'ASC')
        ->get();
        $cities = City::where('active', 'Si')
        ->whereIn('city_code', function($query) {
            $query->select('city_code')->from('properties')->where('active', 'Si');
        })
        ->orderBy('city_name', 'ASC')
        ->get();
        $neighborhoods = Neighborhood::where('active', 'Si')
        ->orderBy('neighborhood_name', 'ASC')
        ->get();
        $categories = Category::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $status = Status::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $view = (isset($_GET['view'])) ? $_GET['view'] : null;
        return view('theme.frontoffice.pages.servicios.index', [
            'cmi' => $cmi,
            'users' => $users,
            'agencies' => $agencies,
            'services' => $services,
            'countries' => $countries,
            'states' => $states,
            'cities' => $cities,
            'neighborhoods' => $neighborhoods,
            'categories' => $categories,
            'status' => $status,
            'properties' => $properties,
            'recentProperties' => $recentProperties,
            'recentPosts' => $recentPosts,
            'featuredProperties' => $featuredProperties
        ]);
    }

    public function posts()
    {
        $properties = Property::where('active', 'Si')
        ->orderBy(DB::raw('RAND()'))
        ->get();
        $recentProperties = Property::where('active', 'Si')
        ->orderBy('created_at', 'DESC')
        ->orderBy(DB::raw('RAND()'))
        ->get()
        ->take(3);
        $recentPosts = Post::where('active', 'Si')
        ->orderBy('created_at', 'DESC')
        ->orderBy(DB::raw('RAND()'))
        ->get()
        ->take(3);
        $featuredProperties = Property::where('active', 'Si')
        ->orWhere('featured', 'Si')
        ->orderBy(DB::raw('RAND()'))
        ->get();
        $users = User::where('active', 'Si')
        ->orderBy('id', 'ASC')
        ->get();
        $services = Service::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $posts = Post::where('active', 'Si')
        ->orderBy('created_at', 'DESC')
        ->get();
        $cmi = Agency::where('active', 'Si')
        ->orWhere('id', 1)
        ->first();
        $agencies = Agency::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $countries = Country::where('active', 'Si')
        ->orderBy('country_name', 'ASC')
        ->get();
        $states = State::where('active', 'Si')
        ->orderBy('state_name', 'ASC')
        ->get();
        $cities = City::where('active', 'Si')
        ->whereIn('city_code', function($query) {
            $query->select('city_code')->from('properties')->where('active', 'Si');
        })
        ->orderBy('city_name', 'ASC')
        ->get();
        $neighborhoods = Neighborhood::where('active', 'Si')
        ->orderBy('neighborhood_name', 'ASC')
        ->get();
        $categories = Category::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $status = Status::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $view = (isset($_GET['view'])) ? $_GET['view'] : null;
        return view('theme.frontoffice.pages.noticias.index', [
            'cmi' => $cmi,
            'users' => $users,
            'agencies' => $agencies,
            'services' => $services,
            'posts' => $posts,
            'countries' => $countries,
            'states' => $states,
            'cities' => $cities,
            'neighborhoods' => $neighborhoods,
            'categories' => $categories,
            'status' => $status,
            'properties' => $properties,
            'recentProperties' => $recentProperties,
            'recentPosts' => $recentPosts,
            'featuredProperties' => $featuredProperties
        ]);
    }

    public function detail_post()
    {
        $properties = Property::where('active', 'Si')
        ->orderBy(DB::raw('RAND()'))
        ->get();
        $recentProperties = Property::where('active', 'Si')
        ->orderBy('created_at', 'DESC')
        ->orderBy(DB::raw('RAND()'))
        ->get()
        ->take(3);
        $recentPosts = Post::where('active', 'Si')
        ->orderBy('created_at', 'DESC')
        ->orderBy(DB::raw('RAND()'))
        ->get()
        ->take(3);
        $featuredProperties = Property::where('active', 'Si')
        ->orWhere('featured', 'Si')
        ->orderBy(DB::raw('RAND()'))
        ->get();
        $users = User::where('active', 'Si')
        ->orderBy('id', 'ASC')
        ->get();
        $services = Service::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $posts = Post::where('active', 'Si')
        ->orderBy('created_at', 'DESC')
        ->get();
        $cmi = Agency::where('active', 'Si')
        ->orWhere('id', 1)
        ->first();
        $agencies = Agency::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $countries = Country::where('active', 'Si')
        ->orderBy('country_name', 'ASC')
        ->get();
        $states = State::where('active', 'Si')
        ->orderBy('state_name', 'ASC')
        ->get();
        $cities = City::where('active', 'Si')
        ->whereIn('city_code', function($query) {
            $query->select('city_code')->from('properties')->where('active', 'Si');
        })
        ->orderBy('city_name', 'ASC')
        ->get();
        $neighborhoods = Neighborhood::where('active', 'Si')
        ->orderBy('neighborhood_name', 'ASC')
        ->get();
        $categories = Category::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $status = Status::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $view = (isset($_GET['view'])) ? $_GET['view'] : null;
        return view('theme.frontoffice.pages.noticias.index', [
            'cmi' => $cmi,
            'users' => $users,
            'agencies' => $agencies,
            'services' => $services,
            'posts' => $posts,
            'countries' => $countries,
            'states' => $states,
            'cities' => $cities,
            'neighborhoods' => $neighborhoods,
            'categories' => $categories,
            'status' => $status,
            'properties' => $properties,
            'recentProperties' => $recentProperties,
            'recentPosts' => $recentPosts,
            'featuredProperties' => $featuredProperties
        ]);
    }

    public function store_agent(Request $request, Index $index, Property $inmueble)
    {
        $view = (isset($_GET['view'])) ? $_GET['view'] : null;
        $index = $index->store($request);
        Mail::to($index->agent->email)->queue(new MensajeParaAgente($index));
        $index->save();
        $html = '<div style="text-align:left; font-size:14px; margin-top:15px;">
            <p><strong>Nombres:</strong> '.ucwords(strtolower($index->name)).'</p>
            <p><strong>Celular:</strong> '.$index->phone.'</p>
            <p><strong>Email:</strong> '.$index->email.'</p>
            <p><strong>Inmueble:</strong> '.$index->property->title.'</p>
            <p><strong>Dirección:</strong> '.$index->property->address.', '.$index->property->neighborhood->neighborhood_name.'</p>
            <p><strong>Mensaje:</strong> '.$index->message.'</p>';
        if ($index->date && $index->time) {
            $html .= '<p><strong>Fecha:</strong> '.$index->date.'</p>
                      <p><strong>Hora:</strong> '.$index->time.'</p>';
        }
        $html .= '<hr><p style="color:#d9534f; font-size:0.95em;"><strong>Nota importante:</strong><br>Cita sin confirmar 30 min o 1 hora antes no se atiende. Y esta cita debe ser agendada con 24 horas de anticipación.</p></div>';

        alert()->html('¡Mensaje Enviado con Éxito!', $html, 'success')->autoClose(60000);
        return redirect()->back();
    }

    public function store_service(Request $request, Index $index, Property $inmueble)
    {
        $view = (isset($_GET['view'])) ? $_GET['view'] : null;
        $index = $index->store($request);
        Mail::to('consultamisinmuebles@gmail.com')->queue(new MensajeParaAgencia($index));
        $index->save();
        alert()->success('Éxito','Hola '.ucwords(strtolower($index->name)).'!, tu mensaje se ha enviado con éxito. Gracias por escribirnos!');
        return redirect()->back();
    }

    public function index_contact(Request $request, Index $index, Contact $contact)
    {
        $view = (isset($_GET['view'])) ? $_GET['view'] : null;
        $properties = Property::where('active', 'Si')
        ->orderBy(DB::raw('RAND()'))
        ->get();
        $recentProperties = Property::where('active', 'Si')
        ->orderBy('created_at', 'DESC')
        ->orderBy(DB::raw('RAND()'))
        ->get()
        ->take(3);
        $recentPosts = Post::where('active', 'Si')
        ->orderBy('created_at', 'DESC')
        ->orderBy(DB::raw('RAND()'))
        ->get()
        ->take(3);
        $featuredProperties = Property::where('active', 'Si')
        ->orWhere('featured', 'Si')
        ->orderBy(DB::raw('RAND()'))
        ->get()
        ->take(3);
        $users = User::where('active', 'Si')
        ->orderBy('id', 'ASC')
        ->get();
        $services = Service::where('active', 'Si')
        ->orderBy('id', 'ASC')
        ->get();
        $cmi = Agency::where('active', 'Si')
        ->orWhere('id', 1)
        ->first();
        $agencies = Agency::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $countries = Country::where('active', 'Si')
        ->orderBy('country_name', 'ASC')
        ->get();
        $states = State::where('active', 'Si')
        ->orderBy('state_name', 'ASC')
        ->get();
        $cities = City::where('active', 'Si')
        ->whereIn('city_code', function($query) {
            $query->select('city_code')->from('properties')->where('active', 'Si');
        })
        ->orderBy('city_name', 'ASC')
        ->get();
        $neighborhoods = Neighborhood::where('active', 'Si')
        ->orderBy('neighborhood_name', 'ASC')
        ->get();
        $categories = Category::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $status = Status::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();

        // ELIMINADO: $index = $index->store($request); <-- Aquí estaba el error crítico

        return view('theme.frontoffice.pages.contactanos.index', [
            'cmi' => $cmi,
            'users' => $users,
            'agencies' => $agencies,
            'services' => $services,
            'countries' => $countries,
            'states' => $states,
            'cities' => $cities,
            'neighborhoods' => $neighborhoods,
            'categories' => $categories,
            'status' => $status,
            'properties' => $properties,
            'recentProperties' => $recentProperties,
            'recentPosts' => $recentPosts,
            'featuredProperties' => $featuredProperties
        ]);
    }

    public function store_contact(Request $request, Index $index, Contact $contact)
    {
        $view = (isset($_GET['view'])) ? $_GET['view'] : null;
        $index = $index->store($request);
        Mail::to($index->email)->queue(new MensajeDeContacto($index));
        if ($request->hasFile('attachments'))
        {
            $attachments[] = $index->attachments;
            foreach ($attachments as $attachment) {
                $filename = $request->file('attachments');
                $extension = $filename->extension();
                $getFileExt = $filename + '.' + $extension;
                $routeFilesAttachment = 'archives/contact_form/attachments/';
                $saveFile = $attachment->move($routeFilesAttachment, $getFileExt);
                $index->attachments[] = $saveFile;
            }
        }
        /*$img = $index->img;
        if($request->hasfile('img')){
            $file = $request->file('img');
            $extension = $file->getClientOriginalExtension();
            $img = 'img-' .time().".".$extension; $file->move('figmafile/setting/',$img);
        }*/
        $index->save();
        alert()->success('Éxito','Hola '.ucwords(strtolower($index->name)).'!, tu mensaje se ha enviado con éxito. Gracias por escribirnos!');
        return redirect()->back();
    }

    public function featured()
    {
        $featuredProperties = Property::where('active', 'Si')
        ->orWhere('featured', 'Si')
        ->orderBy(DB::raw('RAND()'))
        ->get();
        $cmi = Agency::where('active', 'Si')
        ->orWhere('id', '=', 1)
        ->first();
        $view = (isset($_GET['view'])) ? $_GET['view'] : null;
        return view('theme.frontoffice.pages.inmuebles.destacados.index', [
            'featuredProperties' => $featuredProperties,
            'cmi' => $cmi
        ]);
    }

    public function properties()
    {
        $properties = Property::where('active', 'Si')
        ->orderBy(DB::raw('RAND()'))
        ->get();
        $cmi = Agency::where('active', 'Si')
        ->orWhere('id', '=', 1)
        ->first();
        $recentPosts = Post::where('active', 'Si')
        ->orderBy('created_at', 'DESC')
        ->orderBy(DB::raw('RAND()'))
        ->get()
        ->take(3);
        $view = (isset($_GET['view'])) ? $_GET['view'] : null;
        return view('theme.frontoffice.pages.inmuebles.index', [
            'properties' => $properties,
            'cmi' => $cmi,
            'recentPosts' => $recentPosts
        ]);
    }

    public function products()
    {
        $products = Product::where('active', 'Si')
        ->orderBy(DB::raw('RAND()'))
        ->get();
        $cmi = Agency::where('active', 'Si')
        ->orWhere('id', '=', 1)
        ->first();
        $recentPosts = Post::where('active', 'Si')
        ->orderBy('created_at', 'DESC')
        ->orderBy(DB::raw('RAND()'))
        ->get()
        ->take(3);
        $view = (isset($_GET['view'])) ? $_GET['view'] : null;
        return view('theme.frontoffice.pages.enseres.index', [
            'products' => $products,
            'cmi' => $cmi,
            'recentPosts' => $recentPosts
        ]);
    }

    public function simulador_hipotecario()
    {
        $cmi = Agency::where('active', 'Si')->orWhere('id', '=', 1)->first();
        $services = Service::where('active', 'Si')->orderBy('name', 'ASC')->get();
        $recentPosts = Post::where('active', 'Si')->orderBy('created_at', 'DESC')->get()->take(3);
        return view('theme.frontoffice.pages.simuladores.hipotecario', ['cmi' => $cmi, 'services' => $services, 'recentPosts' => $recentPosts]);
    }

    public function simulador_leasing()
    {
        $cmi = Agency::where('active', 'Si')->orWhere('id', '=', 1)->first();
        $services = Service::where('active', 'Si')->orderBy('name', 'ASC')->get();
        $recentPosts = Post::where('active', 'Si')->orderBy('created_at', 'DESC')->get()->take(3);
        return view('theme.frontoffice.pages.simuladores.leasing', ['cmi' => $cmi, 'services' => $services, 'recentPosts' => $recentPosts]);
    }

    public function simulador_cartera()
    {
        $cmi = Agency::where('active', 'Si')->orWhere('id', '=', 1)->first();
        $services = Service::where('active', 'Si')->orderBy('name', 'ASC')->get();
        $recentPosts = Post::where('active', 'Si')->orderBy('created_at', 'DESC')->get()->take(3);
        return view('theme.frontoffice.pages.simuladores.cartera', ['cmi' => $cmi, 'services' => $services, 'recentPosts' => $recentPosts]);
    }

    public function simulador_gastos()
    {
        $cmi = Agency::where('active', 'Si')->orWhere('id', '=', 1)->first();
        $services = Service::where('active', 'Si')->orderBy('name', 'ASC')->get();
        $recentPosts = Post::where('active', 'Si')->orderBy('created_at', 'DESC')->get()->take(3);
        return view('theme.frontoffice.pages.simuladores.gastos', ['cmi' => $cmi, 'services' => $services, 'recentPosts' => $recentPosts]);
    }
}
