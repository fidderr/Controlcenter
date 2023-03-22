<script setup>
import { ref } from 'vue';
import { Link } from '@inertiajs/vue3';

// document.documentElement.setAttribute('data-theme', 'dark');

const hoofdmenus = ref({});

const fetchHoofdmenus = () => {
    axios.post('api/sidebar').then(response => hoofdmenus.value = response.data);
};
fetchHoofdmenus();

const navToggle = () => {
    var el = document.getElementById('aside-left');
    if(el.getAttribute('aria-expanded') == 'true') {
        el.setAttribute("aria-expanded", false);
    }
    else{
        el.setAttribute("aria-expanded", true);
    }
};

const navHeads = ref([]);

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

const addNavHead = (el) => {
  navHeads.value.push(el);
}
</script>

<template>
    <keep-alive>
   <div class="grid">
        <header>
            <div class="header-box-left">
                <div class="header-box">
                    <img class="logo-image-large" src="storage/basicall/logo-large.svg" alt="Logo">
                    <img class="logo-image-small" src="storage/basicall/logo-small.png" alt="Logo">
                </div>

                <div class="header-box" v-on:click="() => navToggle()">
                    <i class="far fa-bars"></i>
                </div>
            </div>


            <div class="header-box-right">
                <div class="header-box">
                    <i class="far fa-bell"></i>
                </div>

                <Link class="header-box" :href="route('logout')" method="post" as="button">
                    <i class="far fa-user-circle"></i>
                </Link>
            </div>
        </header>

        <aside aria-expanded="false" id="aside-left">
            <div v-for="(hoofdmenu, index) in hoofdmenus" :key="index" :ref="addNavHead">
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

            <!-- <div aria-expanded="false" :ref="addNavHead">
                <p v-on:click="() => navClicked(0)">
                    <i class="far fa-users"></i>
                    <span>Operatie beheer</span>
                </p>
                <ul>
                    <li>Agenten</li>
                    <li>Project toewijzen</li>
                    <li>Account rechten</li>
                </ul>
            </div> -->
        </aside>

        <aside aria-expanded="false" id="aside-right">

        </aside>

        <main>
            <slot/>
        </main>
   </div>
</keep-alive>
</template>
