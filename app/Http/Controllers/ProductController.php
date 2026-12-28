<?php
namespace App\Http\Controllers;
use App\Models\Product;
use App\Models\User;
use App\Exports\ProductExport;
use App\Imports\ProductImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Requests\Product\StoreRequest;
use App\Http\Requests\Product\UpdateRequest;
use App\Models\TypePeriod;
use App\Models\TypeProduct;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;
use DataTables;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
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
    public function index(Request $request, Product $product)
    {
        $this->authorize('index', User::class);
        if ($request->ajax()) {
            $products = Product::select(
                'products.id',
                'products.slug',
                'products.code',
                'products.name',
                'products.image',
                'products.description',
                'products.sale_price',
                'products.active',
                'type_products.name AS type',
            )
            ->join('type_products', 'products.type_product_id', '=', 'type_products.id')
            ->get();
            return Datatables::of($products)->addIndexColumn()
                ->addColumn('action', function($product){
                    $actions = '<div class="divAcciones">';
                    $actions .= '<a href="'.route("backoffice.product.show", $product).'" data-product="'.$product.'" data-code="'.$product->code.'" data-id="'.$product->id.'" class="dt-button text-black">Ver</a>';
                    $actions .= '<a href="'.route("backoffice.product.edit", $product).'" data-product="'.$product.'" data-code="'.$product->code.'" data-id="'.$product->id.'" class="dt-button text-black">Editar</a>';
                    $actions .= '<a href="javascript:void(0)" data-name="'.$product->name.'" data-product="'.$product.'" data-id="'.$product->id.'" class="dt-button text-black botonEliminar">Eliminar</a>';
                    $actions .= '</div>';
                    return $actions;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('theme.backoffice.pages.product.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $this->authorize('create', User::class);
        return view('theme.backoffice.pages.product.create', [
            'type_products' => TypeProduct::where('active', '=', 'Si')->get(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreRequest $request, Product $product)
    {
        $product = $product->store($request);
        if ($request->hasFile('image'))
        {
            $mainImage = $request->file('image');
            $nameImage = $product->slug.'.'.$mainImage->getClientOriginalExtension();
            $routeImageImage = 'images/products/image/';
            $productImage = $mainImage->move($routeImageImage, $nameImage);
            \App\Support\BackofficeCrudHelper::safeResize($productImage, 1920, 1080);
            $product->image = $nameImage;
        }
        if ($request->hasFile('file'))
        {
            $mainFile = $request->file('file');
            $nameFile = $product->slug.'.pdf';
            $routeImageFile = 'archives/products/file/';
            $mainFile->move($routeImageFile, $nameFile);
            $product->file = $nameFile;
        }
        if (empty($product->code)) {
            $product->code = 'CMI-PRD-' . str_pad((string) $product->id, 5, '0', STR_PAD_LEFT);
        }
        \App\Support\BarcodeService::generateForProduct($product, false);
        $product->save();
        return redirect()->route('backoffice.product.show', $product);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Product  $product
     * @return \Illuminate\Http\Response
     */
    public function show(Product $product)
    {
        $this->authorize('view', $product);
        return view('theme.backoffice.pages.product.show', [
            'product' => Product::withTrashed()->find($product->id),
            'type_products' => TypeProduct::where('active', '=', 'Si')->get(),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Product  $product
     * @return \Illuminate\Http\Response
     */
    public function edit(Product $product)
    {
        $this->authorize('update', $product);
        return view('theme.backoffice.pages.product.edit', [
            'product' => $product,
            'type_products' => TypeProduct::where('active', '=', 'Si')->get(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Product  $product
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateRequest $request, Product $product)
    {
        $product->my_update($request);
        if ($request->hasFile('image'))
        {
            $mainImage = $request->file('image');
            $nameImage = $product->slug.'.'.$mainImage->getClientOriginalExtension();
            $routeImageImage = 'images/products/image/';
            $productImage = $mainImage->move($routeImageImage, $nameImage);
            \App\Support\BackofficeCrudHelper::safeResize($productImage, 1920, 1080);
            $product->image = $nameImage;
        }
        if ($request->hasFile('file'))
        {
            $mainFile = $request->file('file');
            $nameFile = $product->slug.'.pdf';
            $routeImageFile = 'archives/products/file/';
            $mainFile->move($routeImageFile, $nameFile);
            $product->file = $nameFile;
        }
        if (empty($product->code)) {
            $product->code = 'CMI-PRD-' . str_pad((string) $product->id, 5, '0', STR_PAD_LEFT);
        }
        \App\Support\BarcodeService::generateForProduct($product, false);
        $product->update();
        //$view = (isset($_GET['view'])) ? $_GET['view'] : null;
        return redirect()->route('backoffice.product.show',$product);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Product  $product
     * @return \Illuminate\Http\Response
     */
    public function destroy(Product $product)
    {
        $this->authorize('delete', $product);
        $product->delete();
        return response()->json(['success' => true, 'message' => "Producto eliminado exitosamente."], 200);
    }

    public function restore(Request $request)
    {
        return \App\Support\BackofficeCrudHelper::renderRestoreView(\App\Models\Product::class, 'Enseres / Productos', 'backoffice.product.index', 'backoffice.product.make_restore');
    }

    public function make_restore(Request $request, $id = null)
    {
        return \App\Support\BackofficeCrudHelper::handleMakeRestore($request, \App\Models\Product::class, 'backoffice.product.index', 'Enseres / Productos', $id);
    }

    public function forcedelete(Product $product)
    {
        $this->authorize('forcedelete', $product);
        $image = $product->image;
        $image_path = 'images/products/image/'.$image;
        if(File::exists($image_path))
        {
            File::delete($image_path);
        }
        $short_logo = $product->short_logo;
        $short_logo_path = 'images/products/short_logo/'.$short_logo;
        if(File::exists($short_logo_path))
        {
            File::delete($short_logo_path);
        }
        $file = $product->file;
        $file_path = 'archives/products/file/'.$file;
        if(File::exists($file_path))
        {
            File::delete($file_path);
        }
        $product->delete();
        alert('Éxito','Producto eliminado', 'success')->showConfirmButton();
        return redirect()->route('backoffice.product.index');
    }

    public function print()
    {
        return redirect()->route('backoffice.product.index', ['auto_print' => 1]);
    }

    public function import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        return view('theme.backoffice.pages.product.import');
    }

    public function make_import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        Excel::import(new ProductImport, $request->file('excel'));
        return redirect()->route('backoffice.product.index');
        alert('Éxito','Productos importados','success');
    }

    public function export(Request $request, User $user)
    {
        $this->authorize('export', $user);
        return Excel::download(new ProductExport, 'Productos.xlsx');
        return redirect()->route('backoffice.product.index');
        alert('Éxito','Productos exportados','success');
    }
}
