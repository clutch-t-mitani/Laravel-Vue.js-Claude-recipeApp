<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Storage;

class TestImage extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'directory_name',
        'file_name',
        'original_name',
        'mime_type',
        'file_size',
        's3_path',
        'uploaded_by',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * アップロードしたユーザーとのリレーション
     */
    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    /**
     * S3の完全なURLを取得
     */
    public function getFullUrlAttribute(): string
    {
        return Storage::disk('s3')->url("{$this->directory_name}/{$this->file_name}");
    }

    /**
     * 一時URLを生成（デフォルト15分有効）
     */
    public function getTemporaryUrl(int $minutes = 15): string
    {
        return Storage::disk('s3')->temporaryUrl(
            "{$this->directory_name}/{$this->file_name}",
            now()->addMinutes($minutes)
        );
    }
}
