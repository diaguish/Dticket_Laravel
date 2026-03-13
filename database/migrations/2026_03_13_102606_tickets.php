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
         Schema::create('tickets', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('project_id');
            $table->unsignedBigInteger('assigned_to_user_id')->nullable();

            $table->string('title');
            $table->text('description')->nullable();

            $table->enum('status', [
                'Nouveau',
                'Assigné',
                'En cours',
                'En test'
            ])->default('Nouveau');

            $table->enum('priority', [
                'Low',
                'Medium',
                'Urgent'
            ])->default('Medium');

            $table->enum('billing_type', [
                'Inclus',
                'Facturable'
            ])->default('Inclus');

            $table->integer('estimated_minutes')->nullable();

            $table->unsignedBigInteger('created_by_user_id');

            $table->timestamp('created_at')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
