<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('sport')->nullable();
            $table->string('level')->nullable();
            $table->string('city')->nullable();
            $table->text('goals')->nullable();
            $table->text('bio')->nullable();
            $table->string('avatar')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['sport', 'level', 'city', 'goals', 'bio', 'avatar']);
        });
    }
};
