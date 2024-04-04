import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import vue from '@vitejs/plugin-vue';
import UnoCSS from 'unocss/vite';
import {presetUno, transformerDirectives, presetAttributify, presetIcons} from 'unocss';

const safelistEffects = ['hover','focus','group-hover','active'];
const safelistColors = ['red','yellow','blue','green', 'orange', 'gray'];
const safelistColorRanges = ['50', '100','200','300','400','500','600','700','800','900'];
const safelistTypes = ['b','bg','text','color'];

let safelistArray = [];

for (const type of safelistTypes) {
    for (const color of safelistColors) {
        for (const range of safelistColorRanges) {
            for (const effect of safelistEffects) {
                safelistArray.push(`${effect}:${type}-${color}-${range}`);
            }
            safelistArray.push(`${type}-${color}-${range}`);
        }
    }
}

const safelistIcons = [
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
    'i-ph-sort-ascending',
    'i-ph-sort-descending',
    'i-ph-caret-down',
    'i-ph-caret-up'
];

safelistArray = safelistArray.concat(safelistIcons);

const sizes = {
    '2xs': '160px',     // 10 rem
    'xs': '320px',      // 20 rem
    'sm': '480px',      // 30 rem
    'md': '640px',      // 40 rem
    'lg': '800px',      // 50 rem
    'xl': '960px',      // 60 rem
    '2xl': '1120px',    // 70 rem
    '3xl': '1280px',    // 80 rem
    '4xl': '1440px',    // 90 rem
    '5xl': '1600px',    // 100 rem
    '6xl': '1760px',    // 110 rem
    '7xl': '1920px',    // 120 rem
    '8xl': '2080px',    // 130 rem
    '9xl': '2240px',    // 140 rem
    '10xl': '2400px',    // 150 rem
};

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
                    primary: {DEFAULT: '#233250', dark: '', light: '#2b4369'},
                    action: {DEFAULT: '#24d2b8', dark: '#49e7d4', light: '', active: '#F39200'},
                    background: {DEFAULT: '#FFFFFF', dark: '#F2F2F2'},
                    font: {DEFAULT: '#000000', inverted: '#FFFFFF'},
                },
                breakpoints: sizes,
                maxHeight: sizes,
                height: sizes,
                minHeight: sizes,
                maxWidth: sizes,
                width: sizes,
                minWidth: sizes,
              },
            presets:[presetUno(), presetAttributify(), presetIcons()],
            safelist: safelistArray
        })
    ],
});
