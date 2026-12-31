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
        Schema::create('bucket_metrics', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('bucket');

            $table->integer('accounts')->default(0);
            $table->decimal('current_balance', 18, 2)->default(0);

            $table->foreign('bucket')
                  ->references('id')
                  ->on('buckets')
                  ->onDelete('cascade');

            $table->index('bucket');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bucket_metrics');
    }
};
