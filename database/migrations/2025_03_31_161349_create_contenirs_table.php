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
        Schema::create('contenirs', function (Blueprint $table) {
            $table->primary(['bulletins_id', 'matieres_id']);
            $table->foreignId('bulletins_id')->constrained('bulletins')->onDelete('cascade');
            $table->foreignId('matieres_id')->constrained('matieres')->onDelete('cascade');
            $table->float('note');
            $table->string('observation');
            $table->timestamps();

            $table->engine = 'InnoDB';
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contenirs');
    }
};
