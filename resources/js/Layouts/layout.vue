<script setup>
import { ref, watch, computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';

// document.documentElement.setAttribute('data-theme', 'dark');

var loggedIn = ref(false);
var hoofdmenus = ref({});

watch(usePage, (currentValue, oldValue) => {
    if(currentValue.hasOwnProperty('props')) {
        if(currentValue.props.auth.user !== null) {
            loggedIn = true;
            setSidebar();

            if(!Object.keys(hoofdmenus.value).length) {
                fetchHoofdmenus();
            }

            if(currentValue.props.update !== null) {
                if(currentValue.props.update.includes('sidebar')) {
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

const setSidebar = () => {
    const menus = document.getElementsByClassName("menu-item");

    for (let i = 0; i < menus.length; i++) {
        const menu = menus[i];
        const hoofdmenu = menu.parentElement.parentElement;

        menu.setAttribute("aria-expanded", false);
        hoofdmenu.setAttribute("aria-expanded", false);

        if(menu.href === window.location.href) {
            menu.setAttribute("aria-expanded", true);
            var activeHoofdmenu = hoofdmenu;
        }
    }
    if(activeHoofdmenu) {
        activeHoofdmenu.setAttribute("aria-expanded", true);
    }
};

const fetchHoofdmenus = async () => {
    await axios.post('api/sidebar').then(response => hoofdmenus.value = response.data);
    setSidebar();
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

const navClicked = (el) => {
    const target = el.currentTarget.parentElement;
    var elements = document.getElementsByClassName("hoofdmenu-item");
    for (let i = 0; i < elements.length; i++) {
        const element = elements[i];
        element.setAttribute("aria-expanded", false);
    }
    target.setAttribute("aria-expanded", true);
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
                <div class="header-box" v-on:click="navToggle">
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
            <div v-for="(hoofdmenu, index) in hoofdmenus" :key="index" class="hoofdmenu-item">
                <template v-if="hoofdmenu.items.length > 1">
                    <p v-on:click="navClicked">
                        <i :class="hoofdmenu.hoofdmenu_icon"></i>
                        <span>{{ hoofdmenu.hoofdmenu_naam }}</span>
                    </p>
                    <div class="menu-items">
                        <Link v-for="menu in hoofdmenu.items" :href="route(menu.route)" class="menu-item">
                            <span>{{ menu.menu_naam_web }}</span>
                        </Link>
                    </div>
                </template>

                <div v-else>
                    <Link :href="route(hoofdmenu.items[0].route)" class="menu-item">
                        <i :class="hoofdmenu.hoofdmenu_icon"></i>
                        <span>{{ hoofdmenu.items[0].menu_naam_web }}</span>
                    </Link>
                </div>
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
