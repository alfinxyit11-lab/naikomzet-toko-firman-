<script setup>
import { ref, computed } from 'vue';
import { Head, router, useForm, usePage } from '@inertiajs/vue3';
import { Plus, Pencil, Trash2, X, PackagePlus, Upload, History, Search } from 'lucide-vue-next';
import AdminLayout from '../../Layouts/AdminLayout.vue';
import { formatRupiah } from '../../utils/format';

const props = defineProps({
    products: Array,
    categories: Array,
    stockMovements: Array,
});

const page = usePage();
const isAdmin = computed(() => page.props.auth?.user?.role === 'admin');

const activeTab = ref('products');
const search = ref('');

const filteredProducts = computed(() => {
    const q = search.value.trim().toLowerCase();
    if (!q) return props.products;
    return props.products.filter(
        (p) =>
            p.name.toLowerCase().includes(q) ||
            (p.sku || '').toLowerCase().includes(q) ||
            (p.barcode || '').toLowerCase().includes(q)
    );
});

const showModal = ref(false);
const editingProduct = ref(null);
const previewUrl = ref('');

const showStockModal = ref(false);
const stockProduct = ref(null);
const stockForm = useForm({
    type: 'in',
    added_stock: 10,
    note: '',
});

const unitPresets = ['Kilogram', 'Liter', 'Botol', 'Bungkus', 'Karung (5 kg)', 'Dus', 'Tray (30 Butir)', 'Tabung / Galon', 'Pak', 'Butir'];
const presetImages = [
    '/images/produk/beras.png',
    '/images/produk/tepung.png',
    '/images/produk/minyak-goreng.png',
    '/images/produk/mie.png',
    '/images/produk/telur.png',
    '/images/produk/sabun.png',
    '/images/produk/air-mineral.png',
    '/images/produk/gas-galon.png',
    '/images/produk/jajanan.png',
    '/images/produk/permen.png',
];

const form = useForm({
    category_id: props.categories[0]?.id || '',
    name: '',
    sku: '',
    barcode: '',
    unit: 'Bungkus',
    cost_price: 0,
    price: 0,
    wholesale_min_qty: 5,
    wholesale_price: 0,
    stock: 10,
    min_stock: 15,
    description: '',
    image_url: '/images/produk/beras.png',
    image_file: null,
    is_featured: false,
    is_active: true,
});

const currentPreview = computed(() => previewUrl.value || form.image_url);

const onFileChange = (e) => {
    const file = e.target.files[0];
    form.image_file = file || null;
    previewUrl.value = file ? URL.createObjectURL(file) : '';
};

const openCreate = () => {
    editingProduct.value = null;
    previewUrl.value = '';
    form.reset();
    form.category_id = props.categories[0]?.id || '';
    form.image_url = '/images/produk/beras.png';
    form.is_active = true;
    showModal.value = true;
};

const openEdit = (product) => {
    editingProduct.value = product;
    previewUrl.value = '';
    form.category_id = product.category_id;
    form.name = product.name;
    form.sku = product.sku || '';
    form.barcode = product.barcode || '';
    form.unit = product.unit;
    form.cost_price = product.cost_price;
    form.price = product.price;
    form.wholesale_min_qty = product.wholesale_min_qty;
    form.wholesale_price = product.wholesale_price;
    form.stock = product.stock;
    form.min_stock = product.min_stock ?? 15;
    form.description = product.description || '';
    form.image_url = product.image || '/images/produk/beras.png';
    form.image_file = null;
    form.is_featured = Boolean(product.is_featured);
    form.is_active = Boolean(product.is_active);
    showModal.value = true;
};

const openRestock = (product) => {
    stockProduct.value = product;
    stockForm.type = 'in';
    stockForm.added_stock = 10;
    stockForm.note = '';
    showStockModal.value = true;
};

const submitRestock = () => {
    if (!stockProduct.value) return;
    stockForm.patch(`/admin/produk/${stockProduct.value.id}/stok`, {
        preserveScroll: true,
        onSuccess: () => (showStockModal.value = false),
    });
};

