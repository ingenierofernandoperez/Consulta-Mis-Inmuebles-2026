<?php

namespace App\Http\Controllers;

use App\Models\Pqrsf;
use DataTables;
use Illuminate\Http\Request;

class PqrsfController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth']);
    }

    public function index(Request $request)
    {
        Pqrsf::ensureTableExists();

        if ($request->ajax()) {
            $statusFilter = trim((string) $request->input('status_filter', ''));
            $query = Pqrsf::select('id', 'type', 'name', 'email', 'phone', 'subject', 'status', 'created_at');

            if ($statusFilter !== '' && $statusFilter !== 'all') {
                $query->where('status', $statusFilter);
            }

            return DataTables::of($query)
                ->addIndexColumn()
                ->editColumn('type', function ($pqrsf) {
                    $colors = [
                        'Petición'     => 'cmi-badge-blue',
                        'Queja'        => 'cmi-badge-amber',
                        'Reclamo'      => 'cmi-badge-red',
                        'Sugerencia'   => 'cmi-badge-purple',
                        'Felicitación' => 'cmi-badge-green',
                    ];
                    $cls = $colors[$pqrsf->type] ?? 'cmi-badge-slate';
                    return '<span class="' . $cls . '">' . e($pqrsf->type) . '</span>';
                })
                ->editColumn('status', function ($pqrsf) {
                    $map = [
                        'Pendiente'  => 'cmi-badge-amber',
                        'En Proceso' => 'cmi-badge-blue',
                        'Resuelto'   => 'cmi-badge-green',
                    ];
                    $cls = $map[$pqrsf->status] ?? 'cmi-badge-slate';
                    return '<span class="' . $cls . '">' . e($pqrsf->status) . '</span>';
                })
                ->editColumn('created_at', function ($pqrsf) {
                    return $pqrsf->created_at ? $pqrsf->created_at->format('d/m/Y H:i') : '—';
                })
                ->addColumn('action', function ($pqrsf) {
                    $nameEsc = e($pqrsf->name);
                    $actions = '<div class="divAcciones">';
                    $actions .= '<a href="' . route('backoffice.pqrsf.show', $pqrsf) . '" class="cmi-row-view" title="Ver solicitud"><i class="material-icons">visibility</i><span>Ver</span></a>';
                    $actions .= '<a href="' . route('backoffice.pqrsf.edit', $pqrsf) . '" class="cmi-row-edit" title="Cambiar estado"><i class="material-icons">edit</i><span>Editar</span></a>';
                    $actions .= '<a href="javascript:void(0)" data-id="' . $pqrsf->id . '" data-name="' . $nameEsc . '" class="cmi-row-del botonEliminar" title="Eliminar registro"><i class="material-icons">delete</i><span>Eliminar</span></a>';
                    $actions .= '</div>';
                    return $actions;
                })
                ->rawColumns(['type', 'status', 'action'])
                ->make(true);
        }

        $stats = [
            'total'      => Pqrsf::count(),
            'pendiente'  => Pqrsf::where('status', 'Pendiente')->count(),
            'en_proceso' => Pqrsf::where('status', 'En Proceso')->count(),
            'resuelto'   => Pqrsf::where('status', 'Resuelto')->count(),
        ];

        return view('theme.backoffice.pages.pqrsf.index', compact('stats'));
    }

    public function create()
    {
        Pqrsf::ensureTableExists();
        return redirect()->route('frontoffice.pqrsf.index');
    }

    public function store(Request $request)
    {
        Pqrsf::ensureTableExists();
        $validated = $request->validate([
            'type' => 'required|string|max:50',
            'name' => 'required|string|max:150',
            'email' => 'required|email|max:150',
            'phone' => 'nullable|string|max:40',
            'subject' => 'required|string|max:200',
            'message' => 'required|string|max:5000',
        ]);
        $pqrsf = Pqrsf::create($validated + ['status' => 'Pendiente']);
        alert()->success('Éxito', 'PQRSF #' . $pqrsf->id . ' radicada correctamente.');
        return redirect()->route('backoffice.pqrsf.show', $pqrsf);
    }

    public function show(Pqrsf $pqrsf)
    {
        Pqrsf::ensureTableExists();
        return view('theme.backoffice.pages.pqrsf.show', compact('pqrsf'));
    }

    public function edit(Pqrsf $pqrsf)
    {
        Pqrsf::ensureTableExists();
        return view('theme.backoffice.pages.pqrsf.edit', compact('pqrsf'));
    }

    public function update(Request $request, Pqrsf $pqrsf)
    {
        Pqrsf::ensureTableExists();

        $request->validate([
            'status' => 'required|in:Pendiente,En Proceso,Resuelto',
        ]);

        $pqrsf->update(['status' => $request->status]);

        alert()->success('Actualizado', 'Estado de la PQRSF #' . $pqrsf->id . ' actualizado a "' . $request->status . '".');
        return redirect()->route('backoffice.pqrsf.index')->with('success', 'Estado de la PQRSF actualizado exitosamente.');
    }

    public function destroy(Request $request, Pqrsf $pqrsf)
    {
        Pqrsf::ensureTableExists();
        $id = $pqrsf->id;
        $pqrsf->delete();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'PQRSF #' . $id . ' eliminada correctamente.',
            ]);
        }

        alert()->success('Eliminado', 'PQRSF #' . $id . ' eliminada correctamente.');
        return redirect()->route('backoffice.pqrsf.index');
    }
}
