<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('reparations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vehicule_id')
                  ->constrained()
                  ->onUpdate('cascade')
                  ->onDelete('cascade');
            $table->foreignId('technicien_id')
                  ->constrained()
                  ->onUpdate('cascade')
                  ->onDelete('set null');
            $table->date('date');
            $table->integer('duree_main_oeuvre')->nullable()->comment('en minutes');
            $table->text('objet_reparation');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('reparations');
    }
};