<script setup>
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import axios from 'axios';

const emit = defineEmits(['workout-created']);

const form = ref({
    workout_date: new Date().toISOString().slice(0, 10), // Default to today
});

const loading = ref(false);
const errors = ref({});

const submitForm = async () => {
    loading.value = true;
    errors.value = {};
    try {
        await axios.post('/api/workouts', form.value);
        emit('workout-created');
        const msg = encodeURIComponent('Workout created successfully.');
        router.visit(`/workouts?success=${msg}`, { preserveScroll: true, replace: true });
        form.value.workout_date = new Date().toISOString().slice(0, 10);
    } catch (error) {
        if (error.response && error.response.status === 422) {
            errors.value = error.response.data.errors;
        } else {
            console.error('Error creating workout:', error);
        }
    } finally {
        loading.value = false;
    }
};
</script>

<template>
    <form @submit.prevent="submitForm" class="mb-6 p-4 border rounded-lg">
        <h3 class="text-lg font-bold mb-4">Log a New Workout</h3>
        <div class="flex items-center space-x-4">
            <div class="flex-grow">
                <label for="workout_date" class="block text-sm font-medium text-gray-700">Workout Date</label>
                <input 
                    type="date" 
                    id="workout_date" 
                    v-model="form.workout_date" 
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                    :class="{ 'border-red-500': errors.workout_date }"
                />
                <p v-if="errors.workout_date" class="mt-1 text-sm text-red-600">{{ errors.workout_date[0] }}</p>
            </div>
            <button 
                type="submit" 
                class="inline-flex justify-center py-3 px-4 w-full sm:w-auto border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 self-end"
                :disabled="loading"
            >
                {{ loading ? 'Creating...' : 'Create Workout' }}
            </button>
        </div>
    </form>
</template>
