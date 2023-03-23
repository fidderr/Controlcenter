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
        <div class="flex items-center justify-center py-14">
            <div class="min-w-fit flex-col border bg-white px-6 py-14 shadow-md rounded-[4px] ">
                <div class="mb-8 flex justify-center">
                    <img class="w-32" src="storage/basicall/logo.png" alt="" />
                </div>
                <div class="flex flex-col text-sm rounded-md w-80">

                    <input class="mb-5 rounded-[4px] border p-3 hover:outline-none focus:outline-none hover:border-yellow-500" type="text" placeholder="Username"  v-model="form.login"/>

                    <input class="border rounded-[4px] p-3 hover:outline-none focus:outline-none hover:border-yellow-500" type="password" placeholder="Password" v-model="form.wachtwoord" />

                </div>
                <button class="mt-5 w-full border p-2 bg-gradient-to-r from-gray-800 bg-gray-500 text-white rounded-[4px] hover:bg-slate-400 scale-105 duration-300" type="submit">
                    Sign in
                </button>
            </div>
        </div>
    </form>
</template>
