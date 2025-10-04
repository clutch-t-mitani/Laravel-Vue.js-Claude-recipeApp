<?php

namespace App\UseCases\Recipe;

use Illuminate\Support\Facades\Log;
use App\Models\Recipe;

class IndexUseCase
{
    public function execute($page = 1, $perPage = 12)
    {
        // レシピ一覧をページネーションで取得
        $paginatedRecipes = Recipe::paginate($perPage, ['*'], 'page', $page);

        // 配列に変換
        $recipesArray = $this->convertRecipesToArray($paginatedRecipes);

        return [
            'recipes' => $recipesArray,
            'pagination' => [
                'current_page' => $paginatedRecipes->currentPage(),
                'last_page' => $paginatedRecipes->lastPage(),
                'per_page' => $paginatedRecipes->perPage(),
                'total' => $paginatedRecipes->total(),
                'has_more' => $paginatedRecipes->hasMorePages(),
            ],
            'message' => 'Recipe index use case executed successfully'
        ];
    }

    /**
     * レシピコレクションを配列に変換
     */
    private function convertRecipesToArray($recipes)
    {
        return $recipes->map(function ($recipe) {
            return [
                'id' => $recipe->id,
                'title' => $recipe->title,
                'description' => $recipe->description,
                'cooking_time' => $recipe->cooking_time,
                'difficulty' => $recipe->difficulty,
                'image' => $recipe->image,
                'created_at' => $recipe->created_at,
                'updated_at' => $recipe->updated_at,
            ];
        })->toArray();
    }
}