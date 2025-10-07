<?php

declare(strict_types=1); ?>

<div x-data="{openSearchModal: false}">
    <!-- Search Icon -->
    <div x-on:click="openSearchModal = true" class="flex lg:ml-6">
        <a href="#" class="p-2 text-gray-400 hover:text-gray-600">
            <span class="sr-only">Search</span>
            <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
            </svg>
        </a>
    </div>
    <!-- Background Overlay -->
    <div
        x-cloak
        x-show="openSearchModal"
        x-on:click="openSearchModal = false"
        x-on:keyup.escape.window="openSearchModal = false"
        x-transition:enter="transition-opacity ease-in-out duration-500"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition-opacity ease-in-out duration-500"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 overflow-hidden bg-gray-500/75 z-999"
        aria-hidden="true">
    </div>
    <!-- Search Modal -->
    <div
        x-cloak
        x-show="openSearchModal"
        x-transition:enter="transition-opacity ease-in-out duration-500"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition-opacity ease-in-out duration-500"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed top-6 sm:top-8 md:top-20 inset-x-0 max-w-xl mx-auto divide-y-1 divide-gray-100 overflow-hidden rounded-xl bg-white shadow-2xl ring-1 ring-black/5 z-1000">

        <div class="flex items-center justify-between">
            <svg class="size-5.5 m-3 pointer-events-none text-gray-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                <path fill-rule="evenodd" d="M9 3.5a5.5 5.5 0 1 0 0 11 5.5 5.5 0 0 0 0-11ZM2 9a7 7 0 1 1 12.452 4.391l3.328 3.329a.75.75 0 1 1-1.06 1.06l-3.329-3.328A7 7 0 0 1 2 9Z" clip-rule="evenodd"></path>
            </svg>
            <input class="h-12 w-full text-base text-gray-900 outline-none placeholder:text-gray-400 sm:text-sm" placeholder="Busque por produtos..." type="text">
            <button x-on:click="openSearchModal = false" type="button" class="p-3 text-gray-400 hover:text-gray-600">
                <span class="sr-only">Fechar</span>
                <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
        <div class="max-h-96 scroll-py-3 overflow-y-auto p-3" role="listbox" style="--input-width: 576px; --button-width: 0px;">
            <div class="flex cursor-default rounded-lg p-3 select-none group hover:bg-gray-100 outline-none" role="option" tabindex="-1">
                <div class="flex size-10 flex-none items-center justify-center rounded-md bg-indigo-500">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon" class="size-6 text-white">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10"></path>
                    </svg>
                </div>
                <div class="ml-4 flex-auto">
                    <p class="text-sm font-medium text-gray-700 group-hover:text-gray-900">Text</p>
                    <p class="text-sm text-gray-500 group-hover:text-gray-700">Add freeform text with basic formatting options.</p>
                </div>
            </div>
            <div class="flex cursor-default rounded-lg p-3 select-none group hover:bg-gray-100 outline-none" id="headlessui-combobox-option-:rf:" role="option" tabindex="-1" aria-selected="false" data-headlessui-state="">
                <div class="flex size-10 flex-none items-center justify-center rounded-md bg-blue-500"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon" class="size-6 text-white">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m15.75 10.5 4.72-4.72a.75.75 0 0 1 1.28.53v11.38a.75.75 0 0 1-1.28.53l-4.72-4.72M4.5 18.75h9a2.25 2.25 0 0 0 2.25-2.25v-9a2.25 2.25 0 0 0-2.25-2.25h-9A2.25 2.25 0 0 0 2.25 7.5v9a2.25 2.25 0 0 0 2.25 2.25Z"></path>
                    </svg></div>
                <div class="ml-4 flex-auto">
                    <p class="text-sm font-medium text-gray-700 group-hover:text-gray-900">Video</p>
                    <p class="text-sm text-gray-500 group-hover:text-gray-700">Add a video from YouTube, Vimeo or other services.</p>
                </div>
            </div>
            <div class="flex cursor-default rounded-lg p-3 select-none group hover:bg-gray-100 outline-none" id="headlessui-combobox-option-:rg:" role="option" tabindex="-1" aria-selected="false" data-headlessui-state="">
                <div class="flex size-10 flex-none items-center justify-center rounded-md bg-teal-500"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon" class="size-6 text-white">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z"></path>
                    </svg></div>
                <div class="ml-4 flex-auto">
                    <p class="text-sm font-medium text-gray-700 group-hover:text-gray-900">Page</p>
                    <p class="text-sm text-gray-500 group-hover:text-gray-700">Add a new blank page to your project.</p>
                </div>
            </div>
            <div class="flex cursor-default rounded-lg p-3 select-none group hover:bg-gray-100 outline-none" id="headlessui-combobox-option-:rh:" role="option" tabindex="-1" aria-selected="false" data-headlessui-state="">
                <div class="flex size-10 flex-none items-center justify-center rounded-md bg-violet-500"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon" class="size-6 text-white">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5"></path>
                    </svg></div>
                <div class="ml-4 flex-auto">
                    <p class="text-sm font-medium text-gray-700 group-hover:text-gray-900">Calendar</p>
                    <p class="text-sm text-gray-500 group-hover:text-gray-700">Add a full month calendar or a week view calendar.</p>
                </div>
            </div>
            <div class="flex cursor-default rounded-lg p-3 select-none group hover:bg-gray-100 outline-none" id="headlessui-combobox-option-:ri:" role="option" tabindex="-1" aria-selected="false" data-headlessui-state="">
                <div class="flex size-10 flex-none items-center justify-center rounded-md bg-cyan-500"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon" class="size-6 text-white">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.375 19.5h17.25m-17.25 0a1.125 1.125 0 0 1-1.125-1.125M3.375 19.5h7.5c.621 0 1.125-.504 1.125-1.125m-9.75 0V5.625m0 12.75v-1.5c0-.621.504-1.125 1.125-1.125m18.375 2.625V5.625m0 12.75c0 .621-.504 1.125-1.125 1.125m1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125m0 3.75h-7.5A1.125 1.125 0 0 1 12 18.375m9.75-12.75c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125m19.5 0v1.5c0 .621-.504 1.125-1.125 1.125M2.25 5.625v1.5c0 .621.504 1.125 1.125 1.125m0 0h17.25m-17.25 0h7.5c.621 0 1.125.504 1.125 1.125M3.375 8.25c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125m17.25-3.75h-7.5c-.621 0-1.125.504-1.125 1.125m8.625-1.125c.621 0 1.125.504 1.125 1.125v1.5c0 .621-.504 1.125-1.125 1.125m-17.25 0h7.5m-7.5 0c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125M12 10.875v-1.5m0 1.5c0 .621-.504 1.125-1.125 1.125M12 10.875c0 .621.504 1.125 1.125 1.125m-2.25 0c.621 0 1.125.504 1.125 1.125M13.125 12h7.5m-7.5 0c-.621 0-1.125.504-1.125 1.125M20.625 12c.621 0 1.125.504 1.125 1.125v1.5c0 .621-.504 1.125-1.125 1.125m-17.25 0h7.5M12 14.625v-1.5m0 1.5c0 .621-.504 1.125-1.125 1.125M12 14.625c0 .621.504 1.125 1.125 1.125m-2.25 0c.621 0 1.125.504 1.125 1.125m0 1.5v-1.5m0 0c0-.621.504-1.125 1.125-1.125m0 0h7.5"></path>
                    </svg></div>
                <div class="ml-4 flex-auto">
                    <p class="text-sm font-medium text-gray-700 group-hover:text-gray-900">Table</p>
                    <p class="text-sm text-gray-500 group-hover:text-gray-700">Add a table for displaying larger sets of data.</p>
                </div>
            </div>
            <div class="flex cursor-default rounded-lg p-3 select-none group hover:bg-gray-100 outline-none" id="headlessui-combobox-option-:rj:" role="option" tabindex="-1" aria-selected="false" data-headlessui-state="">
                <div class="flex size-10 flex-none items-center justify-center rounded-md bg-purple-500"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon" class="size-6 text-white">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.25 6.75 22.5 12l-5.25 5.25m-10.5 0L1.5 12l5.25-5.25m7.5-3-4.5 16.5"></path>
                    </svg></div>
                <div class="ml-4 flex-auto">
                    <p class="text-sm font-medium text-gray-700 group-hover:text-gray-900">Code</p>
                    <p class="text-sm text-gray-500 group-hover:text-gray-700">Add raw HTML, JavaScript or CSS code.</p>
                </div>
            </div>
            <div class="flex cursor-default rounded-lg p-3 select-none group hover:bg-gray-100 outline-none" id="headlessui-combobox-option-:rk:" role="option" tabindex="-1" aria-selected="false" data-headlessui-state="">
                <div class="flex size-10 flex-none items-center justify-center rounded-md bg-rose-500"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon" class="size-6 text-white">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z"></path>
                    </svg></div>
                <div class="ml-4 flex-auto">
                    <p class="text-sm font-medium text-gray-700 group-hover:text-gray-900">Image</p>
                    <p class="text-sm text-gray-500 group-hover:text-gray-700">Add a simple image or a photo gallery.</p>
                </div>
            </div>
        </div>
    </div>
</div>