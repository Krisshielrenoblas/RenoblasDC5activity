<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({ supplier: Object });

const form = useForm({
    name:           props.supplier.name,
    contact_person: props.supplier.contact_person,
    email:          props.supplier.email,
    phone:          props.supplier.phone ?? '',
    address:        props.supplier.address ?? '',
    is_active:      props.supplier.is_active,
});

function submit() {
    form.put(route('suppliers.update', props.supplier.id));
}
</script>

<template>
    <Head :title="`Edit — ${supplier.name}`" />
    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold text-gray-800">Edit: {{ supplier.name }}</h2>
                <Link :href="route('suppliers.index')" class="text-sm text-gray-500 hover:text-gray-700">← Back</Link>
            </div>
        </template>

        <div class="py-8 max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <form @submit.prevent="submit" class="bg-white shadow rounded-lg p-6 space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Company Name *</label>
                    <input v-model="form.name" type="text" class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
                    <p v-if="form.errors.name" class="text-red-500 text-xs mt-1">{{ form.errors.name }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Contact Person *</label>
                    <input v-model="form.contact_person" type="text" class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email *</label>
                    <input v-model="form.email" type="email" class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
                    <p v-if="form.errors.email" class="text-red-500 text-xs mt-1">{{ form.errors.email }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Phone</label>
                    <input v-model="form.phone" type="text" class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Address</label>
                    <textarea v-model="form.address" rows="3" class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                </div>
                <label class="flex items-center space-x-2 cursor-pointer">
                    <input v-model="form.is_active" type="checkbox" class="rounded border-gray-300 text-indigo-600" />
                    <span class="text-sm font-medium text-gray-700">Active</span>
                </label>

                <div class="flex justify-end space-x-3 pt-2">
                    <Link :href="route('suppliers.index')" class="px-4 py-2 border rounded-md text-sm text-gray-700 hover:bg-gray-50">Cancel</Link>
                    <button type="submit" :disabled="form.processing" class="px-4 py-2 bg-indigo-600 text-white rounded-md text-sm hover:bg-indigo-700 disabled:opacity-50">
                        {{ form.processing ? 'Saving...' : 'Update Supplier' }}
                    </button>
                </div>
            </form>
        </div>
    </AuthenticatedLayout>
</template>
