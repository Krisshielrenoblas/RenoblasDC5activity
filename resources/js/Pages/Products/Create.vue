<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    suppliers: Array,
});

const form = useForm({
    supplier_id: '',
    name: '',
    sku: '',
    description: '',
    price: '',
    category: '',
    is_active: true,
    // Inventory
    quantity: 0,
    min_stock: 10,
    max_stock: 500,
    location: '',
});

function submit() {
    form.post(route('products.store'));
}
</script>

<template>
    <Head title="Create Product" />
    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold text-gray-800">Create Product</h2>
                <Link :href="route('products.index')" class="text-sm text-gray-500 hover:text-gray-700">
                    ← Back to Products
                </Link>
            </div>
        </template>

        <div class="py-8 max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <form @submit.prevent="submit" class="space-y-6">
                <!-- Product Info Card -->
                <div class="bg-white shadow rounded-lg p-6 space-y-4">
                    <h3 class="font-medium text-gray-900 border-b pb-2">Product Information</h3>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Supplier *</label>
                            <select
                                v-model="form.supplier_id"
                                class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            >
                                <option value="">Select a supplier</option>
                                <option v-for="s in suppliers" :key="s.id" :value="s.id">{{ s.name }}</option>
                            </select>
                            <p v-if="form.errors.supplier_id" class="text-red-500 text-xs mt-1">{{ form.errors.supplier_id }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Product Name *</label>
                            <input
                                v-model="form.name"
                                type="text"
                                class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                placeholder="e.g. Mechanical Keyboard"
                            />
                            <p v-if="form.errors.name" class="text-red-500 text-xs mt-1">{{ form.errors.name }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">SKU *</label>
                            <input
                                v-model="form.sku"
                                type="text"
                                class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                placeholder="e.g. KB-MEC-001"
                            />
                            <p v-if="form.errors.sku" class="text-red-500 text-xs mt-1">{{ form.errors.sku }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Price (₱) *</label>
                            <input
                                v-model="form.price"
                                type="number"
                                step="0.01"
                                class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            />
                            <p v-if="form.errors.price" class="text-red-500 text-xs mt-1">{{ form.errors.price }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                            <input
                                v-model="form.category"
                                type="text"
                                class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                placeholder="e.g. Peripherals"
                            />
                        </div>

                        <div class="col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                            <textarea
                                v-model="form.description"
                                rows="3"
                                class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            ></textarea>
                        </div>

                        <div class="col-span-2">
                            <label class="flex items-center space-x-2 cursor-pointer">
                                <input v-model="form.is_active" type="checkbox" class="rounded border-gray-300 text-indigo-600" />
                                <span class="text-sm font-medium text-gray-700">Active (visible in store)</span>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Inventory Card -->
                <div class="bg-white shadow rounded-lg p-6 space-y-4">
                    <h3 class="font-medium text-gray-900 border-b pb-2">Initial Inventory</h3>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Quantity *</label>
                            <input
                                v-model="form.quantity"
                                type="number"
                                min="0"
                                class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            />
                            <p v-if="form.errors.quantity" class="text-red-500 text-xs mt-1">{{ form.errors.quantity }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Storage Location</label>
                            <input
                                v-model="form.location"
                                type="text"
                                placeholder="e.g. Shelf A1"
                                class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Min Stock *</label>
                            <input
                                v-model="form.min_stock"
                                type="number"
                                min="0"
                                class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Max Stock *</label>
                            <input
                                v-model="form.max_stock"
                                type="number"
                                min="1"
                                class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            />
                        </div>
                    </div>
                </div>

                <div class="flex justify-end space-x-3">
                    <Link
                        :href="route('products.index')"
                        class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 text-sm"
                    >Cancel</Link>
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 text-sm disabled:opacity-50"
                    >
                        {{ form.processing ? 'Saving...' : 'Create Product' }}
                    </button>
                </div>
            </form>
        </div>
    </AuthenticatedLayout>
</template>
