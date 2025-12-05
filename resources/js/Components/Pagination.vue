<script setup>
import { Link } from '@inertiajs/vue3';
defineProps(['elements']);
</script>

<template>
    <nav class="flex justify-center mt-6">
        <ul class="inline-flex items-center space-x-2">
            <li v-for="(link, key) in elements.links" :key="key">
                <span v-if="!link.url"
                    class="px-4 py-2 text-sm border bg-gray-100 text-gray-400 cursor-not-allowed"
                    v-html="link.label"></span>
                <Link v-else :href="link.url" preserve-state
                    class="px-4 py-2 text-sm border rounded-sm text-gray-700 hover:bg-blue-500 hover:text-white transition-colors"
                    :class="{ 'bg-blue-500 text-white': link.active }" v-html="link.label">
                </Link>
            </li>
        </ul>
    </nav>
</template>
