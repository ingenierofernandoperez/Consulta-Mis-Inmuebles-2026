<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Faq;
use App\Http\Requests\Faq\StoreRequest;
use App\Http\Requests\Faq\UpdateRequest;
use Illuminate\Http\Request;
use DataTables;

class FaqController extends Controller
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
    public function index(Request $request, Faq $faq)
    {
        //$this->authorize('index', User::class); // Descomentar cuando se configuren las políticas
        if ($request->ajax()) {
            $faqs = Faq::select(
                'faqs.id',
                'faqs.question',
                'faqs.active',
                'faqs.useful_yes',
                'faqs.useful_no',
                'faqs.order_by'
            )
            ->orderBy('faqs.order_by', 'asc')
            ->orderBy('faqs.id', 'asc')
            ->get();

            return DataTables::of($faqs)
            ->editColumn('question', function($row) {
                return strip_tags(html_entity_decode($row->question));
            })
            ->addColumn('btn', 'theme.backoffice.pages.faq.includes.actions')
            ->rawColumns(['btn'])
            ->make(true);
        }
        return view('theme.backoffice.pages.faq.index', compact('faq'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //$this->authorize('create', User::class); // Descomentar cuando se configuren las políticas
        return view('theme.backoffice.pages.faq.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreRequest $request, Faq $faq)
    {
        $faq->store($request);
        alert()->success('Éxito','La pregunta frecuente se ha creado.');
        return redirect()->route('backoffice.faq.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Faq  $faq
     * @return \Illuminate\Http\Response
     */
    public function show(Faq $faq)
    {
        //$this->authorize('view', User::class);
        return view('theme.backoffice.pages.faq.show', [
            'faq' => $faq,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Faq  $faq
     * @return \Illuminate\Http\Response
     */
    public function edit(Faq $faq)
    {
        //$this->authorize('update', User::class);
        return view('theme.backoffice.pages.faq.edit', [
            'faq' => $faq,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Faq  $faq
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateRequest $request, Faq $faq)
    {
        $faq->my_update($request);
        alert()->success('Éxito','La pregunta frecuente se ha actualizado.');
        return redirect()->route('backoffice.faq.show', $faq);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Faq  $faq
     * @return \Illuminate\Http\Response
     */
    public function destroy(Faq $faq)
    {
        //$this->authorize('delete', User::class);
        $faq->delete();
        alert()->success('Éxito','La pregunta frecuente se ha eliminado.');
        return redirect()->route('faq.index');
    }
}
