import './bootstrap';
import '../css/app.css';

import { createApp, h } from 'vue';
import { createInertiaApp } from '@inertiajs/vue3';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import { ZiggyVue } from '../../vendor/tightenco/ziggy/dist/vue.m';
import layout from '@/Layouts/layout.vue';

const appName = window.document.getElementsByTagName('title')[0]?.innerText || 'Basicall';

createInertiaApp({
    title: (title) => `${title} - ${appName}`,
    resolve: (name) => resolvePageComponent(`./Pages/${name}.vue`, import.meta.glob('./Pages/**/*.vue')),
    setup({ el, App, props, plugin }) {
        const app = createApp({
            render: () =>
                h(layout, {}, {
                    default: () => h(App, props),
            }),
        })
        .use(plugin)
        .use(ZiggyVue, Ziggy);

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
