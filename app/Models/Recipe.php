<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Recipe extends Model
{
    use HasFactory;
    use SoftDeletes;

    public const DIFFICULTY_EASY = 1;
    public const DIFFICULTY_NORMAL = 2;
    public const DIFFICULTY_HARD = 3;

    // const DIFFICULTY_LABELS = [
    //     self::DIFFICULTY_EASY => 'easy',
    //     self::DIFFICULTY_NORMAL => 'normal',
    //     self::DIFFICULTY_HARD => 'hard',
    // ];

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'cooking_time',
        'difficulty',
        'image',
    ];

    protected $casts = [
        'cooking_time' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function ingredients()
    {
        return $this->hasMany(Ingredient::class);
    }

    public function steps()
    {
        return $this->hasMany(Step::class)->orderBy('step_no');
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class, 'recipe_tag');
    }

    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    // public function getDifficultyLabelAttribute()
    // {
    //     return self::DIFFICULTY_LABELS[$this->difficulty] ?? 'unknown';
    // }

    // public static function getDifficultyOptions()
    // {
    //     return self::DIFFICULTY_LABELS;
    // }
}
