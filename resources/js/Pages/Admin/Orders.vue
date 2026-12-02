<script setup>
import { ref } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import { Search, FileDown, Printer, X } from 'lucide-vue-next';
import AdminLayout from '../../Layouts/AdminLayout.vue';
import { formatRupiah } from '../../utils/format';

const props = defineProps({
    orders: Array,
    filters: Object,
});

const search = ref(props.filters?.search || '');
const status = ref(props.filters?.status || 'all');
const startDate = ref(props.filters?.start_date || '');
const endDate = ref(props.filters?.end_date || '');
const detailOrder = ref(null);

const applyFilters = () => {
    router.get(
        '/admin/pesanan',
        {
            search: search.value,
            status: status.value,
            start_date: startDate.value,
            end_date: endDate.value,
        },
        { preserveState: true }
    );
};

const updateStatus = (order, newStatus) => {
    if (newStatus === 'cancelled' && !confirm(`Batalkan transaksi ${order.order_code}? Stok barang akan dikembalikan.`)) {
        return;
    }
    router.patch(`/admin/pesanan/${order.id}/status`, { status: newStatus }, { preserveScroll: true });
};

const statusOptions = [
    { value: 'pending', label: 'Menunggu Pembayaran' },
    { value: 'confirmed', label: 'Diproses' },
    { value: 'completed', label: 'Selesai' },
    { value: 'cancelled', label: 'Dibatalkan' },
];
</script>

