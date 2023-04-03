<script setup>
import { ref, computed, onMounted } from 'vue';
import { Link, usePage, router, Head } from '@inertiajs/vue3';

var isProfileMenuOpen = ref(false);
var activeMenuName = ref('');

const user = computed(() => {
    return usePage().props.auth.user;
});

const profileMenuClick = () => {
    if(isProfileMenuOpen.value) {
        isProfileMenuOpen.value = false;
    }
}

const changeLanguage = (language) => {
    router.get('/language', {language});
}

const toggleSkin = () => {
    if(document.documentElement.getAttribute('data-theme') == 'dark') {
        document.documentElement.setAttribute('data-theme', 'light');
    }
    else{
        document.documentElement.setAttribute('data-theme', 'dark');
    }
}

const mainMenus = computed(() => {
    return usePage().props.mainMenus;
});

const setSidebar = () => {
    const menus = document.getElementsByClassName("menu-item");

    for (let i = 0; i < menus.length; i++) {
        const menu = menus[i];
        const mainMenu = menu.parentElement.parentElement;

        menu.setAttribute("aria-expanded", false);
        mainMenu.setAttribute("aria-expanded", false);

        if(menu.getAttribute('route') === window.location.href) {
            menu.setAttribute("aria-expanded", true);
            activeMenuName.value = menu.getAttribute('value');
            var activeHoofdmenu = mainMenu;
        }
    }
    if(activeHoofdmenu) {
        activeHoofdmenu.setAttribute("aria-expanded", true);
    }
};

onMounted(() => {
    setSidebar();
});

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
    var elements = document.getElementsByClassName("mainmenu-item");
    for (let i = 0; i < elements.length; i++) {
        const element = elements[i];
        element.setAttribute("aria-expanded", false);
    }
    target.setAttribute("aria-expanded", true);
};
</script>

<template>
    <Head :title="activeMenuName" />
    <keep-alive>
        <div class="grid">
            <header>

                <div class="header-box-logo">
                    <Link class="header-box" :href="route('/')" method="get" as="button">
                        <img class="logo-image-large" src="assets/logo-large.svg" alt="Logo">
                        <img class="logo-image-small" src="assets/logo-small.png" alt="Logo">
                    </Link>
                </div>

                <div class="header-box-left" v-if="user">
                    <div class="header-box" v-on:click="navToggle">
                        <i class="far fa-bars"></i>
                    </div>
                </div>


                <div class="header-box-right" v-if="user">
                    <div class="header-box">
                        <i class="far fa-bell"></i>
                    </div>

                    <div class="header-box" v-on:click="isProfileMenuOpen = !isProfileMenuOpen" v-click-outside="profileMenuClick">
                        <i class="far fa-user-circle"></i>

                        <div class="menu-box" v-show="isProfileMenuOpen">
                            <div class="menu-box-item" style="background-color: var(--primary-color);color: var(--font-color-inverse);font-size: var(--step-3);">
                                <div>{{ user.naam }}</div>
                            </div>

                            <div class="menu-box-item" style="background-color: var(--primary-color);color: var(--font-color-inverse)">
                                <Link class="link hover-underline" :href="route('logout')" method="post" as="button">
                                    2FA instellen
                                </Link>
                            </div>

                            <div class="menu-box-item" style="padding-top:var(--step-1);padding-bottom:var(--step--1)">
                                <span class="link" @click="changeLanguage('nl')">
                                    <img src="assets/nl.svg">
                                </span>
                                <span class="link" @click="changeLanguage('en')">
                                    <img src="assets/en.svg">
                                </span>
                            </div>

                            <div class="menu-box-item">
                                <input type="checkbox" class="darkmode" id="darkmode" @click="toggleSkin()">
                                <label for="darkmode" class="darkmode-label">
                                    <i class="fas fa-moon"></i>
                                    <i class="fas fa-sun"></i>
                                    <span class="ball"></span>
                                </label>
                            </div>

                            <div class="menu-box-item" style="background-color: var(--bg-color-darker);">
                                <Link class="link hover-underline" :href="route('logout')" method="post" as="button">
                                    logout
                                </Link>
                            </div>
                        </div>

                    </div>
                </div>
            </header>

            <aside aria-expanded="false" id="aside-left">
                <div v-for="(mainMenu, index) in mainMenus" :key="index" class="mainmenu-item" >
                    <template v-if="mainMenu.items.length > 1">
                        <p v-on:click="navClicked">
                            <i :class="mainMenu.hoofdmenu_icon"></i>
                            <span>{{ mainMenu.hoofdmenu_naam }}</span>
                        </p>
                        <div class="menu-items">
                            <Link v-for="menu in mainMenu.items" class="menu-item hover-underline" :route="route(menu.route)" :href="route(menu.route)" :value="menu.menu_naam_web" as="button">
                                <span style="padding-bottom: 3px;" class="hover-underline-target">{{ menu.menu_naam_web }}</span>
                            </Link>
                        </div>
                    </template>

                    <div v-else class="hover-underline">
                        <Link class="menu-item" :href="route(mainMenu.items[0].route)" :route="route(mainMenu.items[0].route)" :value="mainMenu.items[0].menu_naam_web" as="button">
                            <i :class="mainMenu.hoofdmenu_icon"></i>
                            <span class="hover-underline-target">{{ mainMenu.items[0].menu_naam_web }}</span>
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
