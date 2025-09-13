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
        Schema::create('litseys', function (Blueprint $table) {
            $table->id();
            $table->string('firstname');
            $table->string('lastname');
            $table->string('father_name');
            $table->integer('tel')->nullable();
            $table->string('adress')->nullable();
            $table->string('birthday');
            $table->string('gender');
            $table->string('passport_id');
            $table->string('picture')->default('./default.png');   ;
            $table->string('group');
            $table->integer('course');
            $table->decimal('gpa')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('litseys');
    }
};
