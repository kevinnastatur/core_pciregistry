<template>
  <Head title="Tambah Role" />

  <AdminLayout>
    <template #page-title>
      <h2 class="text-xl font-bold text-gray-800">Tambah Role</h2>
    </template>

    <div class="max-w-3xl">
      <RoleForm
        :user-access="userAccess"
        :form="form"
        :processing="form.processing"
        @submit="submit"
      />
    </div>
  </AdminLayout>
</template>

<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import RoleForm from './Form.vue';

const props = defineProps({
  userAccess: Array,
});

const form = useForm({
  nama_jabatan: '',
  tipe_user: 'Backend User',
  keterangan: '',
  hak_akses: [],
});

function submit() {
  form.post(route('admin.data-master.role.store'));
}
</script>
