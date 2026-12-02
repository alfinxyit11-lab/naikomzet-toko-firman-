<script setup>
import { ref, computed } from 'vue';
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import {
    Search,
    ShoppingCart,
    Sparkles,
    PackageCheck,
    BadgePercent,
    Truck,
    MessageCircle,
    ArrowRight,
    CheckCircle2,
    Eye,
} from 'lucide-vue-next';
import PublicLayout from '../Layouts/PublicLayout.vue';
import { useCart, formatRupiah } from '../composables/useCart';

const props = defineProps({
    categories: Array,
    products: Array,
    filters: Object,
});

const page = usePage();
const store = computed(() => page.props.store || {});
const { addItem } = useCart();

const searchInput = ref(props.filters?.search || '');
const activeCategory = ref(props.filters?.category || 'semua');
const showWholesalePrice = ref(false);

const filteredProducts = computed(() => {
    return props.products.filter((p) => {
        const matchCat =
            activeCategory.value === 'semua' || p.category?.slug === activeCategory.value;
        const q = searchInput.value.trim().toLowerCase();
        const matchSearch =
            !q ||
            p.name.toLowerCase().includes(q) ||
            (p.description || '').toLowerCase().includes(q) ||
            (p.unit || '').toLowerCase().includes(q);
        return matchCat && matchSearch;
    });
});

const selectCategory = (slug) => {
    activeCategory.value = slug;
};

const resetFilters = () => {
    searchInput.value = '';
    activeCategory.value = 'semua';
    router.get('/', {}, { preserveState: true, preserveScroll: true });
};

const advantages = [
    {
        icon: PackageCheck,
        title: 'Stok Lengkap Satu Atap',
        desc: 'Dari beras, minyak goreng, mi instan, gas LPG hingga camilan warung tersedia lengkap.',
    },
    {
        icon: BadgePercent,
        title: 'Harga Grosir Transparan',
        desc: 'Otomatis dapat harga grosir saat membeli sesuai minimal pembelian untuk dijual kembali.',
    },
    {
        icon: Sparkles,
        title: 'Barang Selalu Segar',
        desc: 'Perputaran stok harian yang cepat menjaga kualitas dan tanggal kedaluwarsa tetap aman.',
    },
    {
        icon: Truck,
        title: 'Ambil atau Antar',
        desc: 'Pesan online lalu ambil langsung di toko tanpa antre, atau pilih layanan antar ke warung Anda.',
    },
];

const steps = [
    {
        num: '01',
        title: 'Pilih Barang di Katalog',
        desc: 'Cari kebutuhan sembako atau stok warung, lalu masukkan jumlah yang dibutuhkan ke keranjang.',
    },
    {
        num: '02',
        title: 'Buat Pesanan Online',
        desc: 'Isi nama, nomor WhatsApp, dan pilih ambil di toko atau diantar ke alamat Anda.',
    },
    {
        num: '03',
        title: 'Konfirmasi & Siap Diambil',
        desc: 'Pesanan tersimpan otomatis dan bisa langsung dikonfirmasi lewat WhatsApp dengan satu klik.',
    },
];
</script>

