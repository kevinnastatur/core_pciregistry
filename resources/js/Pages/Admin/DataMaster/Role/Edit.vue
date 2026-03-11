<template>
  <Head title="Edit Role" />

  <AdminLayout>
    <template #page-title>
      <h2 class="text-xl font-bold text-gray-800">Edit Role</h2>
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
  role: Object,
  userAccess: Array,
});

const form = useForm({
  nama_jabatan: props.role.nama_jabatan || '',
  tipe_user: props.role.tipe_user || 'Backend User',
  keterangan: props.role.keterangan || '',
  hak_akses: props.role.hak_akses || [],
});

function submit() {
  form.put(route('admin.data-master.role.update', props.role.id));
}
</script>
