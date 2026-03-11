<template>
  <Head title="Lupa Password" />

  <AuthLayout>
    <template #title>
      <span class="font-extrabold tracking-wide text-gray-800">Lupa Password</span>
    </template>

    <div v-if="status" class="mb-4 font-medium text-sm text-green-600">
      {{ status }}
    </div>

    <form @submit.prevent="submit">
      <div class="flex flex-col space-y-4">
        <div class="flex flex-col space-y-2">
          <label class="text-gray-700 font-medium">Email <span class="text-red-400">*</span></label>
          <input
            type="email"
            class="rounded-md border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 placeholder-gray-400 text-gray-900 disabled:cursor-not-allowed disabled:bg-gray-100"
            :class="{ 'border-red-400': form.errors.email }"
            v-model="form.email"
            :disabled="form.processing"
            placeholder="Masukkan email terdaftar"
          />
          <span v-if="form.errors.email" class="text-red-400 text-sm italic">{{ form.errors.email }}</span>
        </div>
        <div class="flex flex-row items-center justify-between pt-2">
          <a :href="route('login')" class="text-sm text-blue-600 hover:underline">Kembali ke Login</a>
          <button type="submit"
            class="py-3 px-6 shadow-md rounded-md font-semibold text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-300 disabled:cursor-not-allowed disabled:opacity-60 transition-colors"
            :disabled="form.processing">
            {{ form.processing ? 'Mengirim...' : 'Kirim Link Reset' }}
          </button>
        </div>
      </div>
    </form>
  </AuthLayout>
</template>

<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import AuthLayout from '@/Layouts/AuthLayout.vue';

const props = defineProps({ status: String });

const form = useForm({ email: '' });

function submit() {
  form.post(route('password.email'));
}
</script>
