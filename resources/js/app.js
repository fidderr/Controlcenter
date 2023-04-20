import './bootstrap';
import '../css/normalize.css';
import '../css/app.css';
import 'uno.css';

import { createApp, h } from 'vue';
import { createInertiaApp } from '@inertiajs/vue3';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import { ZiggyVue } from '../../vendor/tightenco/ziggy/dist/vue.m';
import Alerts from '@/Components/Alerts.vue';
import Layout from '@/Layouts/Layout.vue';
import LayoutSlot from '@/Components/LayoutSlot.vue';
import HeaderBox from '@/Components/HeaderBox.vue';
import Button from '@/Components/Button.vue';
import Input from '@/Components/Input.vue';
import globals from '@/globals.js';

const files = import.meta.glob('../../lang/*.json');
 window.$translations = {};

async function loadTranslations() {
  for (const path in files) {
    await files[path]().then(module => {
      const key = path.replace(/^.*\/([^/]+)\.json$/, '$1');
      window.$translations[key] = module.default;
    });
  }
}

const appName = window.document.getElementsByTagName('title')[0]?.innerText || 'Basicall';

createInertiaApp({
    title: (title) => `${title} - ${appName}`,
    resolve: async (name) => {
      let page = await resolvePageComponent(`./Pages/${name}.vue`, import.meta.glob('./Pages/**/*.vue'));
      page.default.layout = name.startsWith('Public/') ? undefined : Layout;
      return page;
    },
    async setup({ el, App, props, plugin }) {
        await loadTranslations();
        const app = createApp({render: () => h(App, props)})
        .use(globals)
        .use(plugin)
        .use(ZiggyVue, Ziggy);
        app.component('Alerts', Alerts);
        app.component('HeaderBox', HeaderBox);
        app.component('LayoutSlot', LayoutSlot);
        app.component('Button', Button);
        app.component('Input', Input);

        app.directive('click-outside', {
            beforeMount(el, binding, vnode) {
              el.clickOutsideEvent = function(event) {
                if (!(el === event.target || el.contains(event.target))) {
                  binding.value(el, event);
                }
              };
              document.body.addEventListener('click', el.clickOutsideEvent);
            },
            unmounted(el) {
              document.body.removeEventListener('click', el.clickOutsideEvent);
            }
        });

        app.mount(el);

        return app;
    },
    progress: {
        color: '#F39200',
    },
});
