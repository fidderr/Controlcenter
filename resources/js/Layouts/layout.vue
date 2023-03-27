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
    var elements = document.getElementsByClassName("hoofdmenu-item");
    for (let i = 0; i < elements.length; i++) {
        const element = elements[i];
        const children = element.parentElement.getElementsByClassName('menu-item');

        element.setAttribute("aria-expanded", false);

        if(children.length === 0) {
            console.log(children, element.value);
            if(element.firstChild.value === window.location.href) {
                element.setAttribute("aria-expanded", true);
            }
        }
        else{
            for (let index = 0; index < children.length; index++) {
                const childElement = children[index];
                childElement.setAttribute("aria-current", false);
                if(childElement.firstChild.value === window.location.href) {
                    childElement.setAttribute("aria-current", true);
                    element.setAttribute("aria-expanded", true);
                }
            }
        }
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
    var elements = document.getElementsByClassName("hoofdmenu-item");
    for (let i = 0; i < elements.length; i++) {
        const element = elements[i];
        element.setAttribute("aria-expanded", false);
    }
    el.currentTarget.setAttribute("aria-expanded", true);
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
            <div v-for="(hoofdmenu, index) in hoofdmenus" :key="index">
                <div v-if="hoofdmenu.items.length > 1">
                    <p v-on:click="navClicked" class="hoofdmenu-item">
                        <i :class="hoofdmenu.hoofdmenu_icon"></i>
                        <span>{{ hoofdmenu.hoofdmenu_naam }}</span>
                    </p>
                     <ul>
                        <li v-for="menu in hoofdmenu.items" class="menu-item">
                            <Link :href="route(menu.route)" :value="route(menu.route)" method="get" as="button">
                                {{ menu.menu_naam_web }}
                            </Link>
                        </li>
                    </ul>
                </div>
                <p class="hoofdmenu-item" v-else>
                    <span class="menu-item">
                        <Link :href="route(hoofdmenu.items[0].route)" :value="route(hoofdmenu.items[0].route)" method="get" as="button">
                            <i :class="hoofdmenu.hoofdmenu_icon"></i>
                            <span>{{ hoofdmenu.hoofdmenu_naam }}</span>
                        </Link>
                    </span>
                </p>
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
