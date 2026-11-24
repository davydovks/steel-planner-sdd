import { computed, ref } from 'vue';
import { defineStore } from 'pinia';
import type { User } from '../api';
import {
  TOKEN_KEY,
  authApi,
  clearToken,
  hasToken,
  saveToken,
} from '../api/client';

export const useAuthStore = defineStore('auth', () => {
  const token = ref<string | null>(localStorage.getItem(TOKEN_KEY));
  const user = ref<User | null>(null);
  const isAuthenticated = computed(() => token.value !== null);

  async function login(email: string, password: string): Promise<void> {
    const { data } = await authApi.authLogin({ email, password });
    token.value = data.token;
    saveToken(data.token);
    await fetchMe();
  }

  async function fetchMe(): Promise<void> {
    if (!hasToken()) {
      return;
    }

    const { data } = await authApi.authMe();
    user.value = data;
  }

  async function logout(): Promise<void> {
    try {
      if (hasToken()) {
        await authApi.authLogout();
      }
    } finally {
      invalidate();
    }
  }

  function invalidate(): void {
    token.value = null;
    user.value = null;
    clearToken();
  }

  return { token, user, isAuthenticated, login, fetchMe, logout, invalidate };
});
