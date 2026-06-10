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
        Schema::create('students', function (Blueprint $table) {
            $table->id('stud_id');
            $table->string('fname');
            $table->string('lname');
            $table->enum('gender', ['Male', 'Female']);
            $table->integer('age')->nullable();
            $table->string('contact_id')->nullable();
            $table->string('stud_email')->unique();
            $table->string('stud_pass');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
