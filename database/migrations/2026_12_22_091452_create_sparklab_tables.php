<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('datasets', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('format', 10);
            $table->boolean('multiline')->default(false);
            $table->unsignedBigInteger('size');
            $table->string('s3_key');
            $table->timestamps();
        });

        Schema::create('spark_runs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignId('dataset_id')->constrained()->cascadeOnDelete();
            $table->string('operation')->default('inspect');
            $table->string('status', 20)->default('Pending');
            $table->string('cluster_id')->nullable();
            $table->string('step_id')->nullable();
            $table->string('result_key')->nullable();
            $table->longText('result')->nullable();
            $table->text('error')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('spark_runs');
        Schema::dropIfExists('datasets');
    }
};