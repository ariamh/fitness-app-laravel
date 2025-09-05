<script setup>
import { ref } from 'vue';
import axios from 'axios';
import { toast } from '@/lib/toast.js';

const props = defineProps({
    workout: {
        type: Object,
        required: true,
    },
});

const emit = defineEmits(['exercise-created']);

const form = ref({
    name: '',
    sets: null,
    reps: null,
    weight: null,
});

const submitForm = async () => {
    try {
        await axios.post(`/api/workouts/${props.workout.id}/exercises`, form.value);
        emit('exercise-created');
        toast.success('Exercise created.');
        // Reset form
        form.value.name = '';
        form.value.sets = null;
        form.value.reps = null;
        form.value.weight = null;
    } catch (error) {
        console.error('Error creating exercise:', error);
        toast.error('Failed to create exercise.');
    }
};
</script>

<template>
    <form @submit.prevent="submitForm" class="mt-4 p-4 border rounded-lg bg-gray-50">
        <h4 class="text-md font-semibold mb-2">Add New Exercise</h4>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <input type="text" v-model="form.name" placeholder="Exercise Name" class="input" required />
            <input type="number" v-model="form.sets" placeholder="Sets" class="input" required />
            <input type="number" v-model="form.reps" placeholder="Reps" class="input" required />
            <input type="number" step="0.01" v-model="form.weight" placeholder="Weight (kg)" class="input" />
        </div>
        <button type="submit" class="mt-4 btn-primary">Add Exercise</button>
    </form>
</template>

<style scoped>
.input {
    @apply mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm;
}
.btn-primary {
    @apply inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500;
}
</style>
