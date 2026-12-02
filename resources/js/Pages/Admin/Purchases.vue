<script setup>
import { computed } from 'vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import { Plus, Trash2, CheckCircle2, PackageCheck } from 'lucide-vue-next';
import AdminLayout from '../../Layouts/AdminLayout.vue';
import { formatRupiah } from '../../utils/format';

const props = defineProps({
    purchases: Array,
    suppliers: Array,
    products: Array,
});

const form = useForm({
    supplier_id: props.suppliers[0]?.id || '',
    purchase_date: new Date().toISOString().slice(0, 10),
    payment_status: 'paid',
    confirm_received: true,
    notes: '',
    items: [
        {
            product_id: props.products[0]?.id || '',
            quantity: 5,
            buy_price: props.products[0]?.cost_price || 0,
        },
    ],
});

const addRow = () => {
    const first = props.products[0];
    form.items.push({
        product_id: first?.id || '',
        quantity: 1,
        buy_price: first?.cost_price || 0,
    });
};

const onProductChange = (row) => {
    const p = props.products.find((pr) => pr.id === row.product_id);
    if (p) row.buy_price = p.cost_price;
};

const totalPurchase = computed(() =>
    form.items.reduce((sum, i) => sum + (Number(i.quantity) || 0) * (Number(i.buy_price) || 0), 0)
);

const submit = () => {
    form.post('/admin/pembelian', {
        onSuccess: () => {
            form.notes = '';
        },
    });
};

const confirmReceive = (purchase) => {
    if (confirm(`Konfirmasi barang masuk untuk ${purchase.purchase_code}? Stok produk akan bertambah otomatis.`)) {
        router.post(`/admin/pembelian/${purchase.id}/terima`);
    }
};

const togglePayment = (purchase) => {
    router.patch(`/admin/pembelian/${purchase.id}/bayar`);
};
</script>

