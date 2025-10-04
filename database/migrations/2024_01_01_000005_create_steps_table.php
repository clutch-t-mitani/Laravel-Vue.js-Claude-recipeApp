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
        Schema::create('steps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('recipe_id')->constrained()->onDelete('cascade')->comment('レシピID');
            $table->integer('step_no')->comment('工程番号（1から順番）');
            $table->text('description')->comment('工程の説明');
            $table->string('image')->nullable()->comment('工程画像パス');
            $table->timestamps();
            $table->softDeletes()->comment('論理削除フラグ');
            
            $table->unique(['recipe_id', 'step_no']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('steps');
    }
};