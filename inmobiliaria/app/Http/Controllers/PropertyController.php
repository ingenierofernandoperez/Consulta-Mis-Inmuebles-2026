<?php
namespace App\Http\Controllers;
use App\Events\PropertyPublished;
use App\Events\PropertyUpdated;
use App\Models\User;
use App\Models\Property;
use App\Models\Category;
use App\Exports\PropertyExport;
use App\Imports\PropertyImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Requests\Property\StoreRequest;
use App\Http\Requests\Property\UpdateRequest;
use App\Models\City;
use App\Models\Country;
use App\Models\InternalAttribute;
use App\Models\ExternalAttribute;
use App\Models\IndustryAttribute;
use App\Models\Condition;
use App\Models\Currency;
use App\Models\Entity;
use App\Models\Inspection;
use App\Models\Neighborhood;
use App\Models\Complex;
use App\Models\PropertyDetails;
use App\Models\State;
use App\Models\Status;
use App\Models\Stratum;
use App\Models\TypeArea;
use App\Models\TypeDirection;
use App\Models\TypeComplex;
use App\Models\Zone;
use Auth;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Mail;
use DataTables;
use Illuminate\Support\Facades\DB;
use Response;
use Illuminate\Support\Facades\Storage;
use Picqer\Barcode\BarcodeGeneratorPNG;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use App\Mail\AlertaInmuebleEliminado;
use App\Mail\AlertaInmuebleRestaurado;
use App\Models\Agency;
use App\Models\Index;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Http;

