<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { Package, Tags, ClipboardList, Banknote, AlertTriangle } from 'lucide-vue-next';
import AdminLayout from '../../Layouts/AdminLayout.vue';
import { formatRupiah } from '../../composables/useCart';

defineProps({
    stats: Object,
    lowStockProducts: Array,
    recentOrders: Array,
});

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
                    <span class="text-xs font-semibold text-stone-500">Estimasi Omzet</span>
                    <Banknote class="w-5 h-5 text-emerald-700" />
                </div>
                <div class="text-2xl font-extrabold text-emerald-700 mt-2">{{ formatRupiah(stats.total_revenue) }}</div>
                <div class="text-xs text-stone-500 mt-1">Pesanan non-batal</div>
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
