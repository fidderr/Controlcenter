<script setup>
import Checkbox from '@/Components/Checkbox.vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const form = useForm({
    login: '',
    wachtwoord: '',
});

const submit = () => {
    form.post(route('login'), {
        onFinish: () => form.reset('wachtwoord'),
    });
};
</script>

<template>
    <!-- <GuestLayout> -->
        <Head title="Log in" />

        <form @submit.prevent="submit">
            <div>
                <InputLabel for="login" value="login" />

                <TextInput
                    id="login"
                    type="text"
                    class="mt-1 block w-full"
                    v-model="form.login"
                    required
                    autofocus
                    autocomplete="username"
                />

                <InputError class="mt-2" :message="form.errors.login" />
            </div>

            <div class="mt-4">
                <InputLabel for="wachtwoord" value="wachtwoord" />

                <TextInput
                    id="wachtwoord"
                    type="password"
                    class="mt-1 block w-full"
                    v-model="form.wachtwoord"
                    required
                    autocomplete="current-password"
                />

                <InputError class="mt-2" :message="form.errors.wachtwoord" />
            </div>

            <div class="flex items-center justify-end mt-4">
                <PrimaryButton class="ml-4" :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                    Log in
                </PrimaryButton>
            </div>
        </form>
    <!-- </GuestLayout> -->
</template>
