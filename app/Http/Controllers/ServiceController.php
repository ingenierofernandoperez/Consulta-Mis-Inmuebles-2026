<?php
namespace App\Http\Controllers;
use App\Models\Service;
use App\Models\User;
use App\Exports\ServiceExport;
use App\Imports\ServiceImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Requests\Service\StoreRequest;
use App\Http\Requests\Service\UpdateRequest;
use App\Models\TypePeriod;
use App\Models\TypeService;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;
use DataTables;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\DB;

class ServiceController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'verified']);
    }

    public function viewAny()
    {
        //
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request, Service $service)
    {
        $this->authorize('index', User::class);
        if ($request->ajax()) {
            $services = Service::withTrashed()->select(
                'services.id',
                'services.slug',
                'services.code',
                'services.name',
                'services.image',
                'services.description',
                'services.sale_price',
                'services.active',
                'services.deleted_at',
                'type_services.name AS type',
            )
            ->join('type_services', 'services.type_service_id', '=', 'type_services.id')
            ->get();
            return Datatables::of($services)->addIndexColumn()
                ->addColumn('action', function($service){
                    $actions = '<div class="divAcciones">';
                    $actions .= '<a href="'.route("backoffice.service.show", $service).'" data-code="'.$service->code.'" data-id="'.$service->id.'" class="dt-button text-black">Ver</a>';
                    $actions .= '<a href="'.route("backoffice.service.edit", $service).'" data-code="'.$service->code.'" data-id="'.$service->id.'" class="dt-button text-black">Editar</a>';
                    if ($service->trashed()) {
                        $actions .= '<a href="javascript:void(0)" data-name="'.htmlspecialchars($service->name, ENT_QUOTES, 'UTF-8').'" data-id="'.$service->id.'" class="dt-button text-black botonRestaurar">Restaurar</a>';
                    } else {
                        $actions .= '<a href="javascript:void(0)" data-name="'.htmlspecialchars($service->name, ENT_QUOTES, 'UTF-8').'" data-id="'.$service->id.'" class="dt-button text-black botonEliminar">Eliminar</a>';
                    }
                    $actions .= '</div>';
                    return $actions;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('theme.backoffice.pages.service.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $this->authorize('create', Service::class);
        return view('theme.backoffice.pages.service.create', [
            'type_services' => TypeService::where('active', '=', 'Si')->get(),
            'type_periods' => TypePeriod::where('active', '=', 'Si')->get(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, Service $service)
    {
        $service = $service->store($request);
        if ($request->hasFile('image'))
        {
            $mainImage = $request->file('image');
            $nameImage = $service->slug.'.'.$mainImage->getClientOriginalExtension();
            $routeImageImage = 'images/services/image/';
            $serviceImage = $mainImage->move($routeImageImage, $nameImage);
            Image::make($serviceImage)->resize(1920, 1080, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            })->save($serviceImage);
            $service->image = $nameImage;
        }
        if ($request->hasFile('file'))
        {
            $mainFile = $request->file('file');
            $nameFile = $service->slug.'.pdf';
            $routeImageFile = 'archives/services/file/';
            $mainFile->move($routeImageFile, $nameFile);
            $service->file = $nameFile;
        }
        $service->save();
        $service->code = 'cmi-'.$service->id;
        $service->update();
        return redirect()->route('backoffice.service.show', $service);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Service  $service
     * @return \Illuminate\Http\Response
     */
    public function show(Service $service)
    {
        $this->authorize('view', $service);
        return view('theme.backoffice.pages.service.show', [
            'service' => Service::withTrashed()->find($service->id),
            'type_services' => TypeService::where('active', 'Si')->get(),
            'type_periods' => TypePeriod::where('active', 'Si')->get(),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Service  $service
     * @return \Illuminate\Http\Response
     */
    public function edit(Service $service)
    {
        $this->authorize('update', $service);
        return view('theme.backoffice.pages.service.edit', [
            'service' => $service,
            'type_services' => TypeService::where('active', 'Si')->get(),
            'type_periods' => TypePeriod::where('active', 'Si')->get(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Service  $service
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Service $service)
    {
        $service->my_update($request);
        if ($request->hasFile('image'))
        {
            $mainImage = $request->file('image');
            $nameImage = $service->slug.'.'.$mainImage->getClientOriginalExtension();
            $routeImageImage = 'images/services/image/';
            $serviceImage = $mainImage->move($routeImageImage, $nameImage);
            Image::make($serviceImage)->resize(1920, 1080, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            })->save($serviceImage);
            $service->image = $nameImage;
        }
        if ($request->hasFile('file'))
        {
            $mainFile = $request->file('file');
            $nameFile = $service->slug.'.pdf';
            $routeImageFile = 'archives/services/file/';
            $mainFile->move($routeImageFile, $nameFile);
            $service->file = $nameFile;
        }
        $service->code = 'cmi-'.$service->id;
        $service->update();
        //$view = (isset($_GET['view'])) ? $_GET['view'] : null;
        return redirect()->route('backoffice.service.show',$service);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Service  $service
     * @return \Illuminate\Http\Response
     */
    public function destroy(Service $service)
    {
        $this->authorize('delete', $service);
        $service->delete();
        return response()->json(['success' => true, 'message' => "Servicio eliminado exitosamente."], 200);
    }

    public function destroy_ajax($id)
    {
        $service = Service::withTrashed()->find($id);
        if ($service) {
            $this->authorize('delete', $service);
            if (!$service->trashed()) {
                $service->active = 'No';
                $service->save();
                $service->delete();
            }
            return response()->json(['success' => true, 'message' => "Servicio eliminado exitosamente."], 200);
        }
        return response()->json(['success' => false, 'message' => "Servicio no encontrado."], 404);
    }

    public function restore(Service $service)
    {
        //
    }

    public function restore_ajax($id)
    {
        $service = Service::withTrashed()->find($id);
        if ($service) {
            $this->authorize('delete', $service);
            $service->restore();
            $service->active = 'Si';
            $service->save();
            return response()->json(['success' => true, 'message' => "Servicio restaurado exitosamente."], 200);
        }
        return response()->json(['success' => false, 'message' => "Servicio no encontrado."], 404);
    }

    public function forcedelete(Service $service)
    {
        $this->authorize('forcedelete', $service);
        $image = $service->image;
        $image_path = 'images/services/image/'.$image;
        if(File::exists($image_path))
        {
            File::delete($image_path);
        }
        $short_logo = $service->short_logo;
        $short_logo_path = 'images/services/short_logo/'.$short_logo;
        if(File::exists($short_logo_path))
        {
            File::delete($short_logo_path);
        }
        $file = $service->file;
        $file_path = 'archives/services/file/'.$file;
        if(File::exists($file_path))
        {
            File::delete($file_path);
        }
        $service->delete();
        alert('Éxito','Servicio eliminado', 'success')->showConfirmButton();
        return redirect()->route('backoffice.service.index');
    }

    public function print(Service $service)
    {
        //
    }

    public function import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        return view('theme.backoffice.pages.service.import');
    }

    public function make_import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        Excel::import(new ServiceImport, $request->file('excel'));
        return redirect()->route('backoffice.service.index');
        alert('Éxito','Servicios importados','success');
    }

    public function export(Request $request, User $user)
    {
        $this->authorize('export', $user);
        return Excel::download(new ServiceExport, 'Servicios.xlsx');
        return redirect()->route('backoffice.service.index');
        alert('Éxito','Servicios exportados','success');
    }
}
