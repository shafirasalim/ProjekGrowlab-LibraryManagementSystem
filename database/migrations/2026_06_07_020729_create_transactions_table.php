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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id('trans_id');

            $table->string('trans_name');

            $table->unsignedBigInteger('borrowing_id');
            $table->unsignedBigInteger('stud_id');

            $table->date('trans_date');

            $table->foreign('borrowing_id')
                ->references('borrowing_id')
                ->on('borrowings')
                ->onDelete('cascade');

            $table->foreign('stud_id')
                ->references('stud_id')
                ->on('students')
                ->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
