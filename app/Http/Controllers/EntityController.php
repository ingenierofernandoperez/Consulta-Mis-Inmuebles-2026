<?php
namespace App\Http\Controllers;
use App\Models\User;
use App\Models\Entity;
use App\Models\Category;
use App\Exports\EntityExport;
use App\Imports\EntityImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Requests\Entity\StoreRequest;
use App\Http\Requests\Entity\UpdateRequest;
use App\Models\City;
use App\Models\Country;
use App\Models\Neighborhood;
use App\Models\State;
use App\Models\TypeDirection;
use App\Models\TypeEntity;
use Illuminate\Http\Request;
use DataTables;
use Illuminate\Support\Facades\DB;
use Intervention\Image\Facades\Image;

class EntityController extends Controller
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

    public function viewany()
    {
        //
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request, Entity $entity)
    {
        $this->authorize('index', User::class);
        if ($request->ajax()) {
            $entities = Entity::select(
                'entities.id',
                'entities.name',
                'entities.nit',
                'type_entities.name AS type_entity',
                'entities.phone',
                'entities.url',
                'entities.email'
            )
            ->join('type_entities', 'entities.type_entity_id', '=', 'type_entities.id')
            ->get();
            return Datatables::of($entities)->addIndexColumn()
                ->addColumn('action', function($entity){
                    $actions = '<div class="divAcciones">';
                    $actions .= '<a href="'.route("backoffice.entity.show", $entity).'" data-entity="'.$entity.'" data-code="'.$entity->code.'" data-id="'.$entity->id.'" class="dt-button text-black">Ver</a>';
                    $actions .= '<a href="'.route("backoffice.entity.edit", $entity).'" data-entity="'.$entity.'" data-code="'.$entity->code.'" data-id="'.$entity->id.'" class="dt-button text-black">Editar</a>';
                    $actions .= '<a href="javascript:void(0)" data-name="'.$entity->name.'" data-entity="'.$entity.'" data-id="'.$entity->id.'" class="dt-button text-black botonEliminar">Eliminar</a>';
                    $actions .= '</div>';
                    return $actions;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('theme.backoffice.pages.entity.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $this->authorize('create', User::class);
        return view('theme.backoffice.pages.entity.create', [
            'countries' => Country::where('active', '=', 'Si')
            ->orderBy('country_name', 'ASC')
            ->get(),
            'states' => State::where('active', '=', 'Si')
            ->orderBy('state_name', 'ASC')
            ->get(),
            'cities' => City::where('active', '=', 'Si')
            ->orderBy('city_name', 'ASC')
            ->get(),
            'neighborhoods' => Neighborhood::where('active', '=', 'Si')
            ->orderBy('neighborhood_name', 'ASC')
            ->get(),
            'type_directions' => TypeDirection::where('active', '=', 'Si')
            ->orderBy('name', 'ASC')
            ->get(),
            'type_entities' => TypeEntity::where('active', '=', 'Si')
            ->orderBy('name', 'ASC')
            ->get(),
            'contacts' => User::where('active', '=', 'Si')
            ->orderBy('fullname', 'ASC')
            ->get(),
            'id' => Entity::orderBy('id', 'ASC')->value('id'),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreRequest $request, Entity $entity)
    {
        $entity = $entity->store($request);
        if ($request->hasFile('logo'))
        {
            $mainLogo = $request->file('logo');
            $nameLogo = $request->id.'.'.$mainLogo->getClientOriginalExtension();
            $routeImageLogo = 'images/entities/images/logo/';
            $entityLogo = $mainLogo->move($routeImageLogo, $nameLogo);
            Image::make($entityLogo)->resize(null, 300, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            })->save($entityLogo);
            $entity->logo = $nameLogo;
        }
        $entity->entity_code = $entity->country_code.'-'.$entity->state_code.'-'.$entity->city_code.'-'.$entity->id;
        $entity->save();
        alert()->success('Éxito','La entidad se ha creado.');
        return redirect()->route('backoffice.entity.show', $entity);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Entity  $entity
     * @return \Illuminate\Http\Response
     */
    public function show(Entity $entity)
    {
        $this->authorize('view',$entity);
        return view('theme.backoffice.pages.entity.show', [
            'entity' => $entity,
            'countries' => Country::where('active', '=', 'Si')
            ->orderBy('country_name', 'ASC')
            ->get(),
            'states' => State::where('active', '=', 'Si')
            ->orderBy('state_name', 'ASC')
            ->get(),
            'cities' => City::where('active', '=', 'Si')
            ->orderBy('city_name', 'ASC')
            ->get(),
            'neighborhoods' => Neighborhood::where('active', '=', 'Si')
            ->orderBy('neighborhood_name', 'ASC')
            ->get(),
            'type_directions' => TypeDirection::where('active', '=', 'Si')
            ->orderBy('name', 'ASC')
            ->get(),
            'type_entities' => TypeEntity::where('active', '=', 'Si')
            ->orderBy('name', 'ASC')
            ->get(),
            'contacts' => User::where('active', '=', 'Si')
            ->orderBy('fullname', 'ASC')
            ->get(),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Entity  $entity
     * @return \Illuminate\Http\Response
     */
    public function edit(Entity $entity)
    {
        $this->authorize('update', $entity);
        return view('theme.backoffice.pages.entity.edit', [
            'entity' => $entity,
            'countries' => Country::where('active', '=', 'Si')
            ->orderBy('country_name', 'ASC')
            ->get(),
            'states' => State::where('active', '=', 'Si')
            ->orderBy('state_name', 'ASC')
            ->get(),
            'cities' => City::where('active', '=', 'Si')
            ->orderBy('city_name', 'ASC')
            ->get(),
            'neighborhoods' => Neighborhood::where('active', '=', 'Si')
            ->orderBy('neighborhood_name', 'ASC')
            ->get(),
            'type_directions' => TypeDirection::where('active', '=', 'Si')
            ->orderBy('name', 'ASC')
            ->get(),
            'type_entities' => TypeEntity::where('active', '=', 'Si')
            ->orderBy('name', 'ASC')
            ->get(),
            'contacts' => User::where('active', '=', 'Si')
            ->orderBy('fullname', 'ASC')
            ->get(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Entity  $entity
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateRequest $request, Entity $entity)
    {
        $entity->my_update($request);
        if ($request->hasFile('logo'))
        {
            $mainLogo = $request->file('logo');
            $nameLogo = $request->id.'.'.$mainLogo->getClientOriginalExtension();
            $routeImageLogo = 'images/entities/images/logo/';
            $entityLogo = $mainLogo->move($routeImageLogo, $nameLogo);
            Image::make($entityLogo)->resize(null, 300, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            })->save($entityLogo);
            $entity->logo = $nameLogo;
        }
        $entity->entity_code = $entity->country_code.'-'.$entity->state_code.'-'.$entity->city_code.'-'.$entity->neighborhood_code.'-'.$entity->id;
        $entity->description = strval($entity->description);
        $entity->update();
        alert()->success('Éxito','La entidad se ha actualizado.');
        return redirect()->route('backoffice.entity.show', $entity);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Entity  $entity
     * @return \Illuminate\Http\Response
     */
    public function destroy(Entity $entity)
    {
        $this->authorize('delete', $entity);
        $entity->delete();
        return response()->json(['success' => true, 'message' => "Entidad eliminada exitosamente."], 200);
    }

    public function restore(Entity $entity, User $user)
    {
        $this->authorize('restore', $user);
        return view('backoffice.entity.restore', [
            'properties' => Entity::onlyTrashed()->get(),
        ]);
    }

    public function make_restore(Entity $entity, User $user)
    {
        $this->authorize('make-restore-entity', $user);
        $entity->restore();
        alert('Éxito','Entidad restaurado','success');
        return redirect()->route('backoffice.entity.index');
    }

    public function forcedelete(Entity $entity)
    {
        //
    }

    public function print(Entity $entity)
    {
        //
    }

    public function export(Request $request, User $user)
    {
        $this->authorize('export', $user);
        return Excel::download(new EntityExport, 'Entidades.xlsx');
        return redirect()->route('backoffice.entity.index');
        alert('Éxito','Entidades exportados','success');
    }

    public function import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        return view('theme.backoffice.pages.entity.import');
    }

    public function make_import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        Excel::import(new EntityImport, $request->file('excel'));
        return redirect()->route('backoffice.entity.index');
        alert('Éxito','Entidades importados','success');
    }

    public function states($country_id)
    {
      $country_id = State::where('country_code', '=', $country_id)
      ->orWhere('active', '=', 'Si')
      ->orderBy('state_name', 'ASC')
      ->get();
      return $country_id;
    }

    public function cities($state_id)
    {
      $state_id = City::where('state_code', '=', $state_id)
      ->orWhere('active', '=', 'Si')
      ->orderBy('city_name', 'ASC')
      ->get();
      return $state_id;
    }

    public function neighborhoods($city_id)
    {
      $city_id = Neighborhood::where('city_code', '=', $city_id)
      ->orWhere('active', '=', 'Si')
      ->orderBy('neighborhood_name', 'ASC')
      ->get();
      return $city_id;
    }
}
