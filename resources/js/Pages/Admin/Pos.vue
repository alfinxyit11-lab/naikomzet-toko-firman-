<script setup>
import { ref, computed, watch } from 'vue';
import { Head, useForm, usePage } from '@inertiajs/vue3';
import { Search, Plus, Minus, Trash2, Printer, CheckCircle2, ShoppingBag, X } from 'lucide-vue-next';
import AdminLayout from '../../Layouts/AdminLayout.vue';
import { formatRupiah } from '../../composables/useCart';

const props = defineProps({
    products: Array,
    categories: Array,
});

const page = usePage();
const posReceipt = computed(() => page.props.flash?.posReceipt || null);
const showReceiptModal = ref(false);

watch(posReceipt, (val) => {
    if (val) showReceiptModal.value = true;
});

const search = ref('');
const selectedCategory = ref('all');
const billItems = ref([]);

const filteredProducts = computed(() => {
    const q = search.value.trim().toLowerCase();
    return props.products.filter((p) => {
        const matchCat = selectedCategory.value === 'all' || p.category_id === selectedCategory.value;
        const matchQ = !q || p.name.toLowerCase().includes(q) || (p.unit || '').toLowerCase().includes(q);
        return matchCat && matchQ;
    });
});

const addToBill = (product) => {
    if (product.stock <= 0) return;
    const existing = billItems.value.find((i) => i.product_id === product.id);
    if (existing) {
        if (existing.quantity < product.stock) existing.quantity++;
    } else {
        billItems.value.push({
            product_id: product.id,
            name: product.name,
            unit: product.unit,
            price: product.price,
            wholesale_price: product.wholesale_price,
            wholesale_min_qty: product.wholesale_min_qty,
            stock: product.stock,
            quantity: 1,
        });
    }
};

const getEffectivePrice = (item) =>
    item.quantity >= item.wholesale_min_qty ? item.wholesale_price : item.price;

const totalAmount = computed(() =>
    billItems.value.reduce((sum, i) => sum + getEffectivePrice(i) * i.quantity, 0)
);

const form = useForm({
    customer_name: '',
    customer_phone: '',
    payment_received: 0,
    notes: '',
    items: [],
});

const changeAmount = computed(() => Math.max(0, (form.payment_received || 0) - totalAmount.value));

const setExactCash = () => {
    form.payment_received = totalAmount.value;
};

const submitPos = () => {
    if (billItems.value.length === 0) return;
    form.items = billItems.value.map((i) => ({
        product_id: i.product_id,
        quantity: i.quantity,
    }));
    form.post('/admin/kasir', {
        preserveScroll: true,
        onSuccess: () => {
            billItems.value = [];
            form.reset();
        },
    });
};

const printReceipt = () => {
    window.print();
};
</script>

