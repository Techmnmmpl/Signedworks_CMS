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
        Schema::create('art', function (Blueprint $table) {
            $table->id('art_id');
            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->string('art_name',100);
            $table->string('category');
            $table->string('tag')->nullable();
            $table->string('medium')->nullable();
            $table->string('style')->nullable();
            $table->string('published_year',10)->nullable();
            $table->string('orientation',50)->nullable();
            $table->string('framed',50)->nullable();
            $table->text('main_image');
            $table->text('gallery_images')->nullable();
            $table->decimal('price', 10, 2);
            $table->decimal('discounted_price', 10, 2)->nullable();
            $table->decimal('height', 10, 2);
            $table->decimal('width', 10, 2);
            $table->decimal('weight', 10, 2)->nullable();
            $table->text('short_description')->nullable();
            $table->text('long_description')->nullable();
            $table->string('status',20)->default('Draft');
            $table->string('visibility',20)->default('Visible');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('art');
    }
};
