<script setup>
import Layout from '../Layout.vue';
import { Head, Form } from '@inertiajs/vue3';
defineProps({ user: Object, errors: Object })
</script>

<template>
    <Layout>
        <div class="p-6">
            <h1 class="font-bold text-2xl">Edit User</h1>
            <div class="my-5 bg-gray-50 border-gray-200 border rounded-xl p-5 text-sm">
                <Form :action="`/users/${user.id}`" method="put" class="flex flex-col justify-center items-center"
                #default="{
            wasSuccessful}"
                >
                    <div class="w-1/2">
                        <div class="mb-5">
                            <label for="first_name" class="font-bold block mb-1">First Name</label>
                            <input type="text" id="first_name"
                                :value="`${user.first_name}`"
                                class="border rounded p-2 bg-white border-gray-300 w-full" name="first_name">
                            <span class="text-red-500" v-if="errors.first_name">{{ errors.first_name }}</span>
                        </div>
                        <div class="mb-5">
                            <label for="last_name" class="font-bold block mb-1">Last Name</label>
                            <input type="text" id="last_name" class="border rounded p-2 bg-white border-gray-300 w-full"
                                :value="`${user.last_name}`"
                                name="last_name">
                            <span class="text-red-500" v-if="errors.last_name">{{ errors.last_name }}</span>
                        </div>
                        <div class="mb-5">
                            <label for="email" class="font-bold block mb-1">Email</label>
                            <input type="text" id="email" class="border rounded p-2 bg-white border-gray-300 w-full"
                                :value="`${user.email}`"
                                name="email">
                            <span class="text-red-500" v-if="errors.email">{{ errors.email }}</span>
                        </div>
                        <div class="mb-5">
                            <label for="country" class="font-bold block mb-1">Country</label>
                            <input type="text" id="country" class="border rounded p-2 bg-white border-gray-300 w-full"
                            :value="`${user.address.country}`"
                                name="country">
                            <span class="text-red-500" v-if="errors.country">{{ errors.country }}</span>
                        </div>
                        <div class="mb-5">
                            <label for="city" class="font-bold block mb-1">City</label>
                            <input type="text" id="city" class="border rounded p-2 bg-white border-gray-300 w-full"
                                :value="`${user.address.city}`"
                                name="city">
                            <span class="text-red-500" v-if="errors.city">{{ errors.city }}</span>
                        </div>
                        <div class="mb-5">
                            <label for="post_code" class="font-bold block mb-1">Post Code</label>
                            <input type="text" id="post_code" class="border rounded p-2 bg-white border-gray-300 w-full"
                                :value="`${user.address.post_code}`"
                                name="post_code">
                            <span class="text-red-500" v-if="errors.post_code">{{ errors.post_code }}</span>
                        </div>
                        <div class="mb-5">
                            <label for="street" class="font-bold block mb-1">Street</label>
                            <input type="text" id="street" class="border rounded p-2 bg-white border-gray-300 w-full"
                            :value="`${user.address.street}`"
                                name="street">
                            <span class="text-red-500" v-if="errors.street">{{ errors.street }}</span>
                        </div>
                        <div class="mb-5">
                            <button type="submit"
                                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded cursor-pointer ">Update</button>
                            <div class="text-green-500 mt-3" v-if="wasSuccessful">User updated successfully!</div>
                        </div>
                    </div>
                </Form>
            </div>

            <Head>
                <title>Edit User</title>
            </Head>
        </div>
    </Layout>
</template>