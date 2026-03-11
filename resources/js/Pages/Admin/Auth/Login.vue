<template>
  <Head title="Log in" />

  <AuthLayout>
    <form @submit.prevent="submit">
      <div class="flex flex-col space-y-4">
        <div class="flex flex-col space-y-2">
          <label class="text-gray-700 font-medium">
            Username / Email <span class="text-red-400">*</span>
          </label>
          <input
            type="text"
            class="rounded-md border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 placeholder-gray-400 text-gray-900 disabled:cursor-not-allowed disabled:bg-gray-100"
            :class="{ 'border-red-400': form.errors.email }"
            v-model="form.email"
            :disabled="form.processing"
            placeholder="Masukkan email atau username"
          />
          <span v-if="form.errors.email" class="text-red-400 text-sm italic">{{ form.errors.email }}</span>
        </div>

        <div class="flex flex-col space-y-2">
          <label class="text-gray-700 font-medium">
            Password <span class="text-red-400">*</span>
          </label>
          <div class="relative">
            <input
              :type="showPassword ? 'text' : 'password'"
              class="w-full rounded-md border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 placeholder-gray-400 text-gray-900 pr-10 disabled:cursor-not-allowed disabled:bg-gray-100"
              :class="{ 'border-red-400': form.errors.password }"
              v-model="form.password"
              :disabled="form.processing"
              placeholder="Masukkan password"
            />
            <button type="button" @click="showPassword = !showPassword" class="absolute right-3 top-3 text-gray-400 hover:text-gray-600">
              <svg v-if="!showPassword" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                <path d="M10.5 8a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0z"/>
                <path d="M0 8s3-5.5 8-5.5S16 8 16 8s-3 5.5-8 5.5S0 8 0 8zm8 3.5a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7z"/>
              </svg>
              <svg v-else xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                <path d="m10.79 12.912-1.614-1.615a3.5 3.5 0 0 1-4.474-4.474l-2.06-2.06C.938 6.278 0 8 0 8s3 5.5 8 5.5a7.029 7.029 0 0 0 2.79-.588zM5.21 3.088A7.028 7.028 0 0 1 8 2.5c5 0 8 5.5 8 5.5s-.939 1.721-2.641 3.238l-2.062-2.062a3.5 3.5 0 0 0-4.474-4.474L5.21 3.089z"/>
                <path d="M5.525 7.646a2.5 2.5 0 0 0 2.829 2.829l-2.83-2.829zm4.95.708-2.829-2.83a2.5 2.5 0 0 1 2.829 2.829zm3.171 6-12-12 .708-.708 12 12-.708.708z"/>
              </svg>
            </button>
          </div>
          <span v-if="form.errors.password" class="text-red-400 text-sm italic">{{ form.errors.password }}</span>
        </div>

        <div class="flex flex-row items-center justify-end space-x-4 pt-2">
          <button
            type="submit"
            class="py-3 px-6 text-center shadow-md rounded-md font-semibold text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-300 disabled:cursor-not-allowed disabled:opacity-60 transition-colors"
            :disabled="form.processing"
          >
            {{ form.processing ? 'Memproses...' : 'Masuk' }}
          </button>
        </div>
      </div>
    </form>
  </AuthLayout>
</template>

<script setup>
import { ref } from 'vue';
import { Head, useForm } from '@inertiajs/vue3';
import AuthLayout from '@/Layouts/AuthLayout.vue';

const showPassword = ref(false);

const form = useForm({
  email: '',
  password: '',
  remember: false,
});

function submit() {
  form.transform((data) => ({
    ...data,
    remember: form.remember ? 'on' : '',
  })).post(route('login'), {
    onFinish: () => form.reset('password'),
  });
}
</script>
