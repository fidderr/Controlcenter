import { computed, watch, h, createApp } from 'vue';
import { usePage } from '@inertiajs/vue3';
import Alert from '@/Components/Alert.vue';

const personalization = computed(() => {
    return JSON.parse(usePage().props.personalization);
});

const locale = computed(() => {
    return personalization.value.locale
});

const __ = (value, replacements = {}) => {
    if($translations[locale.value] === undefined) {
      return value;
    }

    let translation = $translations[locale.value][value] || value;

    Object.keys(replacements).forEach(r => {
        translation = translation.replace(`:${r}`, replacements[r]);
    });

    return translation;
};

const user = computed(() => {
  return usePage().props.auth.user;
});

const mainMenus = computed(() => {
  return usePage().props.mainMenus;
});

const alerts = computed(() => {
    if(usePage() !== null) {
        return usePage().props.alerts;
    }
    return;
});

watch(alerts, (newValue, oldValue) => {
    for (const key in newValue) {
        const alert = newValue[key];
        createAlert(alert.type, alert.message);
    }
});

const createAlert = (type, message) => {
    const alertComponent = h(Alert, {
      type: type,
      message: message,
    });

    const app = createApp({
      render() {
        return alertComponent;
      },
    });

    const alertElement = document.createElement('div');
    app.mount(alertElement);

    const alertsContainer = document.querySelector('#alerts');
    alertsContainer.insertBefore(alertElement, alertsContainer.firstChild);
  };



// make global outside of vue
window.$personalization = personalization;
window.$locale = locale;
window.__ = __;
window.$user = user;
window.$mainMenus = mainMenus;

// make global inside of vue
export default {
  install: (app) => {
    app.config.globalProperties.$personalization = personalization;
    app.config.globalProperties.$locale = locale;
    app.config.globalProperties.__ = __;
    app.config.globalProperties.$user = user;
    app.config.globalProperties.$mainMenus = mainMenus;
  }
};
