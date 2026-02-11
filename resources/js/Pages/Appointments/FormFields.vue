<script setup>
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import InputError from '@/Components/InputError.vue';

const props = defineProps({
    form: {
        type: Object,
        required: true,
    },
    errors: {
        type: Object,
        required: true,
    },
});
</script>

<template>
    <div class="space-y-4">
        <div>
            <InputLabel for="patient_name" value="Patient Name" />
            <TextInput
                id="patient_name"
                v-model="form.patient_name"
                type="text"
                class="mt-1 block w-full"
                required
                autofocus
            />
            <InputError :message="errors.patient_name" class="mt-2" />
        </div>

        <div>
            <InputLabel for="doctor_name" value="Doctor" />
            <TextInput
                id="doctor_name"
                v-model="form.doctor_name"
                type="text"
                class="mt-1 block w-full"
                required
            />
            <InputError :message="errors.doctor_name" class="mt-2" />
        </div>

        <div>
            <InputLabel for="appointment_datetime" value="Appointment Date &amp; Time" />
            <TextInput
                id="appointment_datetime"
                v-model="form.appointment_datetime"
                type="datetime-local"
                class="mt-1 block w-full"
                required
            />
            <InputError :message="errors.appointment_datetime" class="mt-2" />
        </div>

        <div>
            <InputLabel for="status" value="Status" />
            <TextInput
                id="status"
                v-model="form.status"
                type="text"
                class="mt-1 block w-full"
                required
            />
            <InputError :message="errors.status" class="mt-2" />
        </div>

        <div>
            <InputLabel for="notes" value="Notes (optional)" />
            <textarea
                id="notes"
                v-model="form.notes"
                rows="4"
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
            ></textarea>
            <InputError :message="errors.notes" class="mt-2" />
        </div>
    </div>
</template>
