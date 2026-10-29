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
use Google\Service\Analytics;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Spatie\Analytics\Period;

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
        ->leftJoin('status', 'properties.status_id', '=', 'status.id')
        ->leftJoin('categories', 'properties.category_id', '=', 'categories.id')
        ->leftJoin('conditions', 'properties.condition_id', '=', 'conditions.id')
        ->leftJoin('zones', 'properties.zone_id', '=', 'zones.id')
        ->leftJoin('stratums', 'properties.stratum_id', '=', 'stratums.id')
        ->join('users', 'properties.agent_id', '=', 'users.id')
        ->leftJoin('countries', 'properties.country_code', '=', 'countries.country_code')
        ->leftJoin('states', 'properties.state_code', '=', 'states.state_code')
        ->leftJoin('cities', 'properties.city_code', '=', 'cities.city_code')
        ->leftJoin('neighborhoods', 'properties.neighborhood_id', '=', 'neighborhoods.id')
        ->get();

        return view('theme.frontoffice.pages.index', [
            'properties' => $properties,
        ]);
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
                ->leftJoin('status', 'properties.status_id', '=', 'status.id')
                ->leftJoin('categories', 'properties.category_id', '=', 'categories.id')
                ->leftJoin('conditions', 'properties.condition_id', '=', 'conditions.id')
                ->leftJoin('zones', 'properties.zone_id', '=', 'zones.id')
                ->leftJoin('stratums', 'properties.stratum_id', '=', 'stratums.id')
                ->leftJoin('users AS agents', 'properties.agent_id', '=', 'agents.id')
                ->leftJoin('users AS referers', 'properties.referer_id', '=', 'referers.id')
                ->leftJoin('users AS owners', 'properties.owner_id', '=', 'owners.id')
                ->leftJoin('users AS creators', 'properties.creator_id', '=', 'creators.id')
                ->leftJoin('users AS editors', 'properties.editor_id', '=', 'editors.id')
                ->leftJoin('users AS deleters', 'properties.deleter_id', '=', 'deleters.id')
                ->leftJoin('countries', 'properties.country_code', '=', 'countries.country_code')
                ->leftJoin('states', 'properties.state_code', '=', 'states.state_code')
                ->leftJoin('cities', 'properties.city_code', '=', 'cities.city_code');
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
                ->leftJoin('status', 'properties.status_id', '=', 'status.id')
                ->leftJoin('categories', 'properties.category_id', '=', 'categories.id')
                ->leftJoin('conditions', 'properties.condition_id', '=', 'conditions.id')
                ->leftJoin('zones', 'properties.zone_id', '=', 'zones.id')
                ->leftJoin('stratums', 'properties.stratum_id', '=', 'stratums.id')
                ->leftJoin('users AS agents', 'properties.agent_id', '=', 'agents.id')
                ->leftJoin('users AS referers', 'properties.referer_id', '=', 'referers.id')
                ->leftJoin('users AS owners', 'properties.owner_id', '=', 'owners.id')
                ->leftJoin('users AS creators', 'properties.creator_id', '=', 'creators.id')
                ->leftJoin('users AS editors', 'properties.editor_id', '=', 'editors.id')
                ->leftJoin('users AS deleters', 'properties.deleter_id', '=', 'deleters.id')
                ->leftJoin('countries', 'properties.country_code', '=', 'countries.country_code')
                ->leftJoin('states', 'properties.state_code', '=', 'states.state_code')
                ->leftJoin('cities', 'properties.city_code', '=', 'cities.city_code')
                ->leftJoin('neighborhoods', 'properties.neighborhood_code', '=', 'neighborhoods.neighborhood_code')
                ->where('properties.creator_id', $auth->id);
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
                ->leftJoin('status', 'properties.status_id', '=', 'status.id')
                ->leftJoin('categories', 'properties.category_id', '=', 'categories.id')
                ->leftJoin('conditions', 'properties.condition_id', '=', 'conditions.id')
                ->leftJoin('zones', 'properties.zone_id', '=', 'zones.id')
                ->leftJoin('stratums', 'properties.stratum_id', '=', 'stratums.id')
                ->leftJoin('users AS agents', 'properties.agent_id', '=', 'agents.id')
                ->leftJoin('users AS referers', 'properties.referer_id', '=', 'referers.id')
                ->leftJoin('users AS owners', 'properties.owner_id', '=', 'owners.id')
                ->leftJoin('users AS creators', 'properties.creator_id', '=', 'creators.id')
                ->leftJoin('users AS editors', 'properties.editor_id', '=', 'editors.id')
                ->leftJoin('users AS deleters', 'properties.deleter_id', '=', 'deleters.id')
                ->leftJoin('countries', 'properties.country_code', '=', 'countries.country_code')
                ->leftJoin('states', 'properties.state_code', '=', 'states.state_code')
                ->leftJoin('cities', 'properties.city_code', '=', 'cities.city_code')
                ->leftJoin('neighborhoods', 'properties.neighborhood_code', '=', 'neighborhoods.neighborhood_code')
                ->where('properties.creator_id', Auth::user()->id)
                ;}elseif($auth->has_role(config('app.cliente_role')))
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
                ->leftJoin('status', 'properties.status_id', '=', 'status.id')
                ->leftJoin('categories', 'properties.category_id', '=', 'categories.id')
                ->leftJoin('conditions', 'properties.condition_id', '=', 'conditions.id')
                ->leftJoin('zones', 'properties.zone_id', '=', 'zones.id')
                ->leftJoin('stratums', 'properties.stratum_id', '=', 'stratums.id')
                ->leftJoin('users AS agents', 'properties.agent_id', '=', 'agents.id')
                ->leftJoin('users AS referers', 'properties.referer_id', '=', 'referers.id')
                ->leftJoin('users AS owners', 'properties.owner_id', '=', 'owners.id')
                ->leftJoin('users AS creators', 'properties.creator_id', '=', 'creators.id')
                ->leftJoin('users AS editors', 'properties.editor_id', '=', 'editors.id')
                ->leftJoin('users AS deleters', 'properties.deleter_id', '=', 'deleters.id')
                ->leftJoin('countries', 'properties.country_code', '=', 'countries.country_code')
                ->leftJoin('states', 'properties.state_code', '=', 'states.state_code')
                ->leftJoin('cities', 'properties.city_code', '=', 'cities.city_code')
                ->leftJoin('neighborhoods', 'properties.neighborhood_code', '=', 'neighborhoods.neighborhood_code')
                ->where('properties.creator_id', Auth::user()->id)
                ;}elseif($auth->has_role(config('app.referente_role')))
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
                ->leftJoin('status', 'properties.status_id', '=', 'status.id')
                ->leftJoin('categories', 'properties.category_id', '=', 'categories.id')
                ->leftJoin('conditions', 'properties.condition_id', '=', 'conditions.id')
                ->leftJoin('zones', 'properties.zone_id', '=', 'zones.id')
                ->leftJoin('stratums', 'properties.stratum_id', '=', 'stratums.id')
                ->leftJoin('users AS agents', 'properties.agent_id', '=', 'agents.id')
                ->leftJoin('users AS referers', 'properties.referer_id', '=', 'referers.id')
                ->leftJoin('users AS owners', 'properties.owner_id', '=', 'owners.id')
                ->leftJoin('users AS creators', 'properties.creator_id', '=', 'creators.id')
                ->leftJoin('users AS editors', 'properties.editor_id', '=', 'editors.id')
                ->leftJoin('users AS deleters', 'properties.deleter_id', '=', 'deleters.id')
                ->leftJoin('countries', 'properties.country_code', '=', 'countries.country_code')
                ->leftJoin('states', 'properties.state_code', '=', 'states.state_code')
                ->leftJoin('cities', 'properties.city_code', '=', 'cities.city_code')
                ->leftJoin('neighborhoods', 'properties.neighborhood_code', '=', 'neighborhoods.neighborhood_code')
                ->where('properties.creator_id', Auth::user()->id)
                ;}elseif($auth->has_role(config('app.propietario_role')))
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
                ->leftJoin('status', 'properties.status_id', '=', 'status.id')
                ->leftJoin('categories', 'properties.category_id', '=', 'categories.id')
                ->leftJoin('conditions', 'properties.condition_id', '=', 'conditions.id')
                ->leftJoin('zones', 'properties.zone_id', '=', 'zones.id')
                ->leftJoin('stratums', 'properties.stratum_id', '=', 'stratums.id')
                ->leftJoin('users AS agents', 'properties.agent_id', '=', 'agents.id')
                ->leftJoin('users AS referers', 'properties.referer_id', '=', 'referers.id')
                ->leftJoin('users AS owners', 'properties.owner_id', '=', 'owners.id')
                ->leftJoin('users AS creators', 'properties.creator_id', '=', 'creators.id')
                ->leftJoin('users AS editors', 'properties.editor_id', '=', 'editors.id')
                ->leftJoin('users AS deleters', 'properties.deleter_id', '=', 'deleters.id')
                ->leftJoin('countries', 'properties.country_code', '=', 'countries.country_code')
                ->leftJoin('states', 'properties.state_code', '=', 'states.state_code')
                ->leftJoin('cities', 'properties.city_code', '=', 'cities.city_code')
                ->leftJoin('neighborhoods', 'properties.neighborhood_code', '=', 'neighborhoods.neighborhood_code')
                ->where('properties.creator_id', Auth::user()->id)
                ;}elseif($auth->has_role(config('app.vendedor_role')))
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
                ->leftJoin('status', 'properties.status_id', '=', 'status.id')
                ->leftJoin('categories', 'properties.category_id', '=', 'categories.id')
                ->leftJoin('conditions', 'properties.condition_id', '=', 'conditions.id')
                ->leftJoin('zones', 'properties.zone_id', '=', 'zones.id')
                ->leftJoin('stratums', 'properties.stratum_id', '=', 'stratums.id')
                ->leftJoin('users AS agents', 'properties.agent_id', '=', 'agents.id')
                ->leftJoin('users AS referers', 'properties.referer_id', '=', 'referers.id')
                ->leftJoin('users AS owners', 'properties.owner_id', '=', 'owners.id')
                ->leftJoin('users AS creators', 'properties.creator_id', '=', 'creators.id')
                ->leftJoin('users AS editors', 'properties.editor_id', '=', 'editors.id')
                ->leftJoin('users AS deleters', 'properties.deleter_id', '=', 'deleters.id')
                ->leftJoin('countries', 'properties.country_code', '=', 'countries.country_code')
                ->leftJoin('states', 'properties.state_code', '=', 'states.state_code')
                ->leftJoin('cities', 'properties.city_code', '=', 'cities.city_code')
                ->leftJoin('neighborhoods', 'properties.neighborhood_code', '=', 'neighborhoods.neighborhood_code')
                ->where('properties.creator_id', Auth::user()->id)
                ;}elseif($auth->has_role(config('app.comprador_role')))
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
                ->leftJoin('status', 'properties.status_id', '=', 'status.id')
                ->leftJoin('categories', 'properties.category_id', '=', 'categories.id')
                ->leftJoin('conditions', 'properties.condition_id', '=', 'conditions.id')
                ->leftJoin('zones', 'properties.zone_id', '=', 'zones.id')
                ->leftJoin('stratums', 'properties.stratum_id', '=', 'stratums.id')
                ->leftJoin('users AS agents', 'properties.agent_id', '=', 'agents.id')
                ->leftJoin('users AS referers', 'properties.referer_id', '=', 'referers.id')
                ->leftJoin('users AS owners', 'properties.owner_id', '=', 'owners.id')
                ->leftJoin('users AS creators', 'properties.creator_id', '=', 'creators.id')
                ->leftJoin('users AS editors', 'properties.editor_id', '=', 'editors.id')
                ->leftJoin('users AS deleters', 'properties.deleter_id', '=', 'deleters.id')
                ->leftJoin('countries', 'properties.country_code', '=', 'countries.country_code')
                ->leftJoin('states', 'properties.state_code', '=', 'states.state_code')
                ->leftJoin('cities', 'properties.city_code', '=', 'cities.city_code')
                ->leftJoin('neighborhoods', 'properties.neighborhood_code', '=', 'neighborhoods.neighborhood_code')
                ->where('properties.creator_id', Auth::user()->id)
                ;}elseif($auth->has_role(config('app.profesional_role')))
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
                ->leftJoin('status', 'properties.status_id', '=', 'status.id')
                ->leftJoin('categories', 'properties.category_id', '=', 'categories.id')
                ->leftJoin('conditions', 'properties.condition_id', '=', 'conditions.id')
                ->leftJoin('zones', 'properties.zone_id', '=', 'zones.id')
                ->leftJoin('stratums', 'properties.stratum_id', '=', 'stratums.id')
                ->leftJoin('users AS agents', 'properties.agent_id', '=', 'agents.id')
                ->leftJoin('users AS referers', 'properties.referer_id', '=', 'referers.id')
                ->leftJoin('users AS owners', 'properties.owner_id', '=', 'owners.id')
                ->leftJoin('users AS creators', 'properties.creator_id', '=', 'creators.id')
                ->leftJoin('users AS editors', 'properties.editor_id', '=', 'editors.id')
                ->leftJoin('users AS deleters', 'properties.deleter_id', '=', 'deleters.id')
                ->leftJoin('countries', 'properties.country_code', '=', 'countries.country_code')
                ->leftJoin('states', 'properties.state_code', '=', 'states.state_code')
                ->leftJoin('cities', 'properties.city_code', '=', 'cities.city_code')
                ->leftJoin('neighborhoods', 'properties.neighborhood_code', '=', 'neighborhoods.neighborhood_code')
                ->where('properties.creator_id', Auth::user()->id)
                ;}elseif($auth->has_role(config('app.agencia_role')))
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
                ->leftJoin('status', 'properties.status_id', '=', 'status.id')
                ->leftJoin('categories', 'properties.category_id', '=', 'categories.id')
                ->leftJoin('conditions', 'properties.condition_id', '=', 'conditions.id')
                ->leftJoin('zones', 'properties.zone_id', '=', 'zones.id')
                ->leftJoin('stratums', 'properties.stratum_id', '=', 'stratums.id')
                ->leftJoin('users AS agents', 'properties.agent_id', '=', 'agents.id')
                ->leftJoin('users AS referers', 'properties.referer_id', '=', 'referers.id')
                ->leftJoin('users AS owners', 'properties.owner_id', '=', 'owners.id')
                ->leftJoin('users AS creators', 'properties.creator_id', '=', 'creators.id')
                ->leftJoin('users AS editors', 'properties.editor_id', '=', 'editors.id')
                ->leftJoin('users AS deleters', 'properties.deleter_id', '=', 'deleters.id')
                ->leftJoin('countries', 'properties.country_code', '=', 'countries.country_code')
                ->leftJoin('states', 'properties.state_code', '=', 'states.state_code')
                ->leftJoin('cities', 'properties.city_code', '=', 'cities.city_code')
                ->leftJoin('neighborhoods', 'properties.neighborhood_code', '=', 'neighborhoods.neighborhood_code')
                ->where('properties.creator_id', Auth::user()->id)
                ;}elseif($auth->has_role(config('app.constructora_role')))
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
                ->leftJoin('status', 'properties.status_id', '=', 'status.id')
                ->leftJoin('categories', 'properties.category_id', '=', 'categories.id')
                ->leftJoin('conditions', 'properties.condition_id', '=', 'conditions.id')
                ->leftJoin('zones', 'properties.zone_id', '=', 'zones.id')
                ->leftJoin('stratums', 'properties.stratum_id', '=', 'stratums.id')
                ->leftJoin('users AS agents', 'properties.agent_id', '=', 'agents.id')
                ->leftJoin('users AS referers', 'properties.referer_id', '=', 'referers.id')
                ->leftJoin('users AS owners', 'properties.owner_id', '=', 'owners.id')
                ->leftJoin('users AS creators', 'properties.creator_id', '=', 'creators.id')
                ->leftJoin('users AS editors', 'properties.editor_id', '=', 'editors.id')
                ->leftJoin('users AS deleters', 'properties.deleter_id', '=', 'deleters.id')
                ->leftJoin('countries', 'properties.country_code', '=', 'countries.country_code')
                ->leftJoin('states', 'properties.state_code', '=', 'states.state_code')
                ->leftJoin('cities', 'properties.city_code', '=', 'cities.city_code')
                ->leftJoin('neighborhoods', 'properties.neighborhood_code', '=', 'neighborhoods.neighborhood_code')
                ->where('properties.creator_id', Auth::user()->id)
                ;}elseif($auth->has_role(config('app.visitante_role')))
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
                ->leftJoin('status', 'properties.status_id', '=', 'status.id')
                ->leftJoin('categories', 'properties.category_id', '=', 'categories.id')
                ->leftJoin('conditions', 'properties.condition_id', '=', 'conditions.id')
                ->leftJoin('zones', 'properties.zone_id', '=', 'zones.id')
                ->leftJoin('stratums', 'properties.stratum_id', '=', 'stratums.id')
                ->leftJoin('users AS agents', 'properties.agent_id', '=', 'agents.id')
                ->leftJoin('users AS referers', 'properties.referer_id', '=', 'referers.id')
                ->leftJoin('users AS owners', 'properties.owner_id', '=', 'owners.id')
                ->leftJoin('users AS creators', 'properties.creator_id', '=', 'creators.id')
                ->leftJoin('users AS editors', 'properties.editor_id', '=', 'editors.id')
                ->leftJoin('users AS deleters', 'properties.deleter_id', '=', 'deleters.id')
                ->leftJoin('countries', 'properties.country_code', '=', 'countries.country_code')
                ->leftJoin('states', 'properties.state_code', '=', 'states.state_code')
                ->leftJoin('cities', 'properties.city_code', '=', 'cities.city_code')
                ->leftJoin('neighborhoods', 'properties.neighborhood_code', '=', 'neighborhoods.neighborhood_code')
                ->leftJoin('complexes', 'properties.complex_code', '=', 'complexes.complex_code')
                ->where('properties.creator_id', $auth->id)
                ;}
            return DataTables::of($properties)
            ->addIndexColumn()
            ->addColumn('statusName', function($row){
                return $row->statusName;
            })
            ->addColumn('categoryName', function($row){
                return $row->categoryName;
            })
            ->addColumn('stateName', function($row){
                return $row->stateName;
            })
            ->addColumn('cityName', function($row){
                return $row->cityName;
            })
            ->addColumn('city', function($row){
                return $row->city;
            })
            ->addColumn('conditionName', function($row){
                return $row->conditionName;
            })
            ->addColumn('zone', function($row){
                return $row->zone;
            })
            ->addColumn('stratum', function($row){
                return $row->stratum;
            })
            ->addColumn('agent', function($row){
                return $row->agent;
            })
            ->addColumn('action', function($property) use ($auth) {
                $actions = '<div class="divAcciones">';
                $safeSlug = $property->slug ?: 'sin-slug';
                $actions .= '<a href="'.route("backoffice.property.show", $safeSlug).'" data-property="'.htmlspecialchars(json_encode(['id'=>$property->id]), ENT_QUOTES, 'UTF-8').'" data-code="'.$property->code.'" data-id="'.$property->id.'" data-slug="'.$property->slug.'" title="Adjuntar" class="dt-button text-black"><i class="material-icons" style="font-size: 15px;">attach_file</i></a>';
                $actions .= '<a href="'.route("backoffice.property.show", $safeSlug).'" data-property="'.htmlspecialchars(json_encode(['id'=>$property->id]), ENT_QUOTES, 'UTF-8').'" data-code="'.$property->code.'" data-id="'.$property->id.'" data-slug="'.$property->slug.'" title="Mostrar" class="dt-button text-black"><i class="material-icons" style="font-size: 15px;">remove_red_eye</i></a>';
                $actions .= '<a href="'.route("backoffice.property.edit", $safeSlug).'" data-property="'.htmlspecialchars(json_encode(['id'=>$property->id]), ENT_QUOTES, 'UTF-8').'" data-code="'.$property->code.'" data-slug="'.$property->slug.'" data-id="'.$property->id.'" title="Editar" class="dt-button text-black"><i class="material-icons" style="font-size: 15px;">edit</i></a>';
                $actions .= '<a '.(($property->deleted_at != null) ? 'href="'.route("backoffice.property.restore", $safeSlug).'"' : 'javascript:void(0)').' data-title="'.$property->title.'" data-property="'.htmlspecialchars(json_encode(['id'=>$property->id]), ENT_QUOTES, 'UTF-8').'" data-code="'.$property->code.'" data-slug="'.$property->slug.'" data-id="'.$property->id.'" data-title="'.$property->title.'" data-agent="'.$property->agent.'" data-main_photo="'.$property->main_photo.'"
                '.(($property->deleted_at == NULL) ? 'class="dt-button text-black" disabled readonly' : 'class="dt-button text-black botonRestaurar"').' data-slug="'.$property->slug.'" data-title="'.$property->title.'" data-agent="'.$property->agent.'" data-main_photo="'.$property->main_photo.'">'.(($property->deleted_at != NULL) ? '<i class="material-icons" style="font-size: 15px;" title="Restaurar">restore</i>' : '<i class="material-icons" style="font-size: 15px;" title="Activo">check</i>').'</a>';
                $actions .= '<a href="javascript:void(0)" data-code="'.$property->code.'" data-property="'.htmlspecialchars(json_encode(['id'=>$property->id]), ENT_QUOTES, 'UTF-8').'" data-id="'.$property->id.'" data-slug="'.$property->slug.'" data-title="'.$property->title.'" data-agent="'.$property->agent.'" data-main_photo="'.$property->main_photo.'" title="Eliminar" class="dt-button text-black botonEliminar"><i class="material-icons" style="font-size: 15px;">delete</i></a>';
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

        $query = Property::select('id', 'code', 'slug', 'title', 'sale_price', 'rental_price')
            ->where('active', 'Si');

        if ($request->filled('textSearch')) {
            $textSearch = trim($request->textSearch);
            $query->where(function ($q) use ($textSearch) {
                $q->where('id', 'LIKE', "%{$textSearch}%")
                    ->orWhere('code', 'LIKE', "%{$textSearch}%")
                    ->orWhere('slug', 'LIKE', "%{$textSearch}%")
                    ->orWhere('title', 'LIKE', "%{$textSearch}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->filled('service')) {
            $query->where('service_id', $request->service);
        }

        if ($request->filled('country')) {
            $query->where('country_code', $request->country);
        }

        if ($request->filled('state')) {
            $query->where('state_code', $request->state);
        }

        if ($request->filled('cities')) {
            $query->where('city_code', $request->cities);
        }

        if ($request->filled('inspections')) {
            $query->where('inspection_code', $request->inspections);
        }

        if ($request->filled('neighborhoods')) {
            $query->where('neighborhood_id', $request->neighborhoods);
        }

        return response()->json($query->get());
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
    public function store(StoreRequest $request, Property $property)
    {
        $property = $property->store($request);
        if($request->hasFile('main_photo'))
        {
            $photo = $request->file('main_photo');
            $namePhoto = $property->code.'.jpg';
            $code = $property->code;
            $routeImagePhoto = 'properties/photos/'.$code.'/'.'main/';
            $propertyPhoto = $photo->move(public_path($routeImagePhoto), $namePhoto);
            $fullPath = $propertyPhoto->getRealPath();
            $img = Image::make($fullPath)
            ->resize(1024, null, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            });
            $watermarkPath = public_path('images/watermarks/12-09-2025/MarcaAgua2025CentroColor.png');
            if (\File::exists($watermarkPath)) {
                $img->insert($watermarkPath, 'center-center', 5, 5);
            }
            $img->encode('jpg', 100)->save($fullPath);
            $property->main_photo = $namePhoto;
        }
       // 1. DEFINIR LA RUTA Y ASEGURAR QUE EL DIRECTORIO EXISTA
$routeImagePhotos = 'properties/photos/'.$property->code.'/others/';
$directoryPath = public_path($routeImagePhotos);

if (!\File::exists($directoryPath)) {
    \File::makeDirectory($directoryPath, 0755, true);
}

// 2. ASEGURAR QUE $files SEA SIEMPRE UN ARRAY
$files = $request->hasFile('photos') ? $request->file('photos') : [];
if (!is_array($files) && $files instanceof \Illuminate\Http\UploadedFile) {
    $files = [$files];
}

// 3. PROCESAMIENTO DEPENDIENDO DE SI HAY ORDER O NO
if ($request->has('order') && $request->order != null) {

    $order = is_string($request->order) ? json_decode($request->order, true) : $request->order;
    if (!is_array($order)) {
        $order = [];
    }

    $uploadedIndex = 0;
    $commaSeparate = [];

    foreach ($order as $position => $item) {
        // En el store solo nos importan los 'new', no hay fotos previas
        if ($item['type'] === 'new' && isset($files[$uploadedIndex])) {
            $photo = $files[$uploadedIndex];
            $namePhotos = strtolower($property->code.'-'.time().'-'.$position.'.jpg');

            // 1. Movemos la foto
            $propertyPhoto = $photo->move($directoryPath, $namePhotos);
            $fullPath = $propertyPhoto->getRealPath();

            /* 🖼️ INTERVENTION + ROTACIÓN + MARCA */
            $image = Image::make($fullPath)
                ->resize(1024, null, function ($constraint) {
                    $constraint->aspectRatio();
                    $constraint->upsize();
                });

            if (!empty($item['rotation'])) {
                $image->rotate(-$item['rotation']);
            }

            $watermarkPath = public_path('images/watermarks/12-09-2025/MarcaAgua2025CentroColor.png');
            if (\File::exists($watermarkPath)) {
                $image->insert($watermarkPath, 'center-center', 5, 5);
            }

            $image->encode('jpg', 100)->save($fullPath);

            $commaSeparate[] = $namePhotos;
            $uploadedIndex++;
        }
    }

    $property->photos = empty($commaSeparate) ? null : $commaSeparate;
    $property->save();

} elseif (!empty($files)) {
    // Si no enviaron "order" estructurado, procesamos los archivos directamente
    $commaSeparate = [];

    foreach ($files as $position => $photo) {
        $namePhotos = strtolower($property->code.'-'.time().'-'.$position.'.jpg');

        $propertyPhoto = $photo->move($directoryPath, $namePhotos);
        $fullPath = $propertyPhoto->getRealPath();

        $image = Image::make($fullPath)
            ->resize(1024, null, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            });

        // Revisar si por casualidad mandaron rotación sin el formato JSON completo
        if ($request->has('order')) {
            $orderData = is_string($request->order) ? json_decode($request->order, true) : $request->order;
            if (is_array($orderData) && isset($orderData[$position]['rotation']) && !empty($orderData[$position]['rotation'])) {
                $image->rotate(-$orderData[$position]['rotation']);
            }
        }

        $watermarkPath = public_path('images/watermarks/12-09-2025/MarcaAgua2025CentroColor.png');
        if (\File::exists($watermarkPath)) {
            $image->insert($watermarkPath, 'center-center', 5, 5);
        }

        $image->encode('jpg', 100)->save($fullPath);

        $commaSeparate[] = $namePhotos;
    }

    $property->photos = empty($commaSeparate) ? null : $commaSeparate;
    $property->save();
}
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
            $documentsArr = [];
            $count = 0;
            foreach($request->file('documents') as $document)
            {
                $count = $count + 1;
                $code = $property->code;
                $nameDocuments = $code.'-'.$count.'.'.$document->getClientOriginalExtension();
                $routeImageDocuments = 'properties/documents/'.$code.'/'.'others/';
                $document->move($routeImageDocuments, $nameDocuments);
                $documentsArr[] = $nameDocuments;
            }
            $property->documents = implode(',', $documentsArr);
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
            })->insert(public_path('images/watermarks/MarcaAgua2025CentroColor.png'), 'bottom-right', 5, 5)
            ->encode('jpg', 100)
            ->save($propertyPlan);
            $property->main_plan = $namePlan;
        }
        if($request->hasFile('plans'))
        {
            $plansArr = [];
            $count = 0;
            foreach($request->file('plans') as $plan)
            {
                $count = $count + 1;
                $namePlans = $property->code.'-'.$count.'.'.'jpg';
                $code = $property->code;
                $routeImagePlans = 'properties/plans/'.$code.'/'.'others/';
                $propertyPlans = $plan->move($routeImagePlans, $namePlans);
                $img = Image::make($propertyPlans)->resize(1024, null, function ($constraint) {
                    $constraint->aspectRatio();
                    $constraint->upsize();
                })->text(date('Y').' www.consultamisinmuebles.com', 500, 200, function($font) {
                    $font->size(70);
                    $font->color('#ffffff');
                    $font->align('center');
                    $font->valign('bottom');
                });
                $wmPath = public_path('images/watermarks/MarcaAgua2025CentroColor.png');
                if (\File::exists($wmPath)) {
                    $img->insert($wmPath, 'bottom-right', 5, 5);
                }
                $img->encode('jpg', 100)->save($propertyPlans);
                $plansArr[] = $namePlans;
            }
            $property->plans = implode(',', $plansArr);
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
            $videosArr = [];
            $count = 0;
            foreach($request->file('videos') as $video)
            {
                $count = $count + 1;
                $code = $property->code;
                $nameVideos = $code.'-'.$count.'.'.$video->getClientOriginalExtension();
                $routeImageVideos = 'properties/videos/'.$code.'/'.'others/';
                $video->move($routeImageVideos, $nameVideos);
                $videosArr[] = $nameVideos;
            }
            $property->videos = implode(',', $videosArr);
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
            $audiosArr = [];
            $count = 0;
            foreach($request->file('audios') as $audio)
            {
                $count = $count + 1;
                $code = $property->code;
                $nameAudios = $code.'-'.$count.'.'.$audio->getClientOriginalExtension();
                $routeImageAudios = 'properties/audios/'.$code.'/'.'others/';
                $audio->move($routeImageAudios, $nameAudios);
                $audiosArr[] = $nameAudios;
            }
            $property->audios = implode(',', $audiosArr);
        }
        $neighborhoodName = $property->neighborhood ? $property->neighborhood->neighborhood_name : '';
        $cityName = $property->city ? $property->city->city_name : '';
        $stateName = $property->state ? $property->state->state_name : '';
        $countryName = $property->country ? $property->country->country_name : '';
        $typeDirName = $property->type_direction ? $property->type_direction->name : '';

        $property->address = $typeDirName.' '.$property->complement.' # '.$property->numeral.'-'.$property->stripe.' '.$property->additional.' Barrio '.$neighborhoodName.' en '.$cityName.', '.$stateName.' - '.$countryName;
        $property->neighborhood_code = $property->neighborhood_code;
        $property->neighborhood_id  = $property->neighborhood_id;
        if($property->title_flag != 'Si') {
            $statusName = $property->status ? $property->status->name : '';
            $catName = $property->category ? $property->category->name : '';
            $complexName = ($property->type_complex_id != NULL && $property->type_complex && $property->complex) ? ' '. $property->type_complex->name.' '.$property->complex->complex_name : '';
            $property->title = $statusName.' '.$catName.' '.$neighborhoodName.$complexName.' '.$cityName.', '.$stateName.' de '.$countryName;
            $property->slug = Str::slug($property->title, '-');
        } else {
            $property->title = $request->title;
            $property->slug = Str::slug($property->title, '-');
        }
        $agentName = $property->agent ? $property->agent->fullname : 'Sin Asignar';
        $property->subtitle = 'Agente Inmobiliario '.$agentName;
        $statusName = $property->status ? $property->status->name : '';
        $catName = $property->category ? $property->category->name : '';
        $property->slug = Str::slug('codigo '.$property->code.' '.$statusName.' '.$catName.' '.$neighborhoodName.' '.$cityName.', '.$stateName.' - '.$countryName);
        $property->creator_id = Auth::user()->id;
        $barcode = new BarcodeGeneratorPNG();
        $barcodecreated = $property->id.$property->slug.$property->code.$property->exclusive.$property->status_id.$property->condition_id.$property->category_id.$property->zone_id.$property->agent_id;
        $image = $barcode->getBarcode($barcodecreated, $barcode::TYPE_CODE_128);
        $image = Image::make($image)->resize(null, 300, function ($constraint) {
            $constraint->aspectRatio();
            $constraint->upsize();
        });

        $barcodePath = public_path('properties/codes/barcodes/');
        if (!\File::exists($barcodePath)) {
            \File::makeDirectory($barcodePath, 0755, true);
        }
        try {
            $image->save($barcodePath.$barcodecreated.'.png');
            $property->barcode = $barcodecreated.'.png';
        } catch (\Exception $e) {
            \Log::error('Error guardando barcode en store: ' . $e->getMessage());
        }

        $agentSlug = $property->agent ? Str::slug($property->agent->name) : 'sin-agente'; // Transforma el nombre del agente a slug
        $qrcodeUrl = route('frontoffice.detalle-de-inmueble.show', $property);
        $qrcodecreated = $property->id.$property->slug.$property->code.$property->status_id.$property->condition_id.$property->exclusive.$property->category_id.$property->zone_id.$property->agent_id;

        $qrcodePath = public_path('properties/codes/qrcodes/');
        if (!\File::exists($qrcodePath)) {
            \File::makeDirectory($qrcodePath, 0755, true);
        }

        try {
            QrCode::size(200)->format('png')->generate($qrcodeUrl, $qrcodePath.$qrcodecreated.'.png');
            $property->qrcode = $qrcodecreated.'.png';
        } catch (\Exception $e) {
            \Log::error('Error generando QR/Barcode en store: ' . $e->getMessage());
        }

        $property->save();

        try {
            alert()->success('Éxito','El inmueble con código '.$property->code.' se ha creado!.');
            event(new PropertyPublished("consultamisinmuebles@gmail.com"));
        } catch (\Exception $e) {
            \Log::error("Error dispatching PropertyPublished event: " . $e->getMessage());
        }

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
        // -----------------------------
        // CONTADOR DE VISITAS SOLO CON SESIÓN
        // -----------------------------

        $sessionVisitsKey = 'session_visits_property_' . $property->id;

        // Si NO existe en sesión → asigna valor inicial
        if (!session()->has($sessionVisitsKey)) {

            $initialValue = rand(46, 100000);

            session([
                $sessionVisitsKey => $initialValue
            ]);

        } else {
            // Si ya existe → incrementa
            session([
                $sessionVisitsKey => session($sessionVisitsKey) + 1
            ]);
        }

            // Valor final
            $sessionVisits = session($sessionVisitsKey);

            return view('theme.backoffice.pages.property.show', [
                'property' => $property->withTrashed()->find($property->id),
                'visits' => $sessionVisits, // visitas internas finales
                //'visits' => $property->visits,
                //'visitasGoogle' => $visitasCount,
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

        $photos = [];
        $code = $property->code;

        if (!empty($property->photos)) {
            // 🔥 Decodificación segura (incluso si está doblemente encodeado en la base de datos)
            $photosArray = [];
            if (is_array($property->photos)) {
                $photosArray = $property->photos;
            } elseif (is_string($property->photos)) {
                $decoded = json_decode($property->photos, true);
                $photosArray = is_array($decoded) ? $decoded : explode(',', $property->photos);
            }

            foreach ($photosArray as $index => $photo) {
                if (!empty($photo)) { // Prevenir items vacíos
                    $photos[] = [
                        'id'       => $index + 1,
                        'path'     => asset('properties/photos/'.$property->code.'/others/'.$photo),
                        'filename' => $photo, // <-- AÑADIDO: Vital para conservar la foto en el update
                        'rotation' => 0
                    ];
                }
            }
        }
        return view('theme.backoffice.pages.property.edit', [
            'property' => $property,
            'photos'   => $photos,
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
            'debtors' => User::withTrashed()->orderBy('fullname', 'ASC')->get()
        ]);
    }


    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Property  $property
     * @return \Illuminate\Http\Response
     */

    public function update(UpdateRequest $request, Property $property)
    {
        try {
            \Log::info('--- INICIANDO UPDATE INMUEBLE ---', ['property_id' => $property->id]);

            $this->authorize('update', $property);

            // 1. Llenamos el modelo con todo EXCEPTO los campos de archivos para evitar conflictos
            $property->fill($request->except([
                'main_photo', 'photos', 'main_document', 'documents',
                'main_plan', 'plans', 'main_video', 'videos',
                'main_audio', 'audios'
            ]));
            \Log::info('Modelo llenado correctamente con fill()');

        $neighborhoodName = $property->neighborhood ? $property->neighborhood->neighborhood_name : '';
        $cityName = $property->city ? $property->city->city_name : '';
        $stateName = $property->state ? $property->state->state_name : '';
        $countryName = $property->country ? $property->country->country_name : '';
        $typeDirName = $property->type_direction ? $property->type_direction->name : '';

        $property->address = $typeDirName.' '.$property->complement.' # '.$property->numeral.' - '.$property->stripe.' '.$property->additional.' Barrio '.$neighborhoodName.' en '.$cityName.', '.$stateName.' - '.$countryName;

        if($request->title_flag == 'Si') {
            $property->title = $request->title;
        } else {
            $statusName = $property->status ? $property->status->name : '';
            $catName = $property->category ? $property->category->name : '';
            $complexName = ($property->type_complex_id != NULL && $property->type_complex && $property->complex) ? ' '. $property->type_complex->name.' '.$property->complex->complex_name : '';
            $property->title = $statusName.' '.$catName.' '.$neighborhoodName.$complexName.' '.$cityName.', '.$stateName.' de '.$countryName;
        }
        $property->slug = Str::slug($property->title, '-');
        $agentName = $property->agent ? $property->agent->fullname : 'Sin Asignar';
        $property->subtitle = 'Agente Inmobiliario '.$agentName;

        // 3. Foto Principal
        \Log::info('Comprobando main_photo. hasFile: ' . ($request->hasFile('main_photo') ? 'Si' : 'No'));
        if($request->hasFile('main_photo')) {
            $photo = $request->file('main_photo');
            $namePhoto = $property->code . '-' . time() . '.jpg'; // <-- Unique name to break cache
            $route = 'properties/photos/'.$property->code.'/main/';

            // Borrar foto principal anterior para no acumular basura
            if (!empty($property->main_photo)) {
                $oldPath = public_path($route . $property->main_photo);
                if (\File::exists($oldPath)) {
                    \File::delete($oldPath);
                }
            }

            // 1. Movemos la foto al servidor
            $photo->move(public_path($route), $namePhoto);

            // 2. Obtenemos la ruta absoluta del archivo que acabamos de mover
            $fullPath = public_path($route . $namePhoto);

            // 3. Asignamos a $img y usamos la ruta correcta ($fullPath)
            $img = Image::make($fullPath)->resize(800, null, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            });

            \Log::info('Procesando marca de agua main_photo');
            // 4. Marca de agua
            $watermark = public_path('images/watermarks/12-09-2025/MarcaAgua2025CentroColor.png');
            if (\File::exists($watermark)) {
                $img->insert($watermark, 'center-center', 5, 5);
            }

            // 5. Guardamos la imagen procesada
            $img->encode('jpg', 100)->save($fullPath);
            \Log::info('main_photo guardada exitosamente: ' . $fullPath);

            $property->main_photo = $namePhoto;
        }

        // 4. Fotos Múltiples
        \Log::info('Comprobando fotos multiples. has(order): ' . ($request->has('order') ? 'Si' : 'No'));

    // 1. DEFINIR LA RUTA Y DIRECTORIO ANTES DE LAS CONDICIONES
    $route = 'properties/photos/'.$property->code.'/others/';
    $directoryPath = public_path($route);

    if (!File::exists($directoryPath)) {
        File::makeDirectory($directoryPath, 0755, true);
    }

    // 2. ASEGURAR QUE $files SEA SIEMPRE UN ARRAY
    $files = $request->hasFile('photos') ? $request->file('photos') : [];
    if (!is_array($files) && $files instanceof \Illuminate\Http\UploadedFile) {
        $files = [$files];
    }
    // SOLUCIÓN: Garantizar que $files esté indexado de 0 a N, sin huecos
    $files = array_values($files);

    $newPhotosArray = [];

    // 3. PROCESAMIENTO DE FOTOS MÚLTIPLES (EL "ORDER")
    if ($request->has('order') && $request->order != null) {

        $order = is_string($request->order) ? json_decode($request->order, true) : $request->order;
        if (!is_array($order)) {
            $order = [];
        }

        $uploadedIndex = 0;

        foreach ($order as $position => $item) {
            if ($item['type'] === 'new' && isset($files[$uploadedIndex])) {
                $photo = $files[$uploadedIndex];
                $name = strtolower($property->code.'-'.time().'-'.$position.'.jpg');

                $photo->move($directoryPath, $name);
                $fullPath = $directoryPath . $name;

                $img = Image::make($fullPath)->resize(1024, null, function ($c) {
                    $c->aspectRatio();
                    $c->upsize();
                });

                if (!empty($item['rotation'])) {
                    $img->rotate(-$item['rotation']);
                }

                $watermark = public_path('images/watermarks/12-09-2025/MarcaAgua2025CentroColor.png');
                if (\File::exists($watermark)) {
                    $img->insert($watermark, 'center-center', 5, 5);
                }
                // SOLUCIÓN: Igualar al store() usando encode para evitar fallos de formato con webp/png/etc.
                $img->encode('jpg', 100)->save($fullPath);

                $newPhotosArray[] = $name;
                $uploadedIndex++;
            }
            else if ($item['type'] === 'existing' && !empty($item['filename'])) {
                $existingName = basename($item['filename']);
                // Evitamos basura en la BD
                if ($existingName != '[object Object]') {
                    $fullPath = $directoryPath . $existingName;

                    if (\File::exists($fullPath) && !empty($item['rotation'])) {
                        // Cambiamos el nombre para que el navegador no cacheé la imagen vieja
                        $newName = strtolower($property->code.'-'.time().'-'.$position.'.jpg');
                        $newPath = $directoryPath . $newName;

                        $img = Image::make($fullPath)->rotate(-$item['rotation'])->encode('jpg', 100)->save($newPath);
                        \File::delete($fullPath); // Eliminamos la vieja sin rotar

                        $newPhotosArray[] = $newName;
                    } else {
                        $newPhotosArray[] = $existingName;
                    }
                }
            }
        }

        // LIMPIEZA DE SERVIDOR: Eliminar imágenes removidas
        $oldPhotosArray = [];
        if (is_array($property->photos)) {
            $oldPhotosArray = $property->photos;
        } elseif (is_string($property->photos) && !empty($property->photos)) {
            $decoded = json_decode($property->photos, true);
            $oldPhotosArray = is_array($decoded) ? $decoded : explode(',', $property->photos);
        }
        $photosToDelete = array_diff($oldPhotosArray, $newPhotosArray);

        foreach ($photosToDelete as $photoToDelete) {
            if (!empty($photoToDelete)) {
                $pathToDelete = $directoryPath . $photoToDelete;
                if (File::exists($pathToDelete)) {
                    File::delete($pathToDelete);
                }
            }
        }

        $property->photos = empty($newPhotosArray) ? null : $newPhotosArray;
        \Log::info('Photos array final saved (with order): ' . json_encode($property->photos));

    } elseif (!empty($files)) {
        // Si no hay order, pero SÍ vienen archivos
        $existingPhotos = [];
        if (is_array($property->photos)) {
            $existingPhotos = $property->photos;
        } elseif (is_string($property->photos) && !empty($property->photos)) {
            $decoded = json_decode($property->photos, true);
            $existingPhotos = is_array($decoded) ? $decoded : explode(',', $property->photos);
        }

        foreach ($files as $position => $photo) {
            $name = strtolower($property->code.'-'.time().'-'.$position.'.jpg');
            $photo->move($directoryPath, $name);
            $fullPath = $directoryPath . $name;

            $img = Image::make($fullPath)->resize(1024, null, function ($c) {
                $c->aspectRatio();
                $c->upsize();
            });

            // Aplicar rotación si llegara a existir un order parcial
            if ($request->has('order')) {
                $orderData = is_string($request->order) ? json_decode($request->order, true) : $request->order;
                if (is_array($orderData) && isset($orderData[$position]['rotation']) && !empty($orderData[$position]['rotation'])) {
                    $img->rotate(-$orderData[$position]['rotation']);
                }
            }

            $watermark = public_path('images/watermarks/12-09-2025/MarcaAgua2025CentroColor.png');
            if (File::exists($watermark)) {
                $img->insert($watermark, 'center-center', 5, 5);
            }
            $img->save();

            $existingPhotos[] = $name;
        }

        $property->photos = empty($existingPhotos) ? null : $existingPhotos;
        \Log::info('Photos array final saved (no order): ' . json_encode($property->photos));

    } else {
        \Log::info('No order detected and no photos uploaded.');
    }

        // 5. Documentos, Planos, Videos (Simplificado para evitar errores)
        if($request->hasFile('main_document')) {
            $doc = $request->file('main_document');
            $name = $property->code.'.'.$doc->getClientOriginalExtension();
            $doc->move(public_path('properties/documents/'.$property->code.'/main/'), $name);
            $property->main_document = $name;
        }

        // 6. Códigos QR y de Barras
        try {
            $barcode = new BarcodeGeneratorPNG();
            $barcodecreated = $property->id.$property->slug.$property->code.$property->exclusive.$property->status_id.$property->condition_id.$property->category_id.$property->zone_id.$property->agent_id;
            $image = $barcode->getBarcode($barcodecreated, $barcode::TYPE_CODE_128);
            $image = Image::make($image)->resize(null, 300, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            });

            $barcodePath = public_path('properties/codes/barcodes/');
            if (!\File::exists($barcodePath)) {
                \File::makeDirectory($barcodePath, 0755, true);
            }
            $image->save($barcodePath.$barcodecreated.'.png');
            $property->barcode = $barcodecreated.'.png';

            // Armamos la URL manualmente para el QR para que nunca falle
            $propertyUrl = route('frontoffice.detalle-de-inmueble.show', $property);
            $qrcode = QrCode::format('png')->size(300)->generate($propertyUrl);

            Storage::disk('public')->put('properties/qrcodes/'.$property->code.'/'.$property->code.'.png', $qrcode);
            $property->qrcode = $property->code.'.png';
        } catch (\Exception $e) {
            \Log::error('Error generando QR/Barcode: ' . $e->getMessage());
            // No detenemos la ejecución, el inmueble se guardará sin actualizar el QR si falla
        }

            // GUARDADO FINAL
            \Log::info('Ejecutando property->save()');
            $property->save();
            \Log::info('property->save() ejecutado exitosamente');

            // Notificación y redirección
            // event(new PropertyUpdated($property));
            alert('Éxito','Inmueble actualizado correctamente','success');
            return redirect()->route('backoffice.property.show', $property);

        } catch (\Exception $e) {
            \Log::error('ERROR FATAL EN UPDATE INMUEBLE: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            alert('Error', 'Hubo un problema al guardar: ' . $e->getMessage(), 'error');
            return redirect()->back()->withInput();
        }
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

    public function generatePdf(Property $property)
    {
        $user = auth()->user();
        $cmi = Agency::first();
        $index = Index::first();

        $pdf = Pdf::loadView('theme.backoffice.pages.property.catalog', compact(['property','user','cmi','index']))
        ->setPaper('letter', 'portrait')
        ->setOption('margin-top', 1)
        ->setOption('margin-right', 1)
        ->setOption('margin-bottom', 1)
        ->setOption('margin-left', 1);

        return $pdf->stream('Inmueble de Consulta Mis Inmuebles S.A.S. - '.ucfirst('Código: '.$property->code.'.pdf'));
    }

    public function technicalSheet(Property $property)
    {
        $user = auth()->user();
        $cmi = Agency::first();
        $index = Index::first();

        $pdf = Pdf::loadView('theme.frontoffice.pages.detalle-de-inmueble.inmueble', compact(['property','user','cmi','index']))
        ->setPaper('letter', 'portrait')
        ->setOption('margin-top', 1)
        ->setOption('margin-right', 1)
        ->setOption('margin-bottom', 1)
        ->setOption('margin-left', 1);

        return $pdf->stream('Inmueble de Consulta Mis Inmuebles S.A.S. - '.ucfirst('Código: '.$property->code.'.pdf'));
    }

    public function listPdfs(Property $property)
    {
        $user = auth()->user();

        $pdf = Pdf::loadView('theme.backoffice.pages.property.catalogs', compact(['property','user']))
        ->setPaper('letter', 'landscape')
        ->setOption('margin-top', 1)
        ->setOption('margin-right', 1)
        ->setOption('margin-bottom', 1)
        ->setOption('margin-left', 1);

        return $pdf->download('Catálogo-'.date('Y-m-d').'.pdf');
    }

    public function export(Request $request)
    {
        $this->authorize('export', new Property());
        return Excel::download(new PropertyExport, 'Inmuebles.xlsx');
    }

    public function import(Request $request)
    {
        $this->authorize('import', new Property());
        return view('theme.backoffice.pages.property.import');
    }

    public function make_import(Request $request)
    {
        $this->authorize('import', new Property());
        Excel::import(new PropertyImport, $request->file('excel'));
        alert('Éxito','Inmuebles importados','success');
        return redirect()->route('backoffice.property.index');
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
