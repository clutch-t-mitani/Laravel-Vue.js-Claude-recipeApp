<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('recipes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->comment('レシピ作成者ID');
            $table->string('title')->comment('レシピタイトル');
            $table->text('description')->comment('レシピの説明');
            $table->integer('cooking_time')->comment('調理時間（分）');
            $table->tinyInteger('difficulty')->comment('難易度');
            $table->string('image')->nullable()->comment('レシピ画像パス');
            $table->timestamps();
            $table->softDeletes()->comment('論理削除フラグ');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('recipes');
    }
};
