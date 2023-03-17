<script setup>
import { ref } from 'vue';
document.documentElement.setAttribute('data-theme', 'dark');

const sidebar = ref(null);

const navToggle = () => {
    sidebar.value.classList.toggle('active');
};

const navHeads = ref([]);

const navClicked = (index) => {
    for (let i = 0; i < navHeads.value.length; i++) {
        if(i == index) {
            navHeads.value[i].classList.toggle('active');
        }
        else{
            navHeads.value[i].classList.remove('active');
        }
    }
};

const addNavHead = (el) => {
  navHeads.value.push(el);
}
</script>

<template>
    <div class="view">
        <div class="grid">
            <header class="header">

                <div class="logo-box">
                    <img class="logo-image-large" src="storage/basicall/logo-large.svg" alt="Logo">
                    <img class="logo-image-small" src="storage/basicall/logo-small.png" alt="Logo">
                </div>

                <div class="header-nav-toggle" v-on:click="() => navToggle()">
                    <img src="storage/basicall/arrow.png">
                </div>

                <div class="header-login-box">
                    <img src="storage/basicall/arrow.png">
                </div>

            </header>
            <nav class="nav" ref="sidebar">

                <div class="nav-head" :ref="addNavHead">
                    <div class="nav-head-click" v-on:click="() => navClicked(0)">
                        <img src="storage/basicall/logo-small.png">

                        <span class="nav-label">Agent beheer
                            <img src="storage/basicall/arrow.png">
                        </span>
                    </div>

                    <div class="nav-items">
                        <a class="nav-item" href="#">Account Rechten</a>
                        <a class="nav-item" href="#">Projecten Toewijzen</a>
                    </div>
                </div>

                <div class="nav-head" :ref="addNavHead">
                    <span class="nav-head-click" v-on:click="() => navClicked(1)">
                        <img src="storage/basicall/logo-small.png">

                        <span class="nav-label">Callcenter beheer
                            <img src="storage/basicall/arrow.png">
                        </span>
                    </span>

                    <div class="nav-items">
                        <a class="nav-item" href="#">Account Rechten</a>
                        <a class="nav-item" href="#">Projecten Toewijzen</a>
                        <a class="nav-item" href="#">Projecten Toewijzen</a>
                        <a class="nav-item" href="#">Projecten Toewijzen</a>
                        <a class="nav-item" href="#">Projecten Toewijzen</a>
                    </div>
                </div>

                <div class="nav-head" :ref="addNavHead">
                    <span class="nav-head-click" v-on:click="() => navClicked(2)">
                        <img src="storage/basicall/logo-small.png">

                        <span class="nav-label">Callcenter beheer
                            <img src="storage/basicall/arrow.png">
                        </span>
                    </span>

                    <div class="nav-items">
                        <a class="nav-item" href="#">Account Rechten</a>
                        <a class="nav-item" href="#">Projecten Toewijzen</a>
                        <a class="nav-item" href="#">Projecten Toewijzen</a>
                        <a class="nav-item" href="#">Projecten Toewijzen</a>
                        <a class="nav-item" href="#">Projecten Toewijzen</a>
                        <a class="nav-item" href="#">Account Rechten</a>
                        <a class="nav-item" href="#">Projecten Toewijzen</a>
                        <a class="nav-item" href="#">Projecten Toewijzen</a>
                        <a class="nav-item" href="#">Projecten Toewijzen</a>
                        <a class="nav-item" href="#">Projecten Toewijzen</a>
                    </div>
                </div>

                <div class="nav-head" :ref="addNavHead">
                    <span class="nav-head-click" v-on:click="() => navClicked(3)">
                        <img src="storage/basicall/logo-small.png">

                        <span class="nav-label">Callcenter beheer
                            <img src="storage/basicall/arrow.png">
                        </span>
                    </span>

                    <div class="nav-items">
                        <a class="nav-item" href="#">Account Rechten</a>
                        <a class="nav-item" href="#">Projecten Toewijzen</a>
                        <a class="nav-item" href="#">Projecten Toewijzen</a>
                        <a class="nav-item" href="#">Projecten Toewijzen</a>
                        <a class="nav-item" href="#">Projecten Toewijzen</a>
                    </div>
                </div>

            </nav>
            <main class="main">
                <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</p>
                <slot />
            </main>
            <footer class="footer">
                <p>Basicall 2023</p>
            </footer>
        </div>
    </div>
</template>

<style>

:root {
    --primary-color: #21334E;
    --primary-color-selected: #1a293e;
    --secondary-color: #24D2B9;
    --secondary-color-selected: #1da894;
    --header-font-color: #E1E1FF;
    --font-color: #292A2D;
    --bg-color: #FFFFFF;
    --bg-color-selected: #e6e6e6;
    --border-color: #E1E1FF;
    --font-size-large: 1.125rem;
    --font-size-medium: 1rem;
    --font-size-small: 0.875rem;
}

