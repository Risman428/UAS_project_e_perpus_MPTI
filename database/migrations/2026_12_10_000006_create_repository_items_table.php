<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('repository_items', function (Blueprint $table) {
            $table->id();
            $table->string('external_id')->unique();
            $table->string('title')->index();
            $table->string('author')->index();
            $table->date('publication_date')->nullable();
            $table->text('abstract')->nullable();
            $table->string('source_url')->nullable();
            $table->json('metadata')->nullable();
            $table->boolean('is_simulation')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('repository_items');
    }
};
