<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';
import CreateWorkoutForm from '@/Components/CreateWorkoutForm.vue';
import ExerciseList from '@/Components/ExerciseList.vue';
import { router } from '@inertiajs/vue3'; // Import Inertia router

const workouts = ref([]);

const getWorkouts = async () => {
    try {
        const response = await axios.get('/api/workouts');
        workouts.value = response.data?.data ?? response.data;
        console.log('Fetched workouts:', workouts.value);
    } catch (error) {
        console.error('Error fetching workouts:', error);
    }
};

onMounted(() => {
    getWorkouts();
});

const editWorkout = (id) => {
    router.visit(`/workouts/${id}/edit`);
};

const deleteWorkout = async (id) => {
    if (!confirm('Delete this workout? This action cannot be undone.')) return;
    try {
        await axios.delete(`/api/workouts/${id}`);
        const msg = encodeURIComponent('Workout deleted successfully.');
        router.visit(`/workouts?success=${msg}`, { replace: true });
    } catch (error) {
        console.error('Failed to delete workout:', error);
        alert('Failed to delete workout. Please try again later.');
    }
};
</script>

<template>
    <div>
        <CreateWorkoutForm @workout-created="getWorkouts" />

        <h3 class="text-lg font-bold my-6">Your Past Workouts</h3>
        <!-- List of workouts -->
        <div v-if="workouts.length > 0" class="space-y-4">
            <div v-for="workout in workouts" :key="workout.id" class="p-4 border rounded-lg">
                <div class="flex justify-between items-center mb-2">
                    <p class="font-semibold">Workout Date: {{ workout.workout_date }}</p>
                    <div class="flex gap-2">
                        <button @click="editWorkout(workout.id)" class="px-4 py-2 text-sm bg-blue-500 text-white rounded hover:bg-blue-600">Edit</button>
                        <button @click="deleteWorkout(workout.id)" class="px-4 py-2 text-sm bg-red-600 text-white rounded hover:bg-red-700">Delete</button>
                    </div>
                </div>
                <ExerciseList :workout="workout" />
            </div>
        </div>
        <div v-else>
            <p>You haven't logged any workouts yet.</p>
        </div>
    </div>
</template>
