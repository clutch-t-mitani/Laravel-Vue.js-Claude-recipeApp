import { createRouter, createWebHistory } from 'vue-router';
import { useAuth } from '@/composables/useAuth';

// ページコンポーネントをインポート
import Login from '@/pages/LoginComponent.vue';
import Recipe from '@/pages/Recipe/RecipeComponent.vue';
import RecipeShow from '@/pages/Recipe/RecipeShowComponent.vue';
import Image from '@/pages/admin/ImageComponent.vue';


const routes = [
	{
		path: '/admin/image',
		name: 'Image',
		component: Image,
		meta: { requiresAuth: true }
	},
	{
		path: '/recipes',
		name: 'Recipe',
		component: Recipe,
		meta: { requiresAuth: true }
	},
	{
		path: '/recipe/:id',
		name: 'recipe.detail',
		component: RecipeShow,
		props: true,
		meta: { requiresAuth: true }
	},
	{
		path: '/login',
		name: 'login',
		component: Login,
		meta: { requiresGuest: true }
	},
	{
		path: '/',
		redirect: '/recipes'
	},
];

const router = createRouter({
	history: createWebHistory(),
	routes,
});

// 認証状態の初期化フラグ
let authInitialized = false;

// ナビゲーションガード
router.beforeEach(async (to, from, next) => {
	const { isAuthenticated, fetchUser, user } = useAuth();

	// 初回アクセス時のみ認証状態を確認
	if (!authInitialized) {
		await fetchUser();
		authInitialized = true;
	}

	// 認証が必要なページ
	if (to.meta.requiresAuth && !isAuthenticated.value) {
		next({ name: 'login' });
		return;
	}

	// 未認証のみアクセス可能なページ（ログイン画面など）
	if (to.meta.requiresGuest && isAuthenticated.value) {
		next({ name: 'Recipe' });
		return;
	}

	next();
});

export default router;
