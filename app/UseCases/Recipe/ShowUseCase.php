<?php

namespace App\UseCases\Recipe;

use Illuminate\Support\Facades\Log;
use App\Models\Recipe;

class ShowUseCase
{
    public function execute(int $id)
    {
        // レシピを関連データと一緒に取得
        $recipe = Recipe::with(['user', 'ingredients', 'steps', 'tags'])->findOrFail($id);

        // 配列に変換
        $recipeArray = $this->convertRecipeToArray($recipe);

        Log::debug($recipeArray);

        return [
            'recipe' => $recipeArray,
            'message' => 'Recipe retrieved successfully'
        ];
    }

    /**
     * レシピを配列に変換
     */
    private function convertRecipeToArray($recipe)
    {
        return [
            'id' => $recipe->id,
            'title' => $recipe->title,
            'description' => $recipe->description,
            'cooking_time' => $recipe->cooking_time,
            'difficulty' => $recipe->difficulty,
            'image' => $recipe->image,
            'user' => $recipe->user ? [
                'id' => $recipe->user->id,
                'name' => $recipe->user->name,
            ] : null,
            'ingredients' => $recipe->ingredients->map(function($ingredient) {
                return [
                    'id' => $ingredient->id,
                    'name' => $ingredient->name,
                    'quantity' => $ingredient->quantity,
                ];
            })->toArray(),
            'steps' => $recipe->steps->map(function($step) {
                return [
                    'id' => $step->id,
                    'step_no' => $step->step_no,
                    'description' => $step->description,
                ];
            })->toArray(),
            'tags' => $recipe->tags->map(function($tag) {
                return [
                    'id' => $tag->id,
                    'name' => $tag->name,
                ];
            })->toArray(),
            'created_at' => $recipe->created_at,
            'updated_at' => $recipe->updated_at,
        ];
    }
}