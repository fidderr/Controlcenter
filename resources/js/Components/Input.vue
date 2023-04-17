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
    <input
        mb-5
        b-backgroundColorSecondary
        hover:b-actionColorSecondary
        focus:b-actionColorSecondary
        rounded-10px
        b-solid
        border-2
        p-2
        text-5
        outline-none
        :value="modelValue"
        @input="$emit('update:modelValue', $event.target.value)"
        ref="input"
    />
</template>
