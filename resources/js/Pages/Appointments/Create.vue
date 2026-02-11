<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import FormFields from './FormFields.vue';

const form = useForm({
    patient_name: '',
    doctor_name: '',
    appointment_datetime: '',
    status: 'Scheduled',
    notes: '',
});

const submit = () => {
    form.post(route('appointments.store'));
};
</script>

<template>
    <Head title="New Appointment" />

    <AuthenticatedLayout>
        <template #header>
            <div>
                <h2 class="text-xl font-semibold leading-tight text-gray-800">
                    Book New Appointment
                </h2>
                <p class="mt-1 text-xs text-gray-500">
                    Fill out the patient and schedule details to add a new clinic appointment.
                </p>
            </div>
        </template>

        <div class="py-10">
            <div class="mx-auto max-w-3xl sm:px-6 lg:px-8">
                <div class="rounded-lg bg-white p-6 shadow-sm ring-1 ring-gray-100">
                    <div class="mb-4 flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-gray-900">Appointment details</h3>
                        <p class="text-sm text-gray-500">Fill required fields to save</p>
                    </div>

                    <form @submit.prevent="submit" class="space-y-6">
                        <FormFields :form="form" :errors="form.errors" />

                        <div class="flex items-center justify-end gap-3">
                            <PrimaryButton :disabled="form.processing">
                                Save Appointment
                            </PrimaryButton>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
