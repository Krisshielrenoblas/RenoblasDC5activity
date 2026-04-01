<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';

const props = defineProps({
    product: Object,
});

function deleteProduct() {
    if (confirm('Delete this product? This cannot be undone.')) {
        router.delete(route('products.destroy', props.product.id));
    }
}
</script>

<template>
    <Head :title="product.name" />
    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold text-gray-800">{{ product.name }}</h2>
                <Link :href="route('products.index')" class="text-sm text-gray-500 hover:text-gray-700">
                    ← Back to Products
                </Link>
            </div>
        </template>

        <div class="py-8 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <!-- Product Details -->
            <div class="bg-white shadow rounded-lg p-6">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">{{ product.name }}</h3>
                        <p class="text-gray-500 text-sm">SKU: {{ product.sku }}</p>
                    </div>
                    <span :class="['px-3 py-1 rounded-full text-sm font-medium', product.is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800']">
                        {{ product.is_active ? 'Active' : 'Inactive' }}
                    </span>
                </div>

                <dl class="grid grid-cols-2 gap-x-6 gap-y-3 text-sm">
                    <div>
                        <dt class="text-gray-500 font-medium">Supplier</dt>
                        <dd class="text-gray-900">{{ product.supplier?.name }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500 font-medium">Category</dt>
                        <dd class="text-gray-900">{{ product.category || '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500 font-medium">Price</dt>
                        <dd class="text-gray-900 text-lg font-bold">
                            ₱{{ Number(product.price).toLocaleString('en-PH', { minimumFractionDigits: 2 }) }}
                        </dd>
                    </div>
                    <div class="col-span-2">
                        <dt class="text-gray-500 font-medium">Description</dt>
                        <dd class="text-gray-900">{{ product.description || 'No description available.' }}</dd>
                    </div>
                </dl>
            </div>

            <!-- Inventory -->
            <div class="bg-white shadow rounded-lg p-6" v-if="product.inventory">
                <h3 class="font-medium text-gray-900 border-b pb-2 mb-4">Inventory</h3>
                <dl class="grid grid-cols-3 gap-4 text-sm">
                    <div class="bg-blue-50 rounded-lg p-4 text-center">
                        <dt class="text-blue-600 font-medium">Current Stock</dt>
                        <dd class="text-3xl font-bold text-blue-900 mt-1">{{ product.inventory.quantity }}</dd>
                    </div>
                    <div class="bg-yellow-50 rounded-lg p-4 text-center">
                        <dt class="text-yellow-600 font-medium">Min / Max</dt>
                        <dd class="text-xl font-bold text-yellow-900 mt-1">
                            {{ product.inventory.min_stock }} / {{ product.inventory.max_stock }}
                        </dd>
                    </div>
                    <div class="bg-gray-50 rounded-lg p-4 text-center">
                        <dt class="text-gray-600 font-medium">Location</dt>
                        <dd class="text-lg font-bold text-gray-900 mt-1">{{ product.inventory.location || '—' }}</dd>
                    </div>
                </dl>
            </div>

            <!-- Actions -->
            <div class="flex space-x-3">
                <Link
                    :href="route('products.edit', product.id)"
                    class="px-4 py-2 bg-yellow-500 text-white rounded-md hover:bg-yellow-600 text-sm"
                >Edit Product</Link>
                <button
                    @click="deleteProduct"
                    class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 text-sm"
                >Delete Product</button>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
