<script setup>
import { ref, watch } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';

var loggedIn = ref(false);
var hoofdmenus = ref({});
var navHeads = ref([]);

watch(usePage, (currentValue, oldValue) => {
    if(currentValue.hasOwnProperty('props')) {
        if(currentValue.props.auth.user !== null) {
            loggedIn = true;

            if(!Object.keys(hoofdmenus.value).length) {
                hoofdmenus.value = {};
                fetchHoofdmenus();
            }

            if(currentValue.props.update !== null) {
                if(currentValue.props.update.includes('sidebar')) {
                    hoofdmenus.value = {};
                    fetchHoofdmenus();
                }
            }
        }
        else{
            hoofdmenus.value = {};
            loggedIn = false;
        }
    }
});

// document.documentElement.setAttribute('data-theme', 'dark');

const fetchHoofdmenus = () => {
    axios.post('api/sidebar').then(response => hoofdmenus.value = response.data);
};

const navToggle = () => {
    var el = document.getElementById('aside-left');
    if(el.getAttribute('aria-expanded') == 'true') {
        el.setAttribute("aria-expanded", false);
    }
    else{
        el.setAttribute("aria-expanded", true);
    }
};

const navClicked = (index) => {
    for (let i = 0; i < navHeads.value.length; i++) {
        if(i == index) {
            var expanded = navHeads.value[i].getAttribute("aria-expanded");
            if(expanded == 'true') {
                navHeads.value[i].setAttribute("aria-expanded", false);
            }
            else{
                navHeads.value[i].setAttribute("aria-expanded", true);
            }
        }
        else{
            navHeads.value[i].setAttribute("aria-expanded", false);
        }
    }
};
</script>

<template>
    <keep-alive>
   <div class="grid">
        <header>

            <div class="header-box-logo">
                <Link class="header-box" :href="route('/')" method="get" as="button">
                    <img class="logo-image-large" src="storage/basicall/logo-large.svg" alt="Logo">
                    <img class="logo-image-small" src="storage/basicall/logo-small.png" alt="Logo">
                </Link>
            </div>

            <div class="header-box-left" v-if="loggedIn">
                <div class="header-box" v-on:click="() => navToggle()">
                    <i class="far fa-bars"></i>
                </div>
            </div>


            <div class="header-box-right" v-if="loggedIn">
                <div class="header-box">
                    <i class="far fa-bell"></i>
                </div>

                <Link class="header-box" :href="route('logout')" method="post" as="button">
                    <i class="far fa-user-circle"></i>
                </Link>
            </div>
        </header>

        <aside aria-expanded="false" id="aside-left">
            <div v-for="(hoofdmenu, index) in hoofdmenus" :key="index" :ref="el => navHeads[index] = el">
                <p v-on:click="() => navClicked(index)">
                    <i :class="hoofdmenu.hoofdmenu_icon"></i>
                    <span>{{ hoofdmenu.hoofdmenu_naam }}</span>
                </p>
                <ul>
                   <li v-for="menu in hoofdmenu.Menus">
                    <Link :href="route(menu.route)" method="get" as="button">{{ menu.menu_naam_web }}</Link>
                   </li>
                </ul>
            </div>
        </aside>

        <aside aria-expanded="false" id="aside-right">

        </aside>

        <main>
            <slot/>
        </main>
   </div>
</keep-alive>
</template>
