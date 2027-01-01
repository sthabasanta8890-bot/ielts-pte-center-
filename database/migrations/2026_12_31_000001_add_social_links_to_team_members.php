<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('team_members', function (Blueprint $t) {
            $t->string('linkedin', 300)->nullable();
            $t->string('facebook', 300)->nullable();
            $t->string('instagram', 300)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('team_members', function (Blueprint $t) {
            $t->dropColumn(['linkedin', 'facebook', 'instagram']);
        });
    }
};
