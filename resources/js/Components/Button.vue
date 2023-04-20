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
        bg-action
        b="action solid 2 hover:action-active focus:action-active rounded-10px"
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
