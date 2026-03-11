<template>
  <ul class="space-y-1">
    <template v-for="menu in mainMenu" :key="menu.uniqid">
      <li v-if="menu.type === 'menu' && checkMenuAccess(menu.access)">
        <!-- Single menu (no children) -->
        <template v-if="!menu.children || menu.children.length === 0">
          <a :href="getRoute(menu.route)" :class="[
            'flex items-center px-3 py-2 rounded-lg text-sm transition-colors',
            menu.active ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-700 hover:text-white'
          ]">
            <span>{{ menu.text }}</span>
          </a>
        </template>

        <!-- Parent menu (with children) -->
        <template v-else>
          <button @click="toggleMenu(menu)" :class="[
            'flex items-center justify-between w-full px-3 py-2 rounded-lg text-sm transition-colors',
            menu.active ? 'bg-slate-700 text-white' : 'text-slate-300 hover:bg-slate-700 hover:text-white'
          ]">
            <span>{{ menu.text }}</span>
            <svg :class="['w-4 h-4 transform transition-transform', menu.open ? 'rotate-180' : '']" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
            </svg>
          </button>
          <ul v-if="menu.open" class="ml-4 mt-1 space-y-1">
            <template v-for="child in menu.children" :key="child.uniqid">
              <li v-if="child.type === 'menu' && checkMenuAccess(child.access)">
                <a :href="getRoute(child.route)" :class="[
                  'flex items-center px-3 py-2 rounded-lg text-sm transition-colors',
                  child.active ? 'bg-blue-600 text-white' : 'text-slate-400 hover:bg-slate-700 hover:text-white'
                ]">
                  <span>{{ child.text }}</span>
                </a>
              </li>
            </template>
          </ul>
        </template>
      </li>
    </template>
  </ul>
</template>

<script setup>
import { usePage } from '@inertiajs/vue3';
import { computed, reactive, watch } from 'vue';

const page = usePage();
const mainMenu = computed(() => {
  const raw = page.props.mainMenu || [];
  return raw.map(m => reactive({...m}));
});

const currentUser = computed(() => page.props.currentUser);

function checkMenuAccess(access) {
  if (!currentUser.value?.role?.hak_akses) return false;
  const userAccess = currentUser.value.role.hak_akses;
  if (Array.isArray(access)) {
    return access.some(a => userAccess.includes(a));
  }
  return access === true || userAccess.includes(access);
}

function getRoute(routeName) {
  if (!routeName || routeName === '#') return 'javascript:;';
  try {
    return route(routeName);
  } catch (e) {
    return '#';
  }
}

function toggleMenu(menu) {
  menu.open = !menu.open;
}
</script>