const submit = () => {
    if (editingProduct.value) {
        form.transform((data) => ({ ...data, _method: 'put' })).post(
            `/admin/produk/${editingProduct.value.id}`,
            { forceFormData: true, onSuccess: () => (showModal.value = false) }
        );
    } else {
        form.post('/admin/produk', {
            forceFormData: true,
            onSuccess: () => (showModal.value = false),
        });
    }
};

const deleteProduct = (product) => {
    if (confirm(`Yakin ingin menghapus produk "${product.name}"?`)) {
        router.delete(`/admin/produk/${product.id}`);
    }
};

const movementLabels = {
    in: { text: 'Masuk', cls: 'bg-emerald-100 text-emerald-800' },
    out: { text: 'Keluar', cls: 'bg-rose-100 text-rose-800' },
    adjustment: { text: 'Penyesuaian', cls: 'bg-sky-100 text-sky-800' },
    damaged: { text: 'Rusak', cls: 'bg-amber-100 text-amber-800' },
};
</script>

<template>
    <Head title="Produk & Stok" />

    <AdminLayout>
        <template #title>Produk &amp; Pengelolaan Stok</template>

        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex gap-2 bg-white dark:bg-stone-900 p-1 rounded-xl border border-stone-200 dark:border-stone-800">
                <button
                    type="button"
                    @click="activeTab = 'products'"
                    :class="activeTab === 'products' ? 'bg-emerald-700 text-white' : 'text-stone-600 dark:text-stone-300'"
                    class="px-4 py-2 rounded-lg text-xs font-bold cursor-pointer"
                >
                    Daftar Produk ({{ products.length }})
                </button>
                <button
                    type="button"
                    @click="activeTab = 'movements'"
                    :class="activeTab === 'movements' ? 'bg-emerald-700 text-white' : 'text-stone-600 dark:text-stone-300'"
                    class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg text-xs font-bold cursor-pointer"
                >
                    <History class="w-3.5 h-3.5" />
                    Riwayat Stok
                </button>
            </div>

            <div class="flex items-center gap-3">
                <div class="relative">
                    <Search class="w-4 h-4 text-stone-400 absolute left-3 top-1/2 -translate-y-1/2" />
                    <input
                        v-model="search"
                        type="text"
                        placeholder="Cari nama / SKU / barcode..."
                        class="pl-9 pr-3 py-2 rounded-xl border border-stone-300 dark:border-stone-700 bg-white dark:bg-stone-900 text-xs"
                    />
                </div>
                <button
                    v-if="isAdmin"
                    type="button"
                    @click="openCreate"
                    class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold cursor-pointer"
                >
                    <Plus class="w-4 h-4" />
                    Tambah Produk
                </button>
            </div>
        </div>

        <!-- Tab Daftar Produk -->
        <div v-if="activeTab === 'products'" class="bg-white dark:bg-stone-900 rounded-2xl border border-stone-200 dark:border-stone-800 shadow-xs overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm">
                <thead class="bg-stone-50 dark:bg-stone-800/60 border-b border-stone-200 dark:border-stone-800 text-xs uppercase text-stone-500">
                    <tr>
                        <th class="px-4 py-3">Produk &amp; Kode</th>
                        <th class="px-4 py-3">Kategori</th>
                        <th class="px-4 py-3">Modal</th>
                        <th class="px-4 py-3">Eceran / Grosir</th>
                        <th class="px-4 py-3">Stok</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100 dark:divide-stone-800">
                    <tr v-for="p in filteredProducts" :key="p.id" class="hover:bg-stone-50/70 dark:hover:bg-stone-800/40">
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <img :src="p.image" :alt="p.name" class="w-11 h-11 rounded-lg object-cover border border-stone-200 dark:border-stone-700" />
                                <div>
                                    <div class="font-bold text-stone-900 dark:text-white">{{ p.name }}</div>
                                    <div class="text-[11px] text-stone-500">
                                        {{ p.sku }} &bull; {{ p.unit }}
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-xs font-semibold">{{ p.category?.name }}</td>
                        <td class="px-4 py-3 text-xs text-stone-600 dark:text-stone-400">{{ formatRupiah(p.cost_price) }}</td>
                        <td class="px-4 py-3">
                            <div class="font-bold text-stone-900 dark:text-white">{{ formatRupiah(p.price) }}</div>
                            <div class="text-[11px] text-emerald-700 dark:text-emerald-400 font-semibold">
                                Grosir {{ formatRupiah(p.wholesale_price) }} (min {{ p.wholesale_min_qty }})
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-2">
                                <span
                                    :class="p.stock <= 0 ? 'text-rose-600' : p.stock <= p.min_stock ? 'text-amber-600' : 'text-stone-900 dark:text-white'"
                                    class="font-extrabold"
                                >
                                    {{ p.stock }}
                                </span>
                                <button
                                    type="button"
                                    @click="openRestock(p)"
                                    class="inline-flex items-center gap-1 px-2 py-1 rounded-lg bg-emerald-50 dark:bg-emerald-950/60 hover:bg-emerald-100 text-emerald-800 dark:text-emerald-300 text-[11px] font-bold cursor-pointer"
                                >
                                    <PackagePlus class="w-3.5 h-3.5" />
                                    Mutasi
                                </button>
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <span
                                :class="p.is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-stone-200 text-stone-600'"
                                class="px-2.5 py-1 rounded-full text-[11px] font-bold"
                            >
                                {{ p.is_active ? 'Tersedia' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right space-x-1">
                            <button
                                v-if="isAdmin"
                                type="button"
                                @click="openEdit(p)"
                                class="p-2 rounded-lg text-stone-600 dark:text-stone-300 hover:bg-stone-100 dark:hover:bg-stone-800 cursor-pointer"
                            >
                                <Pencil class="w-4 h-4" />
                            </button>
                            <button
                                v-if="isAdmin"
                                type="button"
                                @click="deleteProduct(p)"
                                class="p-2 rounded-lg text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-950/50 cursor-pointer"
                            >
                                <Trash2 class="w-4 h-4" />
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Tab Riwayat Stok -->
        <div v-else class="bg-white dark:bg-stone-900 rounded-2xl border border-stone-200 dark:border-stone-800 shadow-xs overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm">
                <thead class="bg-stone-50 dark:bg-stone-800/60 border-b border-stone-200 dark:border-stone-800 text-xs uppercase text-stone-500">
                    <tr>
                        <th class="px-4 py-3">Waktu</th>
                        <th class="px-4 py-3">Produk</th>
                        <th class="px-4 py-3">Jenis</th>
                        <th class="px-4 py-3">Jumlah</th>
                        <th class="px-4 py-3">Stok Sebelum &rarr; Sesudah</th>
                        <th class="px-4 py-3">Keterangan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100 dark:divide-stone-800">
                    <tr v-for="mv in stockMovements" :key="mv.id">
                        <td class="px-4 py-3 text-xs text-stone-500">{{ new Date(mv.created_at).toLocaleString('id-ID') }}</td>
                        <td class="px-4 py-3 font-bold">{{ mv.product?.name }}</td>
                        <td class="px-4 py-3">
                            <span :class="movementLabels[mv.type]?.cls" class="px-2 py-0.5 rounded-full text-[11px] font-bold">
                                {{ movementLabels[mv.type]?.text || mv.type }}
                            </span>
                        </td>
                        <td class="px-4 py-3 font-bold">{{ mv.quantity }}</td>
                        <td class="px-4 py-3 font-mono text-xs">{{ mv.before_stock }} &rarr; <strong>{{ mv.after_stock }}</strong></td>
                        <td class="px-4 py-3 text-xs text-stone-500">{{ mv.note }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Modal Mutasi Stok (Masuk / Keluar / Penyesuaian / Rusak) -->
        <div v-if="showStockModal && stockProduct" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-stone-950/60">
            <div class="bg-white dark:bg-stone-900 rounded-3xl max-w-sm w-full p-6 space-y-4 shadow-2xl border border-stone-200 dark:border-stone-800">
                <div class="flex items-center justify-between pb-2 border-b border-stone-200 dark:border-stone-800">
                    <h3 class="font-extrabold text-base">Mutasi Stok Barang</h3>
                    <button type="button" @click="showStockModal = false" class="text-stone-400 hover:text-stone-700 cursor-pointer">
                        <X class="w-5 h-5" />
                    </button>
                </div>
                <div class="text-sm">
                    <div class="font-bold">{{ stockProduct.name }}</div>
                    <div class="text-xs text-stone-500">Stok saat ini: <strong>{{ stockProduct.stock }}</strong> ({{ stockProduct.unit }})</div>
                </div>
                <form @submit.prevent="submitRestock" class="space-y-3 text-sm">
                    <div>
                        <label class="block text-xs font-bold mb-1">Jenis Mutasi *</label>
                        <select v-model="stockForm.type" class="w-full px-3 py-2 rounded-xl border border-stone-300 dark:border-stone-700 bg-white dark:bg-stone-800">
                            <option value="in">Barang Masuk (+)</option>
                            <option value="out">Barang Keluar (-)</option>
                            <option value="damaged">Barang Rusak / Kedaluwarsa (-)</option>
                            <option value="adjustment">Penyesuaian Stok Akhir (=)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold mb-1">Jumlah *</label>
                        <input v-model.number="stockForm.added_stock" type="number" min="1" required class="w-full px-3 py-2 rounded-xl border border-stone-300 dark:border-stone-700 bg-white dark:bg-stone-800 font-bold" />
                    </div>
                    <div>
                        <label class="block text-xs font-bold mb-1">Catatan</label>
                        <input v-model="stockForm.note" type="text" placeholder="Contoh: Restock dari gudang" class="w-full px-3 py-2 rounded-xl border border-stone-300 dark:border-stone-700 bg-white dark:bg-stone-800" />
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="showStockModal = false" class="px-4 py-2 rounded-xl bg-stone-100 dark:bg-stone-800 text-xs font-bold cursor-pointer">
                            Batal
                        </button>
                        <button type="submit" :disabled="stockForm.processing" class="px-4 py-2 rounded-xl bg-emerald-700 text-white text-xs font-bold cursor-pointer">
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Modal Create/Edit Produk -->
        <div v-if="showModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-stone-950/60">
            <div class="bg-white dark:bg-stone-900 rounded-3xl max-w-2xl w-full max-h-[90vh] overflow-y-auto p-6 space-y-4 shadow-2xl border border-stone-200 dark:border-stone-800">
                <div class="flex items-center justify-between pb-3 border-b border-stone-200 dark:border-stone-800">
                    <h3 class="font-extrabold text-lg">
                        {{ editingProduct ? 'Edit Produk' : 'Tambah Produk Baru' }}
                    </h3>
                    <button type="button" @click="showModal = false" class="p-1 text-stone-400 hover:text-stone-700 cursor-pointer">
                        <X class="w-5 h-5" />
                    </button>
                </div>

                <form @submit.prevent="submit" class="space-y-3.5 text-sm">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold mb-1">Nama Produk *</label>
                            <input v-model="form.name" type="text" required class="w-full px-3 py-2 rounded-xl border border-stone-300 dark:border-stone-700 bg-white dark:bg-stone-800" />
                        </div>
                        <div>
                            <label class="block text-xs font-bold mb-1">Kategori *</label>
                            <select v-model="form.category_id" required class="w-full px-3 py-2 rounded-xl border border-stone-300 dark:border-stone-700 bg-white dark:bg-stone-800">
                                <option v-for="c in categories" :key="c.id" :value="c.id">{{ c.name }}</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <label class="block text-xs font-bold mb-1">Kode Produk (SKU)</label>
                            <input v-model="form.sku" type="text" placeholder="Otomatis jika kosong" class="w-full px-3 py-2 rounded-xl border border-stone-300 dark:border-stone-700 bg-white dark:bg-stone-800" />
                        </div>
                        <div>
                            <label class="block text-xs font-bold mb-1">Barcode</label>
                            <input v-model="form.barcode" type="text" placeholder="899..." class="w-full px-3 py-2 rounded-xl border border-stone-300 dark:border-stone-700 bg-white dark:bg-stone-800" />
                        </div>
                        <div>
                            <label class="block text-xs font-bold mb-1">Satuan *</label>
                            <input v-model="form.unit" list="unit-presets" required class="w-full px-3 py-2 rounded-xl border border-stone-300 dark:border-stone-700 bg-white dark:bg-stone-800" />
                            <datalist id="unit-presets">
                                <option v-for="u in unitPresets" :key="u" :value="u" />
                            </datalist>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                        <div>
                            <label class="block text-xs font-bold mb-1">Harga Modal (Rp) *</label>
                            <input v-model.number="form.cost_price" type="number" min="0" required class="w-full px-3 py-2 rounded-xl border border-stone-300 dark:border-stone-700 bg-white dark:bg-stone-800" />
                        </div>
                        <div>
                            <label class="block text-xs font-bold mb-1">Harga Eceran (Rp) *</label>
                            <input v-model.number="form.price" type="number" min="0" required class="w-full px-3 py-2 rounded-xl border border-stone-300 dark:border-stone-700 bg-white dark:bg-stone-800" />
                        </div>
                        <div>
                            <label class="block text-xs font-bold mb-1">Harga Grosir (Rp) *</label>
                            <input v-model.number="form.wholesale_price" type="number" min="0" required class="w-full px-3 py-2 rounded-xl border border-stone-300 dark:border-stone-700 bg-white dark:bg-stone-800" />
                        </div>
                        <div>
                            <label class="block text-xs font-bold mb-1">Min. Qty Grosir *</label>
                            <input v-model.number="form.wholesale_min_qty" type="number" min="1" required class="w-full px-3 py-2 rounded-xl border border-stone-300 dark:border-stone-700 bg-white dark:bg-stone-800" />
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold mb-1">Jumlah Stok *</label>
                            <input v-model.number="form.stock" type="number" min="0" required class="w-full px-3 py-2 rounded-xl border border-stone-300 dark:border-stone-700 bg-white dark:bg-stone-800" />
                        </div>
                        <div>
                            <label class="block text-xs font-bold mb-1">Batas Minimum Stok *</label>
                            <input v-model.number="form.min_stock" type="number" min="0" required class="w-full px-3 py-2 rounded-xl border border-stone-300 dark:border-stone-700 bg-white dark:bg-stone-800" />
                        </div>
                    </div>

                    <div class="p-3.5 rounded-2xl bg-stone-50 dark:bg-stone-800 border border-stone-200 dark:border-stone-700 flex flex-col sm:flex-row gap-4 items-center">
                        <img :src="currentPreview" alt="Preview" class="w-20 h-20 rounded-xl object-cover border border-stone-300 bg-white shrink-0" />
                        <div class="flex-1 space-y-2 w-full">
                            <div>
                                <label class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold cursor-pointer">
                                    <Upload class="w-3.5 h-3.5" />
                                    Unggah Gambar Produk
                                    <input type="file" accept="image/*" @change="onFileChange" class="hidden" />
                                </label>
                                <span v-if="form.image_file" class="ml-2 text-xs text-emerald-600 font-semibold">{{ form.image_file.name }}</span>
                            </div>
                            <select v-model="form.image_url" @change="previewUrl = ''" class="w-full px-3 py-1.5 rounded-xl border border-stone-300 dark:border-stone-700 text-xs bg-white dark:bg-stone-900">
                                <option v-for="img in presetImages" :key="img" :value="img">{{ img.replace('/images/produk/', '') }}</option>
                            </select>
                        </div>
                    </div>

                    <div class="flex items-center gap-6 pt-1">
                        <label class="inline-flex items-center gap-2 text-xs font-semibold cursor-pointer">
                            <input v-model="form.is_active" type="checkbox" class="rounded text-emerald-600" />
                            Status Tersedia (Aktif)
                        </label>
                    </div>

                    <div class="flex justify-end gap-2 pt-3 border-t border-stone-200 dark:border-stone-800">
                        <button type="button" @click="showModal = false" class="px-4 py-2 rounded-xl bg-stone-100 dark:bg-stone-800 font-semibold cursor-pointer">
                            Batal
                        </button>
                        <button type="submit" :disabled="form.processing" class="px-5 py-2 rounded-xl bg-emerald-700 text-white font-bold cursor-pointer">
                            {{ form.processing ? 'Menyimpan...' : 'Simpan Produk' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </AdminLayout>
</template>
