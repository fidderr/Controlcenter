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
    return 'bg-green-200 b-green-200 hover:bg-green-300 hover:b-green-300';
    case 'red':
    return 'bg-red-200 b-red-200 hover:bg-red-300 hover:b-red-300';
    case 'yellow':
    return 'bg-yellow-200 b-yellow-200 hover:bg-yellow-300 hover:b-yellow-300';
    case 'blue':
    return 'bg-blue-200 b-blue-200 hover:bg-blue-300 hover:b-blue-300';
    case 'action':
    return 'bg-action b-action hover:bg-action-dark hover:b-action-dark';
    default:
      return 'bg-action b-action hover:bg-action-dark hover:b-action-dark';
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
        b="solid 2 focus:action-active rounded-10px"
        text="5 center"
        shadow-lg
        font-bold
        p-2
        :value="modelValue"
        @input="$emit('update:modelValue', $event.target.value)"
        ref="input"
        >
        <slot/>
    </button>
</template>
