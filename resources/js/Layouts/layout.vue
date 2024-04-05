<script setup>
import { ref, computed, watch, onMounted, onBeforeUnmount } from 'vue';
import { Link, Head, router } from '@inertiajs/vue3';

var isProfileMenuOpen = ref(false);
var isMenuOpen = ref(false);

var currentMainMenuIndex = ref(null);
var currentMenuIndex = ref(null);

var hoveringMainMenuIndex = ref(null);
var hoveringMenuIndex = ref(null);

const profileMenuClick = () => {
    if(isProfileMenuOpen.value) {
        isProfileMenuOpen.value = false;
    }
}

const changeLanguage = (language) => {
    axios.post('api/personalization', {'personalization': {'locale': language} }).then(() => {
        router.reload();
    });
}

const currentPageName = computed(() => {
    isMenuOpen.value = false;
    if(currentMainMenuIndex.value !== null && currentMainMenuIndex.value !== undefined) {
        if(currentMenuIndex.value !== null && currentMenuIndex.value !== undefined) {
            return $mainMenus.value[currentMainMenuIndex.value]['items'][currentMenuIndex.value].menu_naam;
        }
        return $mainMenus.value[currentMainMenuIndex.value]['items'][0].menu_naam;
    }
    return 'Controlcenter';
});

const setSidebar = () => {
    for (let mainIndex = 0; mainIndex < $mainMenus.value.length; mainIndex++) {
        const mainMenu = $mainMenus.value[mainIndex];
        for (let menuIndex = 0; menuIndex < mainMenu.items.length; menuIndex++) {
            const menu = mainMenu.items[menuIndex];
            if(route(menu.route) === window.location.href) {
                currentMainMenuIndex.value = mainIndex;
                currentMenuIndex.value = menuIndex;

                hoveringMainMenuIndex.value = mainIndex;
                hoveringMenuIndex.value = menuIndex;
            }
        }
    }
};

const getMenuClass = (mainMenuIndex, menuIndex) => {
    var classes = '';

    if(currentMainMenuIndex.value === mainMenuIndex && currentMenuIndex.value === menuIndex) {
        classes += ' font-bold'
    }

    if (hoveringMenuIndex.value === menuIndex) {
        classes += ' bg-gray-200'
    }

    return classes;
};

const getMainMenuClass = (mainMenuIndex) => {
    var classes = '';

    if(currentMainMenuIndex.value === mainMenuIndex) {
        classes += ' font-bold'
    }

    if(hoveringMainMenuIndex.value == mainMenuIndex) {
        classes += ' bg-gray-200'
    }

    return classes;
};

watch(isMenuOpen, (value) => {
  if(value === false) {
        hoveringMainMenuIndex.value = currentMainMenuIndex.value;
        hoveringMenuIndex.value = currentMenuIndex.value;
  }
});

const handleKeyPress = (event) => {
    // F1 key
    if (event.key === 'F1' || event.code === 'F1') {
        event.preventDefault(); // Prevent the default F1 action
        isMenuOpen.value = !isMenuOpen.value;
    }
};

onMounted(() => {
    window.addEventListener('keydown', handleKeyPress);
    });

onBeforeUnmount(() => {
    window.removeEventListener('keydown', handleKeyPress);
});

watch($mainMenus, () => {
  setSidebar();
}, { immediate: true });
</script>

