<script setup>
import { onMounted, ref, toRefs, computed, watch } from 'vue';
import { Head, useForm } from '@inertiajs/vue3';

const props = defineProps({
    url: {
        type: String,
        required: true
    },
    maxCountPerPage: {
        type: Number,
        default: 1000,
    }
});

const { url, maxCountPerPage } = toRefs(props);

var data = ref({'data': [], 'from': 0, 'to': 0, 'total': 0});
var currentPage = ref(1);
var currentSort = ref({'index': null, 'direction': null});
var countPerPage = ref(25);
var maxCountsPerPage = ref([25, 50, 100, 200, 300, 400, 500, 600, 700, 800, 900, 1000, 2000, 3000, 4000, 5000, 6000, 7000, 8000, 9000, 10000]);

const getData = () => {
    axios.post(url.value+'?page='+currentPage.value, {'countPerPage':countPerPage.value, 'currentSort': currentSort.value}).then((response) => {
        data.value = response.data;
    })
    .catch((error) => {})
    .finally(() => {});
}

const updateCurrentPage = (value) => {
    currentPage.value = value;
    getData();
}

const updateCountPerPage = (value) => {
    currentPage.value = 1;
    countPerPage.value = value;
    getData();
}

const navigate = (next, all) => {
    if(next) {
        if(all) {
            currentPage.value = pageCountDropdown.value[pageCountDropdown.value.length - 1];
        }
        else if(pageCountDropdown.value.length > currentPage.value) {
            currentPage.value += 1;
        }
    }
    else{
        if(all) {
            currentPage.value = 1;
        }
        else if(currentPage.value > 1){
            currentPage.value = currentPage.value - 1;
        }
    }
    getData();
}

const changeSort = (index) => {
    currentSort.value.index = index;
    currentSort.value.direction = currentSort.value.direction === 'asc' ? 'desc' : 'asc';
    getData();
}

const countsPerPageDropdown = computed(() => {
    return maxCountsPerPage.value.filter(count => count <= maxCountPerPage.value);
});

const pageCountDropdown = computed(() => {
    return Array(data.value['last_page']).fill(1).map((x, y) => x + y)
});

watch(url, () => {
    currentPage.value = 1;
    getData();
}, { immediate: true });
</script>

<template>
    <div class="border border-gray-300 rounded-2 flex flex-col h-full max-h-full bg-background">

        <div class="bg-gray-100 p-4 justify-between items-center flex-none">
            <button class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded-2">Filter</button>

            <button ml-2 class="bg-green-500 hover:bg-green-600 text-white font-bold py-2 px-4 rounded-2" @click="getData()">Refresh</button>

            <button float-right class="bg-green-500 hover:bg-green-600 text-white font-bold py-2 px-4 rounded-2" @click="getData()">Download</button>
        </div>

        <div class="flex-auto h-full overflow-auto p-2">
            <table class="w-full" text-base v-if="data['data'].length !== 0">

                <thead class="bg-gray-200" cursor-pointer>
                    <tr>
                        <th class="p-3 text-left" v-for="(row, index) in data['data'][0]" :key="'header-' + index" :class="{'bg-gray-300': currentSort.index == index}" @click="changeSort(index)">
                            {{ __(index) }}
                            <i inline-block :class="{
                                'i-ph-sort-ascending': currentSort.index == index && currentSort.direction === 'asc',
                                'i-ph-sort-descending': currentSort.index == index && currentSort.direction === 'desc'
                            }"></i>
                        </th>
                    </tr>
                </thead>

                <tbody text-3.5>
                    <tr v-for="(row, rowIndex) in data['data']" :key="'row-' + rowIndex" :class="{'bg-gray-50': rowIndex % 2 === 0, 'hover:bg-gray-100': true}">
                        <td class="p-3 text-left border-b border-gray-200" v-for="(value, valueIndex) in row" :key="'cell-' + rowIndex + '-' + valueIndex">
                            {{ value }}
                        </td>
                    </tr>
                </tbody>

            </table>
            <div v-else text-center text-5 text-white p-2 bg-amber>No table data</div>
        </div>

        <div class="p-4 bg-gray-100 flex justify-between items-center flex-none">
            <div>
                <select @change="updateCountPerPage($event.target.value)" v-model="countPerPage" class="border-gray-300 rounded p-2">
                    <option v-for="option in countsPerPageDropdown" :value="option">{{ option }}</option>
                </select>
                <span pl-2>{{ data['from'] }} - {{ data['to'] }} ({{ data['total'] }})</span>
            </div>
            <div>
                <button @click='navigate(false, true)' class="p-2 rounded border border-gray-300 mx-1">|<</button>
                <button @click='navigate(false, false)' class="p-2 rounded border border-gray-300 mx-1"><</button>
                <select @change="updateCurrentPage($event.target.value)" v-model="currentPage" class="border-gray-300 rounded p-2">
                    <option v-for="option in pageCountDropdown" :value="option">{{ option }}</option>
                </select>
                <button @click='navigate(true, false)' class="p-2 rounded border border-gray-300 mx-1">></button>
                <button @click='navigate(true, true)' class="p-2 rounded border border-gray-300 mx-1">>|</button>
            </div>
        </div>

    </div>
</template>


