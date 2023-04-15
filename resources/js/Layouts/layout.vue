<script setup>
import { ref, computed, watch } from 'vue';
import { Link, Head, router, usePage } from '@inertiajs/vue3';

var isProfileMenuOpen = ref(false);

var currentMainMenuIndex = ref(null);
var currentMenuIndex = ref(null);

var expandedMainMenuIndex = ref(null);
var expandedMenuIndex = ref(null);

var isHovering = ref(false);
var toggleLeftSidebar = ref($personalization.value.sidebar);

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

const MainClicked = (index) => {
    expandedMenuIndex.value = null;
    expandedMainMenuIndex.value = index;
}

const currentPageName = computed(() => {
    if(currentMainMenuIndex.value !== null && currentMainMenuIndex.value !== undefined) {
        if(currentMenuIndex.value !== null && currentMenuIndex.value !== undefined) {
            return $mainMenus.value[currentMainMenuIndex.value]['items'][currentMenuIndex.value].menu_naam;
        }
        return $mainMenus.value[currentMainMenuIndex.value]['items'][0].menu_naam;
    }
    return 'Controlcenter';
});

const toggleSidebarClick = () => {
     toggleLeftSidebar.value = !toggleLeftSidebar.value;
     axios.post('api/personalization', {'personalization': {'sidebar': toggleLeftSidebar.value} });
}

const setSidebar = () => {
    for (let mainIndex = 0; mainIndex < $mainMenus.value.length; mainIndex++) {
        const mainMenu = $mainMenus.value[mainIndex];

        for (let menuIndex = 0; menuIndex < mainMenu.items.length; menuIndex++) {
            const menu = mainMenu.items[menuIndex];
            if(route(menu.route) === window.location.href) {
                currentMainMenuIndex.value = mainIndex;
                currentMenuIndex.value = menuIndex;

                expandedMainMenuIndex.value = mainIndex;
                expandedMenuIndex.value = menuIndex;
            }

        }
    }
};

watch(usePage, () => {
  setSidebar();
}, { immediate: true });
</script>

<template>
    <Head :title="currentPageName" />
    <keep-alive>
        <div flex flex-col h-screen text-5 color-fontColor bg-backgroundColor>

            <header flex max-h-12 bg-base-color color-fontColorSecondary select-none>

                <div flex-none>
                    <HeaderBox>
                        <Link :href="route('/')" method="get" as="button">
                            <img src="assets/logo-large.svg" alt="Logo" hidden md:block h-10>
                            <img src="assets/logo-small.png" alt="Logo" block md:hidden h-10>
                        </Link>
                    </HeaderBox>
                </div>

                <div v-if="$user" flex-1>
                    <HeaderBox v-on:click="toggleSidebarClick">
                        <i i-ph-list></i>
                    </HeaderBox>
                    <!-- <slot name="header"></slot> -->
                    <span data-slot="header" />
                </div>


                <div v-if="$user" flex-none>
                    <HeaderBox>
                        <i i-ph-bell></i>
                    </HeaderBox>

                    <HeaderBox relative m-r-1 v-on:click="isProfileMenuOpen = !isProfileMenuOpen" v-click-outside="profileMenuClick">
                        <i i-ph-user-circle></i>

                        <div v-show="isProfileMenuOpen" flex flex-col cursor-auto absolute right-0 b-1 b-solid border-color-backgroundColorSecondary class="top-[110%]">
                            <div bg-base-color text-fontColorSecondary text-6 flex justify-around p-t-1 p-r-4 p-l-4 whitespace-nowrap>
                                <div>{{ $user.value.naam }}</div>
                            </div>

                            <div bg-base-color text-fontColorSecondary text-5 flex justify-around p-b-1 p-r-4 p-l-4 whitespace-nowrap>
                                <Link class="hover-clickable" :href="route('logout')" method="post" as="button">
                                    {{ __('setup_2fa') }}
                                </Link>
                            </div>

                            <div text-5 flex justify-around p-2 whitespace-nowrap h-12 items-center>
                                <img src="assets/nl.svg" @click="changeLanguage('nl')" h-10 cursor-pointer>
                                <img src="assets/en.svg" @click="changeLanguage('en')" h-10 cursor-pointer>
                            </div>

                            <div bg-backgroundColorSecondary text-fontColor text-5 flex justify-around p-2 whitespace-nowrap>
                                <Link class="hover-clickable" :href="route('logout')" method="post" as="button">
                                    {{ __('logout') }}
                                </Link>
                            </div>
                        </div>
                    </HeaderBox>
                </div>
            </header>

            <div flex flex-row flex-1>
                <aside select-none whitespace-nowrap overflow-hidden hover:max-w-screen :class="{'max-w-screen': toggleLeftSidebar, 'max-w-12': !toggleLeftSidebar}" transition-max-width duration-300 ease-in-out  @mouseover="isHovering=true" @mouseout="isHovering=false">
                    <div v-for="(mainMenu, mainMenuIndex) in $mainMenus.value" :key="mainMenuIndex" :class="{'bg-stone-200': expandedMainMenuIndex === mainMenuIndex || currentMainMenuIndex === mainMenuIndex}">
                        <template v-if="mainMenu.items.length > 1">
                            <button v-on:click="MainClicked(mainMenuIndex)" flex items-center w-full pr-1>
                                <div :class="mainMenu.hoofdmenu_icon" pl-1 pr-1 text-10 min-w-10></div>
                                <div text-6>{{ mainMenu.hoofdmenu_naam }}</div>
                            </button>
                            <div flex flex-col pl-2 text-5 overflow-hidden transition-max-height duration-300 ease-in-out  
                                :class="{
                                    'max-h-0': expandedMainMenuIndex !== mainMenuIndex || (!isHovering || !toggleLeftSidebar),
                                    'max-h-screen p-b-1': expandedMainMenuIndex === mainMenuIndex && (isHovering || toggleLeftSidebar),
                                }">
                                <Link v-for="(menu, menuIndex) in mainMenu.items" :key="menuIndex" class="hover-clickable" :href="route(menu.route)" as="button" :aria-expanded="(expandedMenuIndex === menuIndex && expandedMainMenuIndex === mainMenuIndex) || (currentMenuIndex === menuIndex && currentMainMenuIndex === mainMenuIndex)">
                                    <span class="hover-clickable-target">{{ menu.menu_naam }}</span>
                                </Link>
                            </div>
                        </template>

                        <template v-else>
                            <Link class="hover-clickable" :href="route(mainMenu.items[0].route)" as="button" flex items-center w-full pr-1>
                                <div :class="mainMenu.hoofdmenu_icon" pl-1 pr-1 text-10 min-w-10></div>
                                <div class="hover-clickable-target" text-6 :aria-expanded="expandedMainMenuIndex === mainMenuIndex || currentMainMenuIndex === mainMenuIndex">{{ mainMenu.items[0].menu_naam }}</div>
                            </Link>
                        </template>
                    </div>
                </aside>

                <main flex-1 b-l-1px b-0 border-color-backgroundColorSecondary b-solid p-1rem>
                    <slot/>
                </main>
            </div>
        </div>
    </keep-alive>
</template>