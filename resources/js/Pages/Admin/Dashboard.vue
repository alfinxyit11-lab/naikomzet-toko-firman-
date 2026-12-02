<script setup>
import { ref, computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import { Package, Tags, ClipboardList, Banknote, AlertTriangle, TrendingUp } from 'lucide-vue-next';
import AdminLayout from '../../Layouts/AdminLayout.vue';
import { formatRupiah } from '../../composables/useCart';

const props = defineProps({
    stats: Object,
    lowStockProducts: Array,
    recentOrders: Array,
    revenueCharts: Object,
});

const chartPeriod = ref('daily');
const periodTabs = [
    { key: 'daily', label: 'Harian (7 Hari)' },
    { key: 'weekly', label: 'Mingguan (8 Minggu)' },
    { key: 'monthly', label: 'Bulanan (12 Bulan)' },
    { key: 'yearly', label: 'Tahunan (5 Tahun)' },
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
    pending: 'bg-amber-100 text-amber-800',
    confirmed: 'bg-sky-100 text-sky-800',
    ready: 'bg-indigo-100 text-indigo-800',
    completed: 'bg-emerald-100 text-emerald-800',
    cancelled: 'bg-rose-100 text-rose-800',
};
</script>

<template>
    <Head title="Dashboard Admin" />

    <AdminLayout>
        <template #title>Dashboard Toko Firman</template>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white rounded-2xl p-5 border border-stone-200 shadow-xs">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-stone-500">Total Produk</span>
                    <Package class="w-5 h-5 text-emerald-600" />
                </div>
                <div class="text-2xl font-extrabold text-stone-900 mt-2">{{ stats.total_products }}</div>
                <div class="text-xs text-stone-500 mt-1">{{ stats.active_products }} produk aktif</div>
            </div>

            <div class="bg-white rounded-2xl p-5 border border-stone-200 shadow-xs">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-stone-500">Kategori</span>
                    <Tags class="w-5 h-5 text-amber-600" />
                </div>
                <div class="text-2xl font-extrabold text-stone-900 mt-2">{{ stats.total_categories }}</div>
                <div class="text-xs text-stone-500 mt-1">Kategori sembako</div>
            </div>

            <div class="bg-white rounded-2xl p-5 border border-stone-200 shadow-xs">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-stone-500">Pesanan Aktif</span>
                    <ClipboardList class="w-5 h-5 text-sky-600" />
                </div>
                <div class="text-2xl font-extrabold text-stone-900 mt-2">{{ stats.pending_orders }}</div>
                <div class="text-xs text-stone-500 mt-1">Dari {{ stats.total_orders }} total pesanan</div>
            </div>

            <div class="bg-white rounded-2xl p-5 border border-stone-200 shadow-xs">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-stone-500">Total Omzet</span>
                    <Banknote class="w-5 h-5 text-emerald-700" />
                </div>
                <div class="text-2xl font-extrabold text-emerald-700 mt-2">{{ formatRupiah(stats.total_revenue) }}</div>
                <div class="text-xs text-stone-500 mt-1">Pesanan non-batal</div>
            </div>
        </div>

        <!-- Grafik Pendapatan -->
        <div class="bg-white rounded-2xl border border-stone-200 p-6 shadow-xs">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
                <div>
                    <h2 class="font-extrabold text-stone-900 flex items-center gap-2 text-base">
                        <TrendingUp class="w-5 h-5 text-emerald-600" />
                        Grafik Pendapatan Toko Firman
                    </h2>
                    <p class="text-xs text-stone-500 mt-0.5">
                        Total periode ini: <strong class="text-emerald-700">{{ formatRupiah(periodTotal) }}</strong> ({{ periodOrders }} transaksi)
                    </p>
                </div>

                <div class="flex flex-wrap gap-1.5 bg-stone-100 p-1 rounded-xl">
                    <button
                        v-for="tab in periodTabs"
                        :key="tab.key"
                        type="button"
                        @click="chartPeriod = tab.key"
                        :class="
                            chartPeriod === tab.key
                                ? 'bg-emerald-700 text-white shadow-xs'
                                : 'text-stone-600 hover:text-stone-900'
                        "
                        class="px-3 py-1.5 rounded-lg text-xs font-bold transition cursor-pointer"
                    >
                        {{ tab.label }}
                    </button>
                </div>
            </div>

            <!-- Bar Chart -->
            <div class="h-64 flex items-end gap-2 sm:gap-4 pt-8 pb-2 border-b border-stone-200 overflow-x-auto">
                <div
                    v-for="(item, idx) in activeSeries"
                    :key="idx"
                    class="flex-1 min-w-[44px] h-full flex flex-col items-center justify-end group relative"
                >
                    <!-- Hover Tooltip -->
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
                                    : 'bg-stone-200'
                            "
                            class="w-full max-w-[42px] rounded-t-xl transition-all duration-300"
                        ></div>
                    </div>

                    <span class="mt-2 text-[11px] font-semibold text-stone-600 text-center truncate max-w-full">
                        {{ item.label }}
                    </span>
                </div>
            </div>

            <div class="mt-3 flex justify-end">
                <Link href="/admin/laporan" class="text-xs font-bold text-emerald-700 hover:underline">
                    Buka Laporan Pendapatan Lengkap &rarr;
                </Link>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Recent Orders -->
            <div class="bg-white rounded-2xl border border-stone-200 p-5 shadow-xs">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="font-bold text-stone-900">Pesanan Terbaru</h2>
                    <Link href="/admin/pesanan" class="text-xs font-bold text-emerald-700 hover:underline">
                        Lihat Semua
                    </Link>
                </div>

                <div v-if="recentOrders.length === 0" class="text-sm text-stone-500 py-6 text-center">
                    Belum ada pesanan masuk.
                </div>

                <div v-else class="space-y-3">
                    <div
                        v-for="order in recentOrders"
                        :key="order.id"
                        class="flex items-center justify-between p-3 rounded-xl bg-stone-50 border border-stone-100"
                    >
                        <div>
                            <div class="font-mono text-xs font-bold text-stone-800">{{ order.order_code }}</div>
                            <div class="text-sm font-semibold text-stone-900">{{ order.customer_name }}</div>
                            <div class="text-xs text-stone-500">{{ order.items?.length || 0 }} item</div>
                        </div>
                        <div class="text-right">
                            <div class="font-bold text-sm text-emerald-700">{{ formatRupiah(order.total_amount) }}</div>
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

            <!-- Low Stock -->
            <div class="bg-white rounded-2xl border border-stone-200 p-5 shadow-xs">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="font-bold text-stone-900 flex items-center gap-2">
                        <AlertTriangle class="w-4 h-4 text-amber-600" />
                        Perhatian Stok (&le; 20)
                    </h2>
                    <Link href="/admin/produk" class="text-xs font-bold text-emerald-700 hover:underline">
                        Kelola Stok
                    </Link>
                </div>

                <div v-if="lowStockProducts.length === 0" class="text-sm text-stone-500 py-6 text-center">
                    Semua stok produk masih aman.
                </div>

                <div v-else class="space-y-3">
                    <div
                        v-for="product in lowStockProducts"
                        :key="product.id"
                        class="flex items-center justify-between p-3 rounded-xl bg-amber-50/70 border border-amber-200/70"
                    >
                        <div class="flex items-center gap-3">
                            <img :src="product.image" :alt="product.name" class="w-10 h-10 rounded-lg object-cover bg-white" />
                            <div>
                                <div class="font-bold text-sm text-stone-900">{{ product.name }}</div>
                                <div class="text-xs text-stone-500">{{ product.category?.name }}</div>
                            </div>
                        </div>
                        <span class="px-2.5 py-1 rounded-lg bg-amber-200 text-amber-950 font-bold text-xs">
                            Sisa {{ product.stock }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
