<template>
  <div class="flex justify-center mt-6 gap-2">
    <button @click="$emit('page-changed', current - 1)" :disabled="current <= 1"
            class="px-3 py-1 border rounded disabled:opacity-50">Prev</button>
    <span class="px-3 py-1">Page {{ current }} of {{ last }}</span>
    <button @click="$emit('page-changed', current + 1)" :disabled="current >= last"
            class="px-3 py-1 border rounded disabled:opacity-50">Next</button>
  </div>
</template>

<script setup>
defineProps(['current', 'last'])
defineEmits(['page-changed'])
</script>