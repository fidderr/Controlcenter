<template>
    <div v-if="isVisible" fixed inset-0 z-500 bg-background-dark bg-opacity-80 flex justify-center items-center>
        <div w-full max-w-xl bg-background rounded-10px px-2 m-2 shadow-2xl flex flex-col class="max-h-[98vh]">

            <div flex items-center justify-center>

                <h2 text-xl min-h-7 font-bold text-center flex-1 break-all>{{ props.title }}</h2>

                <Button @click="closeModal()" theme="yellow">
                    <div i-ph-x></div>
                </Button>
            </div>

            <!-- <div mb2 b="1 solid background-dark"></div> -->

            <div overflow-auto ml-5>
                <slot name="body"></slot>
            </div>

            <!-- <div my2 b="1 solid background-dark"></div> -->

            <div py2>
                <slot name="footer"></slot>
            </div>

        </div>
    </div>
</template>
<script setup>
const props = defineProps({
    isVisible: {
        type: Boolean,
        default: false,
        required: true
    },
    title: {
        type: String,
        default: '',
    },
});

const emit = defineEmits(['update:isVisible']);

const closeModal = () => {
    emit('update:isVisible', false);
}

</script>
