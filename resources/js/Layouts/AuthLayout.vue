<template>
  <div class="h-screen flex flex-col justify-center items-center px-4 bg-gray-50">
    <div class="flex flex-row w-full sm:max-w-md items-center justify-between mb-6">
      <a href="/">
        <span class="text-xl font-bold text-blue-600">PCI Registry</span>
      </a>
      <slot name="title">
        <span class="font-extrabold tracking-wide text-gray-800">Masuk ke Admin Panel</span>
      </slot>
    </div>

    <div class="w-full sm:max-w-md px-6 py-6 bg-white shadow-md overflow-hidden sm:rounded-lg">
      <slot />
    </div>

    <small class="mt-5 tracking-wide text-gray-500">&copy; {{ new Date().getFullYear() }} PCI Registry. All Rights Reserved.</small>
  </div>
</template>

<script setup>
</script>
