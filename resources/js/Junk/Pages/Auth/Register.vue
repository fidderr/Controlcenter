<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const form = useForm({
    login: '',
    wachtwoord: '',
    wachtwoord_confirmation: '',
    terms: false,
});

const submit = () => {
    form.post(route('register'), {
        onFinish: () => form.reset('wachtwoord', 'wachtwoord_confirmation'),
    });
};
</script>

<template>
    <GuestLayout>
        <Head title="Register" />

        <form @submit.prevent="submit">
            <div>
                <InputLabel for="login" value="Name" />

                <TextInput
                    id="login"
                    type="text"
                    class="mt-1 block w-full"
                    v-model="form.login"
                    required
                    autofocus
                    autocomplete="login"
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
                    autocomplete="new-wachtwoord"
                />

                <InputError class="mt-2" :message="form.errors.wachtwoord" />
            </div>

            <div class="mt-4">
                <InputLabel for="wachtwoord_confirmation" value="Confirm wachtwoord" />

                <TextInput
                    id="wachtwoord_confirmation"
                    type="password"
                    class="mt-1 block w-full"
                    v-model="form.wachtwoord_confirmation"
                    required
                    autocomplete="new-wachtwoord"
                />

                <InputError class="mt-2" :message="form.errors.wachtwoord_confirmation" />
            </div>

            <div class="flex items-center justify-end mt-4">
                <Link
                    :href="route('login')"
                    class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                >
                    Already registered?
                </Link>

                <PrimaryButton class="ml-4" :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                    Register
                </PrimaryButton>
            </div>
        </form>
    </GuestLayout>
</template>
