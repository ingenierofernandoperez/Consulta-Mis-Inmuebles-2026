<?php
namespace App\Http\Controllers;
use App\Models\City;
use App\Models\Banner;
use App\Models\Country;
use App\Models\State;
use App\Models\TypeDirection;
use App\Models\User;
use App\Exports\BannerExport;
use App\Imports\BannerImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Requests\Banner\StoreRequest;
use App\Http\Requests\Banner\UpdateRequest;
use App\Models\TypeBanner;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;
use DataTables;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\DB;

class BannerController extends Controller
{
    public function __construct()
    {
        //$this->middleware(['auth', 'verified']);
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
    public function index(Request $request, Banner $banner)
    {
        $this->authorize('index', User::class);
        if ($request->ajax()) {
            $banners = Banner::all();
            return DataTables::of($banners)->addIndexColumn()
                ->addColumn('action', function($banner){
                    $actions = '<div class="divAcciones">';
                    $actions .= '<a href="'.route("backoffice.banner.show", $banner).'" data-banner="'.$banner.'" data-code="'.$banner->code.'" data-id="'.$banner->id.'" class="dt-button text-black">Ver</a>';
                    $actions .= '<a href="'.route("backoffice.banner.edit", $banner).'" data-banner="'.$banner.'" data-code="'.$banner->code.'" data-id="'.$banner->id.'" class="dt-button text-black">Editar</a>';
                    $actions .= '<a href="javascript:void(0)" data-name="'.$banner->name.'" data-banner="'.$banner.'" data-id="'.$banner->id.'" class="dt-button text-black botonEliminar">Eliminar</a>';
                    $actions .= '</div>';
                    return $actions;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('theme.backoffice.pages.banner.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $this->authorize('create', User::class);
        return view('theme.backoffice.pages.banner.create', [
            'countries' => DB::table('countries')
            ->select('id', 'country_name', 'country_code', 'flag')
            ->where('country_code', '=', 'COL')
            ->orWhere('active', '=', 'Si')
            ->orderBy('country_name', 'ASC')
            ->get(),
            'states' => State::where('active', '=', 'Si')->orderBy('state_name', 'ASC')->get(),
            'cities' => collect(),
            'type_banners' => TypeBanner::where('active', '=', 'Si')->get(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, Banner $banner)
    {
        $banner = $banner->store($request);
        if ($request->hasFile('long_banner'))
        {
            $mainLong_Banner = $request->file('long_banner');
            $nameLong_Banner = $banner->id.'.'.$mainLong_Banner->getClientOriginalExtension();
            $routeImageLong_Banner = 'images/banners/long_banner/';
            $bannerLong_Banner = $mainLong_Banner->move($routeImageLong_Banner, $nameLong_Banner);
            \App\Support\BackofficeCrudHelper::safeResize($bannerLong_Banner, 1660, 650);
            $banner->long_banner = $nameLong_Banner;
        }
        if ($request->hasFile('short_banner'))
        {
            $mainShort_Banner = $request->file('short_banner');
            $nameShort_Banner = $banner->id.'.'.$mainShort_Banner->getClientOriginalExtension();
            $routeImageShort_Banner = 'images/banners/short_banner/';
            $bannerShort_Banner = $mainShort_Banner->move($routeImageShort_Banner, $nameShort_Banner);
            \App\Support\BackofficeCrudHelper::safeResize($bannerShort_Banner, 1000, 1000);
            $banner->short_banner = $nameShort_Banner;
        }
        if ($request->hasFile('pdf'))
        {
            $mainRut = $request->file('pdf');
            $nameRut = $banner->id.'.'.$mainRut->getClientOriginalExtension();
            $routeImageRut = 'archives/banners/pdf/';
            $bannerRut = $mainRut->move($routeImageRut, $nameRut);
            $banner->pdf = $nameRut;
        }
        $banner->save();
        $view = (isset($_GET['view'])) ? $_GET['view'] : null;
        return redirect()->route('backoffice.banner.show', $banner);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Banner  $banner
     * @return \Illuminate\Http\Response
     */
    public function show(Banner $banner)
    {
        $this->authorize('view', $banner);
        return view('theme.backoffice.pages.banner.show', [
            'banner' => $banner,
            'ceos' => User::where('active', '=', 'Si')->get(),
            'countries' => DB::table('countries')
            ->select('country_name', 'country_code', 'flag')
            ->where('country_code', '=', 'COL')
            ->orWhere('active', '=', 'Si')
            ->limit(1)
            ->get(),
            'states' => State::where('active', '=', 'Si')->get(),
            'cities' => City::where('active', '=', 'Si')->get(),
            'type_banners' => TypeBanner::where('active', '=', 'Si')->get(),
            'type_directions' => TypeDirection::where('active', '=', 'Si')->get(),
            'contacts' => User::where('active', '=', 'Si')->get(),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Banner  $banner
     * @return \Illuminate\Http\Response
     */
    public function edit(Banner $banner)
    {
        $this->authorize('update', $banner);
        return view('theme.backoffice.pages.banner.edit', [
            'banner' => $banner,
            'ceos' => User::where('active', '=', 'Si')->get(),
            'countries' => DB::table('countries')
            ->select('id', 'country_name', 'country_code', 'flag')
            ->where('country_code', '=', 'COL')
            ->orWhere('active', '=', 'Si')
            ->orderBy('country_name', 'ASC')
            ->get(),
            'states' => State::where('active', '=', 'Si')->orderBy('state_name', 'ASC')->get(),
            'cities' => !empty($banner->state_id)
                ? City::where('state_code', $banner->state_id)->orderBy('city_name', 'ASC')->get()
                : collect(),
            'type_banners' => TypeBanner::where('active', '=', 'Si')->get(),
            'type_directions' => TypeDirection::where('active', '=', 'Si')->get(),
            'contacts' => User::where('active', '=', 'Si')->get(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Banner  $banner
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateRequest $request, Banner $banner)
    {
        $banner->my_update($request);
        if ($request->hasFile('long_banner'))
        {
            $mainLong_Banner = $request->file('long_banner');
            $nameLong_Banner = $banner->id.'.'.$mainLong_Banner->getClientOriginalExtension();
            $routeImageLong_Banner = 'images/banners/long_banner/';
            $bannerLong_Banner = $mainLong_Banner->move($routeImageLong_Banner, $nameLong_Banner);
            \App\Support\BackofficeCrudHelper::safeResize($bannerLong_Banner, 2048, 848);
            $banner->long_banner = $nameLong_Banner;
        }
        if ($request->hasFile('short_banner'))
        {
            $mainShort_Banner = $request->file('short_banner');
            $nameShort_Banner = $banner->id.'.'.$mainShort_Banner->getClientOriginalExtension();
            $routeImageShort_Banner = 'images/banners/short_banner/';
            $bannerShort_Banner = $mainShort_Banner->move($routeImageShort_Banner, $nameShort_Banner);
            \App\Support\BackofficeCrudHelper::safeResize($bannerShort_Banner, 500, 500);
            $banner->short_banner = $nameShort_Banner;
        }
        if ($request->hasFile('pdf'))
        {
            $mainRut = $request->file('pdf');
            $nameRut = $banner->id.'.'.$mainRut->getClientOriginalExtension();
            $routeImageRut = 'archives/banners/pdf/';
            $bannerRut = $mainRut->move($routeImageRut, $nameRut);
            $banner->pdf = $nameRut;
        }
        $banner->save();
        $view = (isset($_GET['view'])) ? $_GET['view'] : null;
        return redirect()->route('backoffice.banner.show',$banner);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Banner  $banner
     * @return \Illuminate\Http\Response
     */
    public function destroy(Banner $banner)
    {
        $this->authorize('delete', $banner);

        // En el método destroy de BannerController (SoftDeletes no borra archivos físicos)
        $banner->delete();
        alert('Éxito', 'Banner eliminado correctamente', 'success')->showConfirmButton();
        return redirect()->route('backoffice.banner.index');
    }

    public function restore(Request $request)
    {
        return \App\Support\BackofficeCrudHelper::renderRestoreView(\App\Models\Banner::class, 'Banners', 'backoffice.banner.index', 'backoffice.banner.make_restore');
    }

    public function make_restore(Request $request, $id = null)
    {
        return \App\Support\BackofficeCrudHelper::handleMakeRestore($request, \App\Models\Banner::class, 'backoffice.banner.index', 'Banners', $id);
    }

    public function forcedelete(Banner $banner)
    {
        $this->authorize('forcedelete', $banner);
        $long_banner = $banner->long_banner;
        $long_banner_path = 'images/banners/long_banner/'.$long_banner;
        if(File::exists($long_banner_path))
        {
            File::delete($long_banner_path);
        }
        $short_banner = $banner->short_banner;
        $short_banner_path = 'images/banners/short_banner/'.$short_banner;
        if(File::exists($short_banner_path))
        {
            File::delete($short_banner_path);
        }
        $pdf = $banner->pdf;
        $pdf_path = 'archives/banners/pdf/'.$pdf;
        if(File::exists($pdf_path))
        {
            File::delete($pdf_path);
        }
        $banner->delete();
        alert('Éxito','Banner eliminado', 'success')->showConfirmButton();
        return redirect()->route('backoffice.banner.index');
    }

    public function print()
    {
        return redirect()->route('backoffice.banner.index', ['auto_print' => 1]);
    }

    public function import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        return view('theme.backoffice.pages.banner.import');
    }

    public function make_import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        Excel::import(new BannerImport, $request->file('excel'));

        // CORREGIDO: Alerta de Banners
        alert('Éxito','Banners importados con éxito','success');
        return redirect()->route('backoffice.banner.index');
    }

    public function export(Request $request, User $user)
    {
        $this->authorize('export', $user);

        // CORREGIDO: Nombre del documento de descarga
        return Excel::download(new BannerExport, 'Banners.xlsx');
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
}
