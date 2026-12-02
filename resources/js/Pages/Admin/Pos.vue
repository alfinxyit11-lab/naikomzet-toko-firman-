<script setup>
import { ref, computed, watch } from 'vue';
import { Head, useForm, usePage } from '@inertiajs/vue3';
import {
    Search,
    Plus,
    Minus,
    Trash2,
    Printer,
    CheckCircle2,
    ShoppingBag,
    X,
    Barcode,
    FileDown,
    CreditCard,
    Banknote,
    QrCode,
} from 'lucide-vue-next';
import AdminLayout from '../../Layouts/AdminLayout.vue';
import { formatRupiah } from '../../utils/format';

const props = defineProps({
    products: Array,
    categories: Array,
    customers: Array,
});

const page = usePage();
const posReceipt = computed(() => page.props.flash?.posReceipt || null);
const showReceiptModal = ref(false);
const showConfirmModal = ref(false);

watch(posReceipt, (val) => {
    if (val) showReceiptModal.value = true;
});

const search = ref('');
const barcodeInput = ref('');
const selectedCategory = ref('all');
const billItems = ref([]);

const filteredProducts = computed(() => {
    const q = search.value.trim().toLowerCase();
    return props.products.filter((p) => {
        const matchCat = selectedCategory.value === 'all' || p.category_id === selectedCategory.value;
        const matchQ =
            !q ||
            p.name.toLowerCase().includes(q) ||
            (p.sku || '').toLowerCase().includes(q) ||
            (p.barcode || '').toLowerCase().includes(q) ||
            (p.unit || '').toLowerCase().includes(q);
        return matchCat && matchQ;
    });
});

const scanBarcode = () => {
    const code = barcodeInput.value.trim().toLowerCase();
    if (!code) return;
    const found = props.products.find(
        (p) =>
            (p.barcode && p.barcode.toLowerCase() === code) ||
            (p.sku && p.sku.toLowerCase() === code)
    );
    if (found) {
        addToBill(found);
        barcodeInput.value = '';
    } else {
        alert(`Produk dengan kode/barcode "${barcodeInput.value}" tidak ditemukan.`);
    }
};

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

const subtotalAmount = computed(() =>
    billItems.value.reduce((sum, i) => sum + getEffectivePrice(i) * i.quantity, 0)
);

const form = useForm({
    customer_id: '',
    customer_name: '',
    customer_phone: '',
    discount_amount: 0,
    payment_method: 'cash',
    payment_received: 0,
    notes: '',
    items: [],
});

const finalTotal = computed(() =>
    Math.max(0, subtotalAmount.value - Math.min(subtotalAmount.value, Number(form.discount_amount) || 0))
);

const changeAmount = computed(() =>
    form.payment_method === 'cash'
        ? Math.max(0, (Number(form.payment_received) || 0) - finalTotal.value)
        : 0
);

const setExactCash = () => {
    form.payment_received = finalTotal.value;
};

const openConfirm = () => {
    if (billItems.value.length === 0) return;
    if (form.payment_method === 'cash' && form.payment_received < finalTotal.value) {
        alert('Uang tunai yang diterima kurang dari total pembayaran.');
        return;
    }
    showConfirmModal.value = true;
};

const submitPos = () => {
    form.items = billItems.value.map((i) => ({
        product_id: i.product_id,
        quantity: i.quantity,
    }));
    if (form.payment_method !== 'cash') {
        form.payment_received = finalTotal.value;
    }
    form.post('/admin/kasir', {
        preserveScroll: true,
        onSuccess: () => {
            showConfirmModal.value = false;
            billItems.value = [];
            form.reset();
        },
    });
};

const printReceipt = () => window.print();
</script>

