<script setup>

</script>

<template>
    <LayoutSlot slot="header">
        <HeaderBox>
            <i i-ph-user-plus></i>
        </HeaderBox>
        <HeaderBox>
            <i i-ph-eye-slash></i>
        </HeaderBox>
    </LayoutSlot>

    <div h-full>
        {{ __('agents') }}
    </div>
</template>