<template>
    <Head title="Riwayat Transaksi" />

    <AdminLayout>
        <template #title>Riwayat Transaksi Penjualan</template>

        <!-- Filter Bar -->
        <form @submit.prevent="applyFilters" class="bg-white dark:bg-stone-900 rounded-2xl border border-stone-200 dark:border-stone-800 p-4 flex flex-wrap items-center gap-3 print:hidden">
            <div class="relative flex-1 min-w-[200px]">
                <Search class="w-4 h-4 text-stone-400 absolute left-3 top-1/2 -translate-y-1/2" />
                <input v-model="search" type="text" placeholder="Cari nomor transaksi atau nama pelanggan..." class="w-full pl-9 pr-3 py-2 rounded-xl border border-stone-300 dark:border-stone-700 bg-white dark:bg-stone-800 text-xs" />
            </div>
            <select v-model="status" class="px-3 py-2 rounded-xl border border-stone-300 dark:border-stone-700 bg-white dark:bg-stone-800 text-xs">
                <option value="all">Semua Status</option>
                <option v-for="s in statusOptions" :key="s.value" :value="s.value">{{ s.label }}</option>
            </select>
            <input v-model="startDate" type="date" class="px-3 py-2 rounded-xl border border-stone-300 dark:border-stone-700 bg-white dark:bg-stone-800 text-xs" />
            <input v-model="endDate" type="date" class="px-3 py-2 rounded-xl border border-stone-300 dark:border-stone-700 bg-white dark:bg-stone-800 text-xs" />
            <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-700 text-white text-xs font-bold cursor-pointer">
                Filter
            </button>
        </form>

        <div v-if="orders.length === 0" class="bg-white dark:bg-stone-900 rounded-2xl border border-stone-200 dark:border-stone-800 p-10 text-center text-stone-500 text-sm">
            Belum ada transaksi yang sesuai filter.
        </div>

        <div v-else class="space-y-3 print:hidden">
            <div
                v-for="order in orders"
                :key="order.id"
                class="bg-white dark:bg-stone-900 rounded-2xl border border-stone-200 dark:border-stone-800 p-5 shadow-xs space-y-3"
            >
                <div class="flex flex-wrap items-center justify-between gap-3 pb-3 border-b border-stone-100 dark:border-stone-800">
                    <div>
                        <span class="font-mono font-extrabold text-sm">{{ order.order_code }}</span>
                        <span class="mx-2 text-stone-300">|</span>
                        <span class="font-bold text-sm">{{ order.customer_name || 'Pelanggan Umum' }}</span>
                        <span class="text-xs text-stone-500 ml-2">
                            {{ new Date(order.created_at).toLocaleString('id-ID') }} &bull; {{ (order.payment_method || 'cash').toUpperCase() }}
                        </span>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        <span class="font-extrabold text-emerald-700 dark:text-emerald-400 text-sm mr-2">
                            {{ formatRupiah(order.total_amount) }}
                        </span>
                        <select
                            :value="order.status"
                            @change="(e) => updateStatus(order, e.target.value)"
                            class="px-3 py-1.5 rounded-xl border border-stone-300 dark:border-stone-700 bg-stone-50 dark:bg-stone-800 text-xs font-bold cursor-pointer"
                        >
                            <option v-for="opt in statusOptions" :key="opt.value" :value="opt.value">{{ opt.label }}</option>
                        </select>
                        <button
                            type="button"
                            @click="detailOrder = order"
                            class="px-3 py-1.5 rounded-xl bg-stone-100 dark:bg-stone-800 text-xs font-bold cursor-pointer"
                        >
                            Detail &amp; Cetak
                        </button>
                        <a
                            :href="`/admin/pesanan/${order.id}/struk-pdf`"
                            class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-emerald-700 text-white text-xs font-bold"
                        >
                            <FileDown class="w-3.5 h-3.5" />
                            PDF
                        </a>
                    </div>
                </div>

                <div class="bg-stone-50 dark:bg-stone-800/50 rounded-xl p-3 space-y-1 text-xs">
                    <div v-for="item in order.items" :key="item.id" class="flex justify-between">
                        <span><strong>{{ item.quantity }}x</strong> {{ item.product_name }} ({{ item.unit }}) @ {{ formatRupiah(item.unit_price) }}</span>
                        <span class="font-bold">{{ formatRupiah(item.subtotal) }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Detail / Cetak Ulang Struk -->
        <div v-if="detailOrder" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-stone-950/60 print:static print:bg-white print:p-0">
            <div class="bg-white text-stone-900 rounded-3xl max-w-sm w-full p-6 space-y-4 shadow-2xl print:shadow-none">
                <div class="flex items-center justify-between print:hidden">
                    <h3 class="font-extrabold">Struk Transaksi</h3>
                    <button type="button" @click="detailOrder = null" class="text-stone-400 hover:text-stone-700 cursor-pointer">
                        <X class="w-5 h-5" />
                    </button>
                </div>
                <div class="border border-dashed border-stone-300 rounded-2xl p-4 text-xs font-mono space-y-2">
                    <div class="text-center border-b border-dashed border-stone-300 pb-2">
                        <div class="font-extrabold text-sm">NAIKOMZET &bull; TOKO FIRMAN</div>
                        <div class="font-bold">{{ detailOrder.order_code }}</div>
                        <div class="text-[10px] text-stone-500">{{ new Date(detailOrder.created_at).toLocaleString('id-ID') }}</div>
                    </div>
                    <div>Pelanggan: {{ detailOrder.customer_name || 'Pelanggan Umum' }}</div>
                    <div>Metode: {{ (detailOrder.payment_method || 'cash').toUpperCase() }}</div>
                    <div class="border-t border-b border-dashed border-stone-300 py-2 space-y-1">
                        <div v-for="it in detailOrder.items" :key="it.id" class="flex justify-between">
                            <span>{{ it.quantity }}x {{ it.product_name }}</span>
                            <span>{{ formatRupiah(it.subtotal) }}</span>
                        </div>
                    </div>
                    <div class="flex justify-between font-bold text-sm">
                        <span>TOTAL</span>
                        <span>{{ formatRupiah(detailOrder.total_amount) }}</span>
                    </div>
                </div>
                <div class="flex gap-2 print:hidden">
                    <button type="button" @click="window.print()" class="flex-1 inline-flex items-center justify-center gap-1.5 py-2.5 rounded-xl bg-emerald-700 text-white text-xs font-bold cursor-pointer">
                        <Printer class="w-4 h-4" />
                        Cetak Ulang
                    </button>
                    <a :href="`/admin/pesanan/${detailOrder.id}/struk-pdf`" class="flex-1 inline-flex items-center justify-center gap-1.5 py-2.5 rounded-xl bg-stone-900 text-white text-xs font-bold">
                        <FileDown class="w-4 h-4" />
                        Unduh PDF
                    </a>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
