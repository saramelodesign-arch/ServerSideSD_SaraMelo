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
    Schema::create('gifts', function (Blueprint $table) {
        $table->id();

        // nome da prenda
        $table->string('name');

        // valor previsto
        $table->decimal('expected_value', 8, 2);

        // valor gasto 
        $table->decimal('spent_value', 8, 2)->nullable();

        // user que recebe a prenda
        $table->unsignedBigInteger('user_id');

        // foreign key com cascade
        $table->foreign('user_id')
              ->references('id')
              ->on('users')
              ->onDelete('cascade');

        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gifts');
    }
};
