<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { AlertTriangle, XOctagon, ArrowRight, CheckCircle2 } from 'lucide-vue-next';
import AdminLayout from '../../Layouts/AdminLayout.vue';

defineProps({
    outOfStock: Array,
    lowStock: Array,
});
</script>

<template>
    <Head title="Notifikasi Stok" />

    <AdminLayout>
        <template #title>Pusat Notifikasi Stok Barang</template>

        <div v-if="outOfStock.length === 0 && lowStock.length === 0" class="bg-white dark:bg-stone-900 rounded-2xl border border-stone-200 dark:border-stone-800 p-12 text-center">
            <CheckCircle2 class="w-12 h-12 text-emerald-600 mx-auto mb-3" />
            <h2 class="font-bold text-lg">Semua Stok Aman!</h2>
            <p class="text-sm text-stone-500 mt-1">Tidak ada produk yang habis maupun di bawah batas minimum.</p>
        </div>

        <div v-else class="space-y-6">
            <!-- Stok Habis -->
            <div v-if="outOfStock.length > 0" class="bg-white dark:bg-stone-900 rounded-2xl border border-rose-200 dark:border-rose-900 p-5 space-y-3">
                <h2 class="font-extrabold text-rose-600 flex items-center gap-2 text-base">
                    <XOctagon class="w-5 h-5" />
                    Stok Habis ({{ outOfStock.length }} Produk)
                </h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                    <div
                        v-for="p in outOfStock"
                        :key="p.id"
                        class="p-4 rounded-xl bg-rose-50 dark:bg-rose-950/30 border border-rose-200 dark:border-rose-900 flex items-center justify-between gap-3"
                    >
                        <div class="min-w-0">
                            <div class="font-bold text-sm truncate">{{ p.name }}</div>
                            <div class="text-xs text-stone-500">Stok: <strong class="text-rose-600">0</strong> / Min: {{ p.min_stock }}</div>
                        </div>
                        <Link href="/admin/produk" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-rose-600 text-white text-xs font-bold shrink-0">
                            Restock <ArrowRight class="w-3.5 h-3.5" />
                        </Link>
                    </div>
                </div>
            </div>

            <!-- Stok Menipis -->
            <div v-if="lowStock.length > 0" class="bg-white dark:bg-stone-900 rounded-2xl border border-amber-200 dark:border-amber-900 p-5 space-y-3">
                <h2 class="font-extrabold text-amber-600 flex items-center gap-2 text-base">
                    <AlertTriangle class="w-5 h-5" />
                    Stok Menipis &mdash; Perlu Restock ({{ lowStock.length }} Produk)
                </h2>
                <div class="space-y-3">
                    <div
                        v-for="p in lowStock"
                        :key="p.id"
                        class="p-4 rounded-xl bg-amber-50/70 dark:bg-amber-950/30 border border-amber-200 dark:border-amber-900 flex flex-wrap items-center justify-between gap-4"
                    >
                        <div class="flex-1 min-w-[200px]">
                            <div class="font-bold text-sm">{{ p.name }}</div>
                            <div class="text-xs text-stone-500">
                                Stok saat ini: <strong class="text-amber-700 dark:text-amber-400">{{ p.stock }} {{ p.unit }}</strong> &bull; Batas minimum: {{ p.min_stock }}
                            </div>
                            <div class="w-full bg-stone-200 dark:bg-stone-800 h-2 rounded-full mt-2 overflow-hidden">
                                <div
                                    class="bg-amber-500 h-full rounded-full"
                                    :style="{ width: Math.min(100, Math.round((p.stock / Math.max(1, p.min_stock)) * 100)) + '%' }"
                                ></div>
                            </div>
                        </div>
                        <Link href="/admin/produk" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-emerald-700 text-white text-xs font-bold">
                            Kelola Produk <ArrowRight class="w-3.5 h-3.5" />
                        </Link>
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
