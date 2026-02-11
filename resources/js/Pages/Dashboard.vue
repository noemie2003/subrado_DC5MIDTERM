<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

const props = defineProps({
    appointments: {
        type: Array,
        default: () => [],
    },
    user: {
        type: Object,
        required: true,
    },
});
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Dashboard
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="lg:grid lg:grid-cols-4 lg:gap-6">
                    <!-- Sidebar -->
                    <aside class="col-span-1 mb-6 lg:mb-0">
                        <div class="rounded-lg bg-white p-6 shadow-sm ring-1 ring-gray-100">
                            <div class="flex items-center gap-4">
                                <div class="h-12 w-12 rounded-full bg-indigo-100 flex items-center justify-center">
                                    <span class="text-lg font-semibold text-indigo-700">{{ user.name.charAt(0) }}</span>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500">Signed in as</p>
                                    <p class="font-semibold text-gray-900">{{ user.name }}</p>
                                    <p class="text-xs text-gray-400 truncate">{{ user.email }}</p>
                                </div>
                            </div>

                            <div class="mt-6 space-y-2">
                                <Link :href="route('appointments.create')" class="block w-full text-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white hover:bg-indigo-700">New Appointment</Link>
                                <Link :href="route('appointments.index')" class="block w-full text-center rounded-md border border-gray-200 px-3 py-2 text-sm text-gray-700 hover:bg-gray-50">View Appointments</Link>
                            </div>
                        </div>
                    </aside>

                    <!-- Main content -->
                    <main class="col-span-3">
                        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3 mb-6">
                            <div class="rounded-lg bg-white p-6 shadow-sm ring-1 ring-gray-100">
                                <p class="text-sm text-gray-500">Total Appointments</p>
                                <p class="mt-2 text-2xl font-bold text-indigo-600">{{ appointments.length }}</p>
                            </div>
                            <div class="rounded-lg bg-white p-6 shadow-sm ring-1 ring-gray-100">
                                <p class="text-sm text-gray-500">Scheduled</p>
                                <p class="mt-2 text-2xl font-bold text-green-600">{{ appointments.filter(a => a.status === 'Scheduled').length }}</p>
                            </div>
                            <div class="rounded-lg bg-white p-6 shadow-sm ring-1 ring-gray-100">
                                <p class="text-sm text-gray-500">Pending</p>
                                <p class="mt-2 text-2xl font-bold text-yellow-600">{{ appointments.filter(a => a.status === 'Pending').length }}</p>
                            </div>
                        </div>

                        <section class="rounded-lg bg-white p-6 shadow-sm ring-1 ring-gray-100">
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="text-lg font-semibold text-gray-900">Recent Appointments</h3>
                                <Link :href="route('appointments.index')" class="text-sm text-indigo-600 font-semibold">View all</Link>
                            </div>

                            <div v-if="appointments.length === 0" class="text-center py-10 text-gray-500">
                                No appointments yet. Click "New Appointment" to add one.
                            </div>

                            <div v-else class="grid gap-4">
                                <div v-for="appt in appointments" :key="appt.id" class="flex items-start justify-between gap-4 rounded-lg border border-gray-100 p-4 hover:shadow">
                                    <div class="flex items-start gap-4">
                                        <div class="h-12 w-12 rounded-full bg-indigo-50 flex items-center justify-center">
                                            <span class="font-semibold text-indigo-700">{{ appt.patient_name.charAt(0) }}</span>
                                        </div>
                                        <div>
                                            <p class="font-semibold text-gray-900">{{ appt.patient_name }}</p>
                                            <p class="text-sm text-gray-500">Dr. {{ appt.doctor_name }}</p>
                                            <p class="text-xs text-gray-400 mt-1">{{ new Date(appt.appointment_datetime).toLocaleString() }}</p>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-3">
                                        <span :class="{
                                            'px-3 py-1 rounded-full text-xs font-semibold bg-green-50 text-green-700': appt.status === 'Scheduled',
                                            'px-3 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-700': appt.status === 'Confirmed',
                                            'px-3 py-1 rounded-full text-xs font-semibold bg-yellow-50 text-yellow-700': appt.status === 'Pending',
                                            'px-3 py-1 rounded-full text-xs font-semibold bg-gray-50 text-gray-700': appt.status === 'Cancelled',
                                        }">{{ appt.status }}</span>
                                        <Link :href="route('appointments.edit', appt.id)" class="text-sm text-indigo-600 hover:underline">Edit</Link>
                                    </div>
                                </div>
                            </div>
                        </section>
                    </main>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
