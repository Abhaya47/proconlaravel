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
//        Schema::dropIfExists('points');
        Schema::create('points', function (Blueprint $table) {
            $table->id();
            $table->string('description');
            $table->integer('importance')->default(0)->nullable();
            $table->boolean('tag');
            $table->unsignedBigInteger('wholeListId');
            $table->foreign('wholeListId')->references('id')->on('wholeList')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('points');
    }
};
