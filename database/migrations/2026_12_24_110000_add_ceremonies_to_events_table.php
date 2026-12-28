<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['person1_family' => 'string', 'person2_family' => 'string', 'ceremonies' => 'json', 'contacts' => 'string'] as $name => $type) {
            if (! Schema::hasColumn('events', $name)) {
                Schema::table('events', fn (Blueprint $table) => $table->{$type}($name)->nullable());
            }
        }
    }

    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn(['person1_family', 'person2_family', 'ceremonies', 'contacts']);
        });
    }
};
