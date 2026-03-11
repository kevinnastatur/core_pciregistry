<template>
  <Head title="Profil Saya" />

  <AdminLayout>
    <template #page-title>
      <h2 class="text-xl font-bold text-gray-800">Profil Saya</h2>
    </template>

    <div class="max-w-2xl">
      <form @submit.prevent="submit">
        <div class="bg-white rounded-lg shadow p-6 space-y-5">
          <!-- Info Readonly -->
          <div class="grid grid-cols-2 gap-4 pb-4 border-b">
            <div>
              <label class="block text-xs text-gray-500 mb-1">Username</label>
              <p class="text-sm text-gray-800 font-medium">{{ user.username }}</p>
            </div>
            <div>
              <label class="block text-xs text-gray-500 mb-1">Email</label>
              <p class="text-sm text-gray-800 font-medium">{{ user.email }}</p>
            </div>
            <div>
              <label class="block text-xs text-gray-500 mb-1">Role</label>
              <p class="text-sm text-gray-800 font-medium">{{ user.role?.nama_jabatan || '-' }}</p>
            </div>
          </div>

          <!-- Nama Lengkap -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
            <input type="text" v-model="form.nama_lengkap"
                   class="w-full rounded-md border-gray-300 text-sm focus:ring-blue-500 focus:border-blue-500" />
            <p v-if="form.errors.nama_lengkap" class="text-red-500 text-xs mt-1">{{ form.errors.nama_lengkap }}</p>
          </div>

          <!-- Nomor HP -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nomor HP</label>
            <input type="text" v-model="form.nomor_hp"
                   class="w-full rounded-md border-gray-300 text-sm focus:ring-blue-500 focus:border-blue-500" />
          </div>

          <!-- Alamat Lengkap -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Alamat Lengkap</label>
            <textarea v-model="form.alamat_lengkap" rows="3"
                      class="w-full rounded-md border-gray-300 text-sm focus:ring-blue-500 focus:border-blue-500"></textarea>
          </div>

          <div class="pt-4 border-t">
            <button type="submit" :disabled="form.processing"
                    class="bg-blue-600 hover:bg-blue-700 disabled:opacity-50 text-white text-sm font-semibold py-2 px-6 rounded-md transition-colors">
              Simpan Profil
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

const props = defineProps({
  user: Object,
});

const form = useForm({
  nama_lengkap: props.user.nama_lengkap || '',
  nomor_hp: props.user.nomor_hp || '',
  alamat_lengkap: props.user.alamat_lengkap || '',
});

function submit() {
  form.put(route('admin.user.profile.update'));
}
</script>
