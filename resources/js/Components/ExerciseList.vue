<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';
import CreateExerciseForm from '@/Components/CreateExerciseForm.vue';
import { toast } from '@/lib/toast.js';

const props = defineProps({
    workout: {
        type: Object,
        required: true,
    },
});

const exercises = ref([]);
const editingId = ref(null);
const editForm = ref({ name: '', sets: null, reps: null, weight: null });

const getExercises = async () => {
    try {
        const response = await axios.get(`/api/workouts/${props.workout.id}/exercises`);
        // API Resources wrap data under data key
        exercises.value = response.data.data ?? response.data;
    } catch (error) {
        console.error(`Error fetching exercises for workout ${props.workout.id}:`, error);
    }
};

onMounted(() => {
    getExercises();
});
const startEdit = (ex) => {
    editingId.value = ex.id;
    editForm.value = {
        name: ex.name,
        sets: ex.sets,
        reps: ex.reps,
        weight: ex.weight,
    };
};

const cancelEdit = () => {
    editingId.value = null;
};

const saveEdit = async (ex) => {
    try {
        await axios.put(`/api/workouts/${props.workout.id}/exercises/${ex.id}`, editForm.value);
        editingId.value = null;
        await getExercises();
        toast.success('Exercise updated.');
    } catch (error) {
        console.error('Failed to update exercise:', error);
        toast.error('Failed to update exercise.');
    }
};

const deleteExercise = async (ex) => {
    if (!confirm('Delete this exercise?')) return;
    try {
        await axios.delete(`/api/workouts/${props.workout.id}/exercises/${ex.id}`);
        await getExercises();
        toast.success('Exercise deleted.');
    } catch (error) {
        console.error('Failed to delete exercise:', error);
        toast.error('Failed to delete exercise.');
    }
};
</script>

<template>
    <div class="mt-4">
        <h4 class="text-md font-semibold">Exercises:</h4>
        <div v-if="exercises.length > 0" class="space-y-2">
            <div v-for="ex in exercises" :key="ex.id" class="p-3 border rounded">
                <div v-if="editingId !== ex.id" class="flex items-center justify-between">
                    <div>
                        <span class="font-medium">{{ ex.name }}</span>
                        <span class="text-gray-600"> — {{ ex.sets }} sets, {{ ex.reps }} reps @ {{ ex.weight ?? 0 }} kg</span>
                    </div>
                    <div class="flex gap-2">
                        <button @click="startEdit(ex)" class="px-3 py-1 text-sm bg-blue-500 text-white rounded hover:bg-blue-600">Edit</button>
                        <button @click="deleteExercise(ex)" class="px-3 py-1 text-sm bg-red-600 text-white rounded hover:bg-red-700">Delete</button>
                    </div>
                </div>
                <div v-else class="grid grid-cols-1 sm:grid-cols-4 gap-2 items-end">
                    <input type="text" v-model="editForm.name" class="input" placeholder="Name" />
                    <input type="number" v-model.number="editForm.sets" class="input" placeholder="Sets" />
                    <input type="number" v-model.number="editForm.reps" class="input" placeholder="Reps" />
                    <input type="number" step="0.01" v-model.number="editForm.weight" class="input" placeholder="Weight (kg)" />
                    <div class="flex gap-2 sm:col-span-4">
                        <button @click="saveEdit(ex)" class="px-4 py-2 text-sm bg-indigo-600 text-white rounded hover:bg-indigo-700">Save</button>
                        <button @click="cancelEdit" class="px-4 py-2 text-sm bg-gray-200 text-gray-800 rounded hover:bg-gray-300">Cancel</button>
                    </div>
                </div>
            </div>
        </div>
        <p v-else class="text-sm text-gray-500">No exercises added to this workout yet.</p>
        
        <CreateExerciseForm :workout="workout" @exercise-created="getExercises" />
    </div>
</template>

<style scoped>
.input {
    @apply mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm;
}
</style>
