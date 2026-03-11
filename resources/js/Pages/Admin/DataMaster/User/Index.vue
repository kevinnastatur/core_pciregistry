<template>
  <Head title="Data Master - User" />

  <AdminLayout>
    <template #page-title>
      <h2 class="text-xl font-bold text-gray-800">Manajemen User</h2>
    </template>

    <div class="flex justify-between items-center mb-4">
      <div class="flex items-center space-x-2">
        <input
          type="text"
          v-model="search"
          placeholder="Cari user..."
          class="rounded-md border-gray-300 text-sm focus:ring-blue-500 focus:border-blue-500"
          @input="fetchData"
        />
      </div>
      <a v-if="hasAccess('module.data-master.user.create', userAccess)"
         :href="route('admin.data-master.user.create')"
         class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold py-2 px-4 rounded-md transition-colors">
        + Tambah User
      </a>
    </div>

    <div class="overflow-x-auto rounded-lg border">
      <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
          <tr>
            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">No</th>
            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama Lengkap</th>
            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Username</th>
            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Role</th>
            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
          </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
          <tr v-if="loading">
            <td colspan="7" class="px-4 py-8 text-center text-gray-500">Memuat data...</td>
          </tr>
          <tr v-else-if="users.length === 0">
            <td colspan="7" class="px-4 py-8 text-center text-gray-500">Tidak ada data.</td>
          </tr>
          <tr v-for="(user, index) in users" :key="user.id" class="hover:bg-gray-50">
            <td class="px-4 py-3 text-sm text-gray-700">{{ (pagination.current_page - 1) * pagination.per_page + index + 1 }}</td>
            <td class="px-4 py-3 text-sm text-gray-900 font-medium">{{ user.nama_lengkap }}</td>
            <td class="px-4 py-3 text-sm text-gray-700">{{ user.username }}</td>
            <td class="px-4 py-3 text-sm text-gray-700">{{ user.email }}</td>
            <td class="px-4 py-3 text-sm text-gray-700">{{ user.role?.nama_jabatan || '-' }}</td>
            <td class="px-4 py-3 text-sm">
              <span :class="user.status ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'"
                    class="px-2 py-1 rounded-full text-xs font-medium">
                {{ user.status ? 'Aktif' : 'Non-Aktif' }}
              </span>
            </td>
            <td class="px-4 py-3 text-sm space-x-2">
              <a v-if="hasAccess('module.data-master.user.edit', userAccess)"
                 :href="route('admin.data-master.user.edit', user.id)"
                 class="text-blue-600 hover:underline">Edit</a>
              <button v-if="hasAccess('module.data-master.user.delete', userAccess)"
                      @click="deleteUser(user)"
                      class="text-red-600 hover:underline">Hapus</button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Pagination -->
    <div v-if="pagination.last_page > 1" class="flex justify-center mt-4 space-x-1">
      <button v-for="page in pagination.last_page" :key="page"
              @click="goToPage(page)"
              :class="['px-3 py-1 text-sm rounded', page === pagination.current_page ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200']">
        {{ page }}
      </button>
    </div>
  </AdminLayout>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue';
import { Head, router, usePage } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

const page = usePage();
const userAccess = computed(() => page.props.currentUser?.role?.hak_akses || []);

const search = ref('');
const users = ref([]);
const loading = ref(false);
const pagination = ref({ current_page: 1, per_page: 10, last_page: 1 });

function hasAccess(access, list) {
  return list.includes(access);
}

async function fetchData(pageNum = 1) {
  loading.value = true;
  try {
    const response = await fetch(route('admin.data-master.user.table') + `?page=${pageNum}&search=${search.value}&per_page=10`);
    const json = await response.json();
    users.value = json.data?.data || [];
    pagination.value = {
      current_page: json.data?.current_page || 1,
      per_page: json.data?.per_page || 10,
      last_page: json.data?.last_page || 1,
    };
  } catch (e) {
    console.error(e);
  } finally {
    loading.value = false;
  }
}

function goToPage(page) {
  fetchData(page);
}

function deleteUser(user) {
  if (confirm(`Yakin ingin menghapus user "${user.nama_lengkap}"?`)) {
    router.delete(route('admin.data-master.user.delete', user.id));
  }
}

onMounted(() => fetchData());
</script>
