<template>
  <Head title="Tambah User" />

  <AdminLayout>
    <template #page-title>
      <h2 class="text-xl font-bold text-gray-800">Tambah User</h2>
    </template>

    <div class="max-w-3xl">
      <UserForm
        :roles="roles"
        :form="form"
        :processing="form.processing"
        :is-edit="false"
        @submit="submit"
      />
    </div>
  </AdminLayout>
</template>

<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import UserForm from './Form.vue';

const props = defineProps({
  roles: Array,
});

const form = useForm({
  nama_lengkap: '',
  username: '',
  email: '',
  password: '',
  password_confirmation: '',
  nomor_hp: '',
  tanggal_lahir: '',
  alamat_lengkap: '',
  id_jabatan: '',
  status: true,
});

function submit() {
  form.post(route('admin.data-master.user.store'));
}
</script>
