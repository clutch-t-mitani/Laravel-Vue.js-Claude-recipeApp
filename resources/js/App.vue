<template>
	<AppLayout v-if="!isLoginPage">
		<RouterView />
	</AppLayout>
	<RouterView v-else />
</template>
<script setup>
import { computed } from 'vue';
import { RouterView, useRoute } from 'vue-router';
import AppLayout from '@/components/layout/AppLayout.vue';

const route = useRoute();

// ログインページかどうかを判定
const isLoginPage = computed(() => route.name === 'login');
</script>