[data-theme="dark"] {
    --primary-color: #202124;
    --primary-color-selected: #1a1a1d;
    --secondary-color: #24D2B9;
    --secondary-color-selected: #1da894;
    --header-font-color: #E1E1FF;
    --font-color: #E1E1FF;
    --bg-color: #292A2D;
    --bg-color-selected: #212224;
    --border-color: #202124;
    --font-size-large: 1.125rem;
    --font-size-medium: 1rem;
    --font-size-small: 0.875rem;
}

html, body{
    background-color: var(--bg-color);
    color: var(--font-color);
    font-size: var(--font-size-medium);
}

    .view {
        height: 100svh;
        margin: 0;
        padding: 0;
        border: 0;
    }

    /* Define CSS Grid layout */
    .grid {
        display: grid;
        height: 100%;
        grid-template-columns: fit-content(100%) 1fr;
        grid-template-rows: fit-content(100%) 1fr fit-content(100%);
        grid-template-areas:
          "header header"
          "left main"
          "left footer";
        margin: 0;
    }




    /* Define header styles */
    .header {
        grid-area: header;
        display: flex;
        background-color: var(--primary-color);
        color: var(--header-font-color);
        -webkit-user-select: none; /* Safari */
        -ms-user-select: none; /* IE 10 and IE 11 */
        user-select: none; /* Standard syntax */
    }


    .header-nav-toggle {
        padding: 5px;
    }

    .header-nav-toggle img {
        height: 30px;
    }

    .header-nav-toggle:hover {
        background-color: var(--primary-color-selected);
        cursor: pointer;
    }



    .header-login-box {
        margin-left: auto;
        padding: 5px;
    }

    .header-login-box img {
        height: 30px;
    }

    .header-login-box:hover {
        background-color: var(--primary-color-selected);
        cursor: pointer;
    }




    .logo-box {
        padding: 5px;
    }

    .logo-box img {
        height: 30px;
    }

    .logo-box:hover {
        background-color: var(--primary-color-selected);
        cursor: pointer;
    }

    .logo-image-small {
        display: none;
    }


    @media (max-width: 750px) {
        .logo-image-large {
            display: none;
        }
        .logo-image-small {
            display: block;
            height: 30px;
        }
    }




    /* Define left menu styles */
    .nav {
        grid-area: left;
        display: flex;
        flex-direction: column;
        -webkit-user-select: none; /* Safari */
        -ms-user-select: none; /* IE 10 and IE 11 */
        user-select: none; /* Standard syntax */
        overflow: hidden;
        max-width: 40px;
        transition: max-width 0.3s;
    }

    @media (max-width: 750px) {
        .nav {
            max-width: 100svw;
        }
        .nav:not(.active) {
            max-width: 0px;
        }
        .main, .footer {
            display: none;
        }
        .nav:not(.active) ~ .main,
        .nav:not(.active) ~ .footer {
            display: block;
        }
    }


    .nav:hover, .nav.active {
        max-width: 1000px;
        transition: max-width 0.5s;
    }

    .nav-head {
        cursor: pointer;
        padding-top: 10px;
        font-size: var(--font-size-large);
    }

    .nav-head img {
        display: inline;
        padding: 5px;
        height: 40px;
    }

    .nav-head-click {
        display: flex;
        align-items: center;
    }

    .nav-head:hover .nav-head-click{
        background-color: var(--bg-color-selected);
    }

    .nav-label {
        overflow: hidden;
        display:inline;
        padding-left: 5px;
        white-space: nowrap;
    }

    .nav-label img {
        height: 20px;
        transform: rotate(90deg);
        transition: transform 0.1s;
    }

    .nav-head.active .nav-head-click .nav-label img {
        transform: rotate(-90deg);
    }

    .nav-items {
        padding-left: 10px;
        padding-right: 10px;
        overflow: hidden;
        white-space: nowrap;
        max-height: 0;
        transition: max-height 0.1s;
        font-size: var(--font-size-medium);
    }

    .nav:hover .active .nav-items, .nav.active .active .nav-items {
        max-height: 1000px;
        transition: max-height 0.5s
    }

    .nav-item {
        padding-bottom: 1px;
        display: block;
    }

    .nav-item:hover {
        padding-bottom: 0px;
        border-bottom: 1px solid var(--secondary-color);
    }










    /* Define main content styles */
    .main {
        grid-area: main;
        padding: 20px;
        border-left: 1px solid var(--border-color);
        border-bottom: 1px solid var(--border-color);
    }




    /* Define footer styles */
    .footer {
        grid-area: footer;
        padding: 3px;
        font-size: var(--font-size-small);
    }

</style>
