<script setup>
import { useForm, router } from '@inertiajs/vue3'; // Import useForm and router
import axios from 'axios';
import { watch } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'; // Import AuthenticatedLayout
import { Head } from '@inertiajs/vue3'; // Import Head for page title

const props = defineProps({
    workout: Object, // This prop will be passed from the backend with the workout data
});

const toDateInputValue = (val) => {
    if (!val) return '';
    if (typeof val === 'string' && /^\d{4}-\d{2}-\d{2}$/.test(val)) return val;
    const d = new Date(val);
    if (Number.isNaN(d.getTime())) return '';
    const yyyy = d.getFullYear();
    const mm = String(d.getMonth() + 1).padStart(2, '0');
    const dd = String(d.getDate()).padStart(2, '0');
    return `${yyyy}-${mm}-${dd}`;
};

const form = useForm({
    workout_date: toDateInputValue(props.workout?.workout_date),
});

watch(
    () => props.workout?.workout_date,
    (val) => {
        form.workout_date = toDateInputValue(val);
    }
);

const submitForm = async () => {
    console.log(`PUT to: /api/workouts/${props.workout?.id}`)
    form.put(`/api/workouts/${props.workout.id}`, {
        onSuccess: () => {
            console.log("Workout updated successfully! Redirecting...");
            const msg = encodeURIComponent('Workout updated successfully.');
            router.visit(`/workouts?success=${msg}`);
        },
        onError: (errors) => {
            console.error('Error updating workout:', errors);
            alert('Failed to update workout. Please check the form for errors.');
        },
    });
};

const cancelEdit = () => {
    // Go back to workouts list without any success query to avoid showing flash
    router.visit('/workouts', { replace: true });
};

const deleteWorkout = async () => {
    if (!confirm('Delete this workout? This action cannot be undone.')) return;
    try {
        await axios.delete(`/api/workouts/${props.workout.id}`);
        const msg = encodeURIComponent('Workout deleted successfully.');
        router.visit(`/workouts?success=${msg}`);
    } catch (error) {
        console.error('Failed to delete workout:', error);
        alert('Failed to delete workout. Please try again later.');
    }
};
</script>

<template>
    <Head title="Edit Workout" /> <!-- Set page title -->

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Workout</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <form @submit.prevent="submitForm" class="mb-6 p-4 border rounded-lg">
                            <h3 class="text-lg font-bold mb-4">Edit Workout</h3>
                            <div class="flex items-center space-x-0 sm:space-x-4 flex-col sm:flex-row">
                                <div class="flex-grow">
                                    <label for="workout_date" class="block text-sm font-medium text-gray-700">Workout Date</label>
                                    <input
                                        type="date"
                                        id="workout_date"
                                        v-model="form.workout_date"
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                                        :class="{ 'border-red-500': form.errors.workout_date }"
                                    />
                                    <p v-if="form.errors.workout_date" class="mt-1 text-sm text-red-600">{{ form.errors.workout_date }}</p>
                                </div>
                                <div class="flex space-x-0 sm:space-x-2 self-end w-full sm:w-auto mt-4 sm:mt-0 flex-col sm:flex-row">
                                    <button
                                        type="submit"
                                        class="inline-flex justify-center py-3 px-4 w-full sm:w-auto border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                                        :disabled="form.processing"
                                    >
                                        {{ form.processing ? 'Updating...' : 'Update Workout' }}
                                    </button>
                                    <button
                                        type="button"
                                        @click="cancelEdit"
                                        class="inline-flex justify-center py-3 px-4 w-full sm:w-auto border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                                    >
                                        Cancel
                                    </button>
                                    <button
                                        type="button"
                                        @click="deleteWorkout"
                                        class="inline-flex justify-center py-3 px-4 w-full sm:w-auto border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500"
                                    >
                                        Delete
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
