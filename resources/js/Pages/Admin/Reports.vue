<script setup>
import { ref, computed } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import { Download, Printer, Banknote, ShoppingBag, Package, TrendingUp, Wallet } from 'lucide-vue-next';
import AdminLayout from '../../Layouts/AdminLayout.vue';
import { formatRupiah } from '../../utils/format';

const props = defineProps({
    filters: Object,
    summary: Object,
    chartSeries: Array,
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
    router.get('/admin/laporan', { period: 'custom', start_date: startDate.value, end_date: endDate.value }, { preserveState: true });
};

const maxChart = computed(() => Math.max(...(props.chartSeries || []).map((c) => c.revenue), 1));
const printReport = () => window.print();
</script>

<template>
    <Head title="Laporan Pendapatan & Keuntungan" />

    <AdminLayout>
        <template #title>Laporan Pendapatan &amp; Keuntungan</template>

        <!-- Filter & Export Bar -->
        <div class="bg-white dark:bg-stone-900 rounded-2xl border border-stone-200 dark:border-stone-800 p-4 flex flex-wrap items-center justify-between gap-4 print:hidden">
            <div class="flex flex-wrap gap-1.5">
                <button
                    v-for="tab in [
                        { key: 'daily', label: 'Harian' },
                        { key: 'weekly', label: 'Mingguan' },
                        { key: 'monthly', label: 'Bulanan' },
                        { key: 'yearly', label: 'Tahunan' },
                    ]"
                    :key="tab.key"
                    type="button"
                    @click="applyPeriod(tab.key)"
                    :class="period === tab.key ? 'bg-emerald-700 text-white' : 'bg-stone-100 dark:bg-stone-800 text-stone-700 dark:text-stone-300'"
                    class="px-3.5 py-2 rounded-xl text-xs font-bold cursor-pointer"
                >
                    {{ tab.label }}
                </button>
            </div>

            <form @submit.prevent="applyCustomRange" class="flex flex-wrap items-center gap-2 text-xs">
                <input v-model="startDate" type="date" class="px-2.5 py-1.5 rounded-lg border border-stone-300 dark:border-stone-700 bg-white dark:bg-stone-800" />
                <span class="text-stone-400">s/d</span>
                <input v-model="endDate" type="date" class="px-2.5 py-1.5 rounded-lg border border-stone-300 dark:border-stone-700 bg-white dark:bg-stone-800" />
                <button type="submit" class="px-3 py-1.5 rounded-lg bg-stone-800 text-white font-bold cursor-pointer">Terapkan</button>
            </form>

            <div class="flex items-center gap-2">
                <a :href="`/admin/laporan/export?period=${period}&start_date=${startDate}&end_date=${endDate}`" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold">
                    <Download class="w-4 h-4" /> Export CSV
                </a>
                <button type="button" @click="printReport" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-stone-900 text-white text-xs font-bold cursor-pointer">
                    <Printer class="w-4 h-4" /> Cetak
                </button>
            </div>
        </div>

        <!-- Pemisahan Jelas: Omzet, Modal, Keuntungan Kotor, Pengeluaran, Keuntungan Bersih -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
            <div class="bg-white dark:bg-stone-900 rounded-2xl p-4 border border-stone-200 dark:border-stone-800">
                <div class="text-xs font-semibold text-stone-500">Total Omzet (Penjualan)</div>
                <div class="text-xl font-extrabold text-stone-900 dark:text-white mt-1">{{ formatRupiah(summary.total_revenue) }}</div>
                <div class="text-[11px] text-stone-400 mt-1">{{ summary.total_orders }} transaksi &bull; {{ summary.total_items_sold }} item</div>
            </div>
            <div class="bg-white dark:bg-stone-900 rounded-2xl p-4 border border-stone-200 dark:border-stone-800">
                <div class="text-xs font-semibold text-stone-500">Total Modal Barang (HPP)</div>
                <div class="text-xl font-extrabold text-stone-700 dark:text-stone-300 mt-1">{{ formatRupiah(summary.total_cost) }}</div>
                <div class="text-[11px] text-stone-400 mt-1">Berdasarkan harga modal</div>
            </div>
            <div class="bg-white dark:bg-stone-900 rounded-2xl p-4 border border-stone-200 dark:border-stone-800">
                <div class="text-xs font-semibold text-stone-500">Keuntungan Kotor</div>
                <div class="text-xl font-extrabold text-amber-600 mt-1">{{ formatRupiah(summary.gross_profit) }}</div>
                <div class="text-[11px] text-stone-400 mt-1">Omzet - Modal Barang</div>
            </div>
            <div class="bg-white dark:bg-stone-900 rounded-2xl p-4 border border-stone-200 dark:border-stone-800">
                <div class="text-xs font-semibold text-stone-500">Pengeluaran Operasional</div>
                <div class="text-xl font-extrabold text-rose-600 mt-1">-{{ formatRupiah(summary.operational_expense) }}</div>
                <div class="text-[11px] text-stone-400 mt-1">Dari catatan Kas Keluar</div>
            </div>
            <div class="bg-emerald-700 text-white rounded-2xl p-4 shadow-sm">
                <div class="text-xs font-semibold text-emerald-100">Keuntungan Bersih</div>
                <div class="text-xl font-extrabold mt-1">{{ formatRupiah(summary.net_profit) }}</div>
                <div class="text-[11px] text-emerald-200 mt-1">Rata-rata/trx: {{ formatRupiah(summary.avg_order_value) }}</div>
            </div>
        </div>

        <!-- Grafik Pendapatan dalam Periode -->
        <div v-if="chartSeries.length > 0" class="bg-white dark:bg-stone-900 rounded-2xl border border-stone-200 dark:border-stone-800 p-5">
            <h2 class="font-bold text-sm mb-4">Grafik Omzet Periode ({{ startDate }} s/d {{ endDate }})</h2>
            <div class="h-44 flex items-end gap-3 pt-4 pb-2 border-b border-stone-200 dark:border-stone-800 overflow-x-auto">
                <div v-for="(c, i) in chartSeries" :key="i" class="flex-1 min-w-[44px] h-full flex flex-col items-center justify-end">
                    <div class="w-full flex items-end justify-center flex-1">
                        <div class="w-full max-w-[36px] bg-emerald-600 rounded-t-lg" :style="{ height: Math.max(8, Math.round((c.revenue / maxChart) * 100)) + '%' }"></div>
                    </div>
                    <span class="text-[10px] text-stone-500 mt-1.5">{{ c.label }}</span>
                </div>
            </div>
        </div>

        <!-- Top Products -->
        <div class="bg-white dark:bg-stone-900 rounded-2xl border border-stone-200 dark:border-stone-800 p-5 overflow-x-auto">
            <h2 class="font-bold text-sm mb-3">Produk Terlaris &amp; Kontribusi Keuntungan</h2>
            <div v-if="topProducts.length === 0" class="text-sm text-stone-500 py-4">Belum ada penjualan pada periode ini.</div>
            <table v-else class="w-full text-left text-xs sm:text-sm">
                <thead class="border-b border-stone-200 dark:border-stone-800 text-xs uppercase text-stone-500">
                    <tr>
                        <th class="py-2">Produk</th>
                        <th class="py-2">Terjual</th>
                        <th class="py-2 text-right">Omzet</th>
                        <th class="py-2 text-right">Keuntungan Kotor</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100 dark:divide-stone-800">
                    <tr v-for="tp in topProducts" :key="tp.product_name">
                        <td class="py-2.5 font-semibold">{{ tp.product_name }}</td>
                        <td class="py-2.5 text-stone-500">{{ tp.total_qty }} ({{ tp.unit }})</td>
                        <td class="py-2.5 text-right font-bold">{{ formatRupiah(tp.total_revenue) }}</td>
                        <td class="py-2.5 text-right font-bold text-emerald-700 dark:text-emerald-400">{{ formatRupiah(tp.total_profit) }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </AdminLayout>
</template>
