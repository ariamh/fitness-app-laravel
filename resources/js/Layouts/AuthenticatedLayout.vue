<script setup>
import { ref, computed, watch } from 'vue';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import Dropdown from '@/Components/Dropdown.vue';
import DropdownLink from '@/Components/DropdownLink.vue';
import NavLink from '@/Components/NavLink.vue';
import ResponsiveNavLink from '@/Components/ResponsiveNavLink.vue';
import { Link, usePage } from '@inertiajs/vue3';
import ToastContainer from '@/Components/ToastContainer.vue';

const showingNavigationDropdown = ref(false);

const page = usePage();
const successMessage = computed(() => page.props.flash?.success || page.props.success);
const errorMessage = computed(() => page.props.flash?.error || page.props.error);

// Local, auto-dismissable copies of flash messages
const localSuccess = ref('');
const localError = ref('');
let successTimer = null;
let errorTimer = null;

watch(successMessage, (val) => {
    if (val) {
        localSuccess.value = val;
        if (successTimer) clearTimeout(successTimer);
        successTimer = setTimeout(() => {
            localSuccess.value = '';
            successTimer = null;
        }, 5000);
    } else {
        localSuccess.value = '';
        if (successTimer) {
            clearTimeout(successTimer);
            successTimer = null;
        }
    }
}, { immediate: true });

watch(errorMessage, (val) => {
    if (val) {
        localError.value = val;
        if (errorTimer) clearTimeout(errorTimer);
        errorTimer = setTimeout(() => {
            localError.value = '';
            errorTimer = null;
        }, 5000);
    } else {
        localError.value = '';
        if (errorTimer) {
            clearTimeout(errorTimer);
            errorTimer = null;
        }
    }
}, { immediate: true });
</script>

