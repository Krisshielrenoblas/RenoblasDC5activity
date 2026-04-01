<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({
    products: Object,
    flash: Object,
});

function deleteProduct(id) {
    if (confirm('Are you sure you want to delete this product?')) {
        router.delete(route('products.destroy', id));
    }
}

function stockBadgeClass(inventory) {
    if (!inventory) return 'badge-secondary';
    const qty = inventory.quantity;
    if (qty <= 0) return 'badge-danger';
    if (qty <= inventory.min_stock) return 'badge-warning';
    return 'badge-success';
}

function stockLabel(inventory) {
    if (!inventory) return 'No Inventory';
    const qty = inventory.quantity;
    if (qty <= 0) return 'Out of Stock';
    if (qty <= inventory.min_stock) return 'Low Stock';
    return 'In Stock';
}
</script>

<template>
    <Head title="Products" />
    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold text-gray-800">Products</h2>
                <Link
                    :href="route('products.create')"
                    class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 text-sm font-medium"
                >
                    + Add Product
                </Link>
            </div>
        </template>

        <div class="py-8 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Flash Message -->
            <div
                v-if="$page.props.flash?.success"
                class="mb-4 p-4 bg-green-100 text-green-800 rounded-md"
            >
                {{ $page.props.flash.success }}
            </div>

            <!-- Table -->
            <div class="bg-white shadow rounded-lg overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Product</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">SKU</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Supplier</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Price</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Stock</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <tr v-for="product in products.data" :key="product.id" class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">{{ product.name }}</div>
                                <div class="text-xs text-gray-500">{{ product.category }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ product.sku }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ product.supplier?.name }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-medium">
                                ₱{{ Number(product.price).toLocaleString('en-PH', { minimumFractionDigits: 2 }) }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ product.inventory?.quantity ?? '—' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span
                                    :class="[
                                        'px-2 py-1 rounded-full text-xs font-semibold',
                                        product.is_active
                                            ? 'bg-green-100 text-green-800'
                                            : 'bg-red-100 text-red-800'
                                    ]"
                                >
                                    {{ product.is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                                <Link
                                    :href="route('products.show', product.id)"
                                    class="text-indigo-600 hover:text-indigo-900"
                                >View</Link>
                                <Link
                                    :href="route('products.edit', product.id)"
                                    class="text-yellow-600 hover:text-yellow-900"
                                >Edit</Link>
                                <button
                                    @click="deleteProduct(product.id)"
                                    class="text-red-600 hover:text-red-900"
                                >Delete</button>
                            </td>
                        </tr>
                        <tr v-if="products.data.length === 0">
                            <td colspan="7" class="px-6 py-10 text-center text-gray-400 text-sm">
                                No products found.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="mt-4 flex items-center justify-between text-sm text-gray-600">
                <span>Total: {{ products.total }} products</span>
                <div class="flex space-x-2">
                    <Link
                        v-if="products.prev_page_url"
                        :href="products.prev_page_url"
                        class="px-3 py-1 border rounded hover:bg-gray-100"
                    >Prev</Link>
                    <span class="px-3 py-1">Page {{ products.current_page }} of {{ products.last_page }}</span>
                    <Link
                        v-if="products.next_page_url"
                        :href="products.next_page_url"
                        class="px-3 py-1 border rounded hover:bg-gray-100"
                    >Next</Link>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
