<template>
  <div class="login-container">
	<div class="login-card">
	  <div class="login-header">
		<div class="logo">🍳</div>
		<h1>Recipe App</h1>
		<p>ログインして始めましょう</p>
	  </div>

	  <form class="login-form" @submit.prevent="handleLogin">
		<!-- エラーメッセージ -->
		<div v-if="errorMessage" class="error-message">
		  {{ errorMessage }}
		</div>

		<div class="form-group">
		  <label for="email">メールアドレス</label>
		  <input
			id="email"
			type="email"
			v-model="email"
			placeholder="example@email.com"
			required
			:disabled="isLoading"
		  />
		</div>

		<div class="form-group">
		  <label for="password">パスワード</label>
		  <input
			id="password"
			type="password"
			v-model="password"
			placeholder="パスワードを入力"
			required
			:disabled="isLoading"
		  />
		</div>

		<button type="submit" class="login-btn" :disabled="isLoading">
		  <span v-if="!isLoading">ログイン</span>
		  <span v-else>ログイン中...</span>
		</button>
	  </form>

	  <div class="login-footer">
		<a href="#" class="link">パスワードをお忘れですか？</a>
		<div class="divider"></div>
		<p class="signup-text">
		  アカウントをお持ちでない方は
		  <a href="#" class="link">新規登録</a>
		</p>
	  </div>
	</div>
  </div>
</template>

<script setup>
import { ref } from 'vue';
import { useAuth } from '@/composables/useAuth';
import { useRouter } from 'vue-router';

const router = useRouter();
const { login, isLoading, error, clearError } = useAuth();

const email = ref('');
const password = ref('');
const errorMessage = ref('');

const handleLogin = async () => {
	errorMessage.value = '';
	clearError();

	try {
		await login(email.value, password.value);
		// ログイン成功後、ホーム画面へリダイレクト
		router.push('/');
	} catch (err) {
		errorMessage.value = err.message;
	}
};
</script>

<style scoped>
.login-container {
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  padding: 20px;
}

.login-card {
  background: white;
  border-radius: 20px;
  box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
  width: 100%;
  max-width: 440px;
  padding: 48px 40px;
}

.login-header {
  text-align: center;
  margin-bottom: 40px;
}

.logo {
  font-size: 64px;
  margin-bottom: 16px;
  animation: bounce 2s infinite;
}

@keyframes bounce {
  0%, 100% {
	transform: translateY(0);
  }
  50% {
	transform: translateY(-10px);
  }
}

.login-header h1 {
  font-size: 28px;
  font-weight: 700;
  color: #2c3e50;
  margin: 0 0 8px 0;
}

.login-header p {
  font-size: 14px;
  color: #6c757d;
  margin: 0;
}

.login-form {
  margin-bottom: 32px;
}

.form-group {
  margin-bottom: 24px;
}

.form-group label {
  display: block;
  font-size: 14px;
  font-weight: 600;
  color: #495057;
  margin-bottom: 8px;
}

.form-group input {
  width: 100%;
  padding: 14px 16px;
  font-size: 16px;
  border: 2px solid #e9ecef;
  border-radius: 10px;
  transition: all 0.3s ease;
  box-sizing: border-box;
}

.form-group input:focus {
  outline: none;
  border-color: #667eea;
  box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
}

.form-group input::placeholder {
  color: #adb5bd;
}

.login-btn {
  width: 100%;
  padding: 14px;
  font-size: 16px;
  font-weight: 600;
  color: white;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  border: none;
  border-radius: 10px;
  cursor: pointer;
  transition: all 0.3s ease;
  box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
}

.login-btn:hover {
  transform: translateY(-2px);
  box-shadow: 0 6px 20px rgba(102, 126, 234, 0.5);
}

.login-btn:active {
  transform: translateY(0);
}

.login-footer {
  text-align: center;
}

.divider {
  height: 1px;
  background: #e9ecef;
  margin: 24px 0;
}

.link {
  color: #667eea;
  text-decoration: none;
  font-size: 14px;
  font-weight: 600;
  transition: color 0.3s ease;
}

.link:hover {
  color: #764ba2;
  text-decoration: underline;
}

.signup-text {
  font-size: 14px;
  color: #6c757d;
  margin: 0;
}

.error-message {
  padding: 12px 16px;
  background: #fee;
  color: #c33;
  border: 1px solid #fcc;
  border-radius: 8px;
  font-size: 14px;
  margin-bottom: 20px;
}

.login-btn:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

.form-group input:disabled {
  background-color: #f5f5f5;
  cursor: not-allowed;
}

@media (max-width: 480px) {
  .login-card {
	padding: 36px 24px;
  }

  .login-header h1 {
	font-size: 24px;
  }

  .logo {
	font-size: 48px;
  }
}
</style>
