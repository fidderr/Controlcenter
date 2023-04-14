import { computed } from 'vue';
import { usePage } from '@inertiajs/vue3';

const files = import.meta.glob('../../lang/*.json');
const messages = {};

for (const path in files) {
  await files[path]().then(module => {
    const key = path.replace(/^.*\/([^/]+)\.json$/, '$1');
    messages[key] = module.default;
  });
}

const personalization = computed(() => {
    return JSON.parse(usePage().props.personalization);
});

const locale = computed(() => {
    return personalization.value.locale
});

const __ = (value, replacements = {}) => {
    let translation = messages[locale.value][value] || value;

    Object.keys(replacements).forEach(r => {
        translation = translation.replace(`:${r}`, replacements[r]);
    });

    return translation;
};



// make global outside of vue
window.personalization = personalization;
window.locale = locale;
window.__ = __;

// make global inside of vue
export default {
  install: (app) => {
    app.config.globalProperties.__ = __;
    app.config.globalProperties.locale = locale;
    app.config.globalProperties.personalization = personalization;
  }
};
