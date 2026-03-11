<template>
  <!-- Mobile Menu -->
  <div class="border-b border-gray-200 bg-white -mx-1 sm:-mx-8 mb-6 md:hidden shadow-sm">
    <div class="h-16 px-3 sm:px-8 flex items-center justify-between">
      <a href="javascript:;" @click.prevent="openMobileMenu = !openMobileMenu" class="mr-2">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="w-8 h-8 text-gray-700" viewBox="0 0 16 16">
          <path fill-rule="evenodd" d="M2.5 12a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5zm0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5zm0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5z"/>
        </svg>
      </a>
      <UserMenu />
    </div>
    <div v-if="openMobileMenu" class="border-t border-gray-200 py-3 px-5 bg-gray-50">
      <MainMenuContainer />
    </div>
  </div>

  <div class="flex min-h-screen bg-gray-50">
    <!-- Sidebar -->
    <nav class="pr-5 h-screen overflow-x-hidden hidden md:block flex-shrink-0 fixed bg-slate-800" style="width: 260px;">
      <div class="h-full flex flex-col">
        <div class="flex items-center pl-5 pt-6 pb-4">
          <span class="text-white text-lg font-bold">PCI Registry</span>
        </div>
        <div class="w-full h-px bg-slate-700"></div>
        <div class="overflow-y-auto pl-3 flex-1 mt-3" style="max-height: calc(100vh - 140px);">
          <MainMenuContainer />
        </div>
        <!-- User info at bottom -->
        <div v-if="$page.props.currentUser" class="border-t border-slate-700 px-4 py-3">
          <div class="flex items-center">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5.52 19c.64-2.2 1.84-3 3.22-3h6.52c1.38 0 2.58.8 3.22 3"/><circle cx="12" cy="10" r="3"/><circle cx="12" cy="12" r="10"/></svg>
            <div class="ml-3 overflow-hidden">
              <div class="font-medium text-white text-sm truncate">{{ $page.props.currentUser.nama_lengkap }}</div>
              <div class="text-xs text-slate-400 truncate">{{ $page.props.currentUser.role?.nama_jabatan }}</div>
            </div>
          </div>
        </div>
      </div>
    </nav>

    <!-- Content -->
    <div class="rounded-xl px-4 max-w-full shadow-sm my-4 mr-4 md:mr-6 py-0 md:px-6 min-w-0 min-h-full flex-1 pb-10 bg-white ml-4 md:ml-[276px]">
      <!-- Top Bar -->
      <div class="flex items-center justify-between relative border-b border-gray-200 py-4">
        <slot name="breadcrumbs">
          <span class="text-sm text-gray-500">{{ $page.props.currentRoute }}</span>
        </slot>
        <div class="hidden md:block ml-auto">
          <UserMenu />
        </div>
      </div>

      <!-- Flash Alert -->
      <div v-if="$page.props.flash?.alertMessage" :class="{
        'bg-red-100 text-red-700 border-red-300': $page.props.flash.alertState === 'error',
        'bg-blue-100 text-blue-700 border-blue-300': $page.props.flash.alertState === 'info',
        'bg-yellow-100 text-yellow-700 border-yellow-300': $page.props.flash.alertState === 'warning',
        'bg-green-100 text-green-700 border-green-300': $page.props.flash.alertState === 'success',
        'mt-4 p-4 rounded-md border': true
      }">
        <span>{{ $page.props.flash.alertMessage }}</span>
      </div>

      <!-- Page Title -->
      <div v-if="$slots['page-title']" class="flex items-center my-4">
        <slot name="page-title" />
      </div>

      <!-- Content -->
      <div class="mt-4">
        <slot />
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue';
import MainMenuContainer from '@/Layouts/MainMenuContainer.vue';
import UserMenu from '@/Layouts/UserMenu.vue';

const openMobileMenu = ref(false);
</script>
