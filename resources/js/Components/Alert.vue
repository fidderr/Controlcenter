<script setup>
import { computed } from 'vue';

const props = defineProps({
    type: {
        type: String,
        required: true
    },
    message: {
        type: String,
        required: true
    }
});

const remove = () => {
    const alertElement = document.getElementById(id);
    alertElement.parentNode.removeChild(alertElement);
}

const id = 'alert-' + Math.random().toString(36).substring(2);

const color = computed(() => {
    switch(props.type) {
        case 'error':
            return 'red'
        case 'warning':
            return 'yellow'
        case 'info':
            return 'blue'
        case 'success':
            return 'green'
        default:
            return 'red'
    }
});

const icon = computed(() => {
    switch(props.type) {
        case 'error':
            return 'i-ph-x-bold'
        case 'warning':
            return 'i-ph-warning-bold'
        case 'info':
            return 'i-ph-info-bold'
        case 'success':
            return 'i-ph-check-bold'
        default:
            return 'i-ph-x-bold'
    }
});
</script>


<template>
    <div class="group" :id="id" :class="`bg-${color}-100 text-${color}-500 hover:text-${color}-600 hover:bg-${color}-200`" hover:shadow-xl flex items-center p-3 min-h-1rem w-full shadow rounded-10px m-b-1>
        <div :class="`bg-${color}-200 group-hover:bg-${color}-300`"  p-2 rounded-10px m-r-2><div :class="`${icon} bg-${color}-500`"></div></div>
        <div flex-1>
            <div>{{ props.message }}</div>
        </div>
        <button @click="remove()" p-4 rounded-10px cursor-pointer :class="`hover:bg-${color}-300`"><div i-ph-x></div></button>
    </div>
</template>
