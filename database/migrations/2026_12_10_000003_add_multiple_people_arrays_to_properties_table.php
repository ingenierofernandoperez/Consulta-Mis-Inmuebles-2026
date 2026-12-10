<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddMultiplePeopleArraysToPropertiesTable extends Migration
{
    protected array $peopleColumns = [
        'agents_ids',
        'owners_ids',
        'referers_ids',
        'tenants_ids',
        'debtors_ids',
    ];

    public function up()
    {
        if (Schema::hasTable('properties')) {
            Schema::table('properties', function (Blueprint $table) {
                foreach ($this->peopleColumns as $col) {
                    if (!Schema::hasColumn('properties', $col)) {
                        $table->text($col)->nullable();
                    }
                }
            });
        }
    }

    public function down()
    {
        if (Schema::hasTable('properties')) {
            $existing = array_values(array_filter($this->peopleColumns, fn($c) => Schema::hasColumn('properties', $c)));
            if (!empty($existing)) {
                Schema::table('properties', function (Blueprint $table) use ($existing) {
                    $table->dropColumn($existing);
                });
            }
        }
    }
}
