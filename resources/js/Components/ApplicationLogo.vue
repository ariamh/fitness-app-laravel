<script setup>
import { ref } from 'vue';

const src = ref('/branding/logo');
const onError = () => {
    src.value = '/branding-default.svg';
};
</script>

<template>
    <div class="inline-flex items-center justify-center rounded-full overflow-hidden bg-white border border-gray-200">
        <img :src="src" @error="onError" alt="Logo" class="h-full w-full object-cover" />
    </div>
</template>
