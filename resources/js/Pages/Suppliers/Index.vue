<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';

const props = defineProps({
    suppliers: Object,
});

function deleteSupplier(id) {
    if (confirm('Delete this supplier? All related products will be deleted too.')) {
        router.delete(route('suppliers.destroy', id));
    }
}
</script>

<template>
    <Head title="Suppliers" />
    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold text-gray-800">Suppliers</h2>
                <Link :href="route('suppliers.create')" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 text-sm font-medium">
                    + Add Supplier
                </Link>
            </div>
        </template>

        <div class="py-8 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div v-if="$page.props.flash?.success" class="mb-4 p-4 bg-green-100 text-green-800 rounded-md">
                {{ $page.props.flash.success }}
            </div>

            <div class="bg-white shadow rounded-lg overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Supplier</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Contact</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Products</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <tr v-for="supplier in suppliers.data" :key="supplier.id" class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ supplier.name }}</td>
                            <td class="px-6 py-4 text-sm text-gray-500">{{ supplier.contact_person }}</td>
                            <td class="px-6 py-4 text-sm text-gray-500">{{ supplier.email }}</td>
                            <td class="px-6 py-4 text-sm text-gray-500">
                                <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded-full text-xs font-medium">
                                    {{ supplier.products_count }} products
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <span :class="['px-2 py-1 rounded-full text-xs font-semibold', supplier.is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800']">
                                    {{ supplier.is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right text-sm space-x-2">
                                <Link :href="route('suppliers.show', supplier.id)" class="text-indigo-600 hover:text-indigo-900">View</Link>
                                <Link :href="route('suppliers.edit', supplier.id)" class="text-yellow-600 hover:text-yellow-900">Edit</Link>
                                <button @click="deleteSupplier(supplier.id)" class="text-red-600 hover:text-red-900">Delete</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="mt-4 flex justify-between text-sm text-gray-600">
                <span>Total: {{ suppliers.total }} suppliers</span>
                <div class="flex space-x-2">
                    <Link v-if="suppliers.prev_page_url" :href="suppliers.prev_page_url" class="px-3 py-1 border rounded hover:bg-gray-100">Prev</Link>
                    <span class="px-3 py-1">Page {{ suppliers.current_page }} of {{ suppliers.last_page }}</span>
                    <Link v-if="suppliers.next_page_url" :href="suppliers.next_page_url" class="px-3 py-1 border rounded hover:bg-gray-100">Next</Link>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