<template>
    <Head title="Pembelian Barang" />

    <AdminLayout>
        <template #title>Pembelian Barang dari Supplier</template>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <!-- Form Pembelian -->
            <div class="lg:col-span-5 bg-white dark:bg-stone-900 rounded-2xl border border-stone-200 dark:border-stone-800 p-5 h-fit">
                <h2 class="font-bold mb-4">Buat Transaksi Pembelian</h2>
                <form @submit.prevent="submit" class="space-y-3 text-sm">
                    <div>
                        <label class="block text-xs font-bold mb-1">Supplier *</label>
                        <select v-model="form.supplier_id" required class="w-full px-3 py-2 rounded-xl border border-stone-300 dark:border-stone-700 bg-white dark:bg-stone-800">
                            <option v-for="s in suppliers" :key="s.id" :value="s.id">{{ s.name }}</option>
                        </select>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold mb-1">Tanggal *</label>
                            <input v-model="form.purchase_date" type="date" required class="w-full px-3 py-2 rounded-xl border border-stone-300 dark:border-stone-700 bg-white dark:bg-stone-800" />
                        </div>
                        <div>
                            <label class="block text-xs font-bold mb-1">Status Pembayaran</label>
                            <select v-model="form.payment_status" class="w-full px-3 py-2 rounded-xl border border-stone-300 dark:border-stone-700 bg-white dark:bg-stone-800">
                                <option value="paid">Lunas</option>
                                <option value="unpaid">Belum Lunas</option>
                            </select>
                        </div>
                    </div>

                    <div class="space-y-2 pt-2">
                        <div class="flex items-center justify-between">
                            <label class="text-xs font-bold">Daftar Barang Dibeli</label>
                            <button type="button" @click="addRow" class="text-xs font-bold text-emerald-700 dark:text-emerald-400 inline-flex items-center gap-1 cursor-pointer">
                                <Plus class="w-3.5 h-3.5" /> Tambah Baris
                            </button>
                        </div>
                        <div v-for="(row, idx) in form.items" :key="idx" class="p-3 rounded-xl bg-stone-50 dark:bg-stone-800 space-y-2 border border-stone-200 dark:border-stone-700">
                            <select v-model="row.product_id" @change="onProductChange(row)" class="w-full px-2.5 py-1.5 rounded-lg border border-stone-300 dark:border-stone-600 bg-white dark:bg-stone-900 text-xs">
                                <option v-for="p in products" :key="p.id" :value="p.id">{{ p.name }} ({{ p.unit }})</option>
                            </select>
                            <div class="grid grid-cols-12 gap-2 items-center">
                                <input v-model.number="row.quantity" type="number" min="1" placeholder="Qty" class="col-span-4 px-2.5 py-1.5 rounded-lg border border-stone-300 dark:border-stone-600 bg-white dark:bg-stone-900 text-xs" />
                                <input v-model.number="row.buy_price" type="number" min="0" placeholder="Harga Beli" class="col-span-6 px-2.5 py-1.5 rounded-lg border border-stone-300 dark:border-stone-600 bg-white dark:bg-stone-900 text-xs" />
                                <button v-if="form.items.length > 1" type="button" @click="form.items.splice(idx, 1)" class="col-span-2 text-rose-500 flex justify-center cursor-pointer">
                                    <Trash2 class="w-4 h-4" />
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="p-3 rounded-xl bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-900 flex justify-between font-extrabold text-sm">
                        <span>Total Pembelian</span>
                        <span class="text-emerald-700 dark:text-emerald-400">{{ formatRupiah(totalPurchase) }}</span>
                    </div>

                    <label class="inline-flex items-center gap-2 text-xs font-semibold cursor-pointer">
                        <input v-model="form.confirm_received" type="checkbox" class="rounded text-emerald-600" />
                        Langsung konfirmasi barang masuk (tambah stok otomatis)
                    </label>

                    <button type="submit" :disabled="form.processing" class="w-full py-3 rounded-xl bg-emerald-700 text-white font-bold text-sm cursor-pointer">
                        {{ form.processing ? 'Menyimpan...' : 'Simpan Pembelian' }}
                    </button>
                </form>
            </div>

            <!-- Riwayat Pembelian -->
            <div class="lg:col-span-7 space-y-3">
                <div v-if="purchases.length === 0" class="bg-white dark:bg-stone-900 rounded-2xl border border-stone-200 dark:border-stone-800 p-10 text-center text-sm text-stone-500">
                    Belum ada riwayat pembelian barang.
                </div>
                <div v-for="po in purchases" :key="po.id" class="bg-white dark:bg-stone-900 rounded-2xl border border-stone-200 dark:border-stone-800 p-5 space-y-3">
                    <div class="flex flex-wrap items-center justify-between gap-2 pb-2 border-b border-stone-100 dark:border-stone-800">
                        <div>
                            <span class="font-mono font-extrabold text-sm">{{ po.purchase_code }}</span>
                            <span class="mx-2 text-stone-300">|</span>
                            <span class="font-bold text-sm">{{ po.supplier?.name || '-' }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <button type="button" @click="togglePayment(po)" :class="po.payment_status === 'paid' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800'" class="px-2.5 py-1 rounded-full text-[11px] font-bold cursor-pointer">
                                {{ po.payment_status === 'paid' ? 'Lunas' : 'Belum Lunas' }}
                            </button>
                            <span :class="po.status === 'received' ? 'bg-sky-100 text-sky-800' : 'bg-stone-200 text-stone-700'" class="px-2.5 py-1 rounded-full text-[11px] font-bold">
                                {{ po.status === 'received' ? 'Barang Masuk' : 'Draft' }}
                            </span>
                        </div>
                    </div>
                    <div class="text-xs space-y-1">
                        <div v-for="it in po.items" :key="it.id" class="flex justify-between">
                            <span><strong>{{ it.quantity }}x</strong> {{ it.product_name }} @ {{ formatRupiah(it.buy_price) }}</span>
                            <span class="font-bold">{{ formatRupiah(it.subtotal) }}</span>
                        </div>
                    </div>
                    <div class="flex items-center justify-between pt-2 border-t border-stone-100 dark:border-stone-800">
                        <span class="font-extrabold text-emerald-700 dark:text-emerald-400 text-sm">Total: {{ formatRupiah(po.total_amount) }}</span>
                        <button
                            v-if="po.status !== 'received'"
                            type="button"
                            @click="confirmReceive(po)"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-emerald-700 text-white text-xs font-bold cursor-pointer"
                        >
                            <PackageCheck class="w-4 h-4" />
                            Konfirmasi Barang Masuk
                        </button>
                        <span v-else class="inline-flex items-center gap-1 text-xs text-emerald-600 font-semibold">
                            <CheckCircle2 class="w-4 h-4" /> Stok sudah bertambah
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
