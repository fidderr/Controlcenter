<script setup>
import { ref } from 'vue';
document.documentElement.setAttribute('data-theme', 'dark');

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
   <div class="grid">
        <header>
            <div class="header-box">
                <img class="logo-image-large" src="storage/basicall/logo-large.svg" alt="Logo">
                <img class="logo-image-small" src="storage/basicall/logo-small.png" alt="Logo">
            </div>

            <div class="header-box" v-on:click="() => navToggle()">
                <img src="storage/basicall/arrow.png">
            </div>
        </header>

        <aside aria-expanded="false" id="aside-left">
            <div aria-expanded="false" :ref="addNavHead">
                <p v-on:click="() => navClicked(0)">
                    <img src="storage/basicall/logo-small.png">
                    <span>Agent beheer</span>
                    <i class="icon">()</i>
                </p>

                <ul>
                    <li>Agenten</li>
                    <li>Project toewijzen</li>
                    <li>Account rechten</li>
                </ul>
            </div>

            <div aria-expanded="false" :ref="addNavHead">
                <p v-on:click="() => navClicked(1)">
                    <img src="storage/basicall/logo-small.png">
                    <span>Operatie beheer</span>
                    <i class="icon">()</i>
                </p>

                <ul>
                    <li>Agenten</li>
                    <li>Project toewijzen</li>
                    <li>Account rechten</li>
                </ul>
            </div>

            <div aria-expanded="false" :ref="addNavHead">
                <p v-on:click="() => navClicked(2)">
                    <img src="storage/basicall/logo-small.png">
                    <span>Project beheer</span>
                    <i class="icon">()</i>
                </p>

                <ul>
                    <li>Agenten</li>
                    <li>Project toewijzen</li>
                    <li>Account rechten</li>
                </ul>
            </div>

            <div aria-expanded="false" :ref="addNavHead">
                <p v-on:click="() => navClicked(3)">
                    <img src="storage/basicall/logo-small.png">
                    <span>Rapportages</span>
                    <i class="icon">()</i>
                </p>

                <ul>
                    <li>Agenten</li>
                    <li>Project toewijzen</li>
                    <li>Account rechten</li>
                    <li>Agenten</li>
                    <li>Project toewijzen</li>
                    <li>Account rechten</li>
                    <li>Agenten</li>
                    <li>Project toewijzen</li>
                    <li>Account rechten</li>
                    <li>Agenten</li>
                    <li>resultcode Rapportage</li>
                    <li>Account rechten</li>
                </ul>
            </div>

            <div aria-expanded="false" :ref="addNavHead">
                <p v-on:click="() => navClicked(4)">
                    <img src="storage/basicall/logo-small.png">
                    <span>Callcenter beheer</span>
                    <i class="icon">()</i>
                </p>

                <ul>
                    <li>Agenten</li>
                    <li>Project toewijzen</li>
                    <li>Account rechten</li>
                </ul>
            </div>

            <div aria-expanded="false" :ref="addNavHead">
                <p v-on:click="() => navClicked(5)">
                    <img src="storage/basicall/logo-small.png">
                    <span>Instellingen</span>
                    <i class="icon">()</i>
                </p>

                <ul>
                    <li>Agenten</li>
                    <li>Project toewijzen</li>
                    <li>Account rechten</li>
                </ul>
            </div>
        </aside>

        <aside aria-expanded="false" id="aside-right">

        </aside>

        <main>
            <slot/>
        </main>
   </div>
</template>

<style>
:root {
    --primary-color-darker: #1B273E;
    --primary-color: #233250;
    --primary-color-lighter: #2b4369;

    --secondary-color-darker: #00c6a7;
    --secondary-color: #24d2b8;
    --secondary-color-lighter: #77e0cd;

    --bg-color-darker: #F2F2F2;
    --bg-color: #FFFFFF;

    --font-color: #000000;
    --font-color-inverse: #FFFFFF;

  /* Step -10: 4.00px → 4.93px */
  --step--10: clamp(0.25rem, calc(0.24rem + 0.06vw), 0.31rem);

  /* Step -9: 4.50px → 5.54px */
  --step--9: clamp(0.28rem, calc(0.27rem + 0.06vw), 0.35rem);

  /* Step -8: 5.07px → 6.24px */
  --step--8: clamp(0.32rem, calc(0.30rem + 0.07vw), 0.39rem);

  /* Step -7: 5.70px → 7.02px */
  --step--7: clamp(0.36rem, calc(0.34rem + 0.08vw), 0.44rem);

  /* Step -6: 6.41px → 7.89px */
  --step--6: clamp(0.40rem, calc(0.38rem + 0.09vw), 0.49rem);

  /* Step -5: 7.21px → 8.88px */
  --step--5: clamp(0.45rem, calc(0.43rem + 0.10vw), 0.56rem);

  /* Step -4: 8.12px → 9.99px */
  --step--4: clamp(0.51rem, calc(0.49rem + 0.12vw), 0.62rem);

  /* Step -3: 9.13px → 11.24px */
  --step--3: clamp(0.57rem, calc(0.55rem + 0.13vw), 0.70rem);

  /* Step -2: 10.27px → 12.64px */
  --step--2: clamp(0.64rem, calc(0.61rem + 0.15vw), 0.79rem);

  /* Step -1: 11.56px → 14.22px */
  --step--1: clamp(0.72rem, calc(0.69rem + 0.16vw), 0.89rem);

  /* Step 0: 13.00px → 16.00px */
  --step-0: clamp(0.81rem, calc(0.78rem + 0.19vw), 1.00rem);

  /* Step 1: 14.63px → 18.00px */
  --step-1: clamp(0.91rem, calc(0.88rem + 0.21vw), 1.13rem);

  /* Step 2: 16.45px → 20.25px */
  --step-2: clamp(1.03rem, calc(0.98rem + 0.23vw), 1.27rem);

  /* Step 3: 18.51px → 22.78px */
  --step-3: clamp(1.16rem, calc(1.11rem + 0.26vw), 1.42rem);

  /* Step 4: 20.82px → 25.63px */
  --step-4: clamp(1.30rem, calc(1.25rem + 0.30vw), 1.60rem);

  /* Step 5: 23.43px → 28.83px */
  --step-5: clamp(1.46rem, calc(1.40rem + 0.33vw), 1.80rem);

  /* Step 6: 26.35px → 32.44px */
  --step-6: clamp(1.65rem, calc(1.58rem + 0.38vw), 2.03rem);

  /* Step 7: 29.65px → 36.49px */
  --step-7: clamp(1.85rem, calc(1.77rem + 0.42vw), 2.28rem);

  /* Step 8: 33.36px → 41.05px */
  --step-8: clamp(2.09rem, calc(2.00rem + 0.47vw), 2.57rem);

  /* Step 9: 37.52px → 46.18px */
  --step-9: clamp(2.35rem, calc(2.24rem + 0.53vw), 2.89rem);

  /* Step 10: 42.22px → 51.96px */
  --step-10: clamp(2.64rem, calc(2.53rem + 0.60vw), 3.25rem);
}

