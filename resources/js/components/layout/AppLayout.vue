<template>
	<div class="app-layout">
	<!-- デスクトップ用：サイドバーが閉じている時の開くボタン -->
	<button
		class="sidebar-open-btn"
		@click="toggleSidebar"
		v-show="!isSidebarOpen && isDesktop"
	>
		→
	</button>

	<!-- ハンバーガーボタン（SP時のみ表示） -->
	<button
		class="hamburger-btn"
		@click="toggleSidebar"
		:class="{ 'is-active': isSidebarOpen }"
		v-show="!isDesktop"
	>
		<span></span>
		<span></span>
		<span></span>
	</button>

	<!-- オーバーレイ（SP時のサイドバーが開いている時） -->
	<div
		v-if="isSidebarOpen && !isDesktop"
		class="overlay"
		@click="closeSidebar"
	></div>

	<!-- サイドバー -->
	<Sidebar
		class="sidebar"
		:class="{
			'is-open': isSidebarOpen,
			'is-collapsed': !isSidebarOpen && isDesktop
		}"
		:isCollapsed="!isSidebarOpen && isDesktop"
		@close="closeSidebar"
		@toggle="toggleSidebar"
	/>

	<main class="main-content" :class="{ 'sidebar-collapsed': !isSidebarOpen && isDesktop }">
		<slot />
	</main>
	</div>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue';
import Sidebar from '@/components/layout/Sidebar.vue';

// LocalStorage キー
const SIDEBAR_STATE_KEY = 'sidebar-open-state';

// レスポンシブ判定
const isDesktop = ref(window.innerWidth > 768);

// サイドバー状態の初期化
const loadSidebarState = () => {
	const saved = localStorage.getItem(SIDEBAR_STATE_KEY);
	if (saved !== null) {
		return JSON.parse(saved);
	}
	return isDesktop.value; // デスクトップでは初期表示
};

const isSidebarOpen = ref(loadSidebarState());

// 状態保存
const saveSidebarState = (state) => {
	localStorage.setItem(SIDEBAR_STATE_KEY, JSON.stringify(state));
};

const toggleSidebar = () => {
	isSidebarOpen.value = !isSidebarOpen.value;
	if (isDesktop.value) {
		saveSidebarState(isSidebarOpen.value);
	}
};

const closeSidebar = () => {
	isSidebarOpen.value = false;
	if (isDesktop.value) {
		saveSidebarState(false);
	}
};

// リサイズ対応
const handleResize = () => {
  const newIsDesktop = window.innerWidth > 768;
  if (newIsDesktop !== isDesktop.value) {
    isDesktop.value = newIsDesktop;
    if (newIsDesktop) {
      // デスクトップに変わった時は保存された状態を復元
      isSidebarOpen.value = loadSidebarState();
    } else {
      // モバイルに変わった時は閉じる
      isSidebarOpen.value = false;
    }
  }
};

// ESCキーでサイドバーを閉じる
const handleKeydown = (event) => {
  if (event.key === 'Escape') {
    closeSidebar();
  }
};

onMounted(() => {
  document.addEventListener('keydown', handleKeydown);
  window.addEventListener('resize', handleResize);
});

onUnmounted(() => {
  document.removeEventListener('keydown', handleKeydown);
  window.removeEventListener('resize', handleResize);
});
</script>

<style scoped>
.app-layout {
  display: flex;
  min-height: 100vh;
  position: relative;
}

.sidebar {
  width: 250px;
  flex-shrink: 0;
  transition: all 0.3s ease;
}

.sidebar.is-collapsed {
  width: 70px;
}

.main-content {
  flex: 1;
  padding: 20px;
  overflow-y: auto;
  margin-left: 250px;
  transition: margin-left 0.3s ease;
}

.main-content.sidebar-collapsed {
  margin-left: 70px;
}

/* デスクトップ用：サイドバーが閉じている時の開くボタン */
.sidebar-open-btn {
  position: fixed;
  top: 20px;
  left: 20px;
  z-index: 1001;
  width: 40px;
  height: 40px;
  background: #2c3e50;
  color: white;
  border: none;
  border-radius: 6px;
  cursor: pointer;
  font-size: 18px;
  font-weight: bold;
  display: flex;
  align-items: center;
  justify-content: center;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
  transition: all 0.3s ease;
}

.sidebar-open-btn:hover {
  background: #34495e;
  transform: scale(1.05);
}

/* ハンバーガーボタン */
.hamburger-btn {
  display: none;
  position: fixed;
  top: 16px;
  left: 16px;
  z-index: 1001;
  width: 40px;
  height: 40px;
  background: #2c3e50;
  border: none;
  border-radius: 6px;
  cursor: pointer;
  padding: 0;
  flex-direction: column;
  justify-content: center;
  align-items: center;
  gap: 4px;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
}

.hamburger-btn span {
  display: block;
  width: 20px;
  height: 2px;
  background: white;
  transition: all 0.3s ease;
  transform-origin: center;
}

/* ハンバーガーボタンのアニメーション */
.hamburger-btn.is-active span:nth-child(1) {
  transform: rotate(45deg) translate(5px, 5px);
}

.hamburger-btn.is-active span:nth-child(2) {
  opacity: 0;
}

.hamburger-btn.is-active span:nth-child(3) {
  transform: rotate(-45deg) translate(7px, -6px);
}

/* オーバーレイ */
.overlay {
  display: none;
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0, 0, 0, 0.5);
  z-index: 999;
}

/* タブレット以下での対応 */
@media (max-width: 768px) {
  .hamburger-btn {
    display: flex;
  }

  .overlay {
    display: block;
  }

  .sidebar {
    z-index: 1000;
    transform: translateX(-100%);
    box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
    width: 280px; /* SP時は少し幅を広く */
  }

  .sidebar.is-open {
    transform: translateX(0);
  }

  .sidebar.is-collapsed {
    width: 280px; /* SP時は折りたたみ関係なく280px */
  }

  .main-content {
    padding: 60px 16px 16px 16px; /* 上部にハンバーガーボタン分の余白 */
    width: 100%;
    margin-left: 0; /* SP時はmargin-leftリセット */
  }

  .main-content.sidebar-collapsed {
    margin-left: 0; /* SP時はmargin-leftリセット */
  }
}

/* スマートフォンでの調整 */
@media (max-width: 480px) {
  .main-content {
    padding: 60px 12px 12px 12px;
  }
}
</style>