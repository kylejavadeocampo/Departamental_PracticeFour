<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('muralinspection', function (Blueprint $table) {
            $table->id();

            $table -> foreignId('user_id')
                   -> constrained('users')
                   -> onDelete('cascade');
            $table -> string('mural_id');
            $table -> string('mural_name', 50);
            $table -> enum('site_type', ['Park', 'School', 'Public Market', 'Community Center']);
            $table -> date('inspection_date');
            $table -> enum('condition', ['Good', 'Faded', 'Peeling', 'Damaged']);
            $table -> unsignedInteger('affected_area_percent');
            $table -> text('inspection_notes');
            $table -> enum('follow_up_priority', ['Routine', 'Schedule', 'Urgent']);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('muralinspection');
    }
};
