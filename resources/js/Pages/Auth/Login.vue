<script setup>
import { ref } from 'vue';
import { Head, router } from '@inertiajs/vue3';

const form = ref({
    login: '',
    wachtwoord: '',
});

const submit = () => {
    router.post(route('login', form.value));
};
</script>

<template>
    <Head title="Log in" />

    <form @submit.prevent="submit">
        <div>
            <input type="text" v-model="form.login" />
            <input type="password" v-model="form.wachtwoord" />
            <button type="submit">Login</button>
        </div>
    </form>
</template>