<template>
    <Head title="Kasir (POS)" />

    <AdminLayout>
        <template #title>Kasir Toko Firman (Point of Sale)</template>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 print:hidden">
            <!-- Left: Product Picker -->
            <div class="lg:col-span-7 space-y-4">
                <div class="bg-white rounded-2xl border border-stone-200 p-4 space-y-3">
                    <div class="relative">
                        <Search class="w-4 h-4 text-stone-400 absolute left-3.5 top-1/2 -translate-y-1/2" />
                        <input
                            v-model="search"
                            type="text"
                            placeholder="Cari barang di kasir..."
                            class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-stone-300 text-sm outline-none focus:ring-2 focus:ring-emerald-500"
                        />
                    </div>

                    <div class="flex gap-1.5 overflow-x-auto pb-1">
                        <button
                            type="button"
                            @click="selectedCategory = 'all'"
                            :class="selectedCategory === 'all' ? 'bg-emerald-700 text-white' : 'bg-stone-100 text-stone-700'"
                            class="px-3 py-1.5 rounded-lg text-xs font-bold whitespace-nowrap cursor-pointer"
                        >
                            Semua
                        </button>
                        <button
                            v-for="cat in categories"
                            :key="cat.id"
                            type="button"
                            @click="selectedCategory = cat.id"
                            :class="selectedCategory === cat.id ? 'bg-emerald-700 text-white' : 'bg-stone-100 text-stone-700'"
                            class="px-3 py-1.5 rounded-lg text-xs font-bold whitespace-nowrap cursor-pointer"
                        >
                            {{ cat.name }}
                        </button>
                    </div>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                    <button
                        v-for="p in filteredProducts"
                        :key="p.id"
                        type="button"
                        :disabled="p.stock <= 0"
                        @click="addToBill(p)"
                        class="bg-white rounded-2xl border border-stone-200 p-3 text-left hover:border-emerald-500 hover:shadow-md disabled:opacity-50 transition cursor-pointer flex flex-col"
                    >
                        <img :src="p.image" :alt="p.name" class="w-full aspect-4/3 object-cover rounded-xl bg-stone-100 mb-2.5" />
                        <div class="font-bold text-xs text-stone-900 line-clamp-1">{{ p.name }}</div>
                        <div class="text-[11px] text-stone-500">{{ p.unit }} &bull; Stok: {{ p.stock }}</div>
                        <div class="mt-2 pt-2 border-t border-stone-100 flex items-baseline justify-between">
                            <span class="font-extrabold text-sm text-emerald-700">{{ formatRupiah(p.price) }}</span>
                            <span class="text-[10px] text-amber-700 font-semibold">Grosir {{ formatRupiah(p.wholesale_price) }}</span>
                        </div>
                    </button>
                </div>
            </div>

            <!-- Right: Active Bill -->
            <div class="lg:col-span-5 bg-white rounded-2xl border border-stone-200 p-5 shadow-xs flex flex-col h-fit sticky top-6 space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-stone-200">
                    <h2 class="font-extrabold text-stone-900 flex items-center gap-2">
                        <ShoppingBag class="w-5 h-5 text-emerald-700" />
                        Struk Belanja Kasir
                    </h2>
                    <button
                        v-if="billItems.length > 0"
                        type="button"
                        @click="billItems = []"
                        class="text-xs text-rose-600 font-semibold hover:underline cursor-pointer"
                    >
                        Kosongkan
                    </button>
                </div>

                <div v-if="billItems.length === 0" class="py-10 text-center text-stone-400 text-sm">
                    Klik produk di sebelah kiri untuk menambahkan ke transaksi kasir.
                </div>

                <div v-else class="space-y-2.5 max-h-72 overflow-y-auto pr-1">
                    <div
                        v-for="item in billItems"
                        :key="item.product_id"
                        class="p-2.5 rounded-xl bg-stone-50 border border-stone-200 flex items-center justify-between gap-2"
                    >
                        <div class="min-w-0 flex-1">
                            <div class="font-bold text-xs text-stone-900 truncate">{{ item.name }}</div>
                            <div class="text-[11px] text-emerald-700 font-semibold">
                                {{ formatRupiah(getEffectivePrice(item)) }}
                                <span v-if="item.quantity >= item.wholesale_min_qty" class="text-amber-700">(Grosir)</span>
                            </div>
                        </div>

                        <div class="flex items-center gap-1.5">
                            <button
                                type="button"
                                @click="item.quantity > 1 ? item.quantity-- : (billItems = billItems.filter((i) => i.product_id !== item.product_id))"
                                class="p-1 rounded bg-white border border-stone-300 cursor-pointer"
                            >
                                <Minus class="w-3 h-3" />
                            </button>
                            <input
                                v-model.number="item.quantity"
                                type="number"
                                min="1"
                                :max="item.stock"
                                class="w-10 text-center text-xs font-bold border border-stone-300 rounded py-1"
                            />
                            <button
                                type="button"
                                @click="item.quantity < item.stock && item.quantity++"
                                class="p-1 rounded bg-white border border-stone-300 cursor-pointer"
                            >
                                <Plus class="w-3 h-3" />
                            </button>
                            <button
                                type="button"
                                @click="billItems = billItems.filter((i) => i.product_id !== item.product_id)"
                                class="p-1 text-rose-500 cursor-pointer"
                            >
                                <Trash2 class="w-3.5 h-3.5" />
                            </button>
                        </div>
                    </div>
                </div>

                <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 space-y-2">
                    <div class="flex justify-between text-base font-extrabold text-stone-900">
                        <span>Total Tagihan</span>
                        <span class="text-emerald-700">{{ formatRupiah(totalAmount) }}</span>
                    </div>
                    <div class="flex justify-between text-sm font-bold text-stone-700">
                        <span>Kembalian</span>
                        <span class="text-amber-700">{{ formatRupiah(changeAmount) }}</span>
                    </div>
                </div>

                <form @submit.prevent="submitPos" class="space-y-3 text-sm">
                    <div>
                        <label class="block text-xs font-bold text-stone-700 mb-1">Nama Pelanggan (Opsional)</label>
                        <input
                            v-model="form.customer_name"
                            type="text"
                            placeholder="Pelanggan Langsung (Kasir)"
                            class="w-full px-3 py-2 rounded-xl border border-stone-300 text-sm"
                        />
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-stone-700 mb-1">Uang Diterima (Rp) *</label>
                        <input
                            v-model.number="form.payment_received"
                            type="number"
                            min="0"
                            required
                            class="w-full px-3 py-2 rounded-xl border border-stone-300 text-sm font-bold"
                        />
                        <div class="flex flex-wrap gap-1.5 mt-2">
                            <button type="button" @click="setExactCash" class="px-2.5 py-1 rounded-lg bg-emerald-100 text-emerald-800 text-xs font-bold cursor-pointer">
                                Uang Pas
                            </button>
                            <button
                                v-for="nom in [50000, 100000, 200000, 500000]"
                                :key="nom"
                                type="button"
                                @click="form.payment_received = nom"
                                class="px-2.5 py-1 rounded-lg bg-stone-100 hover:bg-stone-200 text-stone-700 text-xs font-semibold cursor-pointer"
                            >
                                {{ formatRupiah(nom) }}
                            </button>
                        </div>
                    </div>

                    <button
                        type="submit"
                        :disabled="form.processing || billItems.length === 0 || form.payment_received < totalAmount"
                        class="w-full py-3 rounded-xl bg-emerald-700 hover:bg-emerald-800 disabled:bg-stone-300 text-white font-bold text-sm cursor-pointer transition"
                    >
                        {{ form.processing ? 'Memproses...' : 'Proses Transaksi & Simpan' }}
                    </button>
                </form>
            </div>
        </div>

        <!-- Receipt Modal (also printable) -->
        <div v-if="showReceiptModal && posReceipt" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-stone-950/60 print:static print:bg-white print:p-0">
            <div class="bg-white rounded-3xl max-w-sm w-full p-6 shadow-2xl space-y-4 print:shadow-none print:rounded-none">
                <div class="flex items-center justify-between print:hidden">
                    <span class="inline-flex items-center gap-1.5 text-emerald-700 font-bold text-sm">
                        <CheckCircle2 class="w-5 h-5" />
                        Transaksi Sukses
                    </span>
                    <button type="button" @click="showReceiptModal = false" class="text-stone-400 hover:text-stone-700 cursor-pointer">
                        <X class="w-5 h-5" />
                    </button>
                </div>

                <div class="border border-dashed border-stone-300 rounded-2xl p-4 text-xs font-mono space-y-2">
                    <div class="text-center border-b border-dashed border-stone-300 pb-2">
                        <div class="font-extrabold text-sm">TOKO FIRMAN</div>
                        <div>Grosir & Sembako Terpercaya</div>
                        <div class="text-[10px] text-stone-500">{{ posReceipt.created_at }}</div>
                        <div class="font-bold mt-1">{{ posReceipt.order_code }}</div>
                    </div>

                    <div>Pelanggan: {{ posReceipt.customer_name }}</div>

                    <div class="border-t border-b border-dashed border-stone-300 py-2 space-y-1">
                        <div v-for="(it, i) in posReceipt.items" :key="i" class="flex justify-between gap-2">
                            <span>{{ it.quantity }}x {{ it.name }}</span>
                            <span>{{ formatRupiah(it.subtotal) }}</span>
                        </div>
                    </div>

                    <div class="space-y-1 pt-1">
                        <div class="flex justify-between font-bold text-sm">
                            <span>TOTAL</span>
                            <span>{{ formatRupiah(posReceipt.total) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Tunai</span>
                            <span>{{ formatRupiah(posReceipt.payment_received) }}</span>
                        </div>
                        <div class="flex justify-between font-bold">
                            <span>Kembali</span>
                            <span>{{ formatRupiah(posReceipt.change) }}</span>
                        </div>
                    </div>

                    <div class="text-center pt-2 text-[10px] text-stone-500">
                        Terima kasih telah berbelanja di Toko Firman!
                    </div>
                </div>

                <div class="flex gap-2 print:hidden">
                    <button
                        type="button"
                        @click="printReceipt"
                        class="flex-1 inline-flex items-center justify-center gap-1.5 py-2.5 rounded-xl bg-emerald-700 text-white font-bold text-xs cursor-pointer"
                    >
                        <Printer class="w-4 h-4" />
                        Cetak Struk
                    </button>
                    <button
                        type="button"
                        @click="showReceiptModal = false"
                        class="px-4 py-2.5 rounded-xl bg-stone-100 text-stone-700 font-bold text-xs cursor-pointer"
                    >
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
