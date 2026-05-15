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
        Schema::create('soldiers', function (Blueprint $table) {
            $table->id();



        $table->foreignId('armycorp_id')
              ->constrained()
              ->onDelete('cascade');

        $table->foreignId('quarter_id')
              ->constrained()
              ->onDelete('cascade');

         $table->foreignId('company_id')
              ->constrained()
              ->onDelete('cascade');


        $table->string('nombre');
        $table->string('apellido');
        $table->string('grado');
        $table->boolean('published')->default(true);




            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('soldiers');
    }
};
