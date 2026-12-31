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
        Schema::create('telephony_servers', function (Blueprint $table) {
            $table->id();
            $table->string('name',100); 
            $table->string('type',20)->default('Vicidial'); 
            $table->string('url',500); 
            $table->string('api_user',50); 
            $table->string('api_password',255); 
            $table->boolean('active',255); 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('telephony_servers');
    }
};