<template>
    <div>
        <div class="min-h-screen bg-gray-100">
            <nav
                class="border-b border-gray-100 bg-white"
            >
                <!-- Primary Navigation Menu -->
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div class="flex h-16 justify-between">
                        <div class="flex">
                            <!-- Logo -->
                            <div class="flex shrink-0 items-center">
                                <Link :href="route('dashboard')">
                                    <ApplicationLogo class="block h-9 w-9" />
                                </Link>
                            </div>

                            <!-- Navigation Links -->
                            <div
                                class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex"
                            >
                                <NavLink
                                    :href="route('dashboard')"
                                    :active="route().current('dashboard')"
                                >
                                    Dashboard
                                </NavLink>
                                <NavLink
                                    :href="route('workouts.index')"
                                    :active="route().current('workouts.*')"
                                >
                                    Workouts
                                </NavLink>
                            </div>
                        </div>

                        <div class="hidden sm:ms-6 sm:flex sm:items-center">
                            <!-- Settings Dropdown -->
                            <div class="relative ms-3">
                                <Dropdown align="right" width="48">
                                    <template #trigger>
                                        <span class="inline-flex rounded-md">
                                            <button
                                                type="button"
                                                class="inline-flex items-center rounded-md border border-transparent bg-white px-3 py-2 text-sm font-medium leading-4 text-gray-500 transition duration-150 ease-in-out hover:text-gray-700 focus:outline-none"
                                            >
                                                {{ $page.props.auth.user.name }}

                                                <svg
                                                    class="-me-0.5 ms-2 h-4 w-4"
                                                    xmlns="http://www.w3.org/2000/svg"
                                                    viewBox="0 0 20 20"
                                                    fill="currentColor"
                                                >
                                                    <path
                                                        fill-rule="evenodd"
                                                        d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                                        clip-rule="evenodd"
                                                    />
                                                </svg>
                                            </button>
                                        </span>
                                    </template>

                                    <template #content>
                                        <DropdownLink
                                            :href="route('profile.edit')"
                                        >
                                            Profile
                                        </DropdownLink>
                                        <DropdownLink
                                            :href="route('branding.settings')"
                                        >
                                            Branding
                                        </DropdownLink>
                                        <DropdownLink
                                            :href="route('logout')"
                                            method="post"
                                            as="button"
                                        >
                                            Log Out
                                        </DropdownLink>
                                    </template>
                                </Dropdown>
                            </div>
                        </div>

                        <!-- Hamburger -->
                        <div class="-me-2 flex items-center sm:hidden">
                            <button
                                @click="
                                    showingNavigationDropdown =
                                        !showingNavigationDropdown
                                "
                                class="inline-flex items-center justify-center rounded-md p-2 text-gray-400 transition duration-150 ease-in-out hover:bg-gray-100 hover:text-gray-500 focus:bg-gray-100 focus:text-gray-500 focus:outline-none"
                            >
                                <svg
                                    class="h-6 w-6"
                                    stroke="currentColor"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        :class="{
                                            hidden: showingNavigationDropdown,
                                            'inline-flex':
                                                !showingNavigationDropdown,
                                        }"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M4 6h16M4 12h16M4 18h16"
                                    />
                                    <path
                                        :class="{
                                            hidden: !showingNavigationDropdown,
                                            'inline-flex':
                                                showingNavigationDropdown,
                                        }"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12"
                                    />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Responsive Navigation Menu -->
                <div
                    :class="{
                        block: showingNavigationDropdown,
                        hidden: !showingNavigationDropdown,
                    }"
                    class="sm:hidden"
                >
                    <div class="space-y-1 pb-3 pt-2">
                        <ResponsiveNavLink
                            :href="route('dashboard')"
                            :active="route().current('dashboard')"
                        >
                            Dashboard
                        </ResponsiveNavLink>
                    </div>

                    <!-- Responsive Settings Options -->
                    <div
                        class="border-t border-gray-200 pb-1 pt-4"
                    >
                        <div class="px-4">
                            <div
                                class="text-base font-medium text-gray-800"
                            >
                                {{ $page.props.auth.user.name }}
                            </div>
                            <div class="text-sm font-medium text-gray-500">
                                {{ $page.props.auth.user.email }}
                            </div>
                        </div>

                        <div class="mt-3 space-y-1">
                            <ResponsiveNavLink :href="route('profile.edit')">
                                Profile
                            </ResponsiveNavLink>
                            <ResponsiveNavLink
                                :href="route('logout')"
                                method="post"
                                as="button"
                            >
                                Log Out
                            </ResponsiveNavLink>
                        </div>
                    </div>
        </div>
            </nav>

            <!-- Page Heading -->
            <header
                class="bg-white shadow"
                v-if="$slots.header"
            >
                <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                    <slot name="header" />
                </div>
            </header>

            <!-- Flash Banner below header (auto-dismiss 5s) -->
            <div v-if="localSuccess" class="bg-green-50 border-b border-green-200">
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div class="py-2 text-sm text-green-700 truncate">
                        {{ localSuccess }}
                    </div>
                </div>
            </div>
            <div v-if="localError" class="bg-red-50 border-b border-red-200">
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div class="py-2 text-sm text-red-700 truncate">
                        {{ localError }}
                    </div>
                </div>
            </div>

            <!-- Page Content -->
            <main class="pb-16 sm:pb-0">
                <slot />
            </main>

            <ToastContainer />

            <!-- Mobile Bottom Nav -->
            <nav class="fixed inset-x-0 bottom-0 z-40 bg-white border-t sm:hidden">
                <div class="mx-auto max-w-7xl grid grid-cols-4 text-center text-xs">
                    <Link :href="route('dashboard')" class="py-2" :class="{ 'text-indigo-600 font-medium': route().current('dashboard') }">Dashboard</Link>
                    <Link :href="route('workouts.index')" class="py-2" :class="{ 'text-indigo-600 font-medium': route().current('workouts.*') }">Workouts</Link>
                    <Link :href="route('branding.settings')" class="py-2" :class="{ 'text-indigo-600 font-medium': route().current('branding.*') }">Branding</Link>
                    <Link :href="route('profile.edit')" class="py-2" :class="{ 'text-indigo-600 font-medium': route().current('profile.*') }">Profile</Link>
                </div>
            </nav>
        </div>
    </div>
</template>
