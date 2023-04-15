import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import vue from '@vitejs/plugin-vue';
import UnoCSS from 'unocss/vite';
import {presetUno, transformerDirectives, presetAttributify, presetIcons} from 'unocss';

export default defineConfig({
    plugins: [
        laravel({
            input: 'resources/js/app.js',
            refresh: true,
        }),
        vue({
            template: {
                transformAssetUrls: {
                    base: null,
                    includeAbsolute: false,
                },
            },
        }),
        UnoCSS({
            transformers: [
                transformerDirectives(),
            ],
            theme: {
                colors: {
                    baseColor: '#233250',
                    baseColorSecondary: '#2b4369',
                    actionColor: '#24d2b8',
                    actionColorSecondary: '#F39200',
                    backgroundColor: '#FFFFFF',
                    backgroundColorSecondary: '#F2F2F2',
                    fontColor: '#000000',
                    fontColorSecondary: '#FFFFFF',
                }
              },
            presets:[presetUno(), presetAttributify(), presetIcons()],
            safelist: [
                 // you can find the icons at https://icon-sets.iconify.design/ph/ or https://icones.netlify.app/collection/ph
                'i-ph-house',
                'i-ph-users',
                'i-ph-buildings',
                'i-ph-projector-screen-chart',
                'i-ph-headset',
                'i-ph-chart-pie-slice',
                'i-ph-gear',
                'i-ph-currency-eur',
                'i-ph-list',
                'i-ph-bell',
                'i-ph-user-circle',
                'i-ph-moon',
                'i-ph-sun',
            ],
        })
    ],
});
