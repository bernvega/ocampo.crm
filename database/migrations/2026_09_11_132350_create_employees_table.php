<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('employee_number')->unique();

            $table->string('first_name');
            $table->string('first_last_name');
            $table->string('second_last_name')->nullable();

            $table->string('rfc')->nullable();
            $table->string('curp')->nullable();

            $table->string('mobile_phone')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();

            $table->string('street')->nullable();
            $table->string('exterior_number')->nullable();
            $table->string('interior_number')->nullable();
            $table->string('delegation')->nullable();
            $table->string('city')->nullable();
            $table->string('state')->nullable();
            $table->string('postal_code')->nullable();

            $table->date('birthdate');
            $table->date('hire_date');
            $table->date('termination_date')->nullable();
            $table->text('notes')->nullable();;
            $table->string('status');
            $table->timestamps();
        });

        DB::statement('
            CREATE UNIQUE INDEX employees_user_id_unique
            ON employees (user_id)
            WHERE user_id IS NOT NULL
        ');

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
