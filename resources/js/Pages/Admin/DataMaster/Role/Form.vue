<template>
  <form @submit.prevent="$emit('submit')">
    <div class="bg-white rounded-lg shadow p-6 space-y-5">
      <!-- Nama Jabatan -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Jabatan <span class="text-red-500">*</span></label>
        <input type="text" v-model="form.nama_jabatan"
               class="w-full rounded-md border-gray-300 text-sm focus:ring-blue-500 focus:border-blue-500" />
        <p v-if="form.errors.nama_jabatan" class="text-red-500 text-xs mt-1">{{ form.errors.nama_jabatan }}</p>
      </div>

      <!-- Tipe User -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Tipe User <span class="text-red-500">*</span></label>
        <select v-model="form.tipe_user"
                class="w-full rounded-md border-gray-300 text-sm focus:ring-blue-500 focus:border-blue-500">
          <option value="Backend User">Backend User</option>
          <option value="Frontend User">Frontend User</option>
        </select>
        <p v-if="form.errors.tipe_user" class="text-red-500 text-xs mt-1">{{ form.errors.tipe_user }}</p>
      </div>

      <!-- Keterangan -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Keterangan</label>
        <textarea v-model="form.keterangan" rows="3"
                  class="w-full rounded-md border-gray-300 text-sm focus:ring-blue-500 focus:border-blue-500"></textarea>
      </div>

      <!-- Hak Akses -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-3">Hak Akses</label>

        <div class="space-y-4">
          <div v-for="group in userAccess" :key="group.module" class="border rounded-lg p-4">
            <h4 class="font-semibold text-gray-800 mb-3">{{ group.module }}</h4>

            <div v-for="sub in group.sub_module" :key="sub.module" class="ml-2 mb-3">
              <div class="flex items-center justify-between mb-2">
                <h5 class="text-sm font-medium text-gray-700">{{ sub.module }}</h5>
                <label class="text-xs text-blue-600 cursor-pointer hover:underline" @click="toggleAll(sub)">
                  {{ isAllChecked(sub) ? 'Hapus Semua' : 'Pilih Semua' }}
                </label>
              </div>

              <div class="grid grid-cols-2 gap-2 ml-2">
                <label v-for="activity in sub.activities" :key="activity.value"
                       class="flex items-center space-x-2 text-sm text-gray-600 cursor-pointer">
                  <input type="checkbox"
                         :value="activity.value"
                         v-model="form.hak_akses"
                         class="rounded border-gray-300 text-blue-600 focus:ring-blue-500" />
                  <span>{{ activity.label }}</span>
                </label>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Actions -->
      <div class="flex items-center space-x-3 pt-4 border-t">
        <button type="submit" :disabled="processing"
                class="bg-blue-600 hover:bg-blue-700 disabled:opacity-50 text-white text-sm font-semibold py-2 px-6 rounded-md transition-colors">
          Simpan
        </button>
        <a :href="route('admin.data-master.role.index')"
           class="text-sm text-gray-600 hover:text-gray-800">Batal</a>
      </div>
    </div>
  </form>
</template>

<script setup>
const props = defineProps({
  userAccess: Array,
  form: Object,
  processing: Boolean,
});

defineEmits(['submit']);

function isAllChecked(sub) {
  return sub.activities.every(a => props.form.hak_akses.includes(a.value));
}

function toggleAll(sub) {
  if (isAllChecked(sub)) {
    sub.activities.forEach(a => {
      const idx = props.form.hak_akses.indexOf(a.value);
      if (idx > -1) props.form.hak_akses.splice(idx, 1);
    });
  } else {
    sub.activities.forEach(a => {
      if (!props.form.hak_akses.includes(a.value)) {
        props.form.hak_akses.push(a.value);
      }
    });
  }
}
</script>
