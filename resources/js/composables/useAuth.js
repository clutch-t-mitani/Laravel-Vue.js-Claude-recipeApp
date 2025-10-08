import { ref, computed } from 'vue';
import { login as loginService, logout as logoutService, getAuthUser } from '@/services/Login';

// グローバルな認証状態（シングルトン）
const user = ref(null);
const isLoading = ref(false);
const error = ref(null);

export function useAuth() {
	// 認証済みかどうか
	const isAuthenticated = computed(() => user.value !== null);

	/**
	 * ログイン処理
	 * @param {string} email - メールアドレス
	 * @param {string} password - パスワード
	 */
	const login = async (email, password) => {
		isLoading.value = true;
		error.value = null;

		try {	
			const response = await loginService(email, password);
			user.value = response.user;
			return response;
		} catch (err) {
			error.value = err.message;
			throw err;
		} finally {
			isLoading.value = false;
		}
	};

	/**
	 * ログアウト処理
	 */
	const logout = async () => {
		isLoading.value = true;
		error.value = null;

		try {
			await logoutService();
			user.value = null;
		} catch (err) {
			error.value = err.message;
			throw err;
		} finally {
			isLoading.value = false;
		}
	};

	/**
	 * 認証ユーザーの取得（初回読み込み時など）
	 */
	const fetchUser = async () => {
		isLoading.value = true;
		error.value = null;

		try {
			const userData = await getAuthUser();
			user.value = userData; // nullでも設定する
			return userData;
		} catch (err) {
			user.value = null;
			error.value = err.message;
			return null;
		} finally {
			isLoading.value = false;
		}
	};

	/**
	 * エラーメッセージをクリア
	 */
	const clearError = () => {
		error.value = null;
	};

	return {
		user: computed(() => user.value),
		isAuthenticated,
		isLoading: computed(() => isLoading.value),
		error: computed(() => error.value),
		login,
		logout,
		fetchUser,
		clearError
	};
}
