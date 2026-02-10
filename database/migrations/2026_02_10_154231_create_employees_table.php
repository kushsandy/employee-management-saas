<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id(); // Employee ID (Primary Key)

            // SaaS tenant isolation (mandatory)
            $table->foreignId('company_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->string('name');
            $table->string('email')->unique();
            $table->string('department');
            $table->date('date_of_joining');

            $table->enum('status', ['active', 'inactive'])
                  ->default('active');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
