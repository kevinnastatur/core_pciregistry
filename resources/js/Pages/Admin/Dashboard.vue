<template>
  <Head title="Dashboard" />

  <AdminLayout>
    <template #page-title>
      <h2 class="text-xl font-bold text-gray-800">Dashboard</h2>
    </template>

    <div class="py-6">
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-6">
          <h3 class="text-sm font-medium text-blue-600 uppercase tracking-wider">Selamat Datang</h3>
          <p class="mt-2 text-gray-700">
            Halo, <strong>{{ $page.props.currentUser?.nama_lengkap }}</strong>!
            <br />
            Anda login sebagai <em>{{ $page.props.currentUser?.role?.nama_jabatan }}</em>.
          </p>
        </div>

        <div class="bg-green-50 border border-green-200 rounded-lg p-6">
          <h3 class="text-sm font-medium text-green-600 uppercase tracking-wider">Status Sistem</h3>
          <p class="mt-2 text-gray-700 text-2xl font-bold">Aktif</p>
          <p class="text-sm text-gray-500">PCI Registry Admin Panel</p>
        </div>

        <div class="bg-purple-50 border border-purple-200 rounded-lg p-6">
          <h3 class="text-sm font-medium text-purple-600 uppercase tracking-wider">Versi</h3>
          <p class="mt-2 text-gray-700 text-2xl font-bold">1.0.0</p>
          <p class="text-sm text-gray-500">Core Admin</p>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { Head } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
</script>
