<template>
<div class="recipe-detail-container">
    <!-- ローディング状態 -->
    <div v-if="loading" class="loading-state">
        <div class="loading-spinner"></div>
        <p>読み込み中...</p>
    </div>

    <!-- エラー状態 -->
    <div v-else-if="error" class="error-state">
        <p>エラー: {{ error }}</p>
        <button @click="goBack" class="back-btn">戻る</button>
    </div>

    <!-- レシピ詳細 -->
    <div v-else-if="recipe" class="recipe-detail">
        <!-- ヘッダー -->
        <header class="recipe-header">
            <button @click="goBack" class="back-btn">← 戻る</button>
            <h1 class="recipe-title">{{ recipe.title }}</h1>
        </header>

        <!-- レシピ画像 -->
        <div class="recipe-image-section">
            <img
                v-if="recipe.image"
                :src="recipe.image"
                :alt="recipe.title"
                class="recipe-image"
            />
            <div v-else class="no-image">
                <span>No Image</span>
            </div>
        </div>

        <!-- レシピ基本情報 -->
        <div class="recipe-info">
            <p class="recipe-description">{{ recipe.description }}</p>

            <div class="recipe-meta">
                <div class="meta-item">
                    <span class="meta-label">調理時間:</span>
                    <span>{{ recipe.cooking_time }}分</span>
                </div>
                <div class="meta-item">
                    <span class="meta-label">難易度:</span>
                    <span>{{ getDifficultyText(recipe.difficulty) }}</span>
                </div>
                <div v-if="recipe.user" class="meta-item">
                    <span class="meta-label">作成者:</span>
                    <span>{{ recipe.user.name }}</span>
                </div>
            </div>
        </div>

        <!-- 材料 -->
        <section v-if="recipe.ingredients && recipe.ingredients.length > 0" class="ingredients-section">
            <h2>材料</h2>
            <ul class="ingredients-list">
                <li v-for="ingredient in recipe.ingredients" :key="ingredient.id" class="ingredient-item">
                    {{ ingredient.name }}: {{ ingredient.quantity }}
                </li>
            </ul>
        </section>

        <!-- 手順 -->
        <section v-if="recipe.steps && recipe.steps.length > 0" class="steps-section">
            <h2>作り方</h2>
            <ol class="steps-list">
                <li v-for="step in recipe.steps" :key="step.id" class="step-item">
                    {{ step.description }}
                </li>
            </ol>
        </section>

        <!-- タグ -->
        <section v-if="recipe.tags && recipe.tags.length > 0" class="tags-section">
            <h2>タグ</h2>
            <div class="tags-list">
                <span v-for="tag in recipe.tags" :key="tag.id" class="tag">
                    {{ tag.name }}
                </span>
            </div>
		</section>
    </div>
</div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { useRouter, useRoute } from 'vue-router';
import { getRecipe } from '@/services/RecipeService.js';
import { getDifficultyText } from '@/constants/Recipe.js';

const router = useRouter();
const route = useRoute();

const recipe = ref(null);
const loading = ref(false);
const error = ref(null);

// レシピ詳細を取得
const fetchRecipe = async () => {
	loading.value = true;
  	error.value = null;

	console.log(route)
	try {
		const id = route.params.id;
		const data = await getRecipe(id);
		recipe.value = data.recipe;
	} catch (err) {
		error.value = err.message;
	} finally {
		loading.value = false;
	}
};

// 戻るボタン
const goBack = () => {
  router.back();
};

onMounted(async () => {
	await fetchRecipe();
});
</script>

<style scoped>
.recipe-detail-container {
	max-width: 800px;
	margin: 0 auto;
	padding: 20px;
}

.loading-state {
	display: flex;
	flex-direction: column;
	align-items: center;
	justify-content: center;
	padding: 60px 20px;
	color: #6c757d;
}

.loading-spinner {
	width: 40px;
	height: 40px;
	border: 4px solid #f3f3f3;
	border-top: 4px solid #007bff;
	border-radius: 50%;
	animation: spin 1s linear infinite;
	margin-bottom: 16px;
}

@keyframes spin {
	0% { transform: rotate(0deg); }
	100% { transform: rotate(360deg); }
}

.error-state {
	text-align: center;
	padding: 60px 20px;
	color: #dc3545;
}

.back-btn {
	background: #6c757d;
	color: white;
	border: none;
	padding: 8px 16px;
	border-radius: 6px;
	cursor: pointer;
	font-size: 0.9rem;
	margin-bottom: 20px;
}

.back-btn:hover {
	background: #5a6268;
}

.recipe-header {
	margin-bottom: 30px;
}

.recipe-title {
	font-size: 2rem;
	font-weight: 700;
	color: #2c3e50;
	margin: 10px 0;
}

.recipe-image-section {
	margin-bottom: 30px;
}

.recipe-image {
	width: 100%;
	max-height: 400px;
	object-fit: cover;
	border-radius: 12px;
}

.no-image {
	width: 100%;
	height: 200px;
	background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
	display: flex;
	align-items: center;
	justify-content: center;
	color: #6c757d;
	font-size: 1.1rem;
	border-radius: 12px;
}

.recipe-info {
	margin-bottom: 40px;
}

.recipe-description {
	font-size: 1.1rem;
	line-height: 1.6;
	color: #495057;
	margin-bottom: 20px;
}

.recipe-meta {
	display: flex;
	gap: 30px;
	flex-wrap: wrap;
}

.meta-item {
	display: flex;
	align-items: center;
	gap: 8px;
}

.meta-label {
	font-weight: 600;
	color: #2c3e50;
}

.ingredients-section,
.steps-section,
.tags-section {
	margin-bottom: 40px;
}

.ingredients-section h2,
.steps-section h2,
.tags-section h2 {
	font-size: 1.5rem;
	font-weight: 600;
	color: #2c3e50;
	margin-bottom: 16px;
	border-bottom: 2px solid #e9ecef;
	padding-bottom: 8px;
}

.ingredients-list {
	list-style: none;
	padding: 0;
}

.ingredient-item {
	padding: 12px 16px;
	margin: 8px 0;
	background: #f8f9fa;
	border-radius: 6px;
	border-left: 4px solid #007bff;
}

.steps-list {
	padding-left: 0;
}

.step-item {
	padding: 16px;
	margin: 12px 0;
	background: #f8f9fa;
	border-radius: 8px;
	border-left: 4px solid #28a745;
	line-height: 1.6;
}

.tags-list {
	display: flex;
	gap: 8px;
	flex-wrap: wrap;
}

.tag {
	background: #007bff;
	color: white;
	padding: 6px 12px;
	border-radius: 20px;
	font-size: 0.9rem;
	font-weight: 500;
}

/* レスポンシブ対応 */
@media (max-width: 768px) {
	.recipe-detail-container {
		padding: 16px;
	}

	.recipe-title {
		font-size: 1.6rem;
	}

	.recipe-meta {
		flex-direction: column;
		gap: 12px;
	}

	.tags-list {
		gap: 6px;
	}
}
</style>