<template>
    <Head title="Kasir (POS)" />

    <AdminLayout>
        <template #title>Smart Cashier (Point of Sale)</template>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 print:hidden">
            <!-- Left: Search, Barcode & Product Grid -->
            <div class="lg:col-span-7 space-y-4">
                <div class="bg-white dark:bg-stone-900 rounded-2xl border border-stone-200 dark:border-stone-800 p-4 space-y-3">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div class="relative">
                            <Search class="w-4 h-4 text-stone-400 absolute left-3.5 top-1/2 -translate-y-1/2" />
                            <input
                                v-model="search"
                                type="text"
                                placeholder="Cari nama atau kode barang..."
                                class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-stone-300 dark:border-stone-700 bg-white dark:bg-stone-800 text-sm outline-none focus:ring-2 focus:ring-emerald-500"
                            />
                        </div>

                        <form @submit.prevent="scanBarcode" class="relative flex gap-2">
                            <div class="relative flex-1">
                                <Barcode class="w-4 h-4 text-emerald-600 absolute left-3.5 top-1/2 -translate-y-1/2" />
                                <input
                                    v-model="barcodeInput"
                                    type="text"
                                    placeholder="Scan / ketik barcode + Enter..."
                                    class="w-full pl-10 pr-3 py-2.5 rounded-xl border border-stone-300 dark:border-stone-700 bg-white dark:bg-stone-800 text-sm outline-none focus:ring-2 focus:ring-emerald-500"
                                />
                            </div>
                            <button type="submit" class="px-3 py-2 rounded-xl bg-emerald-700 text-white text-xs font-bold cursor-pointer">
                                Scan
                            </button>
                        </form>
                    </div>

                    <div class="flex gap-1.5 overflow-x-auto pb-1">
                        <button
                            type="button"
                            @click="selectedCategory = 'all'"
                            :class="selectedCategory === 'all' ? 'bg-emerald-700 text-white' : 'bg-stone-100 dark:bg-stone-800 text-stone-700 dark:text-stone-300'"
                            class="px-3 py-1.5 rounded-lg text-xs font-bold whitespace-nowrap cursor-pointer"
                        >
                            Semua
                        </button>
                        <button
                            v-for="cat in categories"
                            :key="cat.id"
                            type="button"
                            @click="selectedCategory = cat.id"
                            :class="selectedCategory === cat.id ? 'bg-emerald-700 text-white' : 'bg-stone-100 dark:bg-stone-800 text-stone-700 dark:text-stone-300'"
                            class="px-3 py-1.5 rounded-lg text-xs font-bold whitespace-nowrap cursor-pointer"
                        >
                            {{ cat.name }}
                        </button>
                    </div>
                </div>

                <div v-if="filteredProducts.length === 0" class="bg-white dark:bg-stone-900 rounded-2xl border border-stone-200 dark:border-stone-800 p-10 text-center text-sm text-stone-500">
                    Produk tidak ditemukan.
                </div>

                <div v-else class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                    <button
                        v-for="p in filteredProducts"
                        :key="p.id"
                        type="button"
                        :disabled="p.stock <= 0"
                        @click="addToBill(p)"
                        class="bg-white dark:bg-stone-900 rounded-2xl border border-stone-200 dark:border-stone-800 p-3 text-left hover:border-emerald-500 hover:shadow-md disabled:opacity-50 transition cursor-pointer flex flex-col"
                    >
                        <img :src="p.image" :alt="p.name" class="w-full aspect-4/3 object-cover rounded-xl bg-stone-100 mb-2" />
                        <div class="font-bold text-xs text-stone-900 dark:text-white line-clamp-1">{{ p.name }}</div>
                        <div class="text-[10px] text-stone-500">{{ p.sku }} &bull; Stok: {{ p.stock }}</div>
                        <div class="mt-2 pt-2 border-t border-stone-100 dark:border-stone-800 flex items-baseline justify-between">
                            <span class="font-extrabold text-sm text-emerald-700 dark:text-emerald-400">{{ formatRupiah(p.price) }}</span>
                            <span class="text-[10px] text-amber-600 font-semibold">Grosir {{ formatRupiah(p.wholesale_price) }}</span>
                        </div>
                    </button>
                </div>
            </div>

            <!-- Right: Active Bill -->
            <div class="lg:col-span-5 bg-white dark:bg-stone-900 rounded-2xl border border-stone-200 dark:border-stone-800 p-5 shadow-xs flex flex-col h-fit sticky top-4 space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-stone-200 dark:border-stone-800">
                    <h2 class="font-extrabold text-stone-900 dark:text-white flex items-center gap-2">
                        <ShoppingBag class="w-5 h-5 text-emerald-700" />
                        Keranjang Kasir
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
                    Pilih produk atau scan barcode untuk memulai transaksi.
                </div>

                <div v-else class="space-y-2.5 max-h-60 overflow-y-auto pr-1">
                    <div
                        v-for="item in billItems"
                        :key="item.product_id"
                        class="p-2.5 rounded-xl bg-stone-50 dark:bg-stone-800 border border-stone-200 dark:border-stone-700 flex items-center justify-between gap-2"
                    >
                        <div class="min-w-0 flex-1">
                            <div class="font-bold text-xs text-stone-900 dark:text-white truncate">{{ item.name }}</div>
                            <div class="text-[11px] text-emerald-700 dark:text-emerald-400 font-semibold">
                                {{ formatRupiah(getEffectivePrice(item)) }}
                                <span v-if="item.quantity >= item.wholesale_min_qty" class="text-amber-600">(Grosir)</span>
                            </div>
                        </div>

                        <div class="flex items-center gap-1.5">
                            <button
                                type="button"
                                @click="item.quantity > 1 ? item.quantity-- : (billItems = billItems.filter((i) => i.product_id !== item.product_id))"
                                class="p-1 rounded bg-white dark:bg-stone-700 border border-stone-300 dark:border-stone-600 cursor-pointer"
                            >
                                <Minus class="w-3 h-3" />
                            </button>
                            <input
                                v-model.number="item.quantity"
                                type="number"
                                min="1"
                                :max="item.stock"
                                class="w-10 text-center text-xs font-bold border border-stone-300 dark:border-stone-600 rounded py-1 bg-white dark:bg-stone-900"
                            />
                            <button
                                type="button"
                                @click="item.quantity < item.stock && item.quantity++"
                                class="p-1 rounded bg-white dark:bg-stone-700 border border-stone-300 dark:border-stone-600 cursor-pointer"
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

                <!-- Summary & Discount -->
                <div class="p-4 rounded-2xl bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-900 space-y-2 text-xs">
                    <div class="flex justify-between text-stone-600 dark:text-stone-300">
                        <span>Subtotal</span>
                        <span class="font-bold">{{ formatRupiah(subtotalAmount) }}</span>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-stone-600 dark:text-stone-300">Diskon (Rp)</span>
                        <input
                            v-model.number="form.discount_amount"
                            type="number"
                            min="0"
                            :max="subtotalAmount"
                            class="w-28 text-right px-2 py-1 rounded-lg border border-stone-300 dark:border-stone-700 bg-white dark:bg-stone-900 font-bold"
                        />
                    </div>
                    <div class="flex justify-between text-base font-extrabold text-stone-900 dark:text-white pt-1 border-t border-emerald-200 dark:border-emerald-800">
                        <span>Total Bayar</span>
                        <span class="text-emerald-700 dark:text-emerald-400">{{ formatRupiah(finalTotal) }}</span>
                    </div>
                    <div v-if="form.payment_method === 'cash'" class="flex justify-between text-sm font-bold text-amber-700 dark:text-amber-400">
                        <span>Kembalian</span>
                        <span>{{ formatRupiah(changeAmount) }}</span>
                    </div>
                </div>

                <!-- Customer (Optional) & Payment Method -->
                <div class="space-y-3 text-sm">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                        <div>
                            <label class="block text-[11px] font-bold text-stone-600 dark:text-stone-400 mb-1">Pelanggan (Opsional)</label>
                            <select v-model="form.customer_id" class="w-full px-3 py-2 rounded-xl border border-stone-300 dark:border-stone-700 bg-white dark:bg-stone-800 text-xs">
                                <option value="">Pelanggan Umum (Tanpa Nama)</option>
                                <option v-for="c in customers" :key="c.id" :value="c.id">{{ c.name }}</option>
                            </select>
                        </div>
                        <div v-if="!form.customer_id">
                            <label class="block text-[11px] font-bold text-stone-600 dark:text-stone-400 mb-1">Atau Nama Singkat (Opsional)</label>
                            <input
                                v-model="form.customer_name"
                                type="text"
                                placeholder="Kosongkan = Pelanggan Umum"
                                class="w-full px-3 py-2 rounded-xl border border-stone-300 dark:border-stone-700 bg-white dark:bg-stone-800 text-xs"
                            />
                        </div>
                    </div>

                    <div>
                        <label class="block text-[11px] font-bold text-stone-600 dark:text-stone-400 mb-1">Metode Pembayaran *</label>
                        <div class="grid grid-cols-3 gap-2">
                            <button
                                v-for="pm in [
                                    { key: 'cash', label: 'Tunai', icon: Banknote },
                                    { key: 'transfer', label: 'Transfer', icon: CreditCard },
                                    { key: 'qris', label: 'QRIS', icon: QrCode },
                                ]"
                                :key="pm.key"
                                type="button"
                                @click="form.payment_method = pm.key"
                                :class="
                                    form.payment_method === pm.key
                                        ? 'border-emerald-600 bg-emerald-50 dark:bg-emerald-950/60 text-emerald-800 dark:text-emerald-300 font-bold'
                                        : 'border-stone-200 dark:border-stone-700 text-stone-600 dark:text-stone-300'
                                "
                                class="py-2 px-2 rounded-xl border text-xs flex items-center justify-center gap-1.5 cursor-pointer"
                            >
                                <component :is="pm.icon" class="w-3.5 h-3.5" />
                                {{ pm.label }}
                            </button>
                        </div>
                    </div>

                    <div v-if="form.payment_method === 'cash'">
                        <label class="block text-[11px] font-bold text-stone-600 dark:text-stone-400 mb-1">Uang Diterima (Rp) *</label>
                        <input
                            v-model.number="form.payment_received"
                            type="number"
                            min="0"
                            class="w-full px-3 py-2 rounded-xl border border-stone-300 dark:border-stone-700 bg-white dark:bg-stone-800 text-sm font-bold"
                        />
                        <div class="flex flex-wrap gap-1.5 mt-2">
                            <button type="button" @click="setExactCash" class="px-2.5 py-1 rounded-lg bg-emerald-100 text-emerald-800 text-xs font-bold cursor-pointer">
                                Uang Pas
                            </button>
                            <button
                                v-for="nom in [20000, 50000, 100000, 200000, 500000]"
                                :key="nom"
                                type="button"
                                @click="form.payment_received = nom"
                                class="px-2 py-1 rounded-lg bg-stone-100 dark:bg-stone-800 text-stone-700 dark:text-stone-300 text-xs font-semibold cursor-pointer"
                            >
                                {{ formatRupiah(nom) }}
                            </button>
                        </div>
                    </div>

                    <button
                        type="button"
                        :disabled="form.processing || billItems.length === 0"
                        @click="openConfirm"
                        class="w-full py-3 rounded-xl bg-emerald-700 hover:bg-emerald-800 disabled:bg-stone-300 dark:disabled:bg-stone-700 text-white font-bold text-sm cursor-pointer transition"
                    >
                        Bayar &amp; Simpan Transaksi
                    </button>
                </div>
            </div>
        </div>

        <!-- Modal Konfirmasi Pembayaran -->
        <div v-if="showConfirmModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-stone-950/60">
            <div class="bg-white dark:bg-stone-900 rounded-3xl max-w-sm w-full p-6 shadow-2xl space-y-4 border border-stone-200 dark:border-stone-800">
                <h3 class="font-extrabold text-lg text-stone-900 dark:text-white">Konfirmasi Pembayaran</h3>
                <div class="p-4 rounded-2xl bg-stone-50 dark:bg-stone-800 space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-stone-500">Metode Bayar</span>
                        <span class="font-bold uppercase">{{ form.payment_method }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-stone-500">Total Tagihan</span>
                        <span class="font-extrabold text-emerald-700 dark:text-emerald-400">{{ formatRupiah(finalTotal) }}</span>
                    </div>
                    <div v-if="form.payment_method === 'cash'" class="flex justify-between">
                        <span class="text-stone-500">Uang Diterima</span>
                        <span class="font-bold">{{ formatRupiah(form.payment_received) }}</span>
                    </div>
                    <div v-if="form.payment_method === 'cash'" class="flex justify-between">
                        <span class="text-stone-500">Kembalian</span>
                        <span class="font-bold text-amber-600">{{ formatRupiah(changeAmount) }}</span>
                    </div>
                </div>
                <div class="flex gap-2">
                    <button type="button" @click="showConfirmModal = false" class="flex-1 py-2.5 rounded-xl bg-stone-100 dark:bg-stone-800 font-bold text-xs cursor-pointer">
                        Batal
                    </button>
                    <button type="button" :disabled="form.processing" @click="submitPos" class="flex-1 py-2.5 rounded-xl bg-emerald-700 text-white font-bold text-xs cursor-pointer">
                        {{ form.processing ? 'Menyimpan...' : 'Ya, Selesaikan' }}
                    </button>
                </div>
            </div>
        </div>

        <!-- Modal Struk & Download PDF -->
        <div v-if="showReceiptModal && posReceipt" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-stone-950/60 print:static print:bg-white print:p-0">
            <div class="bg-white text-stone-900 rounded-3xl max-w-sm w-full p-6 shadow-2xl space-y-4 print:shadow-none print:rounded-none">
                <div class="flex items-center justify-between print:hidden">
                    <span class="inline-flex items-center gap-1.5 text-emerald-700 font-bold text-sm">
                        <CheckCircle2 class="w-5 h-5" />
                        Transaksi Berhasil
                    </span>
                    <button type="button" @click="showReceiptModal = false" class="text-stone-400 hover:text-stone-700 cursor-pointer">
                        <X class="w-5 h-5" />
                    </button>
                </div>

                <div class="border border-dashed border-stone-300 rounded-2xl p-4 text-xs font-mono space-y-2">
                    <div class="text-center border-b border-dashed border-stone-300 pb-2">
                        <div class="font-extrabold text-sm">NAIKOMZET &bull; TOKO FIRMAN</div>
                        <div class="text-[10px] text-stone-500">{{ posReceipt.created_at }}</div>
                        <div class="font-bold mt-1">{{ posReceipt.order_code }}</div>
                    </div>

                    <div>Kasir: {{ posReceipt.kasir_name }}</div>
                    <div>Pelanggan: {{ posReceipt.customer_name }}</div>
                    <div>Bayar: {{ posReceipt.payment_method?.toUpperCase() }}</div>

                    <div class="border-t border-b border-dashed border-stone-300 py-2 space-y-1">
                        <div v-for="(it, i) in posReceipt.items" :key="i" class="flex justify-between gap-2">
                            <span>{{ it.quantity }}x {{ it.name }}</span>
                            <span>{{ formatRupiah(it.subtotal) }}</span>
                        </div>
                    </div>

                    <div class="space-y-1 pt-1">
                        <div v-if="posReceipt.discount > 0" class="flex justify-between">
                            <span>Diskon</span>
                            <span>-{{ formatRupiah(posReceipt.discount) }}</span>
                        </div>
                        <div class="flex justify-between font-bold text-sm">
                            <span>TOTAL</span>
                            <span>{{ formatRupiah(posReceipt.total) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Diterima</span>
                            <span>{{ formatRupiah(posReceipt.payment_received) }}</span>
                        </div>
                        <div class="flex justify-between font-bold">
                            <span>Kembali</span>
                            <span>{{ formatRupiah(posReceipt.change) }}</span>
                        </div>
                    </div>
                </div>

                <div class="flex gap-2 print:hidden">
                    <button
                        type="button"
                        @click="printReceipt"
                        class="flex-1 inline-flex items-center justify-center gap-1.5 py-2.5 rounded-xl bg-emerald-700 text-white font-bold text-xs cursor-pointer"
                    >
                        <Printer class="w-4 h-4" />
                        Cetak
                    </button>
                    <a
                        :href="`/admin/pesanan/${posReceipt.id}/struk-pdf`"
                        class="flex-1 inline-flex items-center justify-center gap-1.5 py-2.5 rounded-xl bg-stone-900 text-white font-bold text-xs"
                    >
                        <FileDown class="w-4 h-4" />
                        Unduh PDF
                    </a>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
