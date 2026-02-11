<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, usePage } from '@inertiajs/vue3';

const props = defineProps({
    appointments: {
        type: Object,
        required: true,
    },
});

const page = usePage();
</script>

<template>
    <Head title="Clinic Appointments" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between gap-4">
                <div>
                    <h2 class="text-2xl font-semibold leading-tight text-gray-900">
                        Clinic Appointments
                    </h2>
                    <p class="mt-1 text-sm text-gray-500">
                        View and manage upcoming patient visits in your clinic schedule.
                    </p>
                </div>

                <Link
                    :href="route('appointments.create')"
                    class="inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-xs font-semibold uppercase tracking-widest text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                >
                    + New Appointment
                </Link>
            </div>
        </template>

        <div class="py-10">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-gray-100">
                    <div class="p-6 text-gray-900 text-sm">
                        <div
                            v-if="page.props.flash && page.props.flash.success"
                            class="mb-4 rounded bg-green-100 px-4 py-2 text-sm text-green-800"
                        >
                            {{ page.props.flash.success }}
                        </div>

                        <div v-if="appointments.data.length" class="grid gap-4 sm:grid-cols-2 md:grid-cols-3">
                            <div v-for="appointment in appointments.data" :key="appointment.id" class="rounded-lg border border-gray-100 bg-white p-4 shadow-sm hover:shadow transition">
                                <div class="flex items-start justify-between">
                                    <div>
                                        <p class="font-semibold text-gray-900">{{ appointment.patient_name }}</p>
                                        <p class="text-sm text-gray-500">Dr. {{ appointment.doctor_name }}</p>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-xs text-gray-400">{{ new Date(appointment.appointment_datetime).toLocaleString() }}</p>
                                        <span class="mt-2 inline-block rounded-full bg-indigo-50 px-3 py-1 text-xs font-medium text-indigo-700">{{ appointment.status }}</span>
                                    </div>
                                </div>
                                <div class="mt-4 flex items-center justify-between">
                                    <Link :href="route('appointments.edit', appointment.id)" class="text-sm text-indigo-600 hover:underline">Edit</Link>
                                    <Link as="button" method="delete" :href="route('appointments.destroy', appointment.id)" class="text-sm text-red-600 hover:underline" onclick="return confirm('Cancel this appointment?')">Delete</Link>
                                </div>
                            </div>
                        </div>

                        <div
                            v-else
                            class="flex flex-col items-center justify-center gap-2 py-10 text-center text-sm text-gray-500"
                        >
                            <p class="text-base font-medium text-gray-700">
                                No appointments scheduled yet.
                            </p>
                            <p>
                                Click
                                <span class="font-semibold text-indigo-600">
                                    "+ New Appointment"
                                </span>
                                to book your first visit.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
