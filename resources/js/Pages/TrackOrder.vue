<script setup>
import { ref } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import { Search, Package, Clock, CheckCircle2, Truck, XCircle } from 'lucide-vue-next';
import PublicLayout from '../Layouts/PublicLayout.vue';
import { formatRupiah } from '../composables/useCart';

const props = defineProps({
    query: String,
    orders: Array,
});

const searchText = ref(props.query || '');

const submitSearch = () => {
    router.get('/lacak-pesanan', { q: searchText.value }, { preserveState: true });
};

const statusInfo = {
    pending: { label: 'Menunggu Konfirmasi', color: 'bg-amber-100 text-amber-800', icon: Clock },
    confirmed: { label: 'Dikonfirmasi Toko', color: 'bg-sky-100 text-sky-800', icon: CheckCircle2 },
    ready: { label: 'Siap Diambil / Diantar', color: 'bg-indigo-100 text-indigo-800', icon: Truck },
    completed: { label: 'Selesai', color: 'bg-emerald-100 text-emerald-800', icon: Package },
    cancelled: { label: 'Dibatalkan', color: 'bg-rose-100 text-rose-800', icon: XCircle },
};
</script>

<template>
    <Head title="Lacak Pesanan" />

    <PublicLayout>
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="text-center mb-8">
                <h1 class="text-3xl font-extrabold text-stone-900">Lacak Status Pesanan</h1>
                <p class="text-sm text-stone-600 mt-2">
                    Masukkan kode pesanan (contoh: <code class="font-mono font-bold text-emerald-700">TF-20261202-001</code>) atau nomor WhatsApp Anda.
                </p>
            </div>

            <form @submit.prevent="submitSearch" class="flex gap-2.5 max-w-xl mx-auto mb-10">
                <div class="relative flex-1">
                    <Search class="w-4 h-4 text-stone-400 absolute left-3.5 top-1/2 -translate-y-1/2" />
                    <input
                        v-model="searchText"
                        type="text"
                        required
                        placeholder="Kode pesanan atau nomor HP..."
                        class="w-full pl-10 pr-4 py-3 rounded-xl border border-stone-300 bg-white text-sm focus:ring-2 focus:ring-emerald-500 outline-none"
                    />
                </div>
                <button
                    type="submit"
                    class="px-6 py-3 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-sm cursor-pointer"
                >
                    Cari
                </button>
            </form>

            <div v-if="query && orders.length === 0" class="bg-white rounded-2xl border border-stone-200 p-8 text-center text-stone-600">
                Tidak ditemukan pesanan dengan kata kunci <strong>"{{ query }}"</strong>.
            </div>

            <div v-else class="space-y-4">
                <div
                    v-for="order in orders"
                    :key="order.id"
                    class="bg-white rounded-2xl border border-stone-200 p-6 shadow-xs space-y-4"
                >
                    <div class="flex flex-wrap items-center justify-between gap-3 pb-4 border-b border-stone-100">
                        <div>
                            <div class="text-xs text-stone-500">Kode Pesanan</div>
                            <div class="font-mono font-extrabold text-lg text-stone-900">{{ order.order_code }}</div>
                        </div>
                        <span
                            :class="statusInfo[order.status]?.color || 'bg-stone-100 text-stone-800'"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-bold"
                        >
                            <component :is="statusInfo[order.status]?.icon || Clock" class="w-3.5 h-3.5" />
                            {{ statusInfo[order.status]?.label || order.status }}
                        </span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs text-stone-600">
                        <div>
                            <span class="text-stone-400 block">Pemesan</span>
                            <span class="font-bold text-stone-800">{{ order.customer_name }}</span>
                        </div>
                        <div>
                            <span class="text-stone-400 block">Metode</span>
                            <span class="font-bold text-stone-800">
                                {{ order.delivery_method === 'pickup' ? 'Ambil di Toko' : 'Antar ke Alamat' }}
                            </span>
                        </div>
                        <div>
                            <span class="text-stone-400 block">Alamat</span>
                            <span class="font-medium text-stone-800">{{ order.customer_address }}</span>
                        </div>
                    </div>

                    <div class="bg-stone-50 rounded-xl p-4 space-y-2">
                        <div
                            v-for="item in order.items"
                            :key="item.id"
                            class="flex justify-between text-xs"
                        >
                            <span class="text-stone-700">
                                <strong>{{ item.quantity }}x</strong> {{ item.product_name }} ({{ item.unit }})
                            </span>
                            <span class="font-bold text-stone-900">{{ formatRupiah(item.subtotal) }}</span>
                        </div>
                        <div class="pt-2 border-t border-stone-200 flex justify-between text-sm font-extrabold text-emerald-700">
                            <span>Total Estimasi</span>
                            <span>{{ formatRupiah(order.total_amount) }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </PublicLayout>
</template>
