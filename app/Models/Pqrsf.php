<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class Pqrsf extends Model
{
    use HasFactory;

    protected $table = 'pqrsfs';

    protected $fillable = [
        'type',
        'name',
        'email',
        'phone',
        'subject',
        'message',
        'status',
    ];

    /**
     * Garantiza de forma idempotente que la tabla `pqrsfs` exista en producción.
     */
    public static function ensureTableExists(): void
    {
        if (!Schema::hasTable('pqrsfs')) {
            Schema::create('pqrsfs', function (Blueprint $table) {
                $table->id();
                $table->enum('type', ['Petición', 'Queja', 'Reclamo', 'Sugerencia', 'Felicitación']);
                $table->string('name');
                $table->string('email');
                $table->string('phone')->nullable();
                $table->string('subject')->nullable();
                $table->text('message');
                $table->enum('status', ['Pendiente', 'En Proceso', 'Resuelto'])->default('Pendiente');
                $table->timestamps();
            });
        }
    }
}
