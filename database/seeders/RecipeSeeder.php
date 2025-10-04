<?php

namespace Database\Seeders;

use App\Models\Recipe;
use App\Models\User;
use App\Models\Ingredient;
use App\Models\Step;
use App\Models\Comment;
use App\Models\Favorite;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RecipeSeeder extends Seeder
{
    /**
     * レシピデータのテンプレート
     */
    private array $recipeTemplates = [
        ['title' => '簡単オムライス', 'description' => 'ふわふわ卵で包んだ美味しいオムライス', 'time' => 20, 'difficulty' => Recipe::DIFFICULTY_EASY],
        ['title' => '本格カルボナーラ', 'description' => '生クリームを使わない本格的なカルボナーラ', 'time' => 30, 'difficulty' => Recipe::DIFFICULTY_NORMAL],
        ['title' => 'ビーフシチュー', 'description' => '時間をかけてじっくり煮込んだ本格的なビーフシチュー', 'time' => 180, 'difficulty' => Recipe::DIFFICULTY_HARD],
        ['title' => 'チキンカレー', 'description' => 'スパイスたっぷりの本格チキンカレー', 'time' => 45, 'difficulty' => Recipe::DIFFICULTY_NORMAL],
        ['title' => '親子丼', 'description' => 'ふわとろ卵の絶品親子丼', 'time' => 15, 'difficulty' => Recipe::DIFFICULTY_EASY],
        ['title' => '豚の角煮', 'description' => 'とろとろに煮込んだ豚の角煮', 'time' => 120, 'difficulty' => Recipe::DIFFICULTY_HARD],
        ['title' => 'ペペロンチーノ', 'description' => 'シンプルで美味しいペペロンチーノ', 'time' => 10, 'difficulty' => Recipe::DIFFICULTY_EASY],
        ['title' => 'ハンバーグ', 'description' => 'ジューシーな手作りハンバーグ', 'time' => 30, 'difficulty' => Recipe::DIFFICULTY_NORMAL],
        ['title' => '天ぷら', 'description' => 'サクサクの海老と野菜の天ぷら', 'time' => 25, 'difficulty' => Recipe::DIFFICULTY_NORMAL],
        ['title' => 'ラーメン', 'description' => '濃厚豚骨ラーメン', 'time' => 90, 'difficulty' => Recipe::DIFFICULTY_HARD],
        ['title' => 'チャーハン', 'description' => 'パラパラのチャーハン', 'time' => 12, 'difficulty' => Recipe::DIFFICULTY_EASY],
        ['title' => '寿司', 'description' => '新鮮なネタの握り寿司', 'time' => 60, 'difficulty' => Recipe::DIFFICULTY_HARD],
        ['title' => 'うどん', 'description' => 'もちもちの手打ちうどん', 'time' => 40, 'difficulty' => Recipe::DIFFICULTY_NORMAL],
        ['title' => 'そば', 'description' => '香り豊かな手打ちそば', 'time' => 35, 'difficulty' => Recipe::DIFFICULTY_NORMAL],
        ['title' => '餃子', 'description' => 'もちもち皮の手作り餃子', 'time' => 50, 'difficulty' => Recipe::DIFFICULTY_NORMAL],
    ];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 外部キー制約を一時的に無効化
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // 関連テーブルのデータを削除
        DB::table('recipe_tag')->truncate();
        Favorite::truncate();
        Comment::truncate();
        Step::truncate();
        Ingredient::truncate();

        // Recipeテーブルのデータを削除
        Recipe::truncate();

        // 外部キー制約を再有効化
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $tanaka = User::where('email', 'tanaka@example.com')->first();
        $sato = User::where('email', 'sato@example.com')->first();
        $users = [$tanaka, $sato];

        // 53件のレシピデータを作成
        for ($i = 1; $i <= 53; $i++) {
            $template = $this->recipeTemplates[($i - 1) % count($this->recipeTemplates)];
            $user = $users[($i - 1) % count($users)];

            Recipe::create([
                'user_id' => $user->id,
                'title' => $template['title'] . ($i > count($this->recipeTemplates) ? " #{$i}" : ''),
                'description' => $template['description'] . ($i > count($this->recipeTemplates) ? "（バリエーション{$i}）" : ''),
                'cooking_time' => $template['time'] + rand(-5, 15),
                'difficulty' => $template['difficulty'],
            ]);
        }
    }
}