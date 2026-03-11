<template>
  <Head title="Edit User" />

  <AdminLayout>
    <template #page-title>
      <h2 class="text-xl font-bold text-gray-800">Edit User</h2>
    </template>

    <div class="max-w-3xl">
      <UserForm
        :roles="roles"
        :form="form"
        :processing="form.processing"
        :is-edit="true"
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
  user: Object,
  roles: Array,
});

const form = useForm({
  nama_lengkap: props.user.nama_lengkap || '',
  username: props.user.username || '',
  email: props.user.email || '',
  password: '',
  password_confirmation: '',
  nomor_hp: props.user.nomor_hp || '',
  tanggal_lahir: props.user.tanggal_lahir || '',
  alamat_lengkap: props.user.alamat_lengkap || '',
  id_jabatan: props.user.id_jabatan || '',
  status: props.user.status ?? true,
});

function submit() {
  form.put(route('admin.data-master.user.update', props.user.id));
}
</script>
