import { createRouter, createWebHistory } from 'vue-router';

// ページコンポーネントをインポート
import Recipe from '@/pages/Recipe/RecipeComponent.vue';
import RecipeShowComponent from '@/pages/Recipe/RecipeShowComponent.vue';
// import Login from './pages/Login.vue';

const routes = [
  { path: '/recipes', name: 'Recipe', component: Recipe },
  { path: '/recipe/:id', name: 'recipe.detail', component: RecipeShowComponent, props: true },
  // { path: '/login', name: 'login', component: Login },
];

const router = createRouter({
  history: createWebHistory(),
  routes,
});

export default router;
