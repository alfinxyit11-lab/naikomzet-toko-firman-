<script setup>
import { ref, computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import {
    Package,
    ClipboardList,
    Banknote,
    AlertTriangle,
    TrendingUp,
    Flame,
    ArrowDownCircle,
    ArrowUpCircle,
    XOctagon,
} from 'lucide-vue-next';
import AdminLayout from '../../Layouts/AdminLayout.vue';
import { formatRupiah } from '../../utils/format';

const props = defineProps({
    stats: Object,
    lowStockProducts: Array,
    outOfStockProducts: Array,
    topProducts: Array,
    recentOrders: Array,
    recentStockMovements: Array,
    revenueCharts: Object,
});

const chartPeriod = ref('daily');
const periodTabs = [
    { key: 'daily', label: 'Harian (7 Hari)' },
    { key: 'weekly', label: 'Mingguan (8 Minggu)' },
    { key: 'monthly', label: 'Bulanan (12 Bulan)' },
];

const activeSeries = computed(() => props.revenueCharts?.[chartPeriod.value] || []);
const maxRevenue = computed(() => {
    const max = Math.max(...activeSeries.value.map((d) => d.revenue), 0);
    return max > 0 ? max : 1;
});
const periodTotal = computed(() =>
    activeSeries.value.reduce((sum, item) => sum + item.revenue, 0)
);
const periodOrders = computed(() =>
    activeSeries.value.reduce((sum, item) => sum + item.orders, 0)
);

const statusColors = {
    pending: 'bg-amber-100 text-amber-800 dark:bg-amber-950 dark:text-amber-300',
    confirmed: 'bg-sky-100 text-sky-800 dark:bg-sky-950 dark:text-sky-300',
    completed: 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300',
    cancelled: 'bg-rose-100 text-rose-800 dark:bg-rose-950 dark:text-rose-300',
};
</script>

<template>
    <Head title="Dashboard" />

    <AdminLayout>
        <template #title>Dashboard NaikOmzet &bull; Toko Firman</template>

        <!-- 4 KPI Utama -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white dark:bg-stone-900 rounded-2xl p-5 border border-stone-200 dark:border-stone-800 shadow-xs">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-stone-500 dark:text-stone-400">Omzet Hari Ini</span>
                    <Banknote class="w-5 h-5 text-emerald-600" />
                </div>
                <div class="text-2xl font-extrabold text-emerald-700 dark:text-emerald-400 mt-2">
                    {{ formatRupiah(stats.today_revenue) }}
                </div>
                <div class="text-xs text-stone-500 mt-1">Total semua: {{ formatRupiah(stats.total_revenue) }}</div>
            </div>

            <div class="bg-white dark:bg-stone-900 rounded-2xl p-5 border border-stone-200 dark:border-stone-800 shadow-xs">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-stone-500 dark:text-stone-400">Keuntungan Hari Ini</span>
                    <TrendingUp class="w-5 h-5 text-amber-500" />
                </div>
                <div class="text-2xl font-extrabold text-stone-900 dark:text-white mt-2">
                    {{ formatRupiah(stats.today_profit) }}
                </div>
                <div class="text-xs text-stone-500 mt-1">Omzet dikurangi harga modal</div>
            </div>

            <div class="bg-white dark:bg-stone-900 rounded-2xl p-5 border border-stone-200 dark:border-stone-800 shadow-xs">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-stone-500 dark:text-stone-400">Jumlah Transaksi</span>
                    <ClipboardList class="w-5 h-5 text-sky-600" />
                </div>
                <div class="text-2xl font-extrabold text-stone-900 dark:text-white mt-2">
                    {{ stats.today_orders }} <span class="text-sm font-semibold text-stone-400">hari ini</span>
                </div>
                <div class="text-xs text-stone-500 mt-1">Total tercatat: {{ stats.total_orders }} transaksi</div>
            </div>

            <div class="bg-white dark:bg-stone-900 rounded-2xl p-5 border border-stone-200 dark:border-stone-800 shadow-xs">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-stone-500 dark:text-stone-400">Jumlah Produk</span>
                    <Package class="w-5 h-5 text-indigo-600" />
                </div>
                <div class="text-2xl font-extrabold text-stone-900 dark:text-white mt-2">{{ stats.total_products }}</div>
                <div class="text-xs text-stone-500 mt-1">
                    <span class="text-amber-600 font-semibold">{{ stats.low_stock_count }} menipis</span> &bull;
                    <span class="text-rose-600 font-semibold">{{ stats.out_of_stock_count }} habis</span>
                </div>
            </div>
        </div>

        <!-- Grafik Pendapatan -->
        <div class="bg-white dark:bg-stone-900 rounded-2xl border border-stone-200 dark:border-stone-800 p-6 shadow-xs">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
                <div>
                    <h2 class="font-extrabold text-stone-900 dark:text-white flex items-center gap-2 text-base">
                        <TrendingUp class="w-5 h-5 text-emerald-600" />
                        Grafik Pendapatan Toko Firman
                    </h2>
                    <p class="text-xs text-stone-500 dark:text-stone-400 mt-0.5">
                        Total periode: <strong class="text-emerald-700 dark:text-emerald-400">{{ formatRupiah(periodTotal) }}</strong> ({{ periodOrders }} transaksi)
                    </p>
                </div>

                <div class="flex flex-wrap gap-1.5 bg-stone-100 dark:bg-stone-800 p-1 rounded-xl">
                    <button
                        v-for="tab in periodTabs"
                        :key="tab.key"
                        type="button"
                        @click="chartPeriod = tab.key"
                        :class="
                            chartPeriod === tab.key
                                ? 'bg-emerald-700 text-white shadow-xs'
                                : 'text-stone-600 dark:text-stone-300 hover:text-stone-900'
                        "
                        class="px-3 py-1.5 rounded-lg text-xs font-bold transition cursor-pointer"
                    >
                        {{ tab.label }}
                    </button>
                </div>
            </div>

            <div class="h-60 flex items-end gap-2 sm:gap-4 pt-8 pb-2 border-b border-stone-200 dark:border-stone-800 overflow-x-auto">
                <div
                    v-for="(item, idx) in activeSeries"
                    :key="idx"
                    class="flex-1 min-w-[44px] h-full flex flex-col items-center justify-end group relative"
                >
                    <div
                        class="opacity-0 group-hover:opacity-100 transition pointer-events-none absolute -top-2 bg-stone-900 text-white text-[11px] rounded-lg px-2.5 py-1.5 whitespace-nowrap z-10 shadow-lg"
                    >
                        <div class="font-bold">{{ formatRupiah(item.revenue) }}</div>
                        <div class="text-stone-300 text-[10px]">{{ item.orders }} transaksi</div>
                    </div>

                    <div class="w-full flex items-end justify-center flex-1">
                        <div
                            :style="{
                                height: item.revenue > 0 ? Math.max(8, Math.round((item.revenue / maxRevenue) * 100)) + '%' : '4px',
                            }"
                            :class="
                                item.revenue > 0
                                    ? 'bg-gradient-to-t from-emerald-700 to-emerald-400 group-hover:from-amber-500 group-hover:to-amber-300'
                                    : 'bg-stone-200 dark:bg-stone-800'
                            "
                            class="w-full max-w-[40px] rounded-t-xl transition-all duration-300"
                        ></div>
                    </div>

                    <span class="mt-2 text-[11px] font-semibold text-stone-600 dark:text-stone-400 text-center truncate max-w-full">
                        {{ item.label }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Baris 2: Produk Terlaris, Stok Menipis, Stok Habis -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Produk Terlaris -->
            <div class="bg-white dark:bg-stone-900 rounded-2xl border border-stone-200 dark:border-stone-800 p-5 shadow-xs">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="font-bold text-stone-900 dark:text-white flex items-center gap-2 text-sm">
                        <Flame class="w-4 h-4 text-amber-500" />
                        Produk Terlaris
                    </h2>
                    <Link href="/admin/analisis-produk" class="text-xs font-bold text-emerald-700 dark:text-emerald-400 hover:underline">
                        Analisis &rarr;
                    </Link>
                </div>
                <div v-if="topProducts.length === 0" class="text-xs text-stone-500 py-6 text-center">
                    Belum ada data penjualan.
                </div>
                <div v-else class="space-y-2.5">
                    <div
                        v-for="(tp, i) in topProducts"
                        :key="tp.product_name"
                        class="flex items-center justify-between p-2.5 rounded-xl bg-stone-50 dark:bg-stone-800/60"
                    >
                        <div class="min-w-0">
                            <div class="font-bold text-xs text-stone-900 dark:text-white truncate">
                                #{{ i + 1 }} {{ tp.product_name }}
                            </div>
                            <div class="text-[11px] text-stone-500">{{ tp.total_qty }} {{ tp.unit }} terjual</div>
                        </div>
                        <span class="text-xs font-extrabold text-emerald-700 dark:text-emerald-400 shrink-0">
                            {{ formatRupiah(tp.total_revenue) }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Stok Menipis -->
            <div class="bg-white dark:bg-stone-900 rounded-2xl border border-stone-200 dark:border-stone-800 p-5 shadow-xs">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="font-bold text-stone-900 dark:text-white flex items-center gap-2 text-sm">
                        <AlertTriangle class="w-4 h-4 text-amber-500" />
                        Stok Menipis
                    </h2>
                    <Link href="/admin/notifikasi-stok" class="text-xs font-bold text-emerald-700 dark:text-emerald-400 hover:underline">
                        Detail &rarr;
                    </Link>
                </div>
                <div v-if="lowStockProducts.length === 0" class="text-xs text-stone-500 py-6 text-center">
                    Tidak ada produk stok menipis.
                </div>
                <div v-else class="space-y-2.5">
                    <div
                        v-for="p in lowStockProducts"
                        :key="p.id"
                        class="flex items-center justify-between p-2.5 rounded-xl bg-amber-50/70 dark:bg-amber-950/30 border border-amber-200/70 dark:border-amber-900"
                    >
                        <div class="min-w-0">
                            <div class="font-bold text-xs text-stone-900 dark:text-white truncate">{{ p.name }}</div>
                            <div class="text-[11px] text-stone-500">Min: {{ p.min_stock }}</div>
                        </div>
                        <span class="px-2 py-0.5 rounded-lg bg-amber-200 text-amber-950 font-bold text-xs">
                            Sisa {{ p.stock }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Stok Habis -->
            <div class="bg-white dark:bg-stone-900 rounded-2xl border border-stone-200 dark:border-stone-800 p-5 shadow-xs">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="font-bold text-stone-900 dark:text-white flex items-center gap-2 text-sm">
                        <XOctagon class="w-4 h-4 text-rose-500" />
                        Produk Stok Habis
                    </h2>
                    <Link href="/admin/pembelian" class="text-xs font-bold text-emerald-700 dark:text-emerald-400 hover:underline">
                        Restock &rarr;
                    </Link>
                </div>
                <div v-if="outOfStockProducts.length === 0" class="text-xs text-stone-500 py-6 text-center">
                    Semua produk masih memiliki stok.
                </div>
                <div v-else class="space-y-2.5">
                    <div
                        v-for="p in outOfStockProducts"
                        :key="p.id"
                        class="flex items-center justify-between p-2.5 rounded-xl bg-rose-50/70 dark:bg-rose-950/30 border border-rose-200/70 dark:border-rose-900"
                    >
                        <div class="font-bold text-xs text-stone-900 dark:text-white truncate">{{ p.name }}</div>
                        <span class="px-2 py-0.5 rounded-lg bg-rose-600 text-white font-bold text-[11px]">
                            Habis (0)
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Baris 3: Transaksi Terbaru & Aktivitas Barang Masuk/Keluar -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="bg-white dark:bg-stone-900 rounded-2xl border border-stone-200 dark:border-stone-800 p-5 shadow-xs">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="font-bold text-stone-900 dark:text-white text-sm">Aktivitas Transaksi Terbaru</h2>
                    <Link href="/admin/pesanan" class="text-xs font-bold text-emerald-700 dark:text-emerald-400 hover:underline">
                        Lihat Semua
                    </Link>
                </div>
                <div v-if="recentOrders.length === 0" class="text-xs text-stone-500 py-6 text-center">
                    Belum ada transaksi.
                </div>
                <div v-else class="space-y-2.5">
                    <div
                        v-for="order in recentOrders"
                        :key="order.id"
                        class="flex items-center justify-between p-3 rounded-xl bg-stone-50 dark:bg-stone-800/60"
                    >
                        <div>
                            <div class="font-mono text-xs font-bold text-stone-800 dark:text-stone-200">{{ order.order_code }}</div>
                            <div class="text-xs font-semibold text-stone-900 dark:text-white">{{ order.customer_name }}</div>
                        </div>
                        <div class="text-right">
                            <div class="font-bold text-xs text-emerald-700 dark:text-emerald-400">{{ formatRupiah(order.total_amount) }}</div>
                            <span
                                :class="statusColors[order.status] || 'bg-stone-100 text-stone-800'"
                                class="inline-block mt-1 px-2 py-0.5 rounded-full text-[10px] font-bold uppercase"
                            >
                                {{ order.status }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-stone-900 rounded-2xl border border-stone-200 dark:border-stone-800 p-5 shadow-xs">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="font-bold text-stone-900 dark:text-white text-sm">Aktivitas Barang Masuk &amp; Keluar</h2>
                    <Link href="/admin/produk" class="text-xs font-bold text-emerald-700 dark:text-emerald-400 hover:underline">
                        Riwayat Stok
                    </Link>
                </div>
                <div v-if="recentStockMovements.length === 0" class="text-xs text-stone-500 py-6 text-center">
                    Belum ada mutasi stok tercatat.
                </div>
                <div v-else class="space-y-2.5">
                    <div
                        v-for="mv in recentStockMovements"
                        :key="mv.id"
                        class="flex items-center justify-between p-3 rounded-xl bg-stone-50 dark:bg-stone-800/60"
                    >
                        <div class="flex items-center gap-2.5 min-w-0">
                            <ArrowDownCircle v-if="mv.type === 'in'" class="w-4 h-4 text-emerald-600 shrink-0" />
                            <ArrowUpCircle v-else class="w-4 h-4 text-rose-500 shrink-0" />
                            <div class="min-w-0">
                                <div class="font-bold text-xs text-stone-900 dark:text-white truncate">{{ mv.product?.name }}</div>
                                <div class="text-[11px] text-stone-500 truncate">{{ mv.note }}</div>
                            </div>
                        </div>
                        <span
                            :class="mv.type === 'in' ? 'text-emerald-700 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400'"
                            class="font-mono font-bold text-xs shrink-0"
                        >
                            {{ mv.type === 'in' ? '+' : '-' }}{{ mv.quantity }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
