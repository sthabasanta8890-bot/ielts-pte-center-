<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private array $columns = ['test_type', 'destination', 'overall', 'listening', 'reading', 'writing', 'speaking'];

    public function up(): void
    {
        Schema::table('testimonials', function (Blueprint $t) {
            foreach ($this->columns as $column) {
                $t->string($column, 100)->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('testimonials', fn (Blueprint $t) => $t->dropColumn($this->columns));
    }
};
