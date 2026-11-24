<script setup lang="ts">
import { onMounted, reactive, ref } from 'vue';
import { useRouter } from 'vue-router';
import type { Customer, CustomerType } from '../api';
import { customerTypesApi, customersApi } from '../api/client';
import { useAuthStore } from '../stores/auth';
import { errorMessage, isUnauthorized } from '../utils/errors';

const auth = useAuthStore();
const router = useRouter();

const customers = ref<Customer[]>([]);
const customerTypes = ref<CustomerType[]>([]);
const editing = ref<Customer | null>(null);
const error = ref('');
const loading = ref(false);
const saving = ref(false);

const form = reactive({
  name: '',
  address: '',
  TIN: '',
  type_id: 0,
});

function resetForm(): void {
  editing.value = null;
  form.name = '';
  form.address = '';
  form.TIN = '';
  form.type_id = customerTypes.value[0]?.id ?? 0;
}

function fillForm(customer: Customer): void {
  editing.value = customer;
  form.name = customer.name;
  form.address = customer.address;
  form.TIN = customer.TIN;
  form.type_id = customer.type_id;
}

function handleError(cause: unknown): void {
  error.value = errorMessage(cause);
  if (isUnauthorized(cause)) {
    auth.invalidate();
    void router.push({ name: 'login' });
  }
}

async function load(): Promise<void> {
  loading.value = true;
  error.value = '';

  try {
    const [customerList, typeList] = await Promise.all([
      customersApi.customersList(),
      customerTypesApi.customerTypesList(),
    ]);
    customers.value = customerList.data;
    customerTypes.value = typeList.data;
    if (!editing.value) {
      resetForm();
    }
  } catch (cause: unknown) {
    handleError(cause);
  } finally {
    loading.value = false;
  }
}

async function submit(): Promise<void> {
  saving.value = true;
  error.value = '';

  try {
    if (editing.value) {
      await customersApi.customersUpdate(editing.value.id, { ...form });
    } else {
      await customersApi.customersCreate({ ...form });
    }
    resetForm();
    await load();
  } catch (cause: unknown) {
    handleError(cause);
  } finally {
    saving.value = false;
  }
}

async function remove(customer: Customer): Promise<void> {
  if (!window.confirm(`Удалить клиента «${customer.name}»?`)) {
    return;
  }

  error.value = '';
  try {
    await customersApi.customersDelete(customer.id);
    if (editing.value?.id === customer.id) {
      resetForm();
    }
    await load();
  } catch (cause: unknown) {
    handleError(cause);
  }
}

onMounted(load);
</script>

<template>
  <section class="card">
    <div class="toolbar">
      <h1>Клиенты</h1>
      <button type="button" @click="load">Обновить</button>
    </div>

    <p v-if="error" class="error">{{ error }}</p>
    <p v-if="loading">Загрузка...</p>

    <div class="grid">
      <div>
        <table>
          <thead>
            <tr>
              <th>Название</th>
              <th>ИНН</th>
              <th>Тип</th>
              <th></th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="customer in customers" :key="customer.id">
              <td>{{ customer.name }}</td>
              <td>{{ customer.TIN }}</td>
              <td>{{ customer.type.name }}</td>
              <td class="actions">
                <button type="button" class="secondary" @click="fillForm(customer)">Изменить</button>
                <button type="button" class="danger" @click="remove(customer)">Удалить</button>
              </td>
            </tr>
            <tr v-if="!customers.length && !loading">
              <td colspan="4">Клиентов пока нет.</td>
            </tr>
          </tbody>
        </table>
      </div>

      <form @submit.prevent="submit">
        <h2>{{ editing ? 'Редактировать клиента' : 'Новый клиент' }}</h2>
        <label>
          Название
          <input v-model="form.name" required />
        </label>
        <label>
          Адрес
          <input v-model="form.address" required />
        </label>
        <label>
          ИНН
          <input v-model="form.TIN" required />
        </label>
        <label>
          Тип клиента
          <select v-model.number="form.type_id" required>
            <option v-for="type in customerTypes" :key="type.id" :value="type.id">
              {{ type.name }}
            </option>
          </select>
        </label>
        <div class="actions">
          <button type="submit" :disabled="saving">
            {{ saving ? 'Сохранение...' : editing ? 'Сохранить' : 'Создать' }}
          </button>
          <button v-if="editing" type="button" class="secondary" @click="resetForm">Отмена</button>
        </div>
      </form>
    </div>
  </section>
</template>
