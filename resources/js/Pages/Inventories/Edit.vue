<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({ inventory: Object });

const form = useForm({
    quantity:          props.inventory.quantity,
    min_stock:         props.inventory.min_stock,
    max_stock:         props.inventory.max_stock,
    location:          props.inventory.location ?? '',
    last_restocked_at: props.inventory.last_restocked_at ?? '',
});

function submit() {
    form.put(route('inventories.update', props.inventory.id));
}
</script>

<template>
    <Head title="Update Inventory" />
    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold text-gray-800">
                    Update Stock — {{ inventory.product?.name }}
                </h2>
                <Link :href="route('inventories.index')" class="text-sm text-gray-500 hover:text-gray-700">← Back</Link>
            </div>
        </template>

        <div class="py-8 max-w-xl mx-auto px-4 sm:px-6 lg:px-8">
            <form @submit.prevent="submit" class="bg-white shadow rounded-lg p-6 space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Quantity *</label>
                    <input v-model="form.quantity" type="number" min="0" class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Min Stock *</label>
                    <input v-model="form.min_stock" type="number" min="0" class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Max Stock *</label>
                    <input v-model="form.max_stock" type="number" min="1" class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Location</label>
                    <input v-model="form.location" type="text" class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Last Restocked At</label>
                    <input v-model="form.last_restocked_at" type="datetime-local" class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
                </div>

                <div class="flex justify-end space-x-3 pt-2">
                    <Link :href="route('inventories.index')" class="px-4 py-2 border rounded-md text-sm text-gray-700 hover:bg-gray-50">Cancel</Link>
                    <button type="submit" :disabled="form.processing" class="px-4 py-2 bg-indigo-600 text-white rounded-md text-sm hover:bg-indigo-700 disabled:opacity-50">
                        {{ form.processing ? 'Saving...' : 'Update Inventory' }}
                    </button>
                </div>
            </form>
        </div>
    </AuthenticatedLayout>
</template>
