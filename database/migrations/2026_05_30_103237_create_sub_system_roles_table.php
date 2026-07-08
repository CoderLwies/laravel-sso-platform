<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sub_system_roles', function (Blueprint $table) {
            $table->id();
            $table->string('subsystem');  // java-subsystem, go-subsystem
            $table->foreignId('role_id')->constrained()->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['subsystem', 'role_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sub_system_roles');
    }
};