class PropertyController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'verified']);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function viewAny(Property $property)
    {
        $this->authorize('view-any', $property);
        return view('theme.frontoffice.pages.index', [
            $properties = Property::select(
                'properties.id',
                'properties.code',
                'properties.code AS code',
                'properties.main_photo',
                'properties.sale_price',
                'status.name AS statusName',
                'status.slug AS status',
                'categories.name AS categoryName',
                'categories.slug AS category',
                'zones.name AS zoneName',
                'zones.slug AS zone',
                'conditions.name AS conditionName',
                'conditions.slug AS condition',
                'stratums.name AS stratum',
                'properties.exclusive',
                'properties.featured',
                'users.fullname AS agent',
                'properties.antiquity',
                'countries.country_name AS countryName',
                'countries.country_slug AS country',
                'states.state_name AS stateName',
                'states.state_slug AS state',
                'cities.city_name AS cityName',
                'cities.city_slug AS city',
                'neighborhoods.neighborhood_name AS neighborhoodName',
                'neighborhoods.neighborhood_slug AS neighborhood',
                'properties.active'
            )
            ->join('status', 'properties.status_id', '=', 'status.id')
            ->join('categories', 'properties.category_id', '=', 'categories.id')
            ->join('conditions', 'properties.condition_id', '=', 'conditions.id')
            ->join('zones', 'properties.zone_id', '=', 'zones.id')
            ->join('stratums', 'properties.stratum_id', '=', 'stratums.id')
            ->join('users', 'properties.agent_id', '=', 'users.id')
            ->join('countries', 'properties.country_code', '=', 'countries.country_code')
            ->join('states', 'properties.state_code', '=', 'states.state_code')
            ->join('cities', 'properties.city_code', '=', 'cities.city_code')
            ->leftJoin('neighborhoods', 'properties.neighborhood_id', '=', 'neighborhoods.id')
            ->get(),
        ])->with('properties', $properties);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request, Property $property)
    {
        $this->authorize('index', $property);
        if ($request->ajax())
        {
            $auth = Auth::user();
            $properties = Property::withTrashed();
            if($auth->has_role(config('app.administrador_role')))
            {
                $properties->select(
                    'properties.id',
                    'properties.slug',
                    'properties.code',
                    'properties.code AS code',
                    'properties.main_photo',
                    'status.name AS statusName',
                    'status.slug AS status',
                    'categories.name AS categoryName',
                    'categories.slug AS category',
                    'zones.name AS zoneName',
                    'zones.slug AS zone',
                    'conditions.name AS conditionName',
                    'conditions.slug AS condition',
                    'stratums.name AS stratum',
                    'properties.exclusive',
                    'properties.featured',
                    'agents.fullname AS agent',
                    'referers.fullname AS referer',
                    'owners.fullname AS owner',
                    'creators.fullname AS creator',
                    'editors.fullname AS editor',
                    'deleters.fullname AS deleter',
                    'properties.antiquity',
                    'countries.country_name AS countryName',
                    'countries.country_slug AS country',
                    'states.state_name AS stateName',
                    'states.state_slug AS state',
                    'cities.city_name AS cityName',
                    'cities.city_slug AS city',
                    'properties.title',
                    'properties.active',
                    'properties.created_at',
                    'properties.updated_at',
                    'properties.deleted_at'
                )
                ->join('status', 'properties.status_id', '=', 'status.id')
                ->join('categories', 'properties.category_id', '=', 'categories.id')
                ->join('conditions', 'properties.condition_id', '=', 'conditions.id')
                ->join('zones', 'properties.zone_id', '=', 'zones.id')
                ->join('stratums', 'properties.stratum_id', '=', 'stratums.id')
                ->join('users AS agents', 'properties.agent_id', '=', 'agents.id')
                ->leftJoin('users AS referers', 'properties.referer_id', '=', 'referers.id')
                ->leftJoin('users AS owners', 'properties.owner_id', '=', 'owners.id')
                ->join('users AS creators', 'properties.creator_id', '=', 'creators.id')
                ->leftJoin('users AS editors', 'properties.editor_id', '=', 'editors.id')
                ->leftJoin('users AS deleters', 'properties.deleter_id', '=', 'deleters.id')
                ->join('countries', 'properties.country_code', '=', 'countries.country_code')
                ->join('states', 'properties.state_code', '=', 'states.state_code')
                ->join('cities', 'properties.city_code', '=', 'cities.city_code')
                ->get();
            }elseif($auth->has_role(config('app.secretario_role')))
            {
                $properties->select(
                    'properties.id',
                    'properties.slug',
                    'properties.code',
                    'properties.code AS code',
                    'properties.main_photo',
                    'status.name AS statusName',
                    'status.slug AS status',
                    'categories.name AS categoryName',
                    'categories.slug AS category',
                    'zones.name AS zoneName',
                    'zones.slug AS zone',
                    'conditions.name AS conditionName',
                    'conditions.slug AS condition',
                    'stratums.name AS stratum',
                    'properties.exclusive',
                    'properties.featured',
                    'agents.fullname AS agent',
                    'referers.fullname AS referer',
                    'owners.fullname AS owner',
                    'creators.fullname AS creator',
                    'editors.fullname AS editor',
                    'deleters.fullname AS deleter',
                    'properties.antiquity',
                    'countries.country_name AS countryName',
                    'countries.country_slug AS country',
                    'states.state_name AS stateName',
                    'states.state_slug AS state',
                    'cities.city_name AS cityName',
                    'cities.city_slug AS city',
                    'neighborhoods.neighborhood_name AS neighborhoodName',
                    'neighborhoods.neighborhood_slug AS neighborhood',
                    'properties.title',
                    'properties.active',
                    'properties.created_at',
                    'properties.updated_at',
                    'properties.deleted_at'
                )
                ->join('status', 'properties.status_id', '=', 'status.id')
                ->join('categories', 'properties.category_id', '=', 'categories.id')
                ->join('conditions', 'properties.condition_id', '=', 'conditions.id')
                ->join('zones', 'properties.zone_id', '=', 'zones.id')
                ->join('stratums', 'properties.stratum_id', '=', 'stratums.id')
                ->join('users AS agents', 'properties.agent_id', '=', 'agents.id')
                ->leftJoin('users AS referers', 'properties.referer_id', '=', 'referers.id')
                ->leftJoin('users AS owners', 'properties.owner_id', '=', 'owners.id')
                ->join('users AS creators', 'properties.creator_id', '=', 'creators.id')
                ->leftJoin('users AS editors', 'properties.editor_id', '=', 'editors.id')
                ->leftJoin('users AS deleters', 'properties.deleter_id', '=', 'deleters.id')
                ->join('countries', 'properties.country_code', '=', 'countries.country_code')
                ->join('states', 'properties.state_code', '=', 'states.state_code')
                ->join('cities', 'properties.city_code', '=', 'cities.city_code')
                ->leftJoin('neighborhoods', 'properties.neighborhood_code', '=', 'neighborhoods.neighborhood_code')
                ->where('properties.creator_id', $auth)
                ->get();
            }elseif($auth->has_role(config('app.agente_role')))
            {
                $properties->select(
                    'properties.id',
                    'properties.slug',
                    'properties.code',
                    'properties.code AS code',
                    'properties.main_photo',
                    'status.name AS statusName',
                    'status.slug AS status',
                    'categories.name AS categoryName',
                    'categories.slug AS category',
                    'zones.name AS zoneName',
                    'zones.slug AS zone',
                    'conditions.name AS conditionName',
                    'conditions.slug AS condition',
                    'stratums.name AS stratum',
                    'properties.exclusive',
                    'properties.featured',
                    'agents.fullname AS agent',
                    'referers.fullname AS referer',
                    'owners.fullname AS owner',
                    'creators.fullname AS creator',
                    'editors.fullname AS editor',
                    'deleters.fullname AS deleter',
                    'properties.antiquity',
                    'countries.country_name AS countryName',
                    'countries.country_slug AS country',
                    'states.state_name AS stateName',
                    'states.state_slug AS state',
                    'cities.city_name AS cityName',
                    'cities.city_slug AS city',
                    'neighborhoods.neighborhood_name AS neighborhoodName',
                    'neighborhoods.neighborhood_slug AS neighborhood',
                    'properties.title',
                    'properties.active',
                    'properties.created_at',
                    'properties.updated_at',
                    'properties.deleted_at'
                )
                ->join('status', 'properties.status_id', '=', 'status.id')
                ->join('categories', 'properties.category_id', '=', 'categories.id')
                ->join('conditions', 'properties.condition_id', '=', 'conditions.id')
                ->join('zones', 'properties.zone_id', '=', 'zones.id')
                ->join('stratums', 'properties.stratum_id', '=', 'stratums.id')
                ->join('users AS agents', 'properties.agent_id', '=', 'agents.id')
                ->leftJoin('users AS referers', 'properties.referer_id', '=', 'referers.id')
                ->leftJoin('users AS owners', 'properties.owner_id', '=', 'owners.id')
                ->join('users AS creators', 'properties.creator_id', '=', 'creators.id')
                ->leftJoin('users AS editors', 'properties.editor_id', '=', 'editors.id')
                ->leftJoin('users AS deleters', 'properties.deleter_id', '=', 'deleters.id')
                ->join('countries', 'properties.country_code', '=', 'countries.country_code')
                ->join('states', 'properties.state_code', '=', 'states.state_code')
                ->join('cities', 'properties.city_code', '=', 'cities.city_code')
                ->leftJoin('neighborhoods', 'properties.neighborhood_code', '=', 'neighborhoods.neighborhood_code')
                ->where('properties.creator_id', Auth::user()->id)
                ->get();
            }elseif($auth->has_role(config('app.cliente_role')))
            {
                $properties->select(
                    'properties.id',
                    'properties.slug',
                    'properties.code',
                    'properties.code AS code',
                    'properties.main_photo',
                    'status.name AS statusName',
                    'status.slug AS status',
                    'categories.name AS categoryName',
                    'categories.slug AS category',
                    'zones.name AS zoneName',
                    'zones.slug AS zone',
                    'conditions.name AS conditionName',
                    'conditions.slug AS condition',
                    'stratums.name AS stratum',
                    'properties.exclusive',
                    'properties.featured',
                    'agents.fullname AS agent',
                    'referers.fullname AS referer',
                    'owners.fullname AS owner',
                    'creators.fullname AS creator',
                    'editors.fullname AS editor',
                    'deleters.fullname AS deleter',
                    'properties.antiquity',
                    'countries.country_name AS countryName',
                    'countries.country_slug AS country',
                    'states.state_name AS stateName',
                    'states.state_slug AS state',
                    'cities.city_name AS cityName',
                    'cities.city_slug AS city',
                    'neighborhoods.neighborhood_name AS neighborhoodName',
                    'neighborhoods.neighborhood_slug AS neighborhood',
                    'properties.title',
                    'properties.active',
                    'properties.created_at',
                    'properties.updated_at',
                    'properties.deleted_at'
                )
                ->join('status', 'properties.status_id', '=', 'status.id')
                ->join('categories', 'properties.category_id', '=', 'categories.id')
                ->join('conditions', 'properties.condition_id', '=', 'conditions.id')
                ->join('zones', 'properties.zone_id', '=', 'zones.id')
                ->join('stratums', 'properties.stratum_id', '=', 'stratums.id')
                ->join('users AS agents', 'properties.agent_id', '=', 'agents.id')
                ->leftJoin('users AS referers', 'properties.referer_id', '=', 'referers.id')
                ->leftJoin('users AS owners', 'properties.owner_id', '=', 'owners.id')
                ->join('users AS creators', 'properties.creator_id', '=', 'creators.id')
                ->leftJoin('users AS editors', 'properties.editor_id', '=', 'editors.id')
                ->leftJoin('users AS deleters', 'properties.deleter_id', '=', 'deleters.id')
                ->join('countries', 'properties.country_code', '=', 'countries.country_code')
                ->join('states', 'properties.state_code', '=', 'states.state_code')
                ->join('cities', 'properties.city_code', '=', 'cities.city_code')
                ->leftJoin('neighborhoods', 'properties.neighborhood_code', '=', 'neighborhoods.neighborhood_code')
                ->where('properties.creator_id', Auth::user()->id)
                ->get();
            }elseif($auth->has_role(config('app.referente_role')))
            {
                $properties->select(
                    'properties.id',
                    'properties.slug',
                    'properties.code',
                    'properties.code AS code',
                    'properties.main_photo',
                    'status.name AS statusName',
                    'status.slug AS status',
                    'categories.name AS categoryName',
                    'categories.slug AS category',
                    'zones.name AS zoneName',
                    'zones.slug AS zone',
                    'conditions.name AS conditionName',
                    'conditions.slug AS condition',
                    'stratums.name AS stratum',
                    'properties.exclusive',
                    'properties.featured',
                    'agents.fullname AS agent',
                    'referers.fullname AS referer',
                    'owners.fullname AS owner',
                    'creators.fullname AS creator',
                    'editors.fullname AS editor',
                    'deleters.fullname AS deleter',
                    'properties.antiquity',
                    'countries.country_name AS countryName',
                    'countries.country_slug AS country',
                    'states.state_name AS stateName',
                    'states.state_slug AS state',
                    'cities.city_name AS cityName',
                    'cities.city_slug AS city',
                    'neighborhoods.neighborhood_name AS neighborhoodName',
                    'neighborhoods.neighborhood_slug AS neighborhood',
                    'properties.title',
                    'properties.active',
                    'properties.created_at',
                    'properties.updated_at',
                    'properties.deleted_at'
                )
                ->join('status', 'properties.status_id', '=', 'status.id')
                ->join('categories', 'properties.category_id', '=', 'categories.id')
                ->join('conditions', 'properties.condition_id', '=', 'conditions.id')
                ->join('zones', 'properties.zone_id', '=', 'zones.id')
                ->join('stratums', 'properties.stratum_id', '=', 'stratums.id')
                ->join('users AS agents', 'properties.agent_id', '=', 'agents.id')
                ->leftJoin('users AS referers', 'properties.referer_id', '=', 'referers.id')
                ->leftJoin('users AS owners', 'properties.owner_id', '=', 'owners.id')
                ->join('users AS creators', 'properties.creator_id', '=', 'creators.id')
                ->leftJoin('users AS editors', 'properties.editor_id', '=', 'editors.id')
                ->leftJoin('users AS deleters', 'properties.deleter_id', '=', 'deleters.id')
                ->join('countries', 'properties.country_code', '=', 'countries.country_code')
                ->join('states', 'properties.state_code', '=', 'states.state_code')
                ->join('cities', 'properties.city_code', '=', 'cities.city_code')
                ->leftJoin('neighborhoods', 'properties.neighborhood_code', '=', 'neighborhoods.neighborhood_code')
                ->where('properties.creator_id', Auth::user()->id)
                ->get();
            }elseif($auth->has_role(config('app.propietario_role')))
            {
                $properties->select(
                    'properties.id',
                    'properties.slug',
                    'properties.code',
                    'properties.code AS code',
                    'properties.main_photo',
                    'status.name AS statusName',
                    'status.slug AS status',
                    'categories.name AS categoryName',
                    'categories.slug AS category',
                    'zones.name AS zoneName',
                    'zones.slug AS zone',
                    'conditions.name AS conditionName',
                    'conditions.slug AS condition',
                    'stratums.name AS stratum',
                    'properties.exclusive',
                    'properties.featured',
                    'agents.fullname AS agent',
                    'referers.fullname AS referer',
                    'owners.fullname AS owner',
                    'creators.fullname AS creator',
                    'editors.fullname AS editor',
                    'deleters.fullname AS deleter',
                    'properties.antiquity',
                    'countries.country_name AS countryName',
                    'countries.country_slug AS country',
                    'states.state_name AS stateName',
                    'states.state_slug AS state',
                    'cities.city_name AS cityName',
                    'cities.city_slug AS city',
                    'neighborhoods.neighborhood_name AS neighborhoodName',
                    'neighborhoods.neighborhood_slug AS neighborhood',
                    'properties.title',
                    'properties.active',
                    'properties.created_at',
                    'properties.updated_at',
                    'properties.deleted_at'
                )
                ->join('status', 'properties.status_id', '=', 'status.id')
                ->join('categories', 'properties.category_id', '=', 'categories.id')
                ->join('conditions', 'properties.condition_id', '=', 'conditions.id')
                ->join('zones', 'properties.zone_id', '=', 'zones.id')
                ->join('stratums', 'properties.stratum_id', '=', 'stratums.id')
                ->join('users AS agents', 'properties.agent_id', '=', 'agents.id')
                ->leftJoin('users AS referers', 'properties.referer_id', '=', 'referers.id')
                ->leftJoin('users AS owners', 'properties.owner_id', '=', 'owners.id')
                ->join('users AS creators', 'properties.creator_id', '=', 'creators.id')
                ->leftJoin('users AS editors', 'properties.editor_id', '=', 'editors.id')
                ->leftJoin('users AS deleters', 'properties.deleter_id', '=', 'deleters.id')
                ->join('countries', 'properties.country_code', '=', 'countries.country_code')
                ->join('states', 'properties.state_code', '=', 'states.state_code')
                ->join('cities', 'properties.city_code', '=', 'cities.city_code')
                ->leftJoin('neighborhoods', 'properties.neighborhood_code', '=', 'neighborhoods.neighborhood_code')
                ->where('properties.creator_id', Auth::user()->id)
                ->get();
            }elseif($auth->has_role(config('app.vendedor_role')))
            {
                $properties->select(
                    'properties.id',
                    'properties.slug',
                    'properties.code',
                    'properties.code AS code',
                    'properties.main_photo',
                    'status.name AS statusName',
                    'status.slug AS status',
                    'categories.name AS categoryName',
                    'categories.slug AS category',
                    'zones.name AS zoneName',
                    'zones.slug AS zone',
                    'conditions.name AS conditionName',
                    'conditions.slug AS condition',
                    'stratums.name AS stratum',
                    'properties.exclusive',
                    'properties.featured',
                    'agents.fullname AS agent',
                    'referers.fullname AS referer',
                    'owners.fullname AS owner',
                    'creators.fullname AS creator',
                    'editors.fullname AS editor',
                    'deleters.fullname AS deleter',
                    'properties.antiquity',
                    'countries.country_name AS countryName',
                    'countries.country_slug AS country',
                    'states.state_name AS stateName',
                    'states.state_slug AS state',
                    'cities.city_name AS cityName',
                    'cities.city_slug AS city',
                    'neighborhoods.neighborhood_name AS neighborhoodName',
                    'neighborhoods.neighborhood_slug AS neighborhood',
                    'properties.title',
                    'properties.active',
                    'properties.created_at',
                    'properties.updated_at',
                    'properties.deleted_at'
                )
                ->join('status', 'properties.status_id', '=', 'status.id')
                ->join('categories', 'properties.category_id', '=', 'categories.id')
                ->join('conditions', 'properties.condition_id', '=', 'conditions.id')
                ->join('zones', 'properties.zone_id', '=', 'zones.id')
                ->join('stratums', 'properties.stratum_id', '=', 'stratums.id')
                ->join('users AS agents', 'properties.agent_id', '=', 'agents.id')
                ->leftJoin('users AS referers', 'properties.referer_id', '=', 'referers.id')
                ->leftJoin('users AS owners', 'properties.owner_id', '=', 'owners.id')
                ->join('users AS creators', 'properties.creator_id', '=', 'creators.id')
                ->leftJoin('users AS editors', 'properties.editor_id', '=', 'editors.id')
                ->leftJoin('users AS deleters', 'properties.deleter_id', '=', 'deleters.id')
                ->join('countries', 'properties.country_code', '=', 'countries.country_code')
                ->join('states', 'properties.state_code', '=', 'states.state_code')
                ->join('cities', 'properties.city_code', '=', 'cities.city_code')
                ->leftJoin('neighborhoods', 'properties.neighborhood_code', '=', 'neighborhoods.neighborhood_code')
                ->where('properties.creator_id', Auth::user()->id)
                ->get();
            }elseif($auth->has_role(config('app.comprador_role')))
            {
                $properties->select(
                    'properties.id',
                    'properties.slug',
                    'properties.code',
                    'properties.code AS code',
                    'properties.main_photo',
                    'status.name AS statusName',
                    'status.slug AS status',
                    'categories.name AS categoryName',
                    'categories.slug AS category',
                    'zones.name AS zoneName',
                    'zones.slug AS zone',
                    'conditions.name AS conditionName',
                    'conditions.slug AS condition',
                    'stratums.name AS stratum',
                    'properties.exclusive',
                    'properties.featured',
                    'agents.fullname AS agent',
                    'referers.fullname AS referer',
                    'owners.fullname AS owner',
                    'creators.fullname AS creator',
                    'editors.fullname AS editor',
                    'deleters.fullname AS deleter',
                    'properties.antiquity',
                    'countries.country_name AS countryName',
                    'countries.country_slug AS country',
                    'states.state_name AS stateName',
                    'states.state_slug AS state',
                    'cities.city_name AS cityName',
                    'cities.city_slug AS city',
                    'neighborhoods.neighborhood_name AS neighborhoodName',
                    'neighborhoods.neighborhood_slug AS neighborhood',
                    'properties.title',
                    'properties.active',
                    'properties.created_at',
                    'properties.updated_at',
                    'properties.deleted_at'
                )
                ->join('status', 'properties.status_id', '=', 'status.id')
                ->join('categories', 'properties.category_id', '=', 'categories.id')
                ->join('conditions', 'properties.condition_id', '=', 'conditions.id')
                ->join('zones', 'properties.zone_id', '=', 'zones.id')
                ->join('stratums', 'properties.stratum_id', '=', 'stratums.id')
                ->join('users AS agents', 'properties.agent_id', '=', 'agents.id')
                ->leftJoin('users AS referers', 'properties.referer_id', '=', 'referers.id')
                ->leftJoin('users AS owners', 'properties.owner_id', '=', 'owners.id')
                ->join('users AS creators', 'properties.creator_id', '=', 'creators.id')
                ->leftJoin('users AS editors', 'properties.editor_id', '=', 'editors.id')
                ->leftJoin('users AS deleters', 'properties.deleter_id', '=', 'deleters.id')
                ->join('countries', 'properties.country_code', '=', 'countries.country_code')
                ->join('states', 'properties.state_code', '=', 'states.state_code')
                ->join('cities', 'properties.city_code', '=', 'cities.city_code')
                ->leftJoin('neighborhoods', 'properties.neighborhood_code', '=', 'neighborhoods.neighborhood_code')
                ->where('properties.creator_id', Auth::user()->id)
                ->get();
            }elseif($auth->has_role(config('app.profesional_role')))
            {
                $properties->select(
                    'properties.id',
                    'properties.slug',
                    'properties.code',
                    'properties.code AS code',
                    'properties.main_photo',
                    'status.name AS statusName',
                    'status.slug AS status',
                    'categories.name AS categoryName',
                    'categories.slug AS category',
                    'zones.name AS zoneName',
                    'zones.slug AS zone',
                    'conditions.name AS conditionName',
                    'conditions.slug AS condition',
                    'stratums.name AS stratum',
                    'properties.exclusive',
                    'properties.featured',
                    'agents.fullname AS agent',
                    'referers.fullname AS referer',
                    'owners.fullname AS owner',
                    'creators.fullname AS creator',
                    'editors.fullname AS editor',
                    'deleters.fullname AS deleter',
                    'properties.antiquity',
                    'countries.country_name AS countryName',
                    'countries.country_slug AS country',
                    'states.state_name AS stateName',
                    'states.state_slug AS state',
                    'cities.city_name AS cityName',
                    'cities.city_slug AS city',
                    'neighborhoods.neighborhood_name AS neighborhoodName',
                    'neighborhoods.neighborhood_slug AS neighborhood',
                    'properties.title',
                    'properties.active',
                    'properties.created_at',
                    'properties.updated_at',
                    'properties.deleted_at'
                )
                ->join('status', 'properties.status_id', '=', 'status.id')
                ->join('categories', 'properties.category_id', '=', 'categories.id')
                ->join('conditions', 'properties.condition_id', '=', 'conditions.id')
                ->join('zones', 'properties.zone_id', '=', 'zones.id')
                ->join('stratums', 'properties.stratum_id', '=', 'stratums.id')
                ->join('users AS agents', 'properties.agent_id', '=', 'agents.id')
                ->leftJoin('users AS referers', 'properties.referer_id', '=', 'referers.id')
                ->leftJoin('users AS owners', 'properties.owner_id', '=', 'owners.id')
                ->join('users AS creators', 'properties.creator_id', '=', 'creators.id')
                ->leftJoin('users AS editors', 'properties.editor_id', '=', 'editors.id')
                ->leftJoin('users AS deleters', 'properties.deleter_id', '=', 'deleters.id')
                ->join('countries', 'properties.country_code', '=', 'countries.country_code')
                ->join('states', 'properties.state_code', '=', 'states.state_code')
                ->join('cities', 'properties.city_code', '=', 'cities.city_code')
                ->leftJoin('neighborhoods', 'properties.neighborhood_code', '=', 'neighborhoods.neighborhood_code')
                ->where('properties.creator_id', Auth::user()->id)
                ->get();
            }elseif($auth->has_role(config('app.agencia_role')))
            {
                $properties->select(
                    'properties.id',
                    'properties.slug',
                    'properties.code',
                    'properties.code AS code',
                    'properties.main_photo',
                    'status.name AS statusName',
                    'status.slug AS status',
                    'categories.name AS categoryName',
                    'categories.slug AS category',
                    'zones.name AS zoneName',
                    'zones.slug AS zone',
                    'conditions.name AS conditionName',
                    'conditions.slug AS condition',
                    'stratums.name AS stratum',
                    'properties.exclusive',
                    'properties.featured',
                    'agents.fullname AS agent',
                    'referers.fullname AS referer',
                    'owners.fullname AS owner',
                    'creators.fullname AS creator',
                    'editors.fullname AS editor',
                    'deleters.fullname AS deleter',
                    'properties.antiquity',
                    'countries.country_name AS countryName',
                    'countries.country_slug AS country',
                    'states.state_name AS stateName',
                    'states.state_slug AS state',
                    'cities.city_name AS cityName',
                    'cities.city_slug AS city',
                    'neighborhoods.neighborhood_name AS neighborhoodName',
                    'neighborhoods.neighborhood_slug AS neighborhood',
                    'properties.title',
                    'properties.active',
                    'properties.created_at',
                    'properties.updated_at',
                    'properties.deleted_at'
                )
                ->join('status', 'properties.status_id', '=', 'status.id')
                ->join('categories', 'properties.category_id', '=', 'categories.id')
                ->join('conditions', 'properties.condition_id', '=', 'conditions.id')
                ->join('zones', 'properties.zone_id', '=', 'zones.id')
                ->join('stratums', 'properties.stratum_id', '=', 'stratums.id')
                ->join('users AS agents', 'properties.agent_id', '=', 'agents.id')
                ->leftJoin('users AS referers', 'properties.referer_id', '=', 'referers.id')
                ->leftJoin('users AS owners', 'properties.owner_id', '=', 'owners.id')
                ->join('users AS creators', 'properties.creator_id', '=', 'creators.id')
                ->leftJoin('users AS editors', 'properties.editor_id', '=', 'editors.id')
                ->leftJoin('users AS deleters', 'properties.deleter_id', '=', 'deleters.id')
                ->join('countries', 'properties.country_code', '=', 'countries.country_code')
                ->join('states', 'properties.state_code', '=', 'states.state_code')
                ->join('cities', 'properties.city_code', '=', 'cities.city_code')
                ->leftJoin('neighborhoods', 'properties.neighborhood_code', '=', 'neighborhoods.neighborhood_code')
                ->where('properties.creator_id', Auth::user()->id)
                ->get();
            }elseif($auth->has_role(config('app.constructora_role')))
            {
                $properties->select(
                    'properties.id',
                    'properties.slug',
                    'properties.code',
                    'properties.code AS code',
                    'properties.main_photo',
                    'status.name AS statusName',
                    'status.slug AS status',
                    'categories.name AS categoryName',
                    'categories.slug AS category',
                    'zones.name AS zoneName',
                    'zones.slug AS zone',
                    'conditions.name AS conditionName',
                    'conditions.slug AS condition',
                    'stratums.name AS stratum',
                    'properties.exclusive',
                    'properties.featured',
                    'agents.fullname AS agent',
                    'referers.fullname AS referer',
                    'owners.fullname AS owner',
                    'creators.fullname AS creator',
                    'editors.fullname AS editor',
                    'deleters.fullname AS deleter',
                    'properties.antiquity',
                    'countries.country_name AS countryName',
                    'countries.country_slug AS country',
                    'states.state_name AS stateName',
                    'states.state_slug AS state',
                    'cities.city_name AS cityName',
                    'cities.city_slug AS city',
                    'neighborhoods.neighborhood_name AS neighborhoodName',
                    'neighborhoods.neighborhood_slug AS neighborhood',
                    'properties.title',
                    'properties.active',
                    'properties.created_at',
                    'properties.updated_at',
                    'properties.deleted_at'
                )
                ->join('status', 'properties.status_id', '=', 'status.id')
                ->join('categories', 'properties.category_id', '=', 'categories.id')
                ->join('conditions', 'properties.condition_id', '=', 'conditions.id')
                ->join('zones', 'properties.zone_id', '=', 'zones.id')
                ->join('stratums', 'properties.stratum_id', '=', 'stratums.id')
                ->join('users AS agents', 'properties.agent_id', '=', 'agents.id')
                ->leftJoin('users AS referers', 'properties.referer_id', '=', 'referers.id')
                ->leftJoin('users AS owners', 'properties.owner_id', '=', 'owners.id')
                ->join('users AS creators', 'properties.creator_id', '=', 'creators.id')
                ->leftJoin('users AS editors', 'properties.editor_id', '=', 'editors.id')
                ->leftJoin('users AS deleters', 'properties.deleter_id', '=', 'deleters.id')
                ->join('countries', 'properties.country_code', '=', 'countries.country_code')
                ->join('states', 'properties.state_code', '=', 'states.state_code')
                ->join('cities', 'properties.city_code', '=', 'cities.city_code')
                ->leftJoin('neighborhoods', 'properties.neighborhood_code', '=', 'neighborhoods.neighborhood_code')
                ->where('properties.creator_id', Auth::user()->id)
                ->get();
            }elseif($auth->has_role(config('app.visitante_role')))
            {
                $properties->select(
                    'properties.id',
                    'properties.slug',
                    'properties.code',
                    'properties.code AS code',
                    'properties.main_photo',
                    'status.name AS statusName',
                    'status.slug AS status',
                    'categories.name AS categoryName',
                    'categories.slug AS category',
                    'zones.name AS zoneName',
                    'zones.slug AS zone',
                    'conditions.name AS conditionName',
                    'conditions.slug AS condition',
                    'stratums.name AS stratum',
                    'properties.exclusive',
                    'properties.featured',
                    'agents.fullname AS agent',
                    'referers.fullname AS referer',
                    'owners.fullname AS owner',
                    'creators.fullname AS creator',
                    'editors.fullname AS editor',
                    'deleters.fullname AS deleter',
                    'properties.antiquity',
                    'countries.country_name AS countryName',
                    'countries.country_slug AS country',
                    'states.state_name AS stateName',
                    'states.state_slug AS state',
                    'cities.city_name AS cityName',
                    'cities.city_slug AS city',
                    'neighborhoods.neighborhood_name AS neighborhoodName',
                    'neighborhoods.neighborhood_slug AS neighborhood',
                    'properties.title',
                    'properties.active',
                    'properties.created_at',
                    'properties.updated_at',
                    'properties.deleted_at'
                )
                ->join('status', 'properties.status_id', '=', 'status.id')
                ->join('categories', 'properties.category_id', '=', 'categories.id')
                ->join('conditions', 'properties.condition_id', '=', 'conditions.id')
                ->join('zones', 'properties.zone_id', '=', 'zones.id')
                ->join('stratums', 'properties.stratum_id', '=', 'stratums.id')
                ->join('users AS agents', 'properties.agent_id', '=', 'agents.id')
                ->leftJoin('users AS referers', 'properties.referer_id', '=', 'referers.id')
                ->leftJoin('users AS owners', 'properties.owner_id', '=', 'owners.id')
                ->join('users AS creators', 'properties.creator_id', '=', 'creators.id')
                ->leftJoin('users AS editors', 'properties.editor_id', '=', 'editors.id')
                ->leftJoin('users AS deleters', 'properties.deleter_id', '=', 'deleters.id')
                ->join('countries', 'properties.country_code', '=', 'countries.country_code')
                ->join('states', 'properties.state_code', '=', 'states.state_code')
                ->join('cities', 'properties.city_code', '=', 'cities.city_code')
                ->leftJoin('neighborhoods', 'properties.neighborhood_code', '=', 'neighborhoods.neighborhood_code')
                ->leftJoin('complexes', 'properties.complex_code', '=', 'complexes.complex_code')
                ->where('properties.creator_id', $auth->id)
                ->get();
            }
            return DataTables::of($properties)
            ->addIndexColumn()
            ->addColumn('action', function($property) use ($auth) {
                $actions = '<div class="divAcciones">';
                $actions .= '<a href="'.route("backoffice.property.show", $property).'" data-property="'.$property.'" data-code="'.$property->code.'" data-id="'.$property->id.'" data-slug="'.$property->slug.'" title="Adjuntar" class="dt-button text-black"><i class="material-icons" style="font-size: 15px;">attach_file</i></a>';
                $actions .= '<a href="'.route("backoffice.property.show", $property).'" data-property="'.$property.'" data-code="'.$property->code.'" data-id="'.$property->id.'" data-slug="'.$property->slug.'" title="Mostrar" class="dt-button text-black"><i class="material-icons" style="font-size: 15px;">remove_red_eye</i></a>';
                $actions .= '<a href="'.route("backoffice.property.edit", $property).'" data-property="'.$property.'" data-code="'.$property->code.'" data-slug="'.$property->slug.'" data-id="'.$property->id.'" title="Editar" class="dt-button text-black"><i class="material-icons" style="font-size: 15px;">edit</i></a>';
                $actions .= '<a '.(($property->deleted_at != null) ? 'href="'.route("backoffice.property.restore", $property).'"' : 'javascript:void(0)').' data-title="'.$property->title.'" data-property="'.$property.'" data-code="'.$property->code.'" data-slug="'.$property->slug.'" data-id="'.$property->id.'" data="'.$property.'" data-title="'.$property->title.'" data-agent="'.$property->agent.'" data-main_photo="'.$property->main_photo.'"
                '.(($property->deleted_at == NULL) ? 'class="dt-button text-black" disabled readonly' : 'class="dt-button text-black botonRestaurar"').' data-slug="'.$property->slug.'" data-title="'.$property->title.'" data-agent="'.$property->agent.'" data-main_photo="'.$property->main_photo.'">'.(($property->deleted_at != NULL) ? '<i class="material-icons" style="font-size: 15px;" title="Restaurar">restore</i>' : '<i class="material-icons" style="font-size: 15px;" title="Activo">check</i>').'</a>';
                $actions .= '<a href="javascript:void(0)" data-code="'.$property->code.'" data-property="'.$property.'" data-id="'.$property->id.'" data-slug="'.$property->slug.'" data-title="'.$property->title.'" data-agent="'.$property->agent.'" data-main_photo="'.$property->main_photo.'" title="Eliminar" class="dt-button text-black botonEliminar"><i class="material-icons" style="font-size: 15px;">delete</i></a>';
                $actions .= '</div>';
                return $actions;
            })->rawColumns(['action'])
            ->make(true)
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
        }
        return view('theme.backoffice.pages.property.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function verifyCaptcha(Request $request)
    {
        $token = $request->input('g-recaptcha-response');

        if (!$token) {
            return back()->withErrors(['captcha' => 'reCAPTCHA es obligatorio.']);
        }
        // Verificar el token con Google
        $response = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
            'secret' => env('RECAPTCHA_SECRET_KEY'),
            'response' => $token,
        ]);
        $result = $response->json();
        if (!$result['success'] || $result['score'] < 0.5) {
            return back()->withErrors(['captcha' => 'Fallo la verificación del reCAPTCHA.']);
        }
        // Aquí procesas el formulario si pasa la validación
        return back()->with('success', 'Formulario enviado correctamente.');
    }
    public function search(Request $request, Property $property)
    {
        $this->authorize('search', $property);
        $queryProperty = Property::select('id', 'code', 'slug', 'title', 'sale_price', 'rental_price')
        ->where('active', 'Si');
        if(trim($request->textSearch) != '')
        {
            $queryProperty = $queryProperty->where('id', 'LIKE', '%' .$request->textSearch. '%')
            ->orWhere('code', 'LIKE', '%' .$request->textSearch. '%');
        }
        if(trim($request->textSearch) != '')
        {
            $queryProperty = $queryProperty->where('slug', 'LIKE', '%' .$request->textSearch. '%')
            ->orWhere('title', 'LIKE', '%' .$request->textSearch. '%');
        }
        if(trim($request->category) != '')
        {
            $queryProperty = $queryProperty->join('categories', 'properties.category_id', '=' .$request->category)
            ->orWhere('active', 'Si');
        }
        if(trim($request->service) != '')
        {
            $queryProperty = $queryProperty->join('services', 'properties.service_id', '=' .$request->service)
            ->orWhere('active', 'Si');
        }
        if(trim($request->country) != '')
        {
            $queryProperty = $queryProperty->join('countries', 'properties.country_code', '=' .$request->country)
            ->orWhere('active', 'Si');
        }
        if(trim($request->state) != '')
        {
            $queryProperty = $queryProperty->join('states', 'properties.state_code', '=' .$request->state)
            ->orWhere('active', 'Si');
        }
        if(trim($request->cities) != '')
        {
            $queryProperty = $queryProperty->join('cities', 'properties.city_code', '=' .$request->city)
            ->orWhere('active', 'Si');
        }
        if(trim($request->inspections) != '')
        {
            $queryProperty = $queryProperty->join('inspections', 'properties.inspection_code', '=' .$request->inspection)
            ->orWhere('active', 'Si');
        }
        if(trim($request->neighborhoods) != '')
        {
            $queryProperty = $queryProperty->leftJoin('neighborhoods', 'properties.neighborhood_code', '=' .$request->neighborhood)
            ->orWhere('active', 'Si');
        }
    }

    public function create(Property $property)
    {
        $this->authorize('create', $property);
        return view('theme.backoffice.pages.property.create', [
            'categories' => Category::where('active', 'Si')
            ->orderBy('name', 'ASC')
            ->get(),
            'countries' => Country::where('active', 'Si')
            ->orderBy('country_name', 'ASC')
            ->get(),
            'states' => State::where('active', 'Si')
            ->orderBy('state_name', 'ASC')
            ->get(),
            'cities' => City::where('active', 'Si')
            ->orderBy('city_name', 'ASC')
            ->get(),
            'neighborhoods' => Neighborhood::where('active', 'Si')
            ->orderBy('neighborhood_name', 'ASC')
            ->get(),
            'type_complexes' => TypeComplex::where('active', 'Si')
            ->orderBy('name', 'ASC')
            ->get(),
            'complexes' => Complex::where('active', 'Si')
            ->orderBy('complex_name', 'ASC')
            ->get(),
            'type_directions' => TypeDirection::where('active', 'Si')
            ->orderBy('name', 'ASC')
            ->get(),
            'currencies' => Currency::where('active', 'Si')
            ->orderBy('name', 'ASC')
            ->get(),
            'conditions' => Condition::where('active', 'Si')
            ->orderBy('name', 'ASC')
            ->get(),
            'stratums' => Stratum::where('active', 'Si')
            ->orderBy('id', 'ASC')
            ->get(),
            'status' => Status::where('active', 'Si')
            ->orderBy('name', 'ASC')
            ->get(),
            'zones' => Zone::where('active', 'Si')
            ->orderBy('name', 'ASC')
            ->get(),
            'type_areas' => TypeArea::where('active', 'Si')
            ->orderBy('name', 'ASC')
            ->get(),
            'entities' => Entity::where('active', 'Si')
            ->orderBy('name', 'ASC')
            ->get(),
            'internal_attributes' => InternalAttribute::where('active', 'Si')
            ->orderBy('name', 'ASC')
            ->get(),
            'external_attributes' => ExternalAttribute::where('active', 'Si')
            ->orderBy('name', 'ASC')
            ->get(),
            'industry_attributes' => IndustryAttribute::where('active', 'Si')
            ->orderBy('name', 'ASC')
            ->get(),
            'agents' => User::withTrashed()->orderBy('fullname', 'ASC')->get(),
            'referes' => User::withTrashed()->orderBy('fullname', 'ASC')->get(),
            'owners' => User::withTrashed()->orderBy('fullname', 'ASC')->get(),
            'tenants' => User::withTrashed()->orderBy('fullname', 'ASC')->get(),
            'debtors' => User::withTrashed()->orderBy('fullname', 'ASC')->get(),
            'id' => Property::latest('id')->value('id'),
            'code' => Property::orderBy('code', 'desc')->value('code'),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, Property $property)
    {
        $property = $property->store($request);
        if($request->hasFile('main_document'))
        {
            $document = $request->file('main_document');
            $code = $property->code;
            $nameDocument = $code.'.'.$document->getClientOriginalExtension();
            $routeImageDocument = 'properties/documents/'.$code.'/'.'main/';
            $document->move($routeImageDocument, $nameDocument);
            $property->main_document = $nameDocument;
        }
        if($request->hasFile('documents'))
        {
            $count = 0;
            foreach($request->file('documents') as $document)
            {
                $count = $count + 1;
                $code = $property->code;
                $nameDocuments = $code.'-'.$count.'.'.$document->getClientOriginalExtension();
                $routeImageDocuments = 'properties/documents/'.$code.'/'.'others/';
                $document->move($routeImageDocuments, $nameDocuments);
                $property->documents = $nameDocuments;
            }
        }
        if($request->hasFile('main_photo'))
        {
            $photo = $request->file('main_photo');
            $namePhoto = $property->code.'.jpg';
            $code = $property->code;
            $routeImagePhoto = 'properties/photos/'.$code.'/'.'main/';
            $propertyPhoto = $photo->move($routeImagePhoto, $namePhoto);
            Image::make($propertyPhoto)->resize(1024, null, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            })->insert(public_path('images/watermarks/MarcaAgua.png'), 'bottom-right', 5, 5)
            ->encode('jpg', 100)
            ->save($propertyPhoto);
            $property->main_photo = $namePhoto;
        }
        if($request->hasFile('photos'))
        {
            $photoNames = [];
            $count = 0;
            foreach($request->file('photos') as $photo)
            {
                $count = $count + 1;
                $namePhotos = $property->code.'-'.$count.'.'.'jpg';
                $code = $property->code;
                $routeImagePhotos = 'properties/photos/'.$code.'/'.'others/';
                $propertyPhotos = $photo->move($routeImagePhotos, $namePhotos);
                Image::make($propertyPhotos)->resize(1024, null, function ($constraint) {
                    $constraint->aspectRatio();
                    $constraint->upsize();
                })->insert(public_path('images/watermarks/MarcaAgua.png'), 'bottom-right', 5, 5)
                ->encode('jpg', 100)
                ->save($propertyPhotos);
                $photoNames[] = $namePhotos;
            }
            $property->photos = $photoNames;
        }
        if($request->hasFile('main_plan'))
        {
            $plan = $request->file('main_plan');
            $namePlan = $property->code.'.jpg';
            $code = $property->code;
            $routeImagePlan = 'properties/plans/'.$code.'/'.'main/';
            $propertyPlan = $plan->move($routeImagePlan, $namePlan);
            Image::make($propertyPlan)->resize(1024, null, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            })->text(date('Y').' www.consultamisinmuebles.com', 500, 200, function($font) {
                $font->size(70);
                $font->color('#ffffff');
                $font->align('center');
                $font->valign('bottom');
            })->insert(public_path('images/watermarks/MarcaAgua.png'), 'bottom-right', 5, 5)
            ->encode('jpg', 100)
            ->save($propertyPlan);
            $property->main_plan = $namePlan;
        }
        if($request->hasFile('plans'))
        {
            $count = 0;
            foreach($request->file('plans') as $plan)
            {
                $count = $count + 1;
                $namePlans = $property->code.'-'.$count.'.'.'jpg';
                $code = $property->code;
                $routeImagePlans = 'properties/plans/'.$code.'/'.'others/';
                $propertyPlans = $plan->move($routeImagePlans, $namePlans);
                Image::make($propertyPlans)->resize(1024, null, function ($constraint) {
                    $constraint->aspectRatio();
                    $constraint->upsize();
                })->text(date('Y').' www.consultamisinmuebles.com', 500, 200, function($font) {
                    $font->size(70);
                    $font->color('#ffffff');
                    $font->align('center');
                    $font->valign('bottom');
                })->insert(public_path('images/watermarks/MarcaAgua.png'), 'bottom-right', 5, 5)
                ->encode('jpg', 100)
                ->save($propertyPlans);
                $property->plans = $namePlans;
            }
        }
        if($request->hasFile('main_video'))
        {
            $video = $request->file('main_video');
            $code = $property->code;
            $nameVideo = $code.'.'.$video->getClientOriginalExtension();
            $routeImageVideo = 'properties/videos/'.$code.'/'.'main/';
            $video->move($routeImageVideo, $nameVideo);
            $property->main_video = $nameVideo;
        }
        if($request->hasFile('videos'))
        {
            $count = 0;
            foreach($request->file('videos') as $video)
            {
                $count = $count + 1;
                $code = $property->code;
                $nameVideos = $code.'-'.$count.'.'.$video->getClientOriginalExtension();
                $routeImageVideos = 'properties/videos/'.$code.'/'.'others/';
                $video->move($routeImageVideos, $nameVideos);
                $property->videos = $nameVideos;
            }
        }
        if($request->hasFile('main_audio'))
        {
            $audio = $request->file('main_audio');
            $code = $property->code;
            $nameAudio = $code.'.'.$audio->getClientOriginalExtension();
            $routeImageAudio = 'properties/audios/'.$code.'/'.'main/';
            $audio->move($routeImageAudio, $nameAudio);
            $property->main_audio = $nameAudio;
        }
        if($request->hasFile('audios'))
        {
            $count = 0;
            foreach($request->file('audios') as $audio)
            {
                $count = $count + 1;
                $code = $property->code;
                $nameAudios = $code.'-'.$count.'.'.$audio->getClientOriginalExtension();
                $routeImageAudios = 'properties/audios/'.$code.'/'.'others/';
                $audio->move($routeImageAudios, $nameAudios);
                $property->audios = $nameAudios;
            }
        }
        $ultimoId = $property->max('id') ?? 0;
        $property->code = $ultimoId + 1;
        $property->address = $property->type_direction->name.' '.$property->complement.' # '.$property->numeral.'-'.$property->stripe.' '.$property->additional.' Barrio '.$property->neighborhood->neighborhood_name.' en '.$property->city->city_name.', '.$property->state->state_name.' - '.$property->country->country_name;
        $property->neighborhood_code = $property->neighborhood_code;
        $property->neighborhood_id  = $property->neighborhood->id;
        $property->title = $property->status->name.' '.$property->category->name.' en el Barrio '.$property->neighborhood->neighborhood_name.(($property->type_complex_id != NULL)? ' en '. $property->type_complex->name.' '.$property->complex->complex_name:'').' en '.$property->city->city_name.', '.$property->state->state_name.' de '.$property->country->country_name;
        $property->subtitle = 'Agente Inmobiliario '.$property->agent->fullname;
        $property->slug = Str::slug('codigo '.$property->code.' '.$property->status->name.' '.$property->category->name.' en el Barrio '.$property->neighborhood->neighborhood_name.' en '.$property->city->city_name.', '.$property->state->state_name.' - '.$property->country->country_name);
        $property->creator_id = Auth::user()->id;
        $barcode = new BarcodeGeneratorPNG();
        $barcodecreated = $property->id.$property->slug.$property->code.$property->exclusive.$property->status_id.$property->condition_id.$property->category_id.$property->zone_id.$property->agent_id;
        $image = $barcode->getBarcode($barcodecreated, $barcode::TYPE_CODE_128);
        $image = Image::make($image)->resize(null, 300, function ($constraint) {
            $constraint->aspectRatio();
            $constraint->upsize();
        });
        $image->save(public_path('properties/codes/barcodes/'.$barcodecreated.'.png'));
        $property->barcode = $barcodecreated.'.png';
        $agentSlug = Str::slug($property->agent->name); // Transforma el nombre del agente a slug
        $qrcodeUrl = url('detalle-de-agente/' . $agentSlug);
        $qrcodecreated = $property->id.$property->slug.$property->code.$property->status_id.$property->condition_id.$property->exclusive.$property->category_id.$property->zone_id.$property->agent_id;
        QrCode::size(200)->format('png')->generate($qrcodeUrl, public_path('properties/codes/qrcodes/'.$qrcodecreated.'.png'));
        $property->qrcode = $qrcodecreated.'.png';
        $property->save();
        alert()->success('Éxito','El inmueble con código '.$request->code.' se ha creado!.');
        event(new PropertyPublished("consultamisinmuebles@gmail.com"));
        return redirect()->route('backoffice.property.show', $property);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Property  $property
     * @return \Illuminate\Http\Response
     */
    public function show(Property $property)
    {
        $this->authorize('view', $property);
        // $view = (isset($_GET['view'])) ? $_GET['view'] : null;
        //return view($property->property_show($view), [
        return view('theme.backoffice.pages.property.show', [
            'property' => Property::withTrashed()->find($property->id),
            'internal_attributes' => InternalAttribute::where('active', 'Si')
            ->orderBy('name', 'ASC')
            ->get(),
            'external_attributes' => ExternalAttribute::where('active', 'Si')
            ->orderBy('name', 'ASC')
            ->get(),
            'industry_attributes' => IndustryAttribute::where('active', 'Si')
            ->orderBy('name', 'ASC')
            ->get(),
            'entities' => Entity::where('active', 'Si')
            ->orderBy('name', 'ASC')
            ->get(),
            'complexes' => Complex::where('active', 'Si')
            ->orderBy('complex_name', 'ASC')
            ->get(),
            'agente' => Property::where('agent_id', $property->agent_id)
            ->get(),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Property  $property
     * @return \Illuminate\Http\Response
     */
    public function edit(Property $property)
    {
        $this->authorize('update', $property);
        return view('theme.backoffice.pages.property.edit', [
            'property' => $property,
            'categories' => Category::where('active', 'Si')
            ->orderBy('name', 'ASC')
            ->get(),
            'countries' => Country::where('active', 'Si')
            ->orderBy('country_name', 'ASC')
            ->get(),
            'states' => State::where('active', 'Si')
            ->orderBy('state_name', 'ASC')
            ->get(),
            'cities' => City::where('active', 'Si')
            ->orderBy('city_name', 'ASC')
            ->get(),
            'neighborhoods' => Neighborhood::where('active', 'Si')
            ->orderBy('neighborhood_name', 'ASC')
            ->get(),
            'currencies' => Currency::where('active', 'Si')
            ->orderBy('name', 'ASC')
            ->get(),
            'conditions' => Condition::where('active', 'Si')
            ->orderBy('name', 'ASC')
            ->get(),
            'stratums' => Stratum::where('active', 'Si')
            ->orderBy('id', 'ASC')
            ->get(),
            'status' => Status::where('active', 'Si')
            ->orderBy('name', 'ASC')
            ->get(),
            'zones' => Zone::where('active', 'Si')
            ->orderBy('name', 'ASC')
            ->get(),
            'type_directions' => TypeDirection::where('active', 'Si')
            ->orderBy('name', 'ASC')
            ->get(),
            'type_complexes' => TypeComplex::where('active', 'Si')
            ->orderBy('name', 'ASC')
            ->get(),
            'complexes' => Complex::where('active', 'Si')
            ->orderBy('complex_name', 'ASC')
            ->get(),
            'type_areas' => TypeArea::where('active', 'Si')
            ->orderBy('name', 'ASC')
            ->get(),
            'entities' => Entity::where('active', 'Si')
            ->orderBy('name', 'ASC')
            ->get(),
            'internal_attributes' => InternalAttribute::where('active', 'Si')
            ->orderBy('name', 'ASC')
            ->get(),
            'external_attributes' => ExternalAttribute::where('active', 'Si')
            ->orderBy('name', 'ASC')
            ->get(),
            'industry_attributes' => IndustryAttribute::where('active', 'Si')
            ->orderBy('name', 'ASC')
            ->get(),
            'agents' => User::withTrashed()->orderBy('fullname', 'ASC')->get(),
            'referers' => User::withTrashed()->orderBy('fullname', 'ASC')->get(),
            'owners' => User::withTrashed()->orderBy('fullname', 'ASC')->get(),
            'tenants' => User::withTrashed()->orderBy('fullname', 'ASC')->get(),
            'debtors' => User::withTrashed()->orderBy('fullname', 'ASC')->get(),
            'id' => Property::orderBy('id', 'desc')->value('id'),
            'code' => Property::orderBy('code', 'desc')->value('code'),
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Property  $property
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Property $property)
    {
        $property->my_update($request);
        if($request->hasFile('main_document'))
        {
            $document = $request->file('main_document');
            $code = $property->code;
            $nameDocument = $code.'.'.$document->getClientOriginalExtension();
            $routeImageDocument = 'properties/documents/'.$code.'/'.'main/';
            $document->move($routeImageDocument, $nameDocument);
            $property->main_document = $nameDocument;
        }
        if($request->hasFile('documents'))
        {
            $count = 1;
            $documents = $request->file('documents');
            foreach($documents as $document)
            {
                $code = $property->code;
                $nameDocuments =strtolower($code.'-'.$count.'.'.$document->getClientOriginalExtension());
                $routeImageDocuments = 'properties/documents/'.$code.'/'.'others/';
                $document->move($routeImageDocuments, $nameDocuments);
                $commaSeparate[] = implode(',',array($nameDocuments));
                $property->documents = $commaSeparate;
                $count = $count + 1;
            }
        }
        if($request->hasFile('main_photo'))
        {
            $photo = $request->file('main_photo');
            $namePhoto = $property->code.'.jpg';
            $code = $property->code;
            $routeImagePhoto = 'properties/photos/'.$code.'/'.'main/';
            $propertyPhoto = $photo->move($routeImagePhoto, $namePhoto);
            Image::make($propertyPhoto)
            ->resize(1024, null, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            })->insert(public_path('images/watermarks/MarcaAgua.png'), 'bottom-right', 5, 5)
            ->encode('jpg', 100)
            ->save($propertyPhoto);
            $property->main_photo = $namePhoto;
        }
        if($request->hasFile('photos'))
        {
            $existingPhotos = $property->photos;
            if (!is_array($existingPhotos)) {
                $existingPhotos = @unserialize($existingPhotos);
                if ($existingPhotos === false && is_string($property->photos)) {
                    $existingPhotos = array_values(array_filter(explode(',', $property->photos)));
                }
                if (!is_array($existingPhotos)) {
                    $existingPhotos = [];
                }
            }
            $count = count($existingPhotos);
            $photos = $request->file('photos');
            foreach($photos as $photo)
            {
                $count = $count + 1;
                $code = $property->code;
                $namePhotos = strtolower($code.'-'.$count.'.'.$photo->getClientOriginalExtension());
                $routeImagePhotos = 'properties/photos/'.$code.'/'.'others/';
                $propertyPhotos = $photo->move($routeImagePhotos, $namePhotos);
                Image::make($propertyPhotos)
                ->resize(1024, null, function ($constraint) {
                    $constraint->aspectRatio();
                    $constraint->upsize();
                })
                ->insert(public_path('images/watermarks/MarcaAgua.png'), 'bottom-right', 5, 5)
                ->encode('jpg', 100)
                ->save($propertyPhotos);
                $existingPhotos[] = $namePhotos;
            }
            $property->photos = $existingPhotos;
        }
        if($request->hasFile('main_plan'))
        {
            $plan = $request->file('main_plan');
            $namePlan = $property->code.'.jpg';
            $code = $property->code;
            $routeImagePlan = 'properties/plans/'.$code.'/'.'main/';
            $propertyPlan = $plan->move($routeImagePlan, $namePlan);
            Image::make($propertyPlan)->resize(1024, null, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            })->text(date('Y').' www.consultamisinmuebles.com', 500, 200, function($font) {
                $font->size(70);
                $font->color('#ffffff');
                $font->align('center');
                $font->valign('bottom');
            })->insert(public_path('images/watermarks/MarcaAgua.png'), 'bottom-right', 5, 5)
            ->encode('jpg', 100)
            ->save($propertyPlan);
            $property->main_plan = $namePlan;
        }
        if($request->hasFile('plans'))
        {
            $count = 0;
            foreach($request->file('plans') as $plan)
            {
                $count = $count + 1;
                $namePlans = $property->code.'-'.$count.'.'.'jpg';
                $code = $property->code;
                $routeImagePlans = 'properties/plans/'.$code.'/'.'others/';
                $propertyPlans = $plan->move($routeImagePlans, $namePlans);
                Image::make($propertyPlans)->resize(1024, null, function ($constraint) {
                    $constraint->aspectRatio();
                    $constraint->upsize();
                })->text(date('Y').' www.consultamisinmuebles.com', 500, 200, function($font) {
                    $font->size(70);
                    $font->color('#ffffff');
                    $font->align('center');
                    $font->valign('bottom');
                })->insert(public_path('images/watermarks/MarcaAgua.png'), 'bottom-right', 5, 5)
                ->encode('jpg', 100)
                ->save($propertyPlans);
                $property->plans = $namePlans;
            }
        }
        if($request->hasFile('main_video'))
        {
            $video = $request->file('main_video');
            $code = $property->code;
            $nameVideo = $code.'.'.$video->getClientOriginalExtension();
            $routeImageVideo = 'properties/videos/'.$code.'/'.'main/';
            $video->move($routeImageVideo, $nameVideo);
            $property->main_video = $nameVideo;
        }
        if($request->hasFile('videos'))
        {
            $count = 0;
            foreach($request->file('videos') as $video)
            {
                $count = $count + 1;
                $code = $property->code;
                $nameVideos = $code.'-'.$count.'.'.$video->getClientOriginalExtension();
                $routeImageVideos = 'properties/videos/'.$code.'/'.'others/';
                $video->move($routeImageVideos, $nameVideos);
                $property->videos = $nameVideos;
            }
        }
        if($request->hasFile('main_audio'))
        {
            $audio = $request->file('main_audio');
            $code = $property->code;
            $nameAudio = $code.'.'.$audio->getClientOriginalExtension();
            $routeImageAudio = 'properties/audios/'.$code.'/'.'main/';
            $audio->move($routeImageAudio, $nameAudio);
            $property->main_audio = $nameAudio;
        }
        if($request->hasFile('audios'))
        {
            $count = 0;
            foreach($request->file('audios') as $audio)
            {
                $count = $count + 1;
                $code = $property->code;
                $nameAudios = $code.'-'.$count.'.'.$audio->getClientOriginalExtension();
                $routeImageAudios = 'properties/audios/'.$code.'/'.'others/';
                $audio->move($routeImageAudios, $nameAudios);
                $property->audios = $nameAudios;
            }
        }
        $property->address = $property->type_direction->name.' '.$property->complement.' # '.$property->numeral.'-'.$property->stripe.' '.$property->additional.' Barrio '.$property->neighborhood->neighborhood_name.' en '.$property->city->city_name.', '.$property->state->state_name.' - '.$property->country->country_name;
        //$property->title = $property->status->name.' '.$property->category->name.' en el Barrio '.$property->neighborhood->neighborhood_name.' en '.$property->city->city_name.', '.$property->state->state_name.' de '.$property->country->country_name;
        $property->neighborhood_code = $property->neighborhood_code;
        $property->neighborhood_id  = $property->neighborhood->id;
        $property->title = $property->status->name.' '.$property->category->name.' en el Barrio '.$property->neighborhood->neighborhood_name.(!is_null($property->type_complex_id)? ' en '. $property->type_complex->name.' '.$property->complex->complex_name:'').' en '.$property->city->city_name.', '.$property->state->state_name.' de '.$property->country->country_name;
        $property->subtitle = 'Agente Inmobiliario '.$property->agent->fullname;
        $property->editor_id = Auth::user()->id;
        $property->slug = Str::slug('codigo '.$property->code.' '.$property->status->name.' '.$property->category->name.' en el Barrio '.$property->neighborhood->neighborhood_name.' en '.$property->city->city_name.', '.$property->state->state_name.' - '.$property->country->country_name);
        $barcode = new BarcodeGeneratorPNG();
        $barcodecreated = $property->id.$property->slug.$property->code.$property->exclusive.$property->status_id.$property->condition_id.$property->category_id.$property->zone_id.$property->agent_id;
        $image = $barcode->getBarcode($barcodecreated, $barcode::TYPE_CODE_128);
        $image = Image::make($image)->resize(null, 300, function ($constraint) {
            $constraint->aspectRatio();
            $constraint->upsize();
        });
        $image->save(public_path('properties/codes/barcodes/'.$barcodecreated.'.png'));
        $property->barcode = $barcodecreated.'.png';
        $agentSlug = Str::slug($property->agent->name); // Transforma el nombre del agente a slug
        $qrcodeUrl = url('detalle-de-agente/' . $agentSlug);
        $qrcodecreated = $property->id.$property->slug.$property->code.$property->status_id.$property->condition_id.$property->exclusive.$property->category_id.$property->zone_id.$property->agent_id;
        QrCode::size(200)->format('png')->generate($qrcodeUrl, public_path('properties/codes/qrcodes/'.$qrcodecreated.'.png'));
        $property->qrcode = $qrcodecreated.'.png';
        $property->description = strval($property->description);
        $property->update();
        event(new PropertyUpdated("consultamisinmuebles@gmail.com"));
        alert()->success('Éxito','El inmueble se ha actualizado.');
        return redirect()->route('backoffice.property.show', $property);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Property  $property
     * @return \Illuminate\Http\Response
     */
    public function destroy(Property $property)
    {
        $this->authorize('delete', $property);
        $property->active = 'No';
        $property->deleter_id = Auth::user()->id;
        $property->update();
        $property->delete();
        Mail::to('consultamisinmuebles@gmail.com')->send(new AlertaInmuebleEliminado($property));
        return response()->json(['success' => true, 'message' => "Inmueble Eliminado exitosamente."], 200);
    }

    public function restore($property)
    {
        Property::where('slug', $property)->withTrashed()->restore();
        Property::where('slug', $property)->update([
            'active' => 'Si',
            'deleted_at' => NULL,
            'deleter_id' => NULL,
        ]);
        Mail::to('consultamisinmuebles@gmail.com')->send(new AlertaInmuebleRestaurado($property));
        return response()->json(['success' => true, 'message' => "Inmueble restaurado exitosamente."], 200);;
    }

    public function forcedelete(Property $property)
    {
        $this->authorize('force-delete', $property);
    }

    public function print(Property $property)
    {
        //
    }

    public function generatePdf(Property $property, User $user, Agency $cmi, Index $index)
	{
		$pdf = Pdf::loadView('theme.backoffice.pages.property.catalog', compact(['property','user','cmi','index']))
		->setPaper('legal', 'portrait')
		->setOption('margin-top', 1)
		->setOption('margin-right', 1)
		->setOption('margin-bottom', 1)
		->setOption('margin-left', 1);
		$pdf->render();
		return $pdf->stream('Inmueble de Consulta Mis Inmuebles S.A.S. - '.ucfirst('Código: '.$property->code.'.pdf'));
	}

	public function listPdfs(Property $property, User $user)
	{
		$users = User::where('active', 'Si')->get();
		$pdf = Pdf::loadView('theme.backoffice.pages.property.catalogs', compact(['property','user']))
		->setPaper('A4', 'landscape')
		->setOption('margin-top', 1)
		->setOption('margin-right', 1)
		->setOption('margin-bottom', 1)
		->setOption('margin-left', 1);
		return $pdf->download('Catálogo-'.date('Y-m-d').'.pdf');
	}

    public function export(Request $request, User $user, Property $property)
    {
        $this->authorize('export', $property);
        return Excel::download(new PropertyExport, 'Inmuebles.xlsx');
        return redirect()->route('backoffice.property.index');
        alert('Éxito','Inmuebles exportados','success');
    }

    public function import(Request $request, User $user, Property $property)
    {
        $this->authorize('import', $property);
        return view('theme.backoffice.pages.property.import');
    }

    public function make_import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        Excel::import(new PropertyImport, $request->file('excel'));
        return redirect()->route('backoffice.property.index');
        alert('Éxito','Inmuebles importados','success');
    }

    public function states($country_id)
    {
      $country_id = State::where('country_code', $country_id)->orderBy("state_name")->get();
      return $country_id;
    }

    public function cities($state_id)
    {
      $state_id = City::where('state_code', $state_id)->orderBy("city_name")->get();
      return $state_id;
    }

    public function neighborhoods($city_id)
    {
      $city_id = Neighborhood::where('city_code', $city_id)->orderBy("neighborhood_name")->get();
      return $city_id;
    }

    public function complexes($neighborhood_id)
    {
      $neighborhood_id = Complex::where('neighborhood_code', $neighborhood_id)->orderBy("complex_name")->get();
      return $neighborhood_id;
    }
/*
    public function postStar (Request $request, Property $property)
    {
        $rating = new Rating;
        $rating->user_id = Auth::id();
        $rating->rating = $request->input('star');
        $post->ratings()->save($rating);
        return redirect()->back();
  }
*/
}
