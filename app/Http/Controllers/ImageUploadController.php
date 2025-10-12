<?php

namespace App\Http\Controllers;

use App\Models\TestImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class ImageUploadController extends Controller
{
    /**
     * 画像アップロード処理
     */
    public function upload(Request $request)
    {
        // バリデーション
        $request->validate([
            'file' => 'required|image|mimes:jpeg,png,jpg,gif|max:10240', // 最大10MB
        ]);

        try {
            DB::beginTransaction();

            $file = $request->file('file');
            $directoryName = 'uploads';
            $fileName = $file->getClientOriginalName();

            // ファイル名の重複チェック
            $fileName = $this->generateUniqueFileName($fileName, $directoryName);

            // S3にアップロード
            Storage::disk('s3')->putFileAs($directoryName, $file, $fileName);

            // DBに保存
            $testImage = TestImage::create([
                'directory_name' => $directoryName,
                'file_name' => $fileName,
                'original_name' => $file->getClientOriginalName(),
                'mime_type' => $file->getMimeType(),
                'file_size' => $file->getSize(),
                's3_path' => "{$directoryName}/{$fileName}",
                'uploaded_by' => auth()->id(),
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $testImage->id,
                    'file_name' => $fileName,
                    'file_path' => $testImage->getTemporaryUrl(15),
                    'file_size' => $testImage->file_size,
                    'original_name' => $testImage->original_name,
                ],
                'message' => 'アップロードに成功しました',
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();

            // S3にアップロード済みの場合は削除
            if (isset($fileName)) {
                Storage::disk('s3')->delete("{$directoryName}/{$fileName}");
            }

            return response()->json([
                'success' => false,
                'message' => 'アップロードに失敗しました',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * 画像一覧取得
     */
    public function index(Request $request)
    {
        $perPage = $request->input('per_page', 20);

        $images = TestImage::with('uploader:id,name,email')
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
                
        // 各画像に一時URLを追加
        $images->getCollection()->transform(function ($image) {
            return [
                'id' => $image->id,
                'file_name' => $image->file_name,
                'original_name' => $image->original_name,
                'file_size' => $image->file_size,
                'mime_type' => $image->mime_type,
                'file_path' => $image->getTemporaryUrl(15),
                'uploaded_by' => $image->uploader ? [
                    'id' => $image->uploader->id,
                    'name' => $image->uploader->name,
                ] : null,
                'created_at' => $image->created_at->format('Y-m-d H:i:s'),
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $images->items(),
            'pagination' => [
                'current_page' => $images->currentPage(),
                'last_page' => $images->lastPage(),
                'per_page' => $images->perPage(),
                'total' => $images->total(),
            ],
        ]);
    }

    /**
     * ユニークなファイル名を生成
     */
    private function generateUniqueFileName(string $originalName, string $directory): string
    {
        $extension = pathinfo($originalName, PATHINFO_EXTENSION);
        $nameWithoutExt = pathinfo($originalName, PATHINFO_FILENAME);
        $fileName = $originalName;
        $counter = 1;

        while (TestImage::where('directory_name', $directory)
                        ->where('file_name', $fileName)
                        ->exists()) {
            $fileName = "{$nameWithoutExt}_{$counter}.{$extension}";
            $counter++;
        }

        return $fileName;
    }
}
