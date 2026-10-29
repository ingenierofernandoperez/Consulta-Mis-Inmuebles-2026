<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;

class CashReceipt extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'cash_receipts';

    protected $primaryKey = 'id';

    protected $fillable = [
    	'received_from',
        'document_number',
        'concept',
        'total',
        'payment',
        'balance',
        'date'
    ];

    protected $dates = [
      'deleted_at'
    ];

    public function store($request)
    {
        return self::create($request->all());
    }

    public function my_update($request)
    {
        self::update($request->all());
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

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
}