<template>
    <Head :title="currentPageName" />
    <keep-alive>
        <div class="h-screen flex flex-col">
            <header class="h-10 max-h-10 bg-primary flex items-center select-none">
                <HeaderBox>
                    <Link :href="route('/')" method="get" as="button" class="h-full inline-flex items-center">
                        <img src="assets/logo-large.svg" alt="Logo" class="hidden md:block h-8">
                        <img src="assets/logo-small.png" alt="Logo" class="block md:hidden h-8">
                    </Link>
                </HeaderBox>

                <HeaderBox m-l-2 v-on:click="isMenuOpen = !isMenuOpen">
                    <div pr-2> {{ currentPageName }}</div>
                    <i :class="{
                        'i-ph-caret-up': !isMenuOpen,
                        'i-ph-caret-down' : isMenuOpen
                    }"></i>

                    <!-- <div cursor-default v-if="isMenuOpen" class="fixed top-10 left-0 w-full h-full bg-[rgba(249,250,251,0.8)]">
                        <div class="p-4 bg-background flex flex-wrap items-start justify-center gap-8 text-black" v-on:click.stop>
                            <div v-for="(mainMenu, mainMenuIndex) in $mainMenus.value" :key="mainMenuIndex" class="flex flex-col items-center gap-1">
                                <div class="font-bold flex items-center gap-2">
                                    <i :class="mainMenu.hoofdmenu_icon"></i>
                                    {{ mainMenu.hoofdmenu_naam }}
                                </div>
                                <div class="flex flex-col items-center text-center text-4.5 gap-1 w-full">
                                    <Link as="button" v-for="(menu, menuIndex) in mainMenu.items" :key="menuIndex" class="hover-clickable w-full" :href="route(menu.route)">
                                        <span class="hover-clickable-target">{{ menu.menu_naam }}</span>
                                    </Link>
                                </div>
                            </div>
                        </div>
                    </div> -->

                    <div cursor-default v-if="isMenuOpen" class="fixed top-10 left-0 w-full h-full bg-[rgba(249,250,251,0.8)]" text-black>
                        <div class="p-4 flex gap-2" bg-background v-on:click.stop>
                            <!-- Main Menus Container -->
                            <div class="flex flex-col gap-1" p-r-2 b-r="1 solid gray-200">
                                <div v-for="(mainMenu, mainMenuIndex) in $mainMenus.value" :key="`mainMenu-${mainMenuIndex}`" class="flex items-center gap-2 p-2 px-10 rounded-2" :class="getMainMenuClass(mainMenuIndex)" @mouseenter="hoveringMainMenuIndex = mainMenuIndex;hoveringMenuIndex = null"
                                    @mouseleave="hoveringMenuIndex = null">
                                    <i :class="mainMenu.hoofdmenu_icon"></i>
                                    {{ mainMenu.hoofdmenu_naam }}
                                </div>
                            </div>

                            <!-- Sub-Menus Container, shown on hover -->
                            <div bg-background>
                                <div v-for="(mainMenu, mainMenuIndex) in $mainMenus.value" :key="`subMenu-${mainMenuIndex}`" flex-col gap-1
                                :class="{
                                    'hidden': hoveringMainMenuIndex != mainMenuIndex,
                                    'flex': hoveringMainMenuIndex == mainMenuIndex
                                    }">
                                    <Link v-for="(menu, menuIndex) in mainMenu.items" @mouseenter="hoveringMenuIndex = menuIndex"
                                    @mouseleave="hoveringMenuIndex = null" :key="`menu-${menuIndex}`" :href="route(menu.route)" class="p-2 px-10 cursor-pointer rounded-2" :class="getMenuClass(mainMenuIndex, menuIndex)" as="button">
                                        {{ menu.menu_naam }}
                                    </Link>
                                </div>
                            </div>
                        </div>
                    </div>
                </HeaderBox>

                <div h-full data-slot="header"></div>

                <HeaderBox m-l-auto>
                        <i i-ph-bell></i>
                </HeaderBox>

                <HeaderBox relative m-r-1 v-on:click="isProfileMenuOpen = !isProfileMenuOpen" v-click-outside="profileMenuClick">
                    <i i-ph-user-circle></i>

                    <div v-show="isProfileMenuOpen" b="1 solid background-dark" flex flex-col cursor-auto absolute right-0 z-1000 shadow-xl class="top-[110%]">

                        <div bg-primary text-font-inverted text="6 center" px4 py1 whitespace-nowrap>
                            <div>{{ $user.value.naam }}</div>
                                <Link text-4 class="hover-clickable" :href="route('logout')" method="post" as="button">
                                    {{ __('setup_2fa') }}
                                </Link>
                            </div>

                            <div bg-background flex justify-around p-2>
                                <img src="assets/nl.svg" @click="changeLanguage('nl')" h-10 cursor-pointer>
                                <img src="assets/en.svg" @click="changeLanguage('en')" h-10 cursor-pointer>
                            </div>

                            <Link class="hover-clickable" p-2 text-center bg-background-dark text-font :href="route('logout')" method="post" as="button">
                                    <span class="hover-clickable-target">{{ __('logout') }}</span>
                            </Link>
                        </div>
                </HeaderBox>
            </header>

            <main class="main-content flex-1 overflow-auto p2">
                <div h-full>
                    <slot/>
                </div>
            </main>
        </div>
    </keep-alive>
</template>
