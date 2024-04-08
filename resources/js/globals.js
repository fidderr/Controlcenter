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
  return Object.values(usePage().props.mainMenus);
});

const currentMainMenuIndex = computed(() => {
    if (mainMenus.value && mainMenus.value.length) {
        return mainMenus.value.findIndex(mainMenu => {
            return mainMenu.items.some(menu => route(menu.route) === window.location.href);
        });
    }
    return null;
});

const currentMenuIndex = computed(() => {
    if (currentMainMenuIndex.value !== null) {
      const mainMenu = mainMenus.value[currentMainMenuIndex.value];
      return mainMenu.items.findIndex(menu => route(menu.route) === window.location.href);
    }
    return null;
});

const currentPageName = computed(() => {
    if (currentMainMenuIndex.value !== null && currentMenuIndex.value !== null) {
        const mainMenu = mainMenus.value[currentMainMenuIndex.value];
        const menuItem = mainMenu.items[currentMenuIndex.value];
        return menuItem.menu_naam;
    }
    return 'Controlcenter'
});

const errors = computed(() => {
    if(usePage() !== null && usePage().props !== undefined) {
        return usePage().props.errors;
    }
    return;
});

watch(errors, (newValue, oldValue) => {
    const keys = Object.keys(newValue);

    if (!keys.length) {
      return;
    }

    for (const key of keys) {
      const typeKey = key.endsWith(':type') ? key : `${key}:type`;
      const timeKey = key.endsWith(':time') ? key : `${key}:time`;

      const { [typeKey]: type = 'error', [timeKey]: time } = newValue;

      if (!key.includes(':type') && !key.includes(':time')) {
        createAlert(type, newValue[key], time);
      }
    }
  });

const createAlert = (type, message, time) => {
    const id = 'alert-' + Math.random().toString(36).substring(2);

    const alertComponent = h(Alert, {
      type: type,
      message: message,
      time: time,
      id: id
    });

    const app = createApp({
      render() {
        return alertComponent;
      },
    });

    const alertElement = document.createElement('div');
    alertElement.id = id;
    app.mount(alertElement);

    const alertsContainer = document.querySelector('#alerts');
    alertsContainer.insertBefore(alertElement, alertsContainer.firstChild);
};



// make global outside of vue
window.$personalization = personalization;
window.__ = __;
window.createAlert = createAlert;
window.$user = user;
window.$mainMenus = mainMenus;
window.$currentMainMenuIndex = currentMainMenuIndex;
window.$currentMenuIndex = currentMenuIndex;
window.$currentPageName = currentPageName;

// make global inside of vue
export default {
  install: (app) => {
    app.config.globalProperties.$personalization = personalization;
    app.config.globalProperties.__ = __;
    app.config.globalProperties.createAlert = createAlert;
    app.config.globalProperties.$user = user;
    app.config.globalProperties.$mainMenus = mainMenus;
    app.config.globalProperties.$currentMainMenuIndex = currentMainMenuIndex;
    app.config.globalProperties.$currentMenuIndex = currentMenuIndex;
    Object.defineProperty(app.config.globalProperties, '$currentPageName', { // make string
        get: () => currentPageName.value,
    });
  }
};
