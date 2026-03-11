<template>
  <div class="relative" ref="menuRef">
    <button @click="open = !open" class="flex items-center text-sm focus:outline-none">
      <img
        :src="'https://ui-avatars.com/api/?background=0D8ABC&color=fff&name=' + (currentUser?.nama_lengkap || 'U')"
        :alt="currentUser?.nama_lengkap"
        class="rounded-full h-8 w-8 object-cover"
      />
    </button>
    <div v-if="open" class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-50 border">
      <a :href="route('admin.user.profile')" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
        Profil Saya
      </a>
      <a :href="route('admin.user.password')" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
        Ubah Password
      </a>
      <hr class="my-1" />
      <form @submit.prevent="logout">
        <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-gray-100">
          Keluar
        </button>
      </form>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue';
import { usePage, router } from '@inertiajs/vue3';

const page = usePage();
const currentUser = computed(() => page.props.currentUser);
const open = ref(false);
const menuRef = ref(null);

function logout() {
  router.post(route('logout'));
}

function handleClickOutside(event) {
  if (menuRef.value && !menuRef.value.contains(event.target)) {
    open.value = false;
  }
}

onMounted(() => document.addEventListener('click', handleClickOutside));
onUnmounted(() => document.removeEventListener('click', handleClickOutside));
</script>
