<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

const props = defineProps({ inventories: Object });

function statusClass(inv) {
    const q = inv.quantity;
    if (q <= 0) return 'bg-red-100 text-red-800';
    if (q <= inv.min_stock) return 'bg-yellow-100 text-yellow-800';
    return 'bg-green-100 text-green-800';
}

function statusLabel(inv) {
    const q = inv.quantity;
    if (q <= 0) return 'Out of Stock';
    if (q <= inv.min_stock) return 'Low Stock';
    return 'In Stock';
}
</script>

<template>
    <Head title="Inventories" />
    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold text-gray-800">Inventory Overview</h2>
        </template>

        <div class="py-8 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white shadow rounded-lg overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Product</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Supplier</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Qty</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Min / Max</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Location</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <tr v-for="inv in inventories.data" :key="inv.id" class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ inv.product?.name }}</td>
                            <td class="px-6 py-4 text-sm text-gray-500">{{ inv.product?.supplier?.name }}</td>
                            <td class="px-6 py-4 text-sm font-bold text-gray-900">{{ inv.quantity }}</td>
                            <td class="px-6 py-4 text-sm text-gray-500">{{ inv.min_stock }} / {{ inv.max_stock }}</td>
                            <td class="px-6 py-4 text-sm text-gray-500">{{ inv.location || '—' }}</td>
                            <td class="px-6 py-4">
                                <span :class="['px-2 py-1 rounded-full text-xs font-semibold', statusClass(inv)]">
                                    {{ statusLabel(inv) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right text-sm">
                                <Link :href="route('inventories.edit', inv.id)" class="text-yellow-600 hover:text-yellow-900">Update Stock</Link>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
