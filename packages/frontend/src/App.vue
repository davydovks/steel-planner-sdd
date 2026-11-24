<script setup lang="ts">
import { useRouter } from 'vue-router';
import { useAuthStore } from './stores/auth';

const auth = useAuthStore();
const router = useRouter();

async function logout(): Promise<void> {
  await auth.logout();
  await router.push({ name: 'login' });
}
</script>

<template>
  <header class="topbar">
    <RouterLink class="brand" :to="{ name: 'customers' }">Steel Planner</RouterLink>
    <nav>
      <RouterLink v-if="auth.isAuthenticated" :to="{ name: 'customers' }">Клиенты</RouterLink>
      <button v-if="auth.isAuthenticated" type="button" @click="logout">Выйти</button>
    </nav>
  </header>

  <main class="container">
    <RouterView />
  </main>
</template>
