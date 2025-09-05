<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import axios from 'axios';
import { ref, onMounted, computed } from 'vue';

const stats = ref({
    total_workouts: 0,
    workouts_last_7_days: 0,
    recent_workout_date: null,
    total_exercises: 0,
    avg_exercises_per_workout: 0,
    total_volume: 0,
    counts_by_day: [],
    top_exercises: [],
    streak_days: 0,
    monthly_trend: [],
    weekly_volume: [],
    prs: [],
});

const loading = ref(true);
const error = ref('');

const maxCount = computed(() => {
    return Math.max(1, ...stats.value.counts_by_day.map(x => x.count));
});

const maxMonthly = computed(() => Math.max(1, ...stats.value.monthly_trend.map(x => x.count)));
const maxWeeklyVol = computed(() => Math.max(1, ...stats.value.weekly_volume.map(x => x.volume)));

const fetchStats = async () => {
    loading.value = true;
    error.value = '';
    try {
        const res = await axios.get('/api/stats');
        stats.value = res.data?.data ?? res.data;
    } catch (e) {
        console.error(e);
        error.value = 'Failed to load statistics.';
    } finally {
        loading.value = false;
    }
};

onMounted(fetchStats);
</script>

<template>
    <!-- Flash handled globally in layout under navbar -->

    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Dashboard</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <div v-if="loading">Loading statistics...</div>
                        <div v-else>
                            <div v-if="error" class="mb-4 text-red-600 text-sm">{{ error }}</div>

                            <!-- KPI Cards -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mb-8">
                                <div class="p-4 border rounded-lg">
                                    <div class="text-sm text-gray-500">Total Workouts</div>
                                    <div class="text-2xl font-bold">{{ stats.total_workouts }}</div>
                                </div>
                                <div class="p-4 border rounded-lg">
                                    <div class="text-sm text-gray-500">Last 7 Days</div>
                                    <div class="text-2xl font-bold">{{ stats.workouts_last_7_days }}</div>
                                </div>
                                <div class="p-4 border rounded-lg">
                                    <div class="text-sm text-gray-500">Current Streak (days)</div>
                                    <div class="text-2xl font-bold">{{ stats.streak_days }}</div>
                                </div>
                                <div class="p-4 border rounded-lg">
                                    <div class="text-sm text-gray-500">Total Exercises</div>
                                    <div class="text-2xl font-bold">{{ stats.total_exercises }}</div>
                                </div>
                                <div class="p-4 border rounded-lg">
                                    <div class="text-sm text-gray-500">Avg Exercises / Workout</div>
                                    <div class="text-2xl font-bold">{{ stats.avg_exercises_per_workout }}</div>
                                </div>
                                <div class="p-4 border rounded-lg">
                                    <div class="text-sm text-gray-500">Total Volume</div>
                                    <div class="text-2xl font-bold">{{ Number(stats.total_volume).toLocaleString() }}</div>
                                </div>
                            </div>

                            <!-- Activity (7 days) -->
                            <div class="mb-8">
                                <div class="text-sm text-gray-500 mb-2">Activity (Last 7 Days)</div>
                                <div class="flex items-end gap-2 h-24">
                                    <div
                                        v-for="d in stats.counts_by_day"
                                        :key="d.date"
                                        class="flex-1 bg-indigo-200 rounded"
                                        :title="`${d.date}: ${d.count}`"
                                        :style="{ height: (Math.max(6, (d.count / maxCount) * 100)) + '%' }"
                                    />
                                </div>
                                <div class="flex justify-between text-xs text-gray-500 mt-1">
                                    <span v-for="d in stats.counts_by_day" :key="d.date">{{ d.date.slice(5) }}</span>
                                </div>
                            </div>

                            <!-- Top Exercises -->
                            <div>
                                <div class="text-sm text-gray-500 mb-2">Top Exercises</div>
                                <ul class="space-y-1">
                                    <li v-if="stats.top_exercises.length === 0" class="text-gray-500 text-sm">No exercises yet.</li>
                                    <li v-for="e in stats.top_exercises" :key="e.name" class="flex justify-between">
                                        <span class="font-medium">{{ e.name }}</span>
                                        <span class="text-gray-600">{{ e.total }}</span>
                                    </li>
                                </ul>
                            </div>

                            <!-- Monthly Trend -->
                            <div class="mt-8">
                                <div class="text-sm text-gray-500 mb-2">Monthly Trend (last 6 months)</div>
                                <div class="flex items-end gap-2 h-24">
                                    <div
                                        v-for="m in stats.monthly_trend"
                                        :key="m.month"
                                        class="flex-1 bg-emerald-200 rounded"
                                        :title="`${m.label}: ${m.count}`"
                                        :style="{ height: (Math.max(6, (m.count / maxMonthly) * 100)) + '%' }"
                                    />
                                </div>
                                <div class="flex justify-between text-xs text-gray-500 mt-1">
                                    <span v-for="m in stats.monthly_trend" :key="m.month">{{ m.label.split(' ')[0] }}</span>
                                </div>
                            </div>

                            <!-- Weekly Volume -->
                            <div class="mt-8">
                                <div class="text-sm text-gray-500 mb-2">Weekly Volume (last 8 weeks)</div>
                                <div class="flex items-end gap-2 h-24">
                                    <div
                                        v-for="w in stats.weekly_volume"
                                        :key="w.week_start"
                                        class="flex-1 bg-orange-200 rounded"
                                        :title="`${w.week_start}: ${Number(w.volume).toLocaleString()}`"
                                        :style="{ height: (Math.max(6, (w.volume / maxWeeklyVol) * 100)) + '%' }"
                                    />
                                </div>
                                <div class="flex justify-between text-xs text-gray-500 mt-1">
                                    <span v-for="w in stats.weekly_volume" :key="w.week_start">{{ w.week_start.slice(5) }}</span>
                                </div>
                            </div>

                            <!-- Personal Records -->
                            <div class="mt-8">
                                <div class="text-sm text-gray-500 mb-2">Personal Records (Top 10 by est. 1RM)</div>
                                <div class="overflow-x-auto">
                                    <table class="min-w-full text-sm">
                                        <thead>
                                            <tr class="text-left text-gray-600">
                                                <th class="py-2 pr-4">Exercise</th>
                                                <th class="py-2 pr-4">Max Weight</th>
                                                <th class="py-2">Est. 1RM</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-if="stats.prs.length === 0">
                                                <td colspan="3" class="py-2 text-gray-500">No PR data yet.</td>
                                            </tr>
                                            <tr v-for="p in stats.prs" :key="p.name">
                                                <td class="py-2 pr-4">{{ p.name }}</td>
                                                <td class="py-2 pr-4">{{ p.max_weight ?? 0 }} kg</td>
                                                <td class="py-2">{{ (p.est_1rm ?? 0).toFixed(1) }} kg</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
