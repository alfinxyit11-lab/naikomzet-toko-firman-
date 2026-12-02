<script setup>
import { ref } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import { Download, Printer, Banknote, ShoppingBag, Package, TrendingUp } from 'lucide-vue-next';
import AdminLayout from '../../Layouts/AdminLayout.vue';
import { formatRupiah } from '../../composables/useCart';

const props = defineProps({
    filters: Object,
    summary: Object,
    topProducts: Array,
    orders: Array,
});

const period = ref(props.filters?.period || 'monthly');
const startDate = ref(props.filters?.start_date || '');
const endDate = ref(props.filters?.end_date || '');

const applyPeriod = (p) => {
    period.value = p;
    router.get('/admin/laporan', { period: p }, { preserveState: true });
};

const applyCustomRange = () => {
    router.get(
        '/admin/laporan',
        { period: 'custom', start_date: startDate.value, end_date: endDate.value },
        { preserveState: true }
    );
};

const printReport = () => window.print();
</script>

<template>
    <Head title="Laporan Pendapatan" />

    <AdminLayout>
        <template #title>Laporan Pendapatan Toko Firman</template>

        <!-- Filter & Export Bar -->
        <div class="bg-white rounded-2xl border border-stone-200 p-4 flex flex-wrap items-center justify-between gap-4 print:hidden">
            <div class="flex flex-wrap gap-1.5">
                <button
                    v-for="tab in [
                        { key: 'daily', label: 'Hari Ini' },
                        { key: 'weekly', label: 'Minggu Ini' },
                        { key: 'monthly', label: 'Bulan Ini' },
                        { key: 'yearly', label: 'Tahun Ini' },
                    ]"
                    :key="tab.key"
                    type="button"
                    @click="applyPeriod(tab.key)"
                    :class="period === tab.key ? 'bg-emerald-700 text-white' : 'bg-stone-100 text-stone-700'"
                    class="px-3.5 py-2 rounded-xl text-xs font-bold cursor-pointer"
                >
                    {{ tab.label }}
                </button>
            </div>

            <form @submit.prevent="applyCustomRange" class="flex flex-wrap items-center gap-2 text-xs">
                <input v-model="startDate" type="date" class="px-2.5 py-1.5 rounded-lg border border-stone-300" />
                <span class="text-stone-400">s/d</span>
                <input v-model="endDate" type="date" class="px-2.5 py-1.5 rounded-lg border border-stone-300" />
                <button type="submit" class="px-3 py-1.5 rounded-lg bg-stone-800 text-white font-bold cursor-pointer">
                    Terapkan
                </button>
            </form>

            <div class="flex items-center gap-2">
                <a
                    :href="`/admin/laporan/export?period=${period}&start_date=${startDate}&end_date=${endDate}`"
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold"
                >
                    <Download class="w-4 h-4" />
                    Export CSV
                </a>
                <button
                    type="button"
                    @click="printReport"
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-stone-900 text-white text-xs font-bold cursor-pointer"
                >
                    <Printer class="w-4 h-4" />
                    Cetak
                </button>
            </div>
        </div>

        <!-- Summary KPI -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white rounded-2xl p-5 border border-stone-200">
                <div class="flex justify-between text-xs font-semibold text-stone-500">
                    <span>Total Pendapatan</span>
                    <Banknote class="w-4 h-4 text-emerald-600" />
                </div>
                <div class="text-2xl font-extrabold text-emerald-700 mt-2">{{ formatRupiah(summary.total_revenue) }}</div>
            </div>

            <div class="bg-white rounded-2xl p-5 border border-stone-200">
                <div class="flex justify-between text-xs font-semibold text-stone-500">
                    <span>Jumlah Transaksi</span>
                    <ShoppingBag class="w-4 h-4 text-sky-600" />
                </div>
                <div class="text-2xl font-extrabold text-stone-900 mt-2">{{ summary.total_orders }}</div>
            </div>

            <div class="bg-white rounded-2xl p-5 border border-stone-200">
                <div class="flex justify-between text-xs font-semibold text-stone-500">
                    <span>Total Barang Terjual</span>
                    <Package class="w-4 h-4 text-amber-600" />
                </div>
                <div class="text-2xl font-extrabold text-stone-900 mt-2">{{ summary.total_items_sold }}</div>
            </div>

            <div class="bg-white rounded-2xl p-5 border border-stone-200">
                <div class="flex justify-between text-xs font-semibold text-stone-500">
                    <span>Rata-rata Transaksi</span>
                    <TrendingUp class="w-4 h-4 text-indigo-600" />
                </div>
                <div class="text-2xl font-extrabold text-stone-900 mt-2">{{ formatRupiah(summary.avg_order_value) }}</div>
            </div>
        </div>

        <!-- Top Products -->
        <div class="bg-white rounded-2xl border border-stone-200 p-5">
            <h2 class="font-bold text-stone-900 mb-3">Produk Terlaris Periode Ini</h2>
            <div v-if="topProducts.length === 0" class="text-sm text-stone-500 py-4">Belum ada penjualan pada periode ini.</div>
            <table v-else class="w-full text-left text-sm">
                <thead class="border-b border-stone-200 text-xs uppercase text-stone-500">
                    <tr>
                        <th class="py-2">Produk</th>
                        <th class="py-2">Terjual</th>
                        <th class="py-2 text-right">Pendapatan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    <tr v-for="tp in topProducts" :key="tp.product_name">
                        <td class="py-2.5 font-semibold text-stone-900">{{ tp.product_name }}</td>
                        <td class="py-2.5 text-stone-600">{{ tp.total_qty }} ({{ tp.unit }})</td>
                        <td class="py-2.5 text-right font-bold text-emerald-700">{{ formatRupiah(tp.total_revenue) }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Transaction List -->
        <div class="bg-white rounded-2xl border border-stone-200 p-5 overflow-x-auto">
            <h2 class="font-bold text-stone-900 mb-3">Rincian Transaksi ({{ startDate }} s/d {{ endDate }})</h2>
            <div v-if="orders.length === 0" class="text-sm text-stone-500 py-4">Tidak ada transaksi pada rentang tanggal ini.</div>
            <table v-else class="w-full text-left text-xs sm:text-sm">
                <thead class="border-b border-stone-200 text-xs uppercase text-stone-500">
                    <tr>
                        <th class="py-2">Kode</th>
                        <th class="py-2">Pelanggan</th>
                        <th class="py-2">Status</th>
                        <th class="py-2 text-right">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    <tr v-for="o in orders" :key="o.id">
                        <td class="py-2.5 font-mono font-bold text-stone-800">{{ o.order_code }}</td>
                        <td class="py-2.5">{{ o.customer_name }}</td>
                        <td class="py-2.5 uppercase text-xs font-semibold">{{ o.status }}</td>
                        <td class="py-2.5 text-right font-bold text-emerald-700">{{ formatRupiah(o.total_amount) }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </AdminLayout>
</template>
