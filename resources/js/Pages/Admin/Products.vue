<script setup>
import { ref, computed } from 'vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import { Plus, Pencil, Trash2, X, PackagePlus, Upload } from 'lucide-vue-next';
import AdminLayout from '../../Layouts/AdminLayout.vue';
import { formatRupiah } from '../../composables/useCart';

const props = defineProps({
    products: Array,
    categories: Array,
});

const showModal = ref(false);
const editingProduct = ref(null);
const previewUrl = ref('');

// Restock Modal
const showStockModal = ref(false);
const stockProduct = ref(null);
const stockForm = useForm({
    added_stock: 10,
});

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
    unit: '',
    price: 0,
    wholesale_min_qty: 5,
    wholesale_price: 0,
    stock: 10,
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
    if (file) {
        previewUrl.value = URL.createObjectURL(file);
    } else {
        previewUrl.value = '';
    }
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
    form.unit = product.unit;
    form.price = product.price;
    form.wholesale_min_qty = product.wholesale_min_qty;
    form.wholesale_price = product.wholesale_price;
    form.stock = product.stock;
    form.description = product.description || '';
    form.image_url = product.image || '/images/produk/beras.png';
    form.image_file = null;
    form.is_featured = Boolean(product.is_featured);
    form.is_active = Boolean(product.is_active);
    showModal.value = true;
};

const openRestock = (product) => {
    stockProduct.value = product;
    stockForm.added_stock = 10;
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
            {
                forceFormData: true,
                onSuccess: () => (showModal.value = false),
            }
        );
    } else {
        form.post('/admin/produk', {
            forceFormData: true,
            onSuccess: () => (showModal.value = false),
        });
    }
};

const deleteProduct = (product) => {
    if (confirm(`Hapus produk "${product.name}"?`)) {
        router.delete(`/admin/produk/${product.id}`);
    }
};
</script>

