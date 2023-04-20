<script setup>
import { ref, computed, watch } from 'vue';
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
    <Alerts />
    <form @submit.prevent="submit">
        <div flex items-center justify-center bg-primary h-screen>
            <div min-w-fit flex-col border-1 px-6 py-14 bg-primary-light shadow-md rounded-10px w-80>

                <div mb-8 flex justify-center>
                    <img w-32 src="assets/logo.png" />
                </div>

                <div flex flex-col>
                    <Input type="text" placeholder="Username" v-model="form.login"/>
                    <Input type="password" placeholder="Password" v-model="form.wachtwoord" />
                    <Button type="submit">Login</Button>
                </div>
            </div>
        </div>
    </form>
</template>
