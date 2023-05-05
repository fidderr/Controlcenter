<script setup>
import { ref } from 'vue';
import Modal from '@/Components/Modal.vue';

    let isModalOpen = ref(false);

    const openModal = () => {
        isModalOpen.value = true;
    }
    const closeModal = () => {
        isModalOpen.value = false;
    }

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

    <div>
        <button @click="openModal" class="btn btn-primary">Open Modal</button>

        <Modal v-model:isVisible="isModalOpen" :title="__('agents')">

            <template #body>
                <div>
                    <label pr-5>Voornaam</label>
                    <Input />
                </div>

                <div>
                    <label pr-5>Voornaam</label>
                    <Input />
                </div>

                <div>
                    <label pr-5>Voornaam</label>
                    <Input />
                </div>

            </template>

            <template #footer>
                <Button @click="closeModal" theme="red">{{ __('delete') }}</Button>
                <Button @click="closeModal" theme="green" float-right>{{ __('save') }}</Button>
            </template>
        </Modal>
  </div>

</template>
