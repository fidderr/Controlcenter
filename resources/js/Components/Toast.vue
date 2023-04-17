<template>
    <div fixed top-12 right-7 z-10 w-fit m-l-1 sm:w-20rem sm:m-l-0 text-4>

        <div inline-flex items-center p-3 min-h-1rem w-full shadow-xl rounded-10px m-b-1 bg-green-100>
            <div bg-green-200 p-2 rounded-10px m-r-2><div i-ph-check-bold bg-green-500></div></div>
            <div flex-1 text-font>
                <div font-bold></div>
                <div>Success</div>
            </div>
            <div p-4 rounded-10px cursor-pointer hover:bg-green-200><div i-ph-x></div></div>
        </div>

        <div inline-flex items-center p-3 min-h-1rem w-full shadow-xl rounded-10px m-b-1 bg-blue-100>
            <div bg-blue-200 p-2 rounded-10px m-r-2><div i-ph-info-bold bg-blue-500></div></div>
            <div flex-1 text-font>
                <div font-bold></div>
                <div>Info</div>
            </div>
            <div p-4 rounded-10px cursor-pointer hover:bg-blue-200><div i-ph-x></div></div>
        </div>


        <div inline-flex items-center p-3 min-h-1rem w-full shadow-xl rounded-10px m-b-1 bg-yellow-100>
            <div bg-yellow-200 p-2 rounded-10px m-r-2><div i-ph-warning-bold bg-yellow-500></div></div>
            <div flex-1 text-font>
                <div font-bold></div>
                <div>Warning</div>
            </div>
            <div p-4 rounded-10px cursor-pointer hover:bg-yellow-200><div i-ph-x></div></div>
        </div>


        <div inline-flex items-center p-3 min-h-1rem w-full shadow-xl rounded-10px m-b-1 bg-red-100>
            <div bg-red-200 p-2 rounded-10px m-r-2><div i-ph-x-bold bg-red-500></div></div>
            <div flex-1 text-font>
                <div font-bold></div>
                <div>Error</div>
            </div>
            <div p-4 rounded-10px cursor-pointer hover:bg-red-200><div i-ph-x></div></div>
        </div>

    </div>
</template>
