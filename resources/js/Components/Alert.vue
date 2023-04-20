<script setup>
import { onMounted, ref, toRefs, computed } from 'vue';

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

const { type, message } = toRefs(props);

const remove = () => {
    const alertElement = document.getElementById(id.value);
    alertElement.parentNode.removeChild(alertElement);
}

const id = ref('alert-' + Math.random().toString(36).substring(2));

const color = computed(() => {
    switch(type.value) {
        case 'error':
            return 'red'
        break;
        case 'warning':
            return 'yellow'
        break;
        case 'info':
            return 'blue'
        break;
        case 'success':
            return 'green'
        break;
    }
});

const icon = computed(() => {
    switch(type.value) {
        case 'error':
            return 'i-ph-x-bold'
        break;
        case 'warning':
            return 'i-ph-warning-bold'
        break;
        case 'info':
            return 'i-ph-info-bold'
        break;
        case 'success':
            return 'i-ph-check-bold'
        break;
    }
});

</script>


<template>
    <div class="group" :id="id" :class="`bg-${color}-100 text-${color}-500`" flex items-center p-3 min-h-1rem w-full shadow rounded-10px m-b-1  :hover="`text-${color}-600 bg-${color}-200 shadow-xl`">
        <div :class="`bg-${color}-200 group-hover:bg-${color}-300`"  p-2 rounded-10px m-r-2><div :class="`${icon} bg-${color}-500`"></div></div>
        <div flex-1>
            <div>{{ message }}</div>
        </div>
        <button @click="remove()" p-4 rounded-10px cursor-pointer :class="`hover:bg-${color}-300`"><div i-ph-x></div></button>
    </div>
</template>
