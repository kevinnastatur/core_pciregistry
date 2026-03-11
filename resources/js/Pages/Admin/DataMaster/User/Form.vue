<template>
  <form @submit.prevent="$emit('submit')">
    <div class="bg-white rounded-lg shadow p-6 space-y-5">
      <!-- Nama Lengkap -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
        <input type="text" v-model="form.nama_lengkap"
               class="w-full rounded-md border-gray-300 text-sm focus:ring-blue-500 focus:border-blue-500" />
        <p v-if="form.errors.nama_lengkap" class="text-red-500 text-xs mt-1">{{ form.errors.nama_lengkap }}</p>
      </div>

      <!-- Username -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Username <span class="text-red-500">*</span></label>
        <input type="text" v-model="form.username"
               class="w-full rounded-md border-gray-300 text-sm focus:ring-blue-500 focus:border-blue-500" />
        <p v-if="form.errors.username" class="text-red-500 text-xs mt-1">{{ form.errors.username }}</p>
      </div>

      <!-- Email -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Email <span class="text-red-500">*</span></label>
        <input type="email" v-model="form.email"
               class="w-full rounded-md border-gray-300 text-sm focus:ring-blue-500 focus:border-blue-500" />
        <p v-if="form.errors.email" class="text-red-500 text-xs mt-1">{{ form.errors.email }}</p>
      </div>

      <!-- Password -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">
          Password <span v-if="!isEdit" class="text-red-500">*</span>
          <span v-if="isEdit" class="text-gray-400 text-xs">(kosongkan jika tidak ingin mengubah)</span>
        </label>
        <input type="password" v-model="form.password"
               class="w-full rounded-md border-gray-300 text-sm focus:ring-blue-500 focus:border-blue-500" />
        <p v-if="form.errors.password" class="text-red-500 text-xs mt-1">{{ form.errors.password }}</p>
      </div>

      <!-- Password Confirmation -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Password</label>
        <input type="password" v-model="form.password_confirmation"
               class="w-full rounded-md border-gray-300 text-sm focus:ring-blue-500 focus:border-blue-500" />
      </div>

      <!-- Nomor HP -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Nomor HP</label>
        <input type="text" v-model="form.nomor_hp"
               class="w-full rounded-md border-gray-300 text-sm focus:ring-blue-500 focus:border-blue-500" />
      </div>

      <!-- Tanggal Lahir -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Lahir</label>
        <input type="date" v-model="form.tanggal_lahir"
               class="w-full rounded-md border-gray-300 text-sm focus:ring-blue-500 focus:border-blue-500" />
      </div>

      <!-- Alamat Lengkap -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Alamat Lengkap</label>
        <textarea v-model="form.alamat_lengkap" rows="3"
                  class="w-full rounded-md border-gray-300 text-sm focus:ring-blue-500 focus:border-blue-500"></textarea>
      </div>

      <!-- Role -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Role <span class="text-red-500">*</span></label>
        <select v-model="form.id_jabatan"
                class="w-full rounded-md border-gray-300 text-sm focus:ring-blue-500 focus:border-blue-500">
          <option value="" disabled>-- Pilih Role --</option>
          <option v-for="role in roles" :key="role.id" :value="role.id">
            {{ role.nama_jabatan }} ({{ role.tipe_user }})
          </option>
        </select>
        <p v-if="form.errors.id_jabatan" class="text-red-500 text-xs mt-1">{{ form.errors.id_jabatan }}</p>
      </div>

      <!-- Status -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Status <span class="text-red-500">*</span></label>
        <select v-model="form.status"
                class="w-full rounded-md border-gray-300 text-sm focus:ring-blue-500 focus:border-blue-500">
          <option :value="true">Aktif</option>
          <option :value="false">Non-Aktif</option>
        </select>
      </div>

      <!-- Actions -->
      <div class="flex items-center space-x-3 pt-4 border-t">
        <button type="submit" :disabled="processing"
                class="bg-blue-600 hover:bg-blue-700 disabled:opacity-50 text-white text-sm font-semibold py-2 px-6 rounded-md transition-colors">
          Simpan
        </button>
        <a :href="route('admin.data-master.user.index')"
           class="text-sm text-gray-600 hover:text-gray-800">Batal</a>
      </div>
    </div>
  </form>
</template>

<script setup>
defineProps({
  roles: Array,
  form: Object,
  processing: Boolean,
  isEdit: Boolean,
});

defineEmits(['submit']);
</script>
