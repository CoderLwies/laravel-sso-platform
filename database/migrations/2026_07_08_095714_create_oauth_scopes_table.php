<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('oauth_scopes', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique(); // e.g., profile, email, orders:read
            $table->string('description')->nullable();
            $table->string('subsystem')->nullable(); // 关联的子系统
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('oauth_scopes');
    }
};
