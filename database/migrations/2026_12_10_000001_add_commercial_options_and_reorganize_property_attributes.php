<?php

use App\Services\PropertyAttributeCatalog;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCommercialOptionsAndReorganizePropertyAttributes extends Migration
{
    /**
     * Nuevas opciones comerciales, de servicios y de convivencia en `properties`.
     */
    protected array $commercialColumns = [
        'has_deposit',
        'pets_allowed',
        'coexistence_manual',
        'utilities_included',
        'private_security',
        'accepts_financing',
        'accepts_swap',
        'immediate_delivery',
        'is_new_project',
        'short_term_rental',
        'deed_ready',
        'shared_commission',
    ];

    public function up()
    {
        if (Schema::hasTable('properties')) {
            Schema::table('properties', function (Blueprint $table) {
                foreach ($this->commercialColumns as $column) {
                    if (!Schema::hasColumn('properties', $column)) {
                        $table->string($column, 10)->default('No')->nullable();
                    }
                }
            });
        }

        // Reorganizar, normalizar y completar los catálogos de atributos internos, externos y del sector
        PropertyAttributeCatalog::reorganizeAndSeed();
    }

    public function down()
    {
        if (Schema::hasTable('properties')) {
            $existing = array_values(array_filter($this->commercialColumns, function ($col) {
                return Schema::hasColumn('properties', $col);
            }));

            if (!empty($existing)) {
                Schema::table('properties', function (Blueprint $table) use ($existing) {
                    $table->dropColumn($existing);
                });
            }
        }
    }
}