<template>
    <Head title="Kelola Produk & Stok" />

    <AdminLayout>
        <template #title>Kelola Produk & Stok Barang</template>

        <div class="flex justify-between items-center">
            <p class="text-sm text-stone-600">Total {{ products.length }} produk terdaftar di database.</p>
            <button
                type="button"
                @click="openCreate"
                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-bold cursor-pointer"
            >
                <Plus class="w-4 h-4" />
                Tambah Produk
            </button>
        </div>

        <div class="bg-white rounded-2xl border border-stone-200 shadow-xs overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-stone-50 border-b border-stone-200 text-xs uppercase text-stone-500">
                    <tr>
                        <th class="px-4 py-3">Produk</th>
                        <th class="px-4 py-3">Kategori</th>
                        <th class="px-4 py-3">Harga Eceran</th>
                        <th class="px-4 py-3">Harga Grosir</th>
                        <th class="px-4 py-3">Stok</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    <tr v-for="p in products" :key="p.id" class="hover:bg-stone-50/70">
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <img :src="p.image" :alt="p.name" class="w-11 h-11 rounded-lg object-cover border border-stone-200" />
                                <div>
                                    <div class="font-bold text-stone-900">{{ p.name }}</div>
                                    <div class="text-xs text-stone-500">{{ p.unit }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-xs font-semibold text-stone-700">{{ p.category?.name }}</td>
                        <td class="px-4 py-3 font-bold text-stone-900">{{ formatRupiah(p.price) }}</td>
                        <td class="px-4 py-3">
                            <span class="font-bold text-emerald-700">{{ formatRupiah(p.wholesale_price) }}</span>
                            <span class="block text-[11px] text-stone-500">Min. {{ p.wholesale_min_qty }}</span>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-2">
                                <span class="font-bold">{{ p.stock }}</span>
                                <button
                                    type="button"
                                    @click="openRestock(p)"
                                    class="inline-flex items-center gap-1 px-2 py-1 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-800 text-[11px] font-bold cursor-pointer"
                                    title="Tambah Stok Cepat"
                                >
                                    <PackagePlus class="w-3.5 h-3.5" />
                                    +Stok
                                </button>
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <span
                                :class="p.is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-stone-200 text-stone-600'"
                                class="px-2.5 py-1 rounded-full text-[11px] font-bold"
                            >
                                {{ p.is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right space-x-1">
                            <button
                                type="button"
                                @click="openEdit(p)"
                                class="p-2 rounded-lg text-stone-600 hover:bg-stone-100 cursor-pointer"
                                title="Edit"
                            >
                                <Pencil class="w-4 h-4" />
                            </button>
                            <button
                                type="button"
                                @click="deleteProduct(p)"
                                class="p-2 rounded-lg text-rose-600 hover:bg-rose-50 cursor-pointer"
                                title="Hapus"
                            >
                                <Trash2 class="w-4 h-4" />
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Modal Restock Cepat -->
        <div v-if="showStockModal && stockProduct" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-stone-950/50">
            <div class="bg-white rounded-3xl max-w-sm w-full p-6 space-y-4 shadow-2xl">
                <div class="flex items-center justify-between pb-2 border-b border-stone-200">
                    <h3 class="font-extrabold text-base text-stone-900">Tambah Stok Barang</h3>
                    <button type="button" @click="showStockModal = false" class="text-stone-400 hover:text-stone-700 cursor-pointer">
                        <X class="w-5 h-5" />
                    </button>
                </div>
                <div class="text-sm">
                    <div class="font-bold text-stone-900">{{ stockProduct.name }}</div>
                    <div class="text-xs text-stone-500">Stok saat ini: <strong>{{ stockProduct.stock }}</strong> ({{ stockProduct.unit }})</div>
                </div>
                <form @submit.prevent="submitRestock" class="space-y-3">
                    <div>
                        <label class="block text-xs font-bold text-stone-700 mb-1">Jumlah Tambahan Stok *</label>
                        <input
                            v-model.number="stockForm.added_stock"
                            type="number"
                            min="1"
                            required
                            class="w-full px-3 py-2 rounded-xl border border-stone-300 font-bold"
                        />
                        <div class="flex gap-1.5 mt-2">
                            <button
                                v-for="q in [5, 10, 25, 50]"
                                :key="q"
                                type="button"
                                @click="stockForm.added_stock = q"
                                class="px-2.5 py-1 rounded-lg bg-stone-100 hover:bg-stone-200 text-xs font-semibold cursor-pointer"
                            >
                                +{{ q }}
                            </button>
                        </div>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="showStockModal = false" class="px-4 py-2 rounded-xl bg-stone-100 text-xs font-bold cursor-pointer">
                            Batal
                        </button>
                        <button type="submit" :disabled="stockForm.processing" class="px-4 py-2 rounded-xl bg-emerald-700 text-white text-xs font-bold cursor-pointer">
                            Simpan Stok
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Modal Create/Edit Produk + Unggah Gambar -->
        <div v-if="showModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-stone-950/50">
            <div class="bg-white rounded-3xl max-w-xl w-full max-h-[90vh] overflow-y-auto p-6 space-y-4 shadow-2xl">
                <div class="flex items-center justify-between pb-3 border-b border-stone-200">
                    <h3 class="font-extrabold text-lg text-stone-900">
                        {{ editingProduct ? 'Edit Produk' : 'Tambah Produk Baru' }}
                    </h3>
                    <button type="button" @click="showModal = false" class="p-1 text-stone-400 hover:text-stone-700 cursor-pointer">
                        <X class="w-5 h-5" />
                    </button>
                </div>

                <form @submit.prevent="submit" class="space-y-3.5 text-sm">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-stone-700 mb-1">Nama Produk *</label>
                            <input v-model="form.name" type="text" required class="w-full px-3 py-2 rounded-xl border border-stone-300" />
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-stone-700 mb-1">Kategori *</label>
                            <select v-model="form.category_id" required class="w-full px-3 py-2 rounded-xl border border-stone-300">
                                <option v-for="c in categories" :key="c.id" :value="c.id">{{ c.name }}</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-stone-700 mb-1">Satuan *</label>
                            <input v-model="form.unit" type="text" required placeholder="Per karung / Per dus" class="w-full px-3 py-2 rounded-xl border border-stone-300" />
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-stone-700 mb-1">Stok *</label>
                            <input v-model.number="form.stock" type="number" min="0" required class="w-full px-3 py-2 rounded-xl border border-stone-300" />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-stone-700 mb-1">Harga Eceran (Rp) *</label>
                            <input v-model.number="form.price" type="number" min="0" required class="w-full px-3 py-2 rounded-xl border border-stone-300" />
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-stone-700 mb-1">Harga Grosir (Rp) *</label>
                            <input v-model.number="form.wholesale_price" type="number" min="0" required class="w-full px-3 py-2 rounded-xl border border-stone-300" />
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-stone-700 mb-1">Min. Qty Grosir *</label>
                            <input v-model.number="form.wholesale_min_qty" type="number" min="1" required class="w-full px-3 py-2 rounded-xl border border-stone-300" />
                        </div>
                    </div>

                    <!-- Unggah Gambar dengan Live Preview -->
                    <div class="p-3.5 rounded-2xl bg-stone-50 border border-stone-200 flex flex-col sm:flex-row gap-4 items-center">
                        <img :src="currentPreview" alt="Preview" class="w-24 h-24 rounded-xl object-cover border border-stone-300 bg-white shrink-0" />
                        <div class="flex-1 space-y-2.5 w-full">
                            <div>
                                <label class="block text-xs font-bold text-stone-700 mb-1">Unggah Gambar dari Perangkat</label>
                                <label class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold cursor-pointer">
                                    <Upload class="w-3.5 h-3.5" />
                                    Pilih File Gambar
                                    <input type="file" accept="image/*" @change="onFileChange" class="hidden" />
                                </label>
                                <span v-if="form.image_file" class="ml-2 text-xs text-emerald-700 font-semibold">
                                    {{ form.image_file.name }}
                                </span>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-stone-600 mb-1">Atau Pilih Foto Bawaan</label>
                                <select v-model="form.image_url" @change="previewUrl = ''" class="w-full px-3 py-1.5 rounded-xl border border-stone-300 text-xs bg-white">
                                    <option v-for="img in presetImages" :key="img" :value="img">{{ img.replace('/images/produk/', '') }}</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-stone-700 mb-1">Deskripsi</label>
                        <textarea v-model="form.description" rows="2" class="w-full px-3 py-2 rounded-xl border border-stone-300"></textarea>
                    </div>

                    <div class="flex items-center gap-6 pt-1">
                        <label class="inline-flex items-center gap-2 text-xs font-semibold cursor-pointer">
                            <input v-model="form.is_active" type="checkbox" class="rounded text-emerald-600" />
                            Tampilkan di Katalog
                        </label>
                        <label class="inline-flex items-center gap-2 text-xs font-semibold cursor-pointer">
                            <input v-model="form.is_featured" type="checkbox" class="rounded text-emerald-600" />
                            Produk Unggulan
                        </label>
                    </div>

                    <div class="flex justify-end gap-2 pt-3 border-t border-stone-200">
                        <button type="button" @click="showModal = false" class="px-4 py-2 rounded-xl bg-stone-100 text-stone-700 font-semibold cursor-pointer">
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
