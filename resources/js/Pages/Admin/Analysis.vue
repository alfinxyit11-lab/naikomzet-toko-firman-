<script setup>
import { computed } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import { Flame, TrendingDown, Banknote, Award } from 'lucide-vue-next';
import AdminLayout from '../../Layouts/AdminLayout.vue';
import { formatRupiah } from '../../utils/format';

const props = defineProps({
    period: String,
    dateRange: Object,
    mostSold: Array,
    leastSold: Array,
    highestRevenue: Array,
    highestProfit: Array,
    allProducts: Array,
});

const changePeriod = (p) => {
    router.get('/admin/analisis-produk', { period: p }, { preserveState: true });
};

const maxQty = computed(() => Math.max(...(props.mostSold || []).map((p) => p.qty_sold), 1));
</script>

<template>
    <Head title="Analisis Produk" />

    <AdminLayout>
        <template #title>Analisis Performa Produk ({{ dateRange.from }} &ndash; {{ dateRange.to }})</template>

        <div class="flex flex-wrap gap-2">
            <button
                v-for="tab in [
                    { key: 'daily', label: 'Harian' },
                    { key: 'weekly', label: 'Mingguan' },
                    { key: 'monthly', label: 'Bulanan' },
                    { key: 'yearly', label: 'Tahunan' },
                ]"
                :key="tab.key"
                type="button"
                @click="changePeriod(tab.key)"
                :class="period === tab.key ? 'bg-emerald-700 text-white' : 'bg-white dark:bg-stone-900 border border-stone-200 dark:border-stone-800'"
                class="px-4 py-2 rounded-xl text-xs font-bold cursor-pointer"
            >
                {{ tab.label }}
            </button>
        </div>

        <!-- Grafik Batang Produk Terlaris -->
        <div class="bg-white dark:bg-stone-900 rounded-2xl border border-stone-200 dark:border-stone-800 p-5">
            <h2 class="font-bold text-sm mb-4 flex items-center gap-2">
                <Flame class="w-4 h-4 text-amber-500" />
                Grafik Penjualan Produk Terlaris (Transaksi Selesai)
            </h2>
            <div class="space-y-3">
                <div v-for="p in mostSold" :key="p.id" class="space-y-1">
                    <div class="flex justify-between text-xs">
                        <span class="font-bold">{{ p.name }}</span>
                        <span class="text-stone-500">{{ p.qty_sold }} {{ p.unit }} &bull; <strong class="text-emerald-700 dark:text-emerald-400">{{ formatRupiah(p.total_revenue) }}</strong></span>
                    </div>
                    <div class="w-full bg-stone-100 dark:bg-stone-800 h-3 rounded-full overflow-hidden">
                        <div class="bg-emerald-600 h-full rounded-full transition-all" :style="{ width: Math.round((p.qty_sold / maxQty) * 100) + '%' }"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
            <div class="bg-white dark:bg-stone-900 rounded-2xl border border-stone-200 dark:border-stone-800 p-5">
                <h3 class="font-bold text-sm mb-3 flex items-center gap-2">
                    <Banknote class="w-4 h-4 text-emerald-600" /> Pendapatan Tertinggi
                </h3>
                <div class="space-y-2 text-xs">
                    <div v-for="p in highestRevenue" :key="p.id" class="flex justify-between p-2 rounded-xl bg-stone-50 dark:bg-stone-800">
                        <span class="font-semibold truncate pr-2">{{ p.name }}</span>
                        <span class="font-bold text-emerald-700 dark:text-emerald-400">{{ formatRupiah(p.total_revenue) }}</span>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-stone-900 rounded-2xl border border-stone-200 dark:border-stone-800 p-5">
                <h3 class="font-bold text-sm mb-3 flex items-center gap-2">
                    <Award class="w-4 h-4 text-amber-500" /> Keuntungan Tertinggi
                </h3>
                <div class="space-y-2 text-xs">
                    <div v-for="p in highestProfit" :key="p.id" class="flex justify-between p-2 rounded-xl bg-stone-50 dark:bg-stone-800">
                        <span class="font-semibold truncate pr-2">{{ p.name }}</span>
                        <span class="font-bold text-amber-600">{{ formatRupiah(p.total_profit) }}</span>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-stone-900 rounded-2xl border border-stone-200 dark:border-stone-800 p-5">
                <h3 class="font-bold text-sm mb-3 flex items-center gap-2">
                    <TrendingDown class="w-4 h-4 text-rose-500" /> Produk Kurang Laku
                </h3>
                <div class="space-y-2 text-xs">
                    <div v-for="p in leastSold.slice(0, 5)" :key="p.id" class="flex justify-between p-2 rounded-xl bg-stone-50 dark:bg-stone-800">
                        <span class="font-semibold truncate pr-2">{{ p.name }}</span>
                        <span class="font-bold text-stone-500">{{ p.qty_sold }} terjual</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-stone-900 rounded-2xl border border-stone-200 dark:border-stone-800 p-5 overflow-x-auto">
            <h2 class="font-bold text-sm mb-3">Tabel Lengkap Performa Produk</h2>
            <table class="w-full text-left text-xs sm:text-sm">
                <thead class="border-b border-stone-200 dark:border-stone-800 text-xs uppercase text-stone-500">
                    <tr>
                        <th class="py-2">Produk</th>
                        <th class="py-2">Terjual</th>
                        <th class="py-2">Pendapatan</th>
                        <th class="py-2">Modal</th>
                        <th class="py-2 text-right">Keuntungan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100 dark:divide-stone-800">
                    <tr v-for="p in allProducts" :key="p.id">
                        <td class="py-2.5 font-bold">{{ p.name }}</td>
                        <td class="py-2.5">{{ p.qty_sold }} {{ p.unit }}</td>
                        <td class="py-2.5 font-semibold">{{ formatRupiah(p.total_revenue) }}</td>
                        <td class="py-2.5 text-stone-500">{{ formatRupiah(p.total_cost) }}</td>
                        <td class="py-2.5 text-right font-extrabold text-emerald-700 dark:text-emerald-400">{{ formatRupiah(p.total_profit) }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </AdminLayout>
</template>
