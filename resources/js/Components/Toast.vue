<template>
    <div fixed top-12 right-8 z-10 w-fit m-l-1 sm:w-20rem sm:m-l-0 text-4>

        <div class="group" flex items-center p-3 min-h-1rem w-full shadow rounded-10px m-b-1 bg-green-100 text-green-500 hover="text-green-600 bg-green-200 shadow-xl">
            <div bg-green-200 group-hover:bg-green-300 p-2 rounded-10px m-r-2><div i-ph-check-bold bg-green-500></div></div>
            <div flex-1>
                <div>Success</div>
            </div>
            <button p-4 rounded-10px cursor-pointer hover:bg-green-300><div i-ph-x></div></button>
        </div>

        <div class="group" flex items-center p-3 min-h-1rem w-full shadow rounded-10px m-b-1 bg-blue-100 text-blue-500 hover="text-blue-600 bg-blue-200 shadow-xl">
            <div bg-blue-200 group-hover:bg-blue-300 p-2 rounded-10px m-r-2><div i-ph-info-bold bg-blue-500></div></div>
            <div flex-1>
                <div>Info</div>
            </div>
            <div p-4 rounded-10px cursor-pointer hover:bg-blue-300 ><div i-ph-x></div></div>
        </div>

        <div class="group" flex items-center p-3 min-h-1rem w-full shadow rounded-10px m-b-1 bg-yellow-100 text-yellow-500 hover="text-yellow-600 bg-yellow-200 shadow-xl">
            <div bg-yellow-200 group-hover:bg-yellow-300 p-2 rounded-10px m-r-2><div i-ph-warning-bold bg-yellow-500></div></div>
            <div flex-1>
                <div>Warning</div>
            </div>
            <div p-4 rounded-10px cursor-pointer hover:bg-yellow-300 ><div i-ph-x></div></div>
        </div>

        <div class="group" flex items-center p-3 min-h-1rem w-full shadow rounded-10px m-b-1 bg-red-100 text-red-500 hover="text-red-600 bg-red-200 shadow-xl">
            <div bg-red-200 group-hover:bg-red-300 p-2 rounded-10px m-r-2><div i-ph-x-bold bg-red-500></div></div>
            <div flex-1>
                <div>Error</div>
            </div>
            <div p-4 rounded-10px cursor-pointer hover:bg-red-300 ><div i-ph-x></div></div>
        </div>

    </div>
</template>
