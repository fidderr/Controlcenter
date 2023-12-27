<script setup>
import { computed, onMounted, ref } from 'vue';

const props = defineProps({
    type: {
        type: String,
        required: true
    },
    message: {
        type: String,
        required: true
    },
    id: {
        type: String,
        required: true
    },
    time: {
        type: Number,
        required: false,
        default: 5,
    }
});

let timer = ref(props.time * 1000);
let intervalId;
let hover = ref(false);
let locked = ref(false);

onMounted(() => {
    interval();
});

const interval = () => {
    if (props.time !== 0) {
        intervalId = setInterval(() => {
            if (!hover.value) {
                timer.value = timer.value - 10;
                if (timer.value <= 0) {
                    remove();
                }
            }
            else{
                timer.value = props.time * 1000;
            }
        }, 10);
    }
}

const lock = () => {
    locked.value = !locked.value;
    if(locked.value === true) {
        clearInterval(intervalId);
    }
    else {
        interval();
    }
}

const remove = () => {
    clearInterval(intervalId);
    const alertElement = document.getElementById(props.id);
    alertElement.parentNode.removeChild(alertElement);
}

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

const timeBarWidth = computed(() => {
  return (timer.value / (props.time * 1000)) * 100 + '%';
});
</script>


<template>
    <div class="group" overflow-hidden relative :class="`bg-${color}-100 text-${color}-500 hover:text-${color}-600 hover:bg-${color}-200`" hover:shadow-xl flex items-center p-3 min-h-1rem w-full shadow rounded-10px m-b-1 @mouseenter="hover = true" @mouseleave="hover = false">
        <div :class="`bg-${locked ? color + '-300' : color + '-200'} group-hover:bg-${color}-300`" p-2 rounded-10px m-r-2 cursor-pointer @click="lock()"><div :class="`${icon} bg-${color}-500`"></div></div>
        <div flex-1>
            <div v-html="props.message"></div>
        </div>
        <button @click="remove()" p-4 rounded-10px cursor-pointer :class="`hover:bg-${color}-300`"><div i-ph-x></div></button>
        <div absolute bottom-0 left-0 w-full h-1>
            <div h-full rounded-10px :style="{ width: timeBarWidth }" :class="`bg-${color}-400 group-hover:bg-${color}-500`"></div>
        </div>
    </div>
</template>
