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
       Schema::create('reports', function (Blueprint $table) {
            $table->id('report_id');

            $table->unsignedBigInteger('trans_id');
            $table->unsignedBigInteger('borrowing_id');

            $table->date('report_date');

            $table->foreign('trans_id')
                ->references('trans_id')
                ->on('transactions')
                ->onDelete('cascade');

            $table->foreign('borrowing_id')
                ->references('borrowing_id')
                ->on('borrowings')
                ->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