<template>
    <Head title="Katalog Grosir & Sembako" />

    <PublicLayout>
        <!-- Hero Section -->
        <section class="relative overflow-hidden bg-gradient-to-br from-emerald-950 via-emerald-900 to-stone-900 text-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 lg:py-20 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                <div class="lg:col-span-6 space-y-6">
                    <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-emerald-800/80 border border-emerald-600/50 text-amber-300 text-xs font-bold tracking-wide">
                        <Sparkles class="w-3.5 h-3.5" />
                        GROSIR & ECERAN TERPERCAYA
                    </span>

                    <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight leading-tight">
                        Belanja Stok Warung & Sembako Lebih
                        <span class="text-amber-300">Mudah & Hemat</span>
                    </h1>

                    <p class="text-emerald-100/90 text-base sm:text-lg leading-relaxed max-w-xl">
                        {{ store.tagline || 'Pusat grosir beras, minyak goreng, mi instan, telur, dan kebutuhan pokok harian dengan harga bersahabat dan stok selalu segar.' }}
                    </p>

                    <div class="flex flex-wrap items-center gap-3 pt-1">
                        <a
                            href="#katalog"
                            class="inline-flex items-center gap-2 px-6 py-3.5 rounded-xl bg-amber-400 hover:bg-amber-300 text-stone-950 font-extrabold text-sm shadow-lg transition"
                        >
                            Lihat Katalog Produk
                            <ArrowRight class="w-4 h-4" />
                        </a>
                        <a
                            :href="`https://wa.me/${store.whatsapp || '6282280666436'}?text=${encodeURIComponent('Halo Toko Firman, saya mau tanya stok & harga grosir.')}`"
                            target="_blank"
                            class="inline-flex items-center gap-2 px-5 py-3.5 rounded-xl bg-white/10 hover:bg-white/20 border border-white/20 text-white font-semibold text-sm backdrop-blur-xs transition"
                        >
                            <MessageCircle class="w-4 h-4 text-emerald-300" />
                            Tanya via WhatsApp
                        </a>
                    </div>

                    <div class="pt-3 flex flex-wrap gap-6 text-xs text-emerald-200 font-medium">
                        <span class="inline-flex items-center gap-1.5">
                            <CheckCircle2 class="w-4 h-4 text-amber-300" />
                            {{ products.length }} Produk Tersedia
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            <CheckCircle2 class="w-4 h-4 text-amber-300" />
                            Harga Grosir Otomatis
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            <CheckCircle2 class="w-4 h-4 text-amber-300" />
                            Buka Setiap Hari
                        </span>
                    </div>
                </div>

                <div class="lg:col-span-6">
                    <div class="relative rounded-3xl overflow-hidden shadow-2xl border-4 border-white/10 aspect-16/10 bg-stone-800">
                        <img
                            :src="store.hero_image || '/images/hero-toko.jpg'"
                            alt="Suasana Toko Firman Grosir & Sembako"
                            class="w-full h-full object-cover"
                        />
                        <div class="absolute inset-0 bg-gradient-to-t from-stone-950/70 via-transparent to-transparent"></div>
                        <div class="absolute bottom-4 left-4 right-4 flex items-center justify-between gap-3 bg-stone-950/75 backdrop-blur-md border border-white/15 rounded-2xl px-4 py-3">
                            <div>
                                <div class="text-xs text-amber-300 font-bold">TOKO FIRMAN</div>
                                <div class="text-sm font-semibold text-white">Siap Melayani Warung & Rumah Tangga</div>
                            </div>
                            <Link
                                href="/lacak-pesanan"
                                class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-xs font-bold text-white shrink-0 transition"
                            >
                                Lacak Pesanan
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Keunggulan -->
        <section id="keunggulan" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-8 relative z-10">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div
                    v-for="adv in advantages"
                    :key="adv.title"
                    class="bg-white rounded-2xl p-5 border border-stone-200/80 shadow-sm hover:shadow-md transition"
                >
                    <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center mb-3">
                        <component :is="adv.icon" class="w-5 h-5" />
                    </div>
                    <h3 class="font-bold text-stone-900 text-sm">{{ adv.title }}</h3>
                    <p class="text-xs text-stone-600 mt-1 leading-relaxed">{{ adv.desc }}</p>
                </div>
            </div>
        </section>

        <!-- Katalog Produk -->
        <section id="katalog" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-14">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-6">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-emerald-700">Katalog Lengkap</span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-stone-900 mt-1">
                        Produk Sembako & Grosir
                    </h2>
                </div>

                <!-- Search & Price Mode Toggle -->
                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                    <div class="relative">
                        <Search class="w-4 h-4 text-stone-400 absolute left-3.5 top-1/2 -translate-y-1/2" />
                        <input
                            v-model="searchInput"
                            type="text"
                            placeholder="Cari beras, minyak, mie..."
                            class="w-full sm:w-64 pl-10 pr-4 py-2.5 rounded-xl border border-stone-300 bg-white text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none"
                        />
                    </div>

                    <button
                        type="button"
                        @click="showWholesalePrice = !showWholesalePrice"
                        :class="
                            showWholesalePrice
                                ? 'bg-amber-100 border-amber-400 text-amber-900'
                                : 'bg-white border-stone-300 text-stone-700'
                        "
                        class="px-4 py-2.5 rounded-xl border text-xs font-bold transition cursor-pointer inline-flex items-center justify-center gap-1.5"
                    >
                        <BadgePercent class="w-4 h-4" />
                        {{ showWholesalePrice ? 'Mode: Harga Grosir' : 'Lihat Harga Grosir' }}
                    </button>
                </div>
            </div>

            <!-- Category Tabs -->
            <div class="flex items-center gap-2 overflow-x-auto pb-3 mb-6">
                <button
                    type="button"
                    @click="selectCategory('semua')"
                    :class="
                        activeCategory === 'semua'
                            ? 'bg-emerald-700 text-white shadow-sm'
                            : 'bg-white text-stone-700 border border-stone-200 hover:bg-stone-100'
                    "
                    class="px-4 py-2 rounded-full text-xs font-bold whitespace-nowrap transition cursor-pointer"
                >
                    Semua ({{ products.length }})
                </button>
                <button
                    v-for="cat in categories"
                    :key="cat.id"
                    type="button"
                    @click="selectCategory(cat.slug)"
                    :class="
                        activeCategory === cat.slug
                            ? 'bg-emerald-700 text-white shadow-sm'
                            : 'bg-white text-stone-700 border border-stone-200 hover:bg-stone-100'
                    "
                    class="px-4 py-2 rounded-full text-xs font-bold whitespace-nowrap transition cursor-pointer"
                >
                    {{ cat.name }} ({{ cat.products_count }})
                </button>
            </div>

            <!-- Empty Search State -->
            <div
                v-if="filteredProducts.length === 0"
                class="bg-white rounded-3xl border border-stone-200 p-12 text-center"
            >
                <p class="font-bold text-stone-800 text-lg">Produk tidak ditemukan</p>
                <p class="text-sm text-stone-500 mt-1">Coba kata kunci lain atau tampilkan semua kategori.</p>
                <button
                    type="button"
                    @click="resetFilters"
                    class="mt-4 px-5 py-2.5 rounded-xl bg-emerald-700 text-white text-sm font-bold hover:bg-emerald-800 cursor-pointer"
                >
                    Tampilkan Semua Produk
                </button>
            </div>

            <!-- Product Grid -->
            <div v-else class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
                <div
                    v-for="product in filteredProducts"
                    :key="product.id"
                    class="group bg-white rounded-2xl border border-stone-200/90 overflow-hidden shadow-xs hover:shadow-lg hover:-translate-y-0.5 transition flex flex-col"
                >
                    <Link :href="`/produk/${product.slug}`" class="relative aspect-4/3 bg-stone-100 overflow-hidden block">
                        <img
                            :src="product.image"
                            :alt="product.name"
                            class="w-full h-full object-cover group-hover:scale-105 transition duration-300"
                        />
                        <span
                            class="absolute top-3 left-3 px-2.5 py-1 rounded-lg bg-white/90 backdrop-blur-xs text-[11px] font-bold text-stone-800 shadow-xs"
                        >
                            {{ product.category?.name }}
                        </span>
                        <span
                            v-if="product.stock <= 0"
                            class="absolute top-3 right-3 px-2.5 py-1 rounded-lg bg-rose-600 text-white text-[11px] font-bold"
                        >
                            Habis
                        </span>
                        <span
                            v-else
                            class="absolute top-3 right-3 px-2.5 py-1 rounded-lg bg-emerald-700/90 text-white text-[11px] font-semibold"
                        >
                            Stok: {{ product.stock }}
                        </span>
                    </Link>

                    <div class="p-4 flex-1 flex flex-col">
                        <Link :href="`/produk/${product.slug}`" class="hover:text-emerald-700 transition">
                            <h3 class="font-bold text-stone-900 text-base leading-snug line-clamp-1">
                                {{ product.name }}
                            </h3>
                        </Link>
                        <p class="text-xs text-stone-500 mt-0.5">{{ product.unit }}</p>
                        <p class="text-xs text-stone-600 mt-2 line-clamp-2 flex-1 leading-relaxed">
                            {{ product.description }}
                        </p>

                        <div class="mt-4 pt-3 border-t border-stone-100">
                            <div v-if="showWholesalePrice" class="flex items-baseline justify-between">
                                <div>
                                    <span class="text-xs text-amber-700 font-bold block">
                                        Grosir (Min. {{ product.wholesale_min_qty }})
                                    </span>
                                    <span class="text-lg font-extrabold text-emerald-700">
                                        {{ formatRupiah(product.wholesale_price) }}
                                    </span>
                                </div>
                                <span class="text-xs text-stone-400 line-through">
                                    {{ formatRupiah(product.price) }}
                                </span>
                            </div>
                            <div v-else class="flex items-baseline justify-between">
                                <div>
                                    <span class="text-lg font-extrabold text-emerald-700">
                                        {{ formatRupiah(product.price) }}
                                    </span>
                                    <span class="block text-[11px] text-amber-700 font-semibold">
                                        Grosir {{ formatRupiah(product.wholesale_price) }} (min {{ product.wholesale_min_qty }})
                                    </span>
                                </div>
                            </div>

                            <div class="mt-3 flex items-center gap-2">
                                <button
                                    type="button"
                                    :disabled="product.stock <= 0"
                                    @click="addItem(product, 1)"
                                    class="flex-1 inline-flex items-center justify-center gap-1.5 px-3 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 disabled:bg-stone-300 text-white text-xs font-bold transition cursor-pointer"
                                >
                                    <ShoppingCart class="w-3.5 h-3.5" />
                                    + Keranjang
                                </button>
                                <Link
                                    :href="`/produk/${product.slug}`"
                                    class="p-2.5 rounded-xl border border-stone-200 hover:bg-stone-100 text-stone-700 transition"
                                    title="Lihat Detail"
                                >
                                    <Eye class="w-4 h-4" />
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Cara Pemesanan -->
        <section id="cara-pesan" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16">
            <div class="bg-white rounded-3xl border border-stone-200 p-8 sm:p-10 shadow-xs">
                <div class="text-center max-w-xl mx-auto mb-8">
                    <span class="text-xs font-bold uppercase tracking-wider text-emerald-700">Alur Belanja</span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-stone-900 mt-1">
                        Cara Pesan di Toko Firman
                    </h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div
                        v-for="step in steps"
                        :key="step.num"
                        class="p-5 rounded-2xl bg-stone-50 border border-stone-200/70"
                    >
                        <span class="inline-block text-xs font-extrabold px-2.5 py-1 rounded-lg bg-emerald-700 text-white mb-3">
                            Langkah {{ step.num }}
                        </span>
                        <h3 class="font-bold text-stone-900 text-base">{{ step.title }}</h3>
                        <p class="text-xs text-stone-600 mt-1.5 leading-relaxed">{{ step.desc }}</p>
                    </div>
                </div>
            </div>
        </section>
    </PublicLayout>
</template>
