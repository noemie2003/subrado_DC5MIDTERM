<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import FormFields from './FormFields.vue';

const props = defineProps({
    appointment: {
        type: Object,
        required: true,
    },
});

const form = useForm({
    patient_name: props.appointment.patient_name,
    doctor_name: props.appointment.doctor_name,
    appointment_datetime: props.appointment.appointment_datetime,
    status: props.appointment.status,
    notes: props.appointment.notes,
});

const submit = () => {
    form.put(route('appointments.update', props.appointment.id));
};
</script>

<template>
    <Head title="Edit Appointment" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Edit Appointment
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-3xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <form @submit.prevent="submit" class="space-y-6">
                            <FormFields :form="form" :errors="form.errors" />

                            <div class="flex justify-end">
                                <PrimaryButton :disabled="form.processing">
                                    Update Appointment
                                </PrimaryButton>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
