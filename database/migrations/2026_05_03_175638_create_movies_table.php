<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('movies', function (Blueprint $table) {
    $table->id();
    $table->string('title');
    $table->text('overview');
    $table->string('poster')->nullable();
    $table->float('rating')->nullable();
    $table->integer('category_id');
    $table->timestamps(); // 👈 ESTO ES LO QUE FALTABA
});
}
};
