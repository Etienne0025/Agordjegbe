<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['color_main', 'color_accent'] as $name) {
            if (! Schema::hasColumn('events', $name)) {
                Schema::table('events', fn (Blueprint $table) => $table->string($name, 7)->nullable());
            }
        }
    }

    public function down(): void
    {
        Schema::table('events', fn (Blueprint $table) => $table->dropColumn(['color_main', 'color_accent']));
    }
};
