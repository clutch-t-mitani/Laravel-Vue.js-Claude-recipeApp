<template>
	<aside class="sidebar" :class="{ 'is-collapsed': isCollapsed }">
		<div class="sidebar-header">
			<h2 class="sidebar-title">
				<span class="title-icon">🍳</span>
				<span class="title-text">Recipe App</span>
			</h2>

			<!-- デスクトップ用トグルボタン -->
			<button class="toggle-btn-desktop" @click="$emit('toggle')">
				<span class="toggle-icon"></span>
			</button>

			<!-- SP時の閉じるボタン -->
			<button class="close-btn" @click="$emit('close')">
				<span class="close-icon"></span>
			</button>
		</div>
		<nav class="sidebar-nav">
			<div class="nav-item" @click="$emit('close')">
				<span class="nav-icon">📋</span>
				<span class="nav-text">レシピ一覧</span>
			</div>
			<div class="nav-item" @click="$emit('close')">
				<span class="nav-icon">⭐</span>
				<span class="nav-text">お気に入り</span>
			</div>
			<div class="nav-item" @click="$emit('close')">
				<span class="nav-icon">⚙️</span>
				<span class="nav-text">設定</span>
			</div>
			<div class="nav-item logout-item" @click="handleLogout">
				<span class="nav-icon">🚪</span>
				<span class="nav-text">ログアウト</span>
			</div>
		</nav>
	</aside>
</template>

<script setup>
import { useAuth } from '@/composables/useAuth';
import { useRouter } from 'vue-router';

const router = useRouter();
const { logout } = useAuth();

// propsを定義
defineProps({
	isCollapsed: {
		type: Boolean,
		default: false
	}
});

// emitを定義
const emit = defineEmits(['close', 'toggle']);

// ログアウト処理
const handleLogout = async () => {
	try {
		await logout();
		emit('close');
		router.push('/login');
	} catch (error) {
		console.error('ログアウトエラー:', error);
	}
};
</script>

<style scoped>
.sidebar {
  background-color: #f8f9fa;
  border-right: 1px solid #dee2e6;
  height: 100vh;
  overflow-y: auto;
  position: fixed;
  top: 0;
  left: 0;
  transition: width 0.3s ease;
}

.sidebar-header {
  padding: 20px;
  border-bottom: 1px solid #dee2e6;
  background-color: #e9ecef;
  display: flex;
  justify-content: space-between;
  align-items: center;
  position: sticky;
  top: 0;
  z-index: 10;
}

.sidebar-title {
  margin: 0;
  font-size: 1.25rem;
  color: #495057;
  display: flex;
  align-items: center;
  gap: 10px;
  white-space: nowrap;
  overflow: hidden;
}

.title-icon {
  font-size: 1.5rem;
  flex-shrink: 0;
}

.title-text {
  transition: opacity 0.3s ease;
}

.sidebar.is-collapsed .title-text {
  opacity: 0;
  width: 0;
  overflow: hidden;
}

.toggle-btn-desktop {
  display: block;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  border: none;
  width: 32px;
  height: 32px;
  cursor: pointer;
  border-radius: 50%;
  transition: all 0.3s ease;
  flex-shrink: 0;
  position: relative;
  box-shadow: 0 2px 8px rgba(102, 126, 234, 0.3);
}

.toggle-btn-desktop:hover {
  transform: scale(1.1);
  box-shadow: 0 4px 12px rgba(102, 126, 234, 0.5);
}

.toggle-btn-desktop:active {
  transform: scale(0.95);
}

.toggle-icon {
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  width: 14px;
  height: 14px;
}

.toggle-icon::before,
.toggle-icon::after {
  content: '';
  position: absolute;
  background: white;
  transition: all 0.3s ease;
}

.toggle-icon::before {
  width: 14px;
  height: 2px;
  top: 50%;
  left: 0;
  transform: translateY(-50%) rotate(-45deg);
  transform-origin: left center;
}

.toggle-icon::after {
  width: 14px;
  height: 2px;
  top: 50%;
  left: 0;
  transform: translateY(-50%) rotate(45deg);
  transform-origin: left center;
}

.close-btn {
  display: none;
  background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
  border: none;
  width: 32px;
  height: 32px;
  cursor: pointer;
  border-radius: 50%;
  transition: all 0.3s ease;
  flex-shrink: 0;
  position: relative;
  box-shadow: 0 2px 8px rgba(245, 87, 108, 0.3);
}

.close-btn:hover {
  transform: rotate(90deg) scale(1.1);
  box-shadow: 0 4px 12px rgba(245, 87, 108, 0.5);
}

.close-btn:active {
  transform: rotate(90deg) scale(0.95);
}

.close-icon {
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  width: 16px;
  height: 16px;
}

.close-icon::before,
.close-icon::after {
  content: '';
  position: absolute;
  width: 16px;
  height: 2px;
  background: white;
  top: 50%;
  left: 50%;
  border-radius: 2px;
}

.close-icon::before {
  transform: translate(-50%, -50%) rotate(45deg);
}

.close-icon::after {
  transform: translate(-50%, -50%) rotate(-45deg);
}

.sidebar-nav {
  padding: 20px;
  display: flex;
  flex-direction: column;
  height: calc(100vh - 80px);
}

.nav-item {
  padding: 12px 16px;
  margin: 8px 0;
  border-radius: 6px;
  cursor: pointer;
  transition: all 0.2s ease;
  color: #495057;
  font-weight: 500;
  display: flex;
  align-items: center;
  gap: 12px;
  white-space: nowrap;
  overflow: hidden;
}

.nav-icon {
  font-size: 1.3rem;
  flex-shrink: 0;
}

.nav-text {
  transition: opacity 0.3s ease;
}

.sidebar.is-collapsed .nav-text {
  opacity: 0;
  width: 0;
  overflow: hidden;
}

.sidebar.is-collapsed .nav-item {
  justify-content: center;
  padding: 12px 8px;
}

.nav-item:hover {
  background-color: #e9ecef;
  color: #2c3e50;
}

.logout-item {
  margin-top: auto;
  border-top: 1px solid #dee2e6;
  padding-top: 16px;
}

.logout-item:hover {
  background-color: #ffe5e5;
  color: #dc3545;
}


/* SP時のスタイル調整 */
@media (max-width: 768px) {
  .toggle-btn-desktop {
    display: none;
  }

  .close-btn {
    display: block;
  }

  .sidebar-nav {
    padding: 16px;
  }

  .nav-item {
    padding: 16px;
    margin: 4px 0;
    font-size: 1.1rem;
  }

  .sidebar.is-collapsed .title-text,
  .sidebar.is-collapsed .nav-text {
    opacity: 1;
    width: auto;
  }

  .sidebar.is-collapsed .nav-item {
    justify-content: flex-start;
    padding: 16px;
  }
}
</style>