[data-theme="dark"] {
    --primary-color-darker: #111111;
    --primary-color: #1F1F1F;
    --primary-color-lighter: #2B2B2B;

    --secondary-color-darker: #00c6a7;
    --secondary-color: #24d2b8;
    --secondary-color-lighter: #77e0cd;

    --bg-color-darker: #050505;
    --bg-color: #121212;

    --font-color: #F2F2F2;
    --font-color-inverse: #FFFFFF;
}

header,
#aside-left,
#aside-right {
    -webkit-user-select: none; /* Safari */
    -ms-user-select: none; /* IE 10 and IE 11 */
    user-select: none; /* Standard syntax */
}

.grid {
    min-height: 100vh;
    min-height: 100lvh;
    display: grid;
    grid-template-areas:
    "header header header"
    "aside-left main aside-right";
    grid-template-columns: fit-content(100%) 1fr;
    grid-template-rows: fit-content(100%) 1fr fit-content(100%);
    font-size: var(--step-0);
    color: var(--font-color);
    background-color: var(--bg-color);
}

header {
    grid-area: header;
    display: flex;
    height: var(--step-9);
    color: var(--font-color-inverse);
    background-color: var(--primary-color);
}


.header-box {
    display: flex;
    align-items: center;
    width: fit-content;
    height: 100%;
    padding-left: var(--step--5);
    padding-right: var(--step--5);
}

.header-box img {
    height: var(--step-7);
}

.header-box:hover {
    background-color: var(--primary-color-lighter);
    cursor: pointer;
}

.logo-image-small {
    display: none;
}

#aside-right {
    grid-area: aside-right;

}

#aside-left {
    grid-area: aside-left;
    white-space: nowrap;
    overflow: hidden;
    max-width: var(--step-10);
    font-size: var(--step-2);
    padding-top: 20px;
    transition: max-width 0.5s;
}

#aside-left img{
    padding: var(--step--5);
    display: inline;
    width: var(--step-10);
}

#aside-left div p:hover {
    cursor: pointer;
    background-color: var(--bg-color-darker);
}

#aside-left[aria-expanded='true'],
#aside-left:hover {
    max-width: 1000px;
}

#aside-left div ul {
    overflow: hidden;
    white-space: nowrap;
    cursor: pointer;
    padding-left: var(--step-0);
    font-size: var(--step-1);
    max-height: 0;
    transition: max-height 0.1s;
}

#aside-left:hover div[aria-expanded='true'] ul,
#aside-left[aria-expanded='true'] div[aria-expanded='true'] ul {
    max-height: 1000px;
    transition: max-height 0.5s;
}

#aside-left div ul li:hover{
    text-decoration: underline;
    text-decoration-color: var(--secondary-color);
}



main {
    border-left: 1px solid var(--bg-color-darker);
    border-right: 1px solid var(--bg-color-darker);
    padding: var(--step--5);
}


@media (max-width: 750px) {

#aside-left div {
    font-size: var(--step-4);
    display: flex;
    flex-direction: column;
    align-items: center;
}

#aside-left p {
    text-align: center;
    width: 100%;
}

#aside-left div ul {
    font-size: var(--step-3);
    text-align: center;
    width: 100%;
}

.logo-image-large {
    display: none;
}
.logo-image-small {
    display: block;
}

#aside-left[aria-expanded='false'] {
    width: 0;
}

#aside-left[aria-expanded='true'] {
    grid-column: 1/3;
}

#aside-left[aria-expanded='true'] ~ main,
#aside-left[aria-expanded='true'] ~ #aside-right,
#aside-left:hover ~ main,
#aside-left:hover~ #aside-right {
    display: none;
}
}

</style>
