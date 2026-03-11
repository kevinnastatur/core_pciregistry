<template>
  <Head title="Ubah Password" />

  <AdminLayout>
    <template #page-title>
      <h2 class="text-xl font-bold text-gray-800">Ubah Password</h2>
    </template>

    <div class="max-w-lg">
      <form @submit.prevent="submit">
        <div class="bg-white rounded-lg shadow p-6 space-y-5">
          <!-- Current Password -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Password Saat Ini <span class="text-red-500">*</span></label>
            <input type="password" v-model="form.current_password"
                   class="w-full rounded-md border-gray-300 text-sm focus:ring-blue-500 focus:border-blue-500" />
            <p v-if="form.errors.current_password" class="text-red-500 text-xs mt-1">{{ form.errors.current_password }}</p>
          </div>

          <!-- New Password -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Password Baru <span class="text-red-500">*</span></label>
            <input type="password" v-model="form.password"
                   class="w-full rounded-md border-gray-300 text-sm focus:ring-blue-500 focus:border-blue-500" />
            <p v-if="form.errors.password" class="text-red-500 text-xs mt-1">{{ form.errors.password }}</p>
          </div>

          <!-- Confirm Password -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Password Baru <span class="text-red-500">*</span></label>
            <input type="password" v-model="form.password_confirmation"
                   class="w-full rounded-md border-gray-300 text-sm focus:ring-blue-500 focus:border-blue-500" />
          </div>

          <div class="pt-4 border-t">
            <button type="submit" :disabled="form.processing"
                    class="bg-blue-600 hover:bg-blue-700 disabled:opacity-50 text-white text-sm font-semibold py-2 px-6 rounded-md transition-colors">
              Ubah Password
            </button>
          </div>
        </div>
      </form>
    </div>
  </AdminLayout>
</template>

<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

const form = useForm({
  current_password: '',
  password: '',
  password_confirmation: '',
});

function submit() {
  form.put(route('admin.user.password.update'), {
    onSuccess: () => form.reset(),
  });
}
</script>
