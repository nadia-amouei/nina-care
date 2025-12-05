<script setup>
import Layout from '../Layout.vue';
import { Head, Form, Link } from '@inertiajs/vue3';
import Pagination from '../../Components/Pagination.vue';

const props = defineProps({
    users: Object,
});
</script>

<template>
    <Layout>
        <div class="p-6">
            <h1 class="font-bold text-2xl">Users</h1>
            <div class="my-5 bg-gray-50 border-gray-200 border rounded-xl p-3 text-sm">
                <Form action="/" method="get" class="flex space-x-2" :options="{
                    preserveState: true,
                }">
                    <div class="flex-1">
                        <label for="id" class="font-bold block mb-1">ID</label>
                        <input type="text" class="border rounded p-2 bg-white border-gray-300 w-full" name="id">
                    </div>
                    <div class="flex-1">
                        <label for="first_name" class="font-bold block mb-1">First Name</label>
                        <input type="text" id="first_name" class="border rounded p-2 bg-white border-gray-300 w-full" name="first_name">
                    </div>
                    <div class="flex-1">
                        <label for="last_name" class="font-bold block mb-1">Last Name</label>
                        <input type="text" id="last_name" class="border rounded p-2 bg-white border-gray-300 w-full" name="last_name">
                    </div>
                    <div class="flex-1">
                        <label for="email" class="font-bold block mb-1">Email</label>
                        <input type="text" id="email" class="border rounded p-2 bg-white border-gray-300 w-full" name="email">
                    </div>
                    <div>
                        <button type="submit"
                            class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded cursor-pointer mt-6">Search</button>
                    </div>
                </Form>
            </div>
            <table class="table-auto w-full">
                <thead class="bg-gray-800 text-white">
                    <tr class="text-center">
                        <th class="p-3 border-b rounded-tl-md">ID</th>
                        <th class="p-3 border-b">First Name</th>
                        <th class="p-3 border-b">Last Name</th>
                        <th class="p-3 border-b">Email</th>
                        <th class="p-3 border-b rounded-tr-md">Actions</th>
                    </tr>
                </thead>
                <tbody class="text-center">
                    <tr class="hover:bg-gray-100" v-for="user in users.data" :key="user.id">
                        <td class="p-4 border-b border-b-gray-200">{{ user.id }}</td>
                        <td class="p-4 border-b border-b-gray-200">{{ user.first_name }}</td>
                        <td class="p-4 border-b border-b-gray-200">{{ user.last_name }}</td>
                        <td class="p-4 border-b border-b-gray-200">{{ user.email }}</td>
                        <td class="p-4 border-b border-b-gray-200">
                            <div class="flex justify-center space-x-2">
                            <Link :href="`users/${user.id}`" class="text-blue-600 hover:underline hover:text-blue-800" view-transition>View</Link>
                            <Link :href="`users/${user.id}/edit`" class="text-blue-600 hover:underline hover:text-blue-800" view-transition>Edit</Link>
                            </div>
                        </td> 
                    </tr>
                </tbody>
            </table>
            <Pagination :elements="users" />

            <Head>
                <title>Users</title>
            </Head>
        </div>
    </Layout>
</template>