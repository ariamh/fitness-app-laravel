<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import { ref } from 'vue';
import axios from 'axios';
import { toast } from '@/lib/toast.js';

const file = ref(null);
const preview = ref('');
const loading = ref(false);
const errors = ref('');

const onFile = (e) => {
    errors.value = '';
    const f = e.target.files?.[0];
    if (!f) return;
    const ok = ['image/png', 'image/jpeg', 'image/svg+xml'].includes(f.type);
    if (!ok) {
        errors.value = 'Please select an SVG, PNG, or JPG file.';
        return;
    }
    file.value = f;
    preview.value = URL.createObjectURL(f);
};

const submit = async () => {
    if (!file.value) {
        errors.value = 'Please choose a file.';
        return;
    }
    loading.value = true;
    errors.value = '';
    try {
        const form = new FormData();
        form.append('logo', file.value);
        const res = await axios.post('/settings/branding/logo', form, { headers: { 'Accept': 'application/json' } });
        // Bust cache by appending timestamp
        const ts = Date.now();
        preview.value = `/branding/logo?t=${ts}`;
        toast.success('Logo updated successfully.');
    } catch (e) {
        console.error(e);
        errors.value = 'Failed to upload logo. Please try again.';
        toast.error('Failed to upload logo.');
    } finally {
        loading.value = false;
    }
};

const removeLogo = async () => {
    if (!confirm('Remove current logo and use default?')) return;
    loading.value = true;
    errors.value = '';
    try {
        await axios.post('/settings/branding/logo/remove', null, { headers: { 'Accept': 'application/json' } });
        const ts = Date.now();
        preview.value = `/branding/logo?t=${ts}`;
        toast.success('Logo removed. Using default.');
    } catch (e) {
        console.error(e);
        errors.value = 'Failed to remove logo. Please try again.';
        toast.error('Failed to remove logo.');
    } finally {
        loading.value = false;
    }
};
</script>

<template>
    <Head title="Branding" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Branding</h2>
        </template>

        <div class="py-12">
            <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <div class="mb-4 text-sm text-gray-600">
                            Update your application logo (SVG, PNG, JPG, max 4MB). Raster images will be resized to max 512×512 and compressed.
                        </div>

                        <div class="flex items-start gap-6">
                            <div class="w-28 h-28 border rounded-full overflow-hidden bg-gray-50 flex items-center justify-center">
                                <img v-if="preview" :src="preview" alt="Preview" class="w-full h-full object-cover" />
                                <img v-else src="/branding/logo" alt="Current Logo" class="w-full h-full object-cover" />
                            </div>

                            <div class="flex-1">
                                <input type="file" accept=".svg,.png,.jpg,.jpeg" @change="onFile" />
                                <div v-if="errors" class="mt-2 text-sm text-red-600">{{ errors }}</div>

                                <div class="mt-4 flex gap-3">
                                    <button @click="submit" :disabled="loading" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">
                                        {{ loading ? 'Uploading...' : 'Save Logo' }}
                                    </button>
                                    <button @click="removeLogo" :disabled="loading" type="button" class="px-4 py-2 bg-gray-200 text-gray-800 rounded hover:bg-gray-300">
                                        Remove Logo
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
