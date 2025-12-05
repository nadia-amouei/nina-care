<script setup>
import { Link } from '@inertiajs/vue3'
</script>

<template>
    <main>
        <header class="bg-white border-b-gray-200 shadow mb-2">
            <nav class="flex">
                <Link href="/" class="p-5 hover:bg-gray-100" view-transition>Users</Link>
                <Link href="/users/create" class="p-5 hover:bg-gray-100" view-transition>Create User</Link>
            </nav>
        </header>
        <article class="border border-gray-200 bg-white m-5 rounded-xl shadow-sm">
            <slot />
        </article>
    </main>
</template>