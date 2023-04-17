<script setup>
import { onMounted, ref } from 'vue';

defineProps(['modelValue']);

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
        bg-actionColor
        b-actionColor
        hover:b-actionColorSecondary
        focus:b-actionColorSecondary
        shadow-lg
        font-bold
        p-2
        text-5
        border-2
        b-solid
        rounded-10px
        text-center
        :value="modelValue"
        @input="$emit('update:modelValue', $event.target.value)"
        ref="input"
        >
        <slot/>
    </button>
</template>
