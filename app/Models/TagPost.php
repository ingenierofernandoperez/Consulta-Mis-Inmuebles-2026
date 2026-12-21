<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class TagPost extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'tag_posts';

    protected $primaryKey = 'id';

    protected $dates = ['deleted_at'];

    protected $fillable = [
        'name',
        'slug',
        'active',
    ];

    public static function ensureTableExists(): void
    {
        try {
            if (!\Illuminate\Support\Facades\Schema::hasTable('tag_posts')) {
                \Illuminate\Support\Facades\Schema::create('tag_posts', function (\Illuminate\Database\Schema\Blueprint $table) {
                    $table->id();
                    $table->string('name');
                    $table->string('slug')->nullable();
                    $table->string('active', 10)->default('Si');
                    $table->timestamps();
                    $table->softDeletes();
                });
            }
        } catch (\Throwable $e) {
            // Silencioso si no hay permisos DDL
        }
    }

    public function store($request)
    {
        $slug = trim((string) $request->input('slug')) !== ''
            ? Str::slug($request->input('slug'), '-')
            : Str::slug($request->input('name'), '-');

        return self::create([
            'name' => $request->input('name'),
            'slug' => $slug,
            'active' => $request->input('active', 'Si'),
        ]);
    }

    public function my_update($request)
    {
        $slug = trim((string) $request->input('slug')) !== ''
            ? Str::slug($request->input('slug'), '-')
            : Str::slug($request->input('name'), '-');

        $this->update([
            'name' => $request->input('name'),
            'slug' => $slug,
            'active' => $request->input('active', $this->active ?? 'Si'),
        ]);
    }

    // RECUPERACION

    public function createdData()
    {
        if (!is_null($this->created_at)) {
            $months = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
            $created = Carbon::parse($this->created_at);
            return 'El día ' . $created->format('d') . ' de ' . $months[$created->format('n') - 1] . ' de ' . $created->format('Y');
        }
        return 'Indefinido';
    }

    public function updatedData()
    {
        if (!is_null($this->updated_at)) {
            $months = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
            $updated = Carbon::parse($this->updated_at);
            return 'El día ' . $updated->format('d') . ' de ' . $months[$updated->format('n') - 1] . ' de ' . $updated->format('Y');
        }
        return 'Indefinido';
    }

    public function deletedData()
    {
        if (!is_null($this->deleted_at)) {
            $months = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
            $deleted = Carbon::parse($this->deleted_at);
            return 'El día ' . $deleted->format('d') . ' de ' . $months[$deleted->format('n') - 1] . ' de ' . $deleted->format('Y');
        }
        return 'Indefinido';
    }
}
