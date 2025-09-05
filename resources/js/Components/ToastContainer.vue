<script setup>
import { toast } from '@/lib/toast.js';

const bgByType = {
  success: 'bg-green-600',
  error: 'bg-red-600',
  info: 'bg-gray-800',
};
</script>

<template>
  <!-- Desktop: bottom-right; Mobile: bottom full-width above safe area -->
  <div>
    <div class="hidden sm:block fixed bottom-4 right-4 z-50 space-y-2">
      <div v-for="t in toast.state.items" :key="t.id" class="flex items-start gap-2 text-white px-4 py-3 rounded shadow-lg" :class="bgByType[t.type] || bgByType.info">
        <span class="text-sm">{{ t.message }}</span>
        <button class="ml-2 text-white/80 hover:text-white text-xs" @click="toast.remove(t.id)">✕</button>
      </div>
    </div>

    <div class="sm:hidden fixed inset-x-2 bottom-2 z-50 space-y-2 safe-bottom">
      <div v-for="t in toast.state.items" :key="t.id" class="flex items-start gap-2 text-white px-4 py-3 rounded shadow-lg" :class="bgByType[t.type] || bgByType.info">
        <span class="text-sm">{{ t.message }}</span>
        <button class="ml-2 text-white/80 hover:text-white text-xs" @click="toast.remove(t.id)">✕</button>
      </div>
    </div>
  </div>
</template>

