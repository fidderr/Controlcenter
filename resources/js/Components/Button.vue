<script setup>
import { onMounted, ref, computed } from 'vue';

const props = defineProps({
  modelValue: {
    type: String,
    default: ''
  },
  theme: {
    type: String,
  }
});

const buttonThemeClass = computed(() => {
  switch (props.theme) {
    case 'green':
        return 'bg-green-500 b-green-500 hover:bg-green-600 hover:b-green-600 text-white';
    case 'red':
        return 'bg-red-500 b-red-500 hover:bg-red-600 hover:b-red-600 text-white';
    case 'yellow':
        return 'bg-yellow-500 b-yellow-500 hover:bg-yellow-600 hover:b-yellow-600 text-white';
    case 'blue':
        return 'bg-blue-500 b-blue-500 hover:bg-blue-600 hover:b-blue-600 text-white';
    case 'orange':
        return 'bg-orange-500 b-orange-500 hover:bg-orange-600 hover:b-orange-600 text-white';
    case 'gray':
        return 'bg-gray-500 b-gray-500 hover:bg-gray-600 hover:b-gray-600 text-white';
    case 'action':
        return 'bg-action b-action hover:bg-action-dark hover:b-action-dark text-black';
    case 'primary':
        return 'bg-primary b-primary hover:bg-primary-light hover:b-primary-light text-white';
    default:
        return 'bg-gray-500 b-gray-500 hover:bg-gray-600 hover:b-gray-600 text-white';
  }
});

defineEmits(['update:modelValue']);

const input = ref(null);

onMounted(() => {
    if (input.value.hasAttribute('autofocus')) {
        input.value.focus();
    }
});

defineExpose({ focus: () => input.value.focus() });
</script>

<template>
    <button
        :class="buttonThemeClass"
        b="solid 2 focus:action-active rounded-2"
        text="5 center"
        shadow-lg
        font-bold
        px4 py1.5
        :value="modelValue"
        @input="$emit('update:modelValue', $event.target.value)"
        ref="input"
        >
        <slot/>
    </button>
</template>
