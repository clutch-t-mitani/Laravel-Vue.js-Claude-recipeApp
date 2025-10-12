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
        Schema::create('test_images', function (Blueprint $table) {
            $table->id();

            // 画像情報
            $table->string('directory_name', 255)->comment('ディレクトリ名（例: uploads）');
            $table->string('file_name', 255)->comment('ファイル名');

            // 追加情報（あると便利）
            $table->string('original_name', 255)->nullable()->comment('元のファイル名');
            $table->string('mime_type', 100)->nullable()->comment('MIMEタイプ（image/jpeg等）');
            $table->unsignedBigInteger('file_size')->nullable()->comment('ファイルサイズ（バイト）');
            $table->string('s3_path', 500)->nullable()->comment('S3フルパス');

            // ユーザー情報（認証実装済みなので）
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->onDelete('set null')->comment('アップロードしたユーザー');

            // タイムスタンプ
            $table->timestamps(); // created_at, updated_at
            $table->softDeletes(); // deleted_at（論理削除用）

            // インデックス
            $table->index('directory_name');
            $table->index('file_name');
            $table->index('deleted_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('test_images');
    }
};
