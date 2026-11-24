<script setup lang="ts">
import { ref } from 'vue';
import { useRouter } from 'vue-router';
import { useAuthStore } from '../stores/auth';
import { errorMessage } from '../utils/errors';

const auth = useAuthStore();
const router = useRouter();

const email = ref('admin@steel-planner.local');
const password = ref('password');
const error = ref('');
const submitting = ref(false);

async function submit(): Promise<void> {
  error.value = '';
  submitting.value = true;

  try {
    await auth.login(email.value, password.value);
    await router.push({ name: 'customers' });
  } catch (cause: unknown) {
    error.value = errorMessage(cause);
  } finally {
    submitting.value = false;
  }
}
</script>

<template>
  <section class="card login-card">
    <h1>Вход в систему</h1>
    <form @submit.prevent="submit">
      <label>
        Email
        <input v-model="email" type="email" required autocomplete="username" />
      </label>
      <label>
        Пароль
        <input v-model="password" type="password" required autocomplete="current-password" />
      </label>
      <p v-if="error" class="error">{{ error }}</p>
      <button type="submit" :disabled="submitting">
        {{ submitting ? 'Вход...' : 'Войти' }}
      </button>
    </form>
  </section>
</template>
