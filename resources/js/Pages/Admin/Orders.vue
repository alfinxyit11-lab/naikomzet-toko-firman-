<script setup>
import { Head, router } from '@inertiajs/vue3';
import AdminLayout from '../../Layouts/AdminLayout.vue';
import { formatRupiah } from '../../composables/useCart';

defineProps({
    orders: Array,
});

const statusOptions = [
    { value: 'pending', label: 'Menunggu Konfirmasi' },
    { value: 'confirmed', label: 'Dikonfirmasi' },
    { value: 'ready', label: 'Siap Diambil / Diantar' },
    { value: 'completed', label: 'Selesai' },
    { value: 'cancelled', label: 'Dibatalkan' },
];

const updateStatus = (order, newStatus) => {
    router.patch(`/admin/pesanan/${order.id}/status`, { status: newStatus }, { preserveScroll: true });
};
</script>

<template>
    <Head title="Kelola Pesanan" />

    <AdminLayout>
        <template #title>Daftar Pesanan Masuk</template>

        <div v-if="orders.length === 0" class="bg-white rounded-2xl border border-stone-200 p-10 text-center text-stone-500">
            Belum ada pesanan yang masuk.
        </div>

        <div v-else class="space-y-4">
            <div
                v-for="order in orders"
                :key="order.id"
                class="bg-white rounded-2xl border border-stone-200 p-5 shadow-xs space-y-4"
            >
                <div class="flex flex-wrap items-center justify-between gap-3 pb-3 border-b border-stone-100">
                    <div>
                        <span class="font-mono font-extrabold text-base text-stone-900">{{ order.order_code }}</span>
                        <span class="mx-2 text-stone-300">|</span>
                        <span class="font-bold text-stone-800">{{ order.customer_name }}</span>
                        <span class="text-xs text-stone-500 ml-2">({{ order.customer_phone }})</span>
                    </div>

                    <div class="flex items-center gap-3">
                        <span class="font-extrabold text-emerald-700">{{ formatRupiah(order.total_amount) }}</span>
                        <select
                            :value="order.status"
                            @change="(e) => updateStatus(order, e.target.value)"
                            class="px-3 py-1.5 rounded-xl border border-stone-300 text-xs font-bold bg-stone-50 cursor-pointer"
                        >
                            <option v-for="opt in statusOptions" :key="opt.value" :value="opt.value">
                                {{ opt.label }}
                            </option>
                        </select>
                    </div>
                </div>

                <div class="text-xs text-stone-600 flex flex-wrap gap-4">
                    <span>
                        <strong>Metode:</strong>
                        {{ order.delivery_method === 'pickup' ? 'Ambil di Toko' : 'Antar ke Alamat' }}
                    </span>
                    <span><strong>Alamat:</strong> {{ order.customer_address }}</span>
                    <span v-if="order.notes"><strong>Catatan:</strong> {{ order.notes }}</span>
                </div>

                <div class="bg-stone-50 rounded-xl p-3 space-y-1.5">
                    <div v-for="item in order.items" :key="item.id" class="flex justify-between text-xs">
                        <span>
                            <strong>{{ item.quantity }}x</strong> {{ item.product_name }} ({{ item.unit }}) @ {{ formatRupiah(item.unit_price) }}
                        </span>
                        <span class="font-bold">{{ formatRupiah(item.subtotal) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
