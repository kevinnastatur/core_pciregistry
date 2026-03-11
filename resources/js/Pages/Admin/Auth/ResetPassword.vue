<template>
  <Head title="Reset Password" />

  <AuthLayout>
    <template #title>
      <span class="font-extrabold tracking-wide text-gray-800">Reset Password</span>
    </template>

    <form @submit.prevent="submit">
      <div class="flex flex-col space-y-4">
        <div class="flex flex-col space-y-2">
          <label class="text-gray-700 font-medium">Email</label>
          <input type="email" class="rounded-md border-gray-300 bg-gray-100 text-gray-600" :value="email" disabled />
        </div>
        <div class="flex flex-col space-y-2">
          <label class="text-gray-700 font-medium">Password Baru <span class="text-red-400">*</span></label>
          <input type="password" class="rounded-md border-gray-300 focus:ring-2 focus:ring-blue-500" v-model="form.password" :disabled="form.processing" />
          <span v-if="form.errors.password" class="text-red-400 text-sm italic">{{ form.errors.password }}</span>
        </div>
        <div class="flex flex-col space-y-2">
          <label class="text-gray-700 font-medium">Konfirmasi Password <span class="text-red-400">*</span></label>
          <input type="password" class="rounded-md border-gray-300 focus:ring-2 focus:ring-blue-500" v-model="form.password_confirmation" :disabled="form.processing" />
        </div>
        <div class="flex justify-end pt-2">
          <button type="submit"
            class="py-3 px-6 shadow-md rounded-md font-semibold text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-300 disabled:cursor-not-allowed disabled:opacity-60 transition-colors"
            :disabled="form.processing">
            Reset Password
          </button>
        </div>
      </div>
    </form>
  </AuthLayout>
</template>

<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import AuthLayout from '@/Layouts/AuthLayout.vue';

const props = defineProps({ email: String, token: String });

const form = useForm({
  token: props.token,
  email: props.email,
  password: '',
  password_confirmation: '',
});

function submit() {
  form.post(route('password.update'), {
    onFinish: () => form.reset('password', 'password_confirmation'),
  });
}
</script>
