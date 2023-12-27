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

    const test = () => {
        createAlert('error', 'test', 0);
        createAlert('warning', 'test', 30);
        createAlert('info', 'test', 5);
        createAlert('success', 'test');
    }

</script>

<template>
    <LayoutSlot slot="header">
        <HeaderBox>
            <i i-ph-user-plus @click="test()"></i>
        </HeaderBox>
        <HeaderBox>
            <i i-ph-eye-slash></i>
        </HeaderBox>
    </LayoutSlot>

    <div>
        <button @click="openModal" class="btn btn-primary">Open Modal</button>

        <Modal v-model:isVisible="isModalOpen" :title="__('agent')">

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
                <Button @click="closeModal" theme="green" float-right><div i-ph-check></div></Button>
            </template>
        </Modal>
  </div>

</template>
