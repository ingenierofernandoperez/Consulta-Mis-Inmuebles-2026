<?php
namespace App\Http\Controllers;
use App\Models\Inventory;
use App\Models\User;
use App\Exports\InventoryExport;
use App\Imports\InventoryImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Requests\Inventory\StoreRequest;
use App\Http\Requests\Inventory\UpdateRequest;
use App\Models\TypePeriod;
use App\Models\TypeInventory;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;
use DataTables;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\DB;

class InventoryController extends Controller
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
     * @return \Illuminate\Http\JsonResponse|\Illuminate\Contracts\View\View|\Illuminate\Contracts\View\Factory
     */
    public function index(Request $request, Inventory $inventory)
    {
        $this->authorize('index', User::class);
        if ($request->ajax()) {
            $inventories = Inventory::select(
                'inventories.id',
                'inventories.slug',
                'inventories.code',
                'inventories.name',
                'inventories.image',
                'inventories.description',
                'inventories.sale_price',
                'inventories.active',
                'type_inventories.name AS type',
            )
            ->join('type_inventories', 'inventories.type_inventory_id', '=', 'type_inventories.id')
            ->get();
            return Datatables::of($inventories)->addIndexColumn()
                ->addColumn('action', function($inventory){
                    $actions = '<div class="divAcciones">';
                    $actions .= '<a href="'.route("backoffice.inventory.show", $inventory).'" data-inventory="'.$inventory.'" data-code="'.$inventory->code.'" data-id="'.$inventory->id.'" class="dt-button text-black">Ver</a>';
                    $actions .= '<a href="'.route("backoffice.inventory.edit", $inventory).'" data-inventory="'.$inventory.'" data-code="'.$inventory->code.'" data-id="'.$inventory->id.'" class="dt-button text-black">Editar</a>';
                    $actions .= '<a href="javascript:void(0)" data-name="'.$inventory->name.'" data-inventory="'.$inventory.'" data-id="'.$inventory->id.'" class="dt-button text-black botonEliminar">Eliminar</a>';
                    $actions .= '</div>';
                    return $actions;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('theme.backoffice.pages.inventory.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $this->authorize('create', User::class);
        return view('theme.backoffice.pages.inventory.create', [
            'type_inventories' => TypeInventory::where('active', '=', 'Si')->get(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreRequest $request, Inventory $inventory)
    {
        $inventory = $inventory->store($request);
        if ($request->hasFile('image'))
        {
            $mainImage = $request->file('image');
            $nameImage = $inventory->slug.'.'.$mainImage->getClientOriginalExtension();
            $routeImageImage = 'images/inventories/image/';
            $inventoryImage = $mainImage->move($routeImageImage, $nameImage);
            Image::make($inventoryImage)->resize(1920, 1080, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            })->save($inventoryImage);
            $inventory->image = $nameImage;
        }
        if ($request->hasFile('file'))
        {
            $mainFile = $request->file('file');
            $nameFile = $inventory->slug.'.pdf';
            $routeImageFile = 'archives/inventories/file/';
            $mainFile->move($routeImageFile, $nameFile);
            $inventory->file = $nameFile;
        }
        $inventory->save();
        return redirect()->route('backoffice.inventory.show', $inventory);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Inventory  $product
     * @return \Illuminate\Http\Response
     */
    public function show(Inventory $inventory)
    {
        $this->authorize('view', $inventory);
        return view('theme.backoffice.pages.inventory.show', [
            'inventory' => Inventory::withTrashed()->find($inventory->id),
            'type_inventories' => TypeInventory::where('active', '=', 'Si')->get(),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Inventory  $inventory
     * @return \Illuminate\Http\Response
     */
    public function edit(Inventory $inventory)
    {
        $this->authorize('update', $inventory);
        return view('theme.backoffice.pages.inventory.edit', [
            'inventory' => $inventory,
            'type_inventories' => TypeInventory::where('active', '=', 'Si')->get(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Inventory  $inventory
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateRequest $request, Inventory $inventory)
    {
        $inventory->my_update($request);
        if ($request->hasFile('image'))
        {
            $mainImage = $request->file('image');
            $nameImage = $inventory->slug.'.'.$mainImage->getClientOriginalExtension();
            $routeImageImage = 'images/inventories/image/';
            $inventoryImage = $mainImage->move($routeImageImage, $nameImage);
            Image::make($inventoryImage)->resize(1920, 1080, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            })->save($inventoryImage);
            $inventory->image = $nameImage;
        }
        if ($request->hasFile('file'))
        {
            $mainFile = $request->file('file');
            $nameFile = $inventory->slug.'.pdf';
            $routeImageFile = 'archives/inventories/file/';
            $mainFile->move($routeImageFile, $nameFile);
            $inventory->file = $nameFile;
        }
        $inventory->code = 'cmi-'.$inventory->id;
        $inventory->update();
        //$view = (isset($_GET['view'])) ? $_GET['view'] : null;
        return redirect()->route('backoffice.inventory.show',$inventory);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Inventory  $inventory
     * @return \Illuminate\Http\Response
     */
    public function destroy(Inventory $inventory)
    {
        $this->authorize('delete', $inventory);
        $inventory->delete();
        return response()->json(['success' => true, 'message' => "Inventario eliminado exitosamente."], 200);
    }

    public function restore(Inventory $inventory)
    {
        //
    }

    public function forcedelete(Inventory $inventory, User $user)
    {
        $this->authorize('forcedelete', $user);
        $image = $inventory->image;
        $image_path = 'images/inventories/image/'.$image;
        if(File::exists($image_path))
        {
            File::delete($image_path);
        }
        $short_logo = $inventory->short_logo;
        $short_logo_path = 'images/inventories/short_logo/'.$short_logo;
        if(File::exists($short_logo_path))
        {
            File::delete($short_logo_path);
        }
        $file = $inventory->file;
        $file_path = 'archives/inventories/file/'.$file;
        if(File::exists($file_path))
        {
            File::delete($file_path);
        }
        $inventory->delete();
        alert('Éxito','Inventario eliminado', 'success')->showConfirmButton();
        return redirect()->route('backoffice.inventory.index');
    }

    public function print(Inventory $product)
    {
        //
    }

    public function import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        return view('theme.backoffice.pages.inventory.import');
    }

    public function make_import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        Excel::import(new InventoryImport, $request->file('excel'));
        return redirect()->route('backoffice.inventory.index');
        alert('Éxito','Inventarios importados','success');
    }

    public function export(Request $request, User $user)
    {
        $this->authorize('export', $user);
        return Excel::download(new InventoryExport, 'Inventarios.xlsx');
        return redirect()->route('backoffice.inventory.index');
        alert('Éxito','Inventarios exportados','success');
    }
}
