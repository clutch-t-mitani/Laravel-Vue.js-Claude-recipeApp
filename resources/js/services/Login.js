import axios from 'axios';

/**
 * CSRFトークン取得
 */
const getCsrfToken = async () => {
	await axios.get('/sanctum/csrf-cookie');
};

/**
 * ログイン
 * @param {string} email - メールアドレス
 * @param {string} password - パスワード
 * @returns {Promise} ログイン結果
 */
export const login = async (email, password) => {
	try {
		// CSRFトークン取得
		await getCsrfToken();

		// ログイン実行
		const response = await axios.post('/login', {
			email,
			password
		});

		return response.data;
	} catch (error) {
		const message = error.response?.data?.message || 'ログインに失敗しました';
		throw new Error(message);
	}
};

/**
 * ログアウト
 * @returns {Promise} ログアウト結果
 */
export const logout = async () => {
	try {
		const response = await axios.post('/logout');
		return response.data;
	} catch (error) {
		throw new Error('ログアウトに失敗しました');
	}
};

/**
 * 認証ユーザー取得
 * @returns {Promise} 認証ユーザー情報
 */
export const getAuthUser = async () => {
	try {
		await getCsrfToken();
		
		const response = await axios.get('/api/user');
		return response.data;
	} catch (error) {
		return null;
	}
};