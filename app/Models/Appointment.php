<?php

namespace App\Models;
use App\Models\User;
use App\Models\InvoiceMeta;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
    	'date',
        'agente_id',
        'status',
        'user_id',
        'invoice_id',
        'active',
    ];

    protected $dates = [
        'date', 'deleted_at'
    ];

    // RELACIONES

	public function invoice()
    {
      return $this->belongsTo(Invoice::class);
    }

    public function user()
    {
      return $this->belongsTo(User::class);
    }

// ALMACENAMIENTO

    public function store($request, $invoice)
    {
    	$date = Carbon::createFromFormat('Y-m-d H:i', $request->date_submit . ' ' . $request->time_submit);

    	InvoiceMeta::create([
    		'key' => 'agente',
    		'value' => $request->agente,
    		'invoice_id' => $invoice->id
    	]);

        InvoiceMeta::create([
            'key' => 'concept',
            'value' => 'Evento',
            'invoice_id' => $invoice->id
        ]);

    	return self::create([
    		'date' => $date->toDateTimeString(),
    		'agente_id' => $request->agente,
    		'status' => 'pendiente',
    		'user_id' => $invoice->user->id,
    		'invoice_id' => $invoice->id
    	]);
    }

    public function my_update($request)
    {
        $date = Carbon::createFromFormat('Y-m-d H:i', $request->date_submit . ' ' . $request->time_submit);
        $invoice_status = ($request->status == 'completado') ? 'aprobado' : $request->status ;

        self::update([
            'date' => $date->toDateTimeString(),
            'status' => $request->status
        ]);
        $this->invoice->update([
            'status' => $invoice_status
        ]);

    }
// RECUPERAR INFORMACION

    public function agente()
    {
        $agente = User::find($this->agente_id);
        return $agente;
    }

    public function createdData()
    {
      if(!is_null($this->created_at))
      {
        $registered = $this->created_at;
        $months = array("Enero","Febrero","Marzo","Abril","Mayo","Junio","Julio","Agosto","Septiembre","Octubre","Noviembre","Diciembre");
        $created = Carbon::parse($registered);
        $month = $months[($created->format('n')) - 1];
        $published = 'El día '.$created->format('d').' de '.$month.' de '.$created->format('Y');
        $msj = $published;
      } else
      {
        $msj = 'Indefinido';
      }
      return $msj;
    }

    public function updatedData()
    {
      if(!is_null($this->updated_at))
      {
        $edited = $this->updated_at;
        $months = array("Enero","Febrero","Marzo","Abril","Mayo","Junio","Julio","Agosto","Septiembre","Octubre","Noviembre","Diciembre");
        $updated = Carbon::parse($edited);
        $month = $months[($updated->format('n')) - 1];
        $republished = 'El día '.$updated->format('d').' de '.$month.' de '.$updated->format('Y');
        $msj = $republished;
      } else
      {
        $msj = 'Indefinido';
      }
      return $msj;
    }

    public function deletedData()
    {
      if(!is_null($this->deleted_at))
      {
        $killed = $this->deleted_at;
        $months = array("Enero","Febrero","Marzo","Abril","Mayo","Junio","Julio","Agosto","Septiembre","Octubre","Noviembre","Diciembre");
        $deleted = Carbon::parse($killed);
        $month = $months[($deleted->format('n')) - 1];
        $delpublished = 'El día '.$deleted->format('d').' de '.$month.' de '.$deleted->format('Y');
        $msj = $delpublished;
      } else
      {
        $msj = 'Indefinido';
      }
      return $msj;
    }
}
