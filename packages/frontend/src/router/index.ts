import { createRouter, createWebHistory } from 'vue-router';
import { hasToken } from '../api/client';
import CustomersView from '../views/CustomersView.vue';
import LoginView from '../views/LoginView.vue';

export const router = createRouter({
  history: createWebHistory(),
  routes: [
    { path: '/', redirect: '/customers' },
    { path: '/login', name: 'login', component: LoginView },
    {
      path: '/customers',
      name: 'customers',
      component: CustomersView,
      meta: { requiresAuth: true },
    },
  ],
});

router.beforeEach((to) => {
  if (to.meta.requiresAuth && !hasToken()) {
    return { name: 'login' };
  }

  if (to.name === 'login' && hasToken()) {
    return { name: 'customers' };
  }
});
