<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $columns = [
            'person1_name' => 'string',
            'person1_photo' => 'string',
            'person2_name' => 'string',
            'person2_photo' => 'string',
            'story' => 'text',
            'program' => 'text',
            'dress_code' => 'string',
        ];

        foreach ($columns as $name => $type) {
            if (! Schema::hasColumn('events', $name)) {
                Schema::table('events', fn (Blueprint $table) => $table->{$type}($name)->nullable());
            }
        }
    }

    public function down(): void
    {
        // Rien : certaines colonnes viennent d'une autre migration
    }
};
