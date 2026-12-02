<script setup>
import { ref, computed } from 'vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import { ArrowLeft, ShoppingCart, Plus, Minus, BadgePercent, Package, MessageCircle } from 'lucide-vue-next';
import PublicLayout from '../Layouts/PublicLayout.vue';
import { useCart, formatRupiah } from '../composables/useCart';

const props = defineProps({
    product: Object,
    relatedProducts: Array,
});

const page = usePage();
const store = computed(() => page.props.store || {});
const { addItem } = useCart();

const qty = ref(1);

const activeUnitPrice = computed(() =>
    qty.value >= props.product.wholesale_min_qty
        ? props.product.wholesale_price
        : props.product.price
);

const subtotal = computed(() => activeUnitPrice.value * qty.value);

const waQuickAskUrl = computed(() => {
    const wa = store.value.whatsapp || '6282280666436';
    const text = `Halo Toko Firman, saya ingin memesan ${props.product.name} sebanyak ${qty.value} ${props.product.unit}. Apakah stok tersedia?`;
    return `https://wa.me/${wa}?text=${encodeURIComponent(text)}`;
});
</script>

<template>
    <Head :title="product.name" />

    <PublicLayout>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <Link
                href="/"
                class="inline-flex items-center gap-2 text-sm font-semibold text-stone-600 hover:text-emerald-700 mb-6"
            >
                <ArrowLeft class="w-4 h-4" />
                Kembali ke Katalog
            </Link>

            <div class="bg-white rounded-3xl border border-stone-200 shadow-xs overflow-hidden grid grid-cols-1 lg:grid-cols-12">
                <div class="lg:col-span-6 bg-stone-100 aspect-4/3 lg:aspect-auto">
                    <img
                        :src="product.image"
                        :alt="product.name"
                        class="w-full h-full object-cover"
                    />
                </div>

                <div class="lg:col-span-6 p-6 sm:p-10 flex flex-col justify-between space-y-6">
                    <div>
                        <div class="flex flex-wrap items-center gap-2 mb-3">
                            <span class="px-3 py-1 rounded-full bg-emerald-50 text-emerald-800 text-xs font-bold">
                                {{ product.category?.name }}
                            </span>
                            <span class="px-3 py-1 rounded-full bg-stone-100 text-stone-700 text-xs font-semibold inline-flex items-center gap-1">
                                <Package class="w-3.5 h-3.5" />
                                Stok tersedia: {{ product.stock }}
                            </span>
                        </div>

                        <h1 class="text-2xl sm:text-3xl font-extrabold text-stone-900">
                            {{ product.name }}
                        </h1>
                        <p class="text-sm text-stone-500 mt-1">Satuan: {{ product.unit }}</p>

                        <p class="text-stone-600 text-sm leading-relaxed mt-4">
                            {{ product.description }}
                        </p>

                        <!-- Pricing Box -->
                        <div class="mt-6 grid grid-cols-2 gap-3">
                            <div
                                :class="qty < product.wholesale_min_qty ? 'border-emerald-600 bg-emerald-50/70' : 'border-stone-200 bg-stone-50'"
                                class="p-4 rounded-2xl border"
                            >
                                <span class="text-xs font-semibold text-stone-500 block">Harga Eceran</span>
                                <span class="text-xl font-extrabold text-stone-900 mt-0.5 block">
                                    {{ formatRupiah(product.price) }}
                                </span>
                                <span class="text-[11px] text-stone-500">1 – {{ product.wholesale_min_qty - 1 }} {{ product.unit }}</span>
                            </div>

                            <div
                                :class="qty >= product.wholesale_min_qty ? 'border-amber-500 bg-amber-50' : 'border-stone-200 bg-stone-50'"
                                class="p-4 rounded-2xl border"
                            >
                                <span class="text-xs font-bold text-amber-800 inline-flex items-center gap-1">
                                    <BadgePercent class="w-3.5 h-3.5" />
                                    Harga Grosir
                                </span>
                                <span class="text-xl font-extrabold text-emerald-700 mt-0.5 block">
                                    {{ formatRupiah(product.wholesale_price) }}
                                </span>
                                <span class="text-[11px] text-amber-800 font-medium">
                                    Minimal {{ product.wholesale_min_qty }} {{ product.unit }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Quantity & Actions -->
                    <div class="pt-4 border-t border-stone-200 space-y-4">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <span class="text-sm font-semibold text-stone-700">Jumlah:</span>
                                <div class="inline-flex items-center border border-stone-300 rounded-xl bg-white">
                                    <button
                                        type="button"
                                        @click="qty = Math.max(1, qty - 1)"
                                        class="p-2.5 text-stone-600 hover:bg-stone-100 rounded-l-xl cursor-pointer"
                                    >
                                        <Minus class="w-4 h-4" />
                                    </button>
                                    <input
                                        v-model.number="qty"
                                        type="number"
                                        min="1"
                                        :max="product.stock"
                                        class="w-14 text-center font-bold text-sm outline-none"
                                    />
                                    <button
                                        type="button"
                                        @click="qty = Math.min(product.stock, qty + 1)"
                                        class="p-2.5 text-stone-600 hover:bg-stone-100 rounded-r-xl cursor-pointer"
                                    >
                                        <Plus class="w-4 h-4" />
                                    </button>
                                </div>
                            </div>

                            <div class="text-right">
                                <span class="text-xs text-stone-500 block">Subtotal</span>
                                <span class="text-lg font-extrabold text-emerald-700">
                                    {{ formatRupiah(subtotal) }}
                                </span>
                            </div>
                        </div>

                        <div class="flex flex-col sm:flex-row gap-3">
                            <button
                                type="button"
                                :disabled="product.stock <= 0"
                                @click="addItem(product, qty)"
                                class="flex-1 inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 disabled:bg-stone-300 text-white font-bold text-sm shadow-sm transition cursor-pointer"
                            >
                                <ShoppingCart class="w-4 h-4" />
                                Masukkan ke Keranjang
                            </button>
                            <a
                                :href="waQuickAskUrl"
                                target="_blank"
                                class="inline-flex items-center justify-center gap-2 px-5 py-3.5 rounded-xl border border-emerald-600 text-emerald-800 hover:bg-emerald-50 font-bold text-sm transition"
                            >
                                <MessageCircle class="w-4 h-4" />
                                Pesan via WA
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Related Products -->
            <div v-if="relatedProducts.length > 0" class="mt-12">
                <h2 class="text-xl font-extrabold text-stone-900 mb-5">Produk Lainnya</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                    <Link
                        v-for="item in relatedProducts"
                        :key="item.id"
                        :href="`/produk/${item.slug}`"
                        class="bg-white rounded-2xl border border-stone-200 overflow-hidden hover:shadow-md transition"
                    >
                        <img :src="item.image" :alt="item.name" class="w-full aspect-4/3 object-cover" />
                        <div class="p-4">
                            <h3 class="font-bold text-sm text-stone-900 truncate">{{ item.name }}</h3>
                            <p class="text-xs text-stone-500">{{ item.unit }}</p>
                            <p class="text-sm font-extrabold text-emerald-700 mt-2">
                                {{ formatRupiah(item.price) }}
                            </p>
                        </div>
                    </Link>
                </div>
            </div>
        </div>
    </PublicLayout>
</template>
