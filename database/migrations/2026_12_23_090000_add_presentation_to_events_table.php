<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->string('person1_name')->nullable();
            $table->string('person2_name')->nullable();
            $table->string('person1_photo')->nullable();
            $table->string('person2_photo')->nullable();
            $table->text('story')->nullable();
            $table->text('program')->nullable();
            $table->string('dress_code')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn(['person1_name', 'person2_name', 'person1_photo', 'person2_photo', 'story', 'program', 'dress_code']);
        });
    }
};
