<template>
<div class="recipe-container">
	<header class="page-header">
		<h1 class="page-title">レシピ一覧</h1>
	</header>

	<div v-if="loading" class="loading-state">
		<div class="loading-spinner"></div>
		<p>読み込み中...</p>
	</div>
	<div v-else-if="error" class="error-state">
		<p>エラー: {{ error }}</p>
	</div>
	<div v-else>
		<div class="recipe-grid">
		<div v-for="recipe in recipes" :key="recipe.id" class="recipe-card" @click="goToDetail(recipe.id)">
			<div class="recipe-image">
			<img
				v-if="recipe.image"
				:src="recipe.image"
				:alt="recipe.title"
				class="image"
			/>
			<div v-else class="no-image">
				<span>No Image</span>
			</div>
			</div>
			<div class="recipe-content">
			<h3 class="recipe-title">{{ recipe.title }}</h3>
			<p class="recipe-description">{{ recipe.description }}</p>
				<div class="recipe-meta">
					<div class="meta-item">
						<span class="meta-icon">⏱</span>
						<span>{{ recipe.cooking_time }}分</span>
					</div>
					<div class="meta-item">
						<span class="meta-icon">⭐</span>
						<span>難易度: {{ getDifficultyText(recipe.difficulty) }}</span>
					</div>
				</div>
			</div>
		</div>
		</div>

	<!-- ロード中インジケーター -->
	<div v-if="loadingMore" class="loading-more">
	<div class="loading-spinner-small"></div>
	<p>さらに読み込み中...</p>
	</div>

		<!-- すべて読み込み完了メッセージ -->
		<div v-else-if="!hasMore && recipes.length > 0" class="no-more-data">
		<p>すべてのレシピを表示しました</p>
		</div>
	</div>
	</div>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue';
import { useRouter } from 'vue-router';
import { getRecipes } from '@/services/RecipeService.js';
import { getDifficultyText } from '@/constants/Recipe.js';

const router = useRouter();

const recipes = ref([]);
const loading = ref(false);
const loadingMore = ref(false);
const error = ref(null);
const currentPage = ref(1);
const hasMore = ref(true);

// 初回読み込み
const fetchRecipes = async () => {
	loading.value = true;
	error.value = null;

	try {
		const data = await getRecipes(1, 12);
		recipes.value = data.recipes;
		currentPage.value = 1;
		hasMore.value = data.pagination.has_more;
	} catch (err) {
		error.value = err.message;
	} finally {
		loading.value = false;
	}
};

// 追加読み込み（無限スクロール用）
const loadMoreRecipes = async () => {
	if (loadingMore.value || !hasMore.value) return;

	loadingMore.value = true;

	try {
		const nextPage = currentPage.value + 1;
		const data = await getRecipes(nextPage, 12);

		// 既存のレシピに追加
		recipes.value.push(...data.recipes);
		currentPage.value = nextPage;
		hasMore.value = data.pagination.has_more;
	} catch (err) {
		error.value = err.message;
	} finally {
		loadingMore.value = false;
	}
};

// スクロール検知
const handleScroll = () => {
	const { scrollTop, scrollHeight, clientHeight } = document.documentElement;
	// 下から200px以内に来たら次のページを読み込み
	if (scrollTop + clientHeight >= scrollHeight - 200) {
		loadMoreRecipes();
	}
};

// レシピ詳細画面への遷移
const goToDetail = (recipeId) => {
	router.push({ name: 'recipe.detail', params: { id: recipeId } });
};

onMounted(async () => {
	await fetchRecipes();
	window.addEventListener('scroll', handleScroll);
});

onUnmounted(() => {
	window.removeEventListener('scroll', handleScroll);
});
</script>

<style scoped>
.recipe-container {
	max-width: 1200px;
	margin: 0 auto;
}

.page-header {
	margin-bottom: 32px;
	padding-bottom: 16px;
	border-bottom: 2px solid #e9ecef;
}

.page-title {
	font-size: 2.5rem;
	font-weight: 700;
	color: #2c3e50;
	margin: 0;
	text-align: center;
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
	font-size: 1.1rem;
}

.recipe-grid {
	display: grid;
	grid-template-columns: repeat(3, 1fr);
	gap: 24px;
	padding: 0 16px;
}

/* タブレット時は2列 */
@media (max-width: 768px) {
	.recipe-grid {
		grid-template-columns: repeat(2, 1fr);
		gap: 20px;
	}
}

/* スマートフォン時は1列 */
@media (max-width: 480px) {
	.recipe-grid {
		grid-template-columns: 1fr;
		gap: 16px;
		padding: 0 12px;
	}

	.page-title {
		font-size: 2rem;
	}

	.recipe-card {
		margin: 0 auto;
		max-width: 400px;
	}
}

.recipe-card {
	background: white;
	border-radius: 12px;
	box-shadow: 0 4px 6px rgba(0, 0, 0, 0.07);
	overflow: hidden;
	transition: all 0.3s ease;
	border: 1px solid #e9ecef;
}

.recipe-card:hover {
	transform: translateY(-4px);
	box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
	cursor: pointer;
}

.recipe-image {
	height: 200px;
	overflow: hidden;
	position: relative;
}

.image {
	width: 100%;
	height: 100%;
	object-fit: cover;
	transition: transform 0.3s ease;
}

.recipe-card:hover .image {
	transform: scale(1.05);
}

.no-image {
	width: 100%;
	height: 100%;
	background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
	display: flex;
	align-items: center;
	justify-content: center;
	color: #6c757d;
	font-size: 1.1rem;
	font-weight: 500;
}

.recipe-content {
	padding: 20px;
}

.recipe-title {
	font-size: 1.4rem;
	font-weight: 600;
	color: #2c3e50;
	margin: 0 0 12px 0;
	line-height: 1.3;
}

.recipe-description {
	color: #6c757d;
	line-height: 1.5;
	margin: 0 0 16px 0;
	display: -webkit-box;
	/* -webkit-line-clamp: 2; */
	-webkit-box-orient: vertical;
	overflow: hidden;
}

.recipe-meta {
	display: flex;
	gap: 16px;
	flex-wrap: wrap;
}

.meta-item {
	display: flex;
	align-items: center;
	gap: 6px;
	color: #495057;
	font-size: 0.9rem;
	font-weight: 500;
}

.meta-icon {
	font-size: 1.1rem;
}

/* 追加読み込み用のスタイル */
.loading-more {
	display: flex;
	flex-direction: column;
	align-items: center;
	justify-content: center;
	padding: 40px 20px;
	color: #6c757d;
}

.loading-spinner-small {
	width: 24px;
	height: 24px;
	border: 3px solid #f3f3f3;
	border-top: 3px solid #007bff;
	border-radius: 50%;
	animation: spin 1s linear infinite;
	margin-bottom: 12px;
}

.no-more-data {
	text-align: center;
	padding: 40px 20px;
	color: #6c757d;
	font-style: italic;
}

.no-more-data p {
	margin: 0;
	font-size: 1rem;
}
</style>
