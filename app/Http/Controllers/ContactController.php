<?php
namespace App\Http\Controllers;
use App\Events\ContactDispatched;
use App\Events\ContactForwarded;
use App\Models\User;
use App\Models\Contact;
use App\Exports\ContactExport;
use App\Imports\ContactImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Requests\Contact\StoreRequest;
use App\Http\Requests\Contact\UpdateRequest;
use App\Mail\ContactMessage;
use App\Mail\MensajeDeContacto;
use App\Models\Index;
use App\Models\TypeForm;
use Auth;
use Illuminate\Http\Request;
use DataTables;
use Validator;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;

class ContactController extends Controller
{
    public function __construct()
    {
        $this->middleware(['web', 'guest', 'auth']);
    }

    public function viewany()
    {
        //
    }

    public function index(Request $request, Index $index, Contact $contact)
    {
        $view = (isset($_GET['view'])) ? $_GET['view'] : null;
        $this->authorize('index', User::class);
        if ($request->ajax()) {
            $contacts = Contact::withTrashed()->select(
                'contacts.id',
                'type_forms.name AS type_form',
                'contacts.name',
                'contacts.phone',
                'contacts.email',
                'contacts.subject',
                'contacts.message',
                'contacts.address_ip',
                'contacts.redirect',
                'contacts.active',
                'contacts.created_at',
                'contacts.updated_at',
                'contacts.deleted_at',
            )
            ->join('type_forms', 'contacts.type_form_id', '=', 'type_forms.id')
            ->get();
            return Datatables::of($contacts)->addIndexColumn()
                ->addColumn('action', function($contact){
                    $actions = '<div class="divAcciones">';
                    $actions .= '<a href="'.route("frontoffice.contact.show", $contact).'" data-contact="'.$contact.'" data-code="'.$contact->code.'" data-id="'.$contact->id.'" class="dt-button text-black"><i class="material-icons" style="font-size: 15px;">remove_red_eye</i></a>';
                    $actions .= '<a href="'.route("frontoffice.contact.edit", $contact).'" data-contact="'.$contact.'" data-code="'.$contact->code.'" data-id="'.$contact->id.'" class="dt-button text-black"><i class="material-icons" style="font-size: 15px;">edit</i></a>';
                    $actions .= '<a href="javascript:void(0)" data-name="'.$contact->name.'" data-contact="'.$contact.'" data-id="'.$contact->id.'" class="dt-button text-black botonEliminar"><i class="material-icons" style="font-size: 15px;">delete</i></a>';
                    $actions .= '</div>';
                    return $actions;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('theme.frontoffice.pages.contact.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(User $user, Contact $contact)
    {
        $view = (isset($_GET['view'])) ? $_GET['view'] : null;
        $this->authorize('create', $contact);
        return view('theme.frontoffice.pages.contactanos.index');
    }
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreRequest $request, Contact $contact)
    {
        $contact = $contact->store($request);
        Mail::to($contact->agency->email)->queue(new MensajeDeContacto($contact));
        $contact->save();
        alert()->success('Éxito','Hola!, gracias por tu mensaje se ha enviado con éxito.');
        return redirect()->back();
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Contact  $contact
     * @return \Illuminate\Http\Response
     */
    public function show(User $user, Contact $contact)
    {
        $view = (isset($_GET['view'])) ? $_GET['view'] : null;
        $this->authorize('view', $contact);
        return view('theme.frontoffice.pages.contact.show', [
            'contact' => $contact,
            'type_forms' => TypeForm::all(),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Contact  $contact
     * @return \Illuminate\Http\Response
     */
    public function edit(User $user, Contact $contact)
    {
        $this->authorize('update', $contact);
        return view('theme.frontoffice.pages.contact.edit', [
            'contact' => $contact,
            'type_forms' => TypeForm::where('active', '=', 'Si')
            ->orderBy('name', 'ASC')->get(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Contact  $contact
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateRequest $request, Contact $contact)
    {
        $contact->my_update($request);
        $contact->address_ip = $request->ip();
        $contact->update();
        event(new ContactForwarded("consultamisinmuebles@gmail.com"));
        return redirect()->route('frontoffice.contact.show',$contact);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Contact  $contact
     * @return \Illuminate\Http\Response
     */
    public function destroy(User $user, Contact $contact)
    {
        $this->authorize('delete', $contact);
        $contact->delete();
        return response()->json(['success' => true, 'message' => "Mensaje Eliminado exitosamente."], 200);
    }

    public function restore(Contact $contact, User $user)
    {
        $this->authorize('restore', $contact);
        return view('frontoffice.contact.restore', [
            'contacts' => Contact::onlyTrashed()->get(),
        ]);
    }

    public function make_restore(Contact $contact, User $user)
    {
        $this->authorize('make-restore-contact', $user);
        $contact->restore();
        alert('Éxito','Mensaje restaurado','success');
        return redirect()->route('frontoffice.contact.index');
    }

    public function forcedelete(User $user, Contact $contact)
    {
        $this->authorize('force-delete', $contact);
    }

    public function print(User $user, Contact $contact)
    {
        //
    }

    public function export(Request $request, User $user, Contact $contact)
    {
        $this->authorize('export', $contact);
        return Excel::download(new ContactExport, 'Mensajes.xlsx');
        return redirect()->route('frontoffice.contact.index');
        alert('Éxito','Mensajes exportados','success');
    }

    public function import(Request $request, User $user, Contact $contact)
    {
        $this->authorize('import', $contact);
        return view('theme.frontoffice.pages.contact.import');
    }

    public function make_import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        Excel::import(new ContactImport, $request->file('excel'));
        return redirect()->route('frontoffice.contact.index');
        alert('Éxito','Mensajes importados','success');
    }
}
