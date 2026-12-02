<script setup>
import { ref, computed } from 'vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import {
    Sparkles,
    Package,
    Boxes,
    MonitorSmartphone,
    RefreshCw,
    History,
    BarChart3,
    ArrowRight,
    MapPin,
    Clock,
    ShieldCheck,
    Users,
    CheckCircle2,
    Search,
    TrendingUp,
} from 'lucide-vue-next';
import { formatRupiah } from '../utils/format';

const props = defineProps({
    categories: Array,
    products: Array,
    liveStats: Object,
});

const page = usePage();
const store = computed(() => page.props.store || {});
const user = computed(() => page.props.auth?.user || null);

const searchInput = ref('');
const activeCategory = ref('semua');

const filteredProducts = computed(() => {
    const q = searchInput.value.trim().toLowerCase();
    return props.products.filter((p) => {
        const matchCat =
            activeCategory.value === 'semua' || p.category?.slug === activeCategory.value;
        const matchSearch =
            !q ||
            p.name.toLowerCase().includes(q) ||
            (p.unit || '').toLowerCase().includes(q);
        return matchCat && matchSearch;
    });
});

// 6 Fitur Utama sesuai Slide 09 PPT NaikOmzet
const mainFeatures = [
    {
        num: '01',
        icon: Package,
        title: 'Pengelolaan Produk',
        desc: 'Tambah, lihat, ubah, dan hapus data produk sembako lengkap beserta foto dan harga.',
    },
    {
        num: '02',
        icon: Boxes,
        title: 'Pengelolaan Stok',
        desc: 'Mencatat dan memantau jumlah persediaan barang secara real-time dengan peringatan stok menipis.',
    },
    {
        num: '03',
        icon: MonitorSmartphone,
        title: 'Transaksi Penjualan',
        desc: 'Kasir digital cepat: pilih produk, tentukan jumlah, hitung total otomatis, dan cetak struk.',
    },
    {
        num: '04',
        icon: RefreshCw,
        title: 'Pembaruan Stok Otomatis',
        desc: 'Jumlah stok langsung berkurang otomatis setelah transaksi penjualan berhasil disimpan.',
    },
    {
        num: '05',
        icon: History,
        title: 'Riwayat Transaksi',
        desc: 'Melihat kembali seluruh transaksi yang tersimpan secara terstruktur dan mudah ditelusuri.',
    },
    {
        num: '06',
        icon: BarChart3,
        title: 'Laporan Omzet',
        desc: 'Rekap nilai penjualan harian, mingguan, bulanan, dan tahunan lengkap dengan grafik & export CSV.',
    },
];

// Alur Sistem 6 Langkah sesuai Slide 08 PPT NaikOmzet
const systemFlow = [
    { step: '1', title: 'Pilih Produk', sub: 'Produk tersimpan' },
    { step: '2', title: 'Input Jumlah', sub: 'Kuantitas barang' },
    { step: '3', title: 'Hitung Total', sub: 'Total pembayaran' },
    { step: '4', title: 'Simpan Transaksi', sub: 'Data penjualan' },
    { step: '5', title: 'Stok Diperbarui', sub: 'Persediaan terbaru' },
    { step: '6', title: 'Laporan Omzet', sub: 'Ringkasan penjualan' },
];

// Anggota Kelompok sesuai Slide 01 PPT NaikOmzet
const teamMembers = [
    { name: 'Faurel Ridho Permana', npm: '24312107' },
    { name: 'Jefry Altaqqiyuddin', npm: '24312109' },
    { name: 'Alfin Triwahyudi', npm: '24312135' },
];
</script>

<template>
    <Head title="Smart Cashier Toko Firman" />

    <div class="min-h-screen bg-stone-50 text-stone-900 flex flex-col">
        <!-- Top Info Bar -->
        <div class="bg-emerald-950 text-emerald-100 text-xs py-2 px-4">
            <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-between gap-2">
                <div class="flex items-center gap-4">
                    <span class="inline-flex items-center gap-1.5 font-semibold text-amber-300">
                        <Sparkles class="w-3.5 h-3.5" />
                        IF 23 Dx &bull; Mitra: Toko Firman
                    </span>
                    <span class="hidden md:inline-flex items-center gap-1.5">
                        <MapPin class="w-3.5 h-3.5 text-emerald-400" />
                        {{ store.address || 'Labuhan Ratu, Kec. Kedaton, Bandar Lampung' }}
                    </span>
                </div>
                <span class="inline-flex items-center gap-1.5">
                    <Clock class="w-3.5 h-3.5 text-amber-300" />
                    {{ store.open_hours || 'Setiap Hari, 06.00 – 17.00 WIB' }}
                </span>
            </div>
        </div>

        <!-- Sticky Navbar -->
        <header class="sticky top-0 z-40 bg-white/90 backdrop-blur-md border-b border-stone-200/80">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
                <Link href="/" class="flex items-center gap-2.5 group">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-emerald-600 to-emerald-800 text-white flex items-center justify-center shadow-sm group-hover:scale-105 transition">
                        <TrendingUp class="w-5 h-5" />
                    </div>
                    <div>
                        <span class="font-extrabold text-lg tracking-tight text-stone-900 block leading-none">
                            NaikOmzet
                        </span>
                        <span class="text-[11px] font-semibold text-emerald-700 tracking-wide">
                            SMART CASHIER &bull; TOKO FIRMAN
                        </span>
                    </div>
                </Link>

                <nav class="hidden md:flex items-center gap-6 text-sm font-semibold text-stone-600">
                    <a href="#fitur" class="hover:text-emerald-700 transition">Fitur Utama</a>
                    <a href="#alur" class="hover:text-emerald-700 transition">Alur Sistem</a>
                    <a href="#produk" class="hover:text-emerald-700 transition">Etalase Produk</a>
                    <a href="#profil" class="hover:text-emerald-700 transition">Mitra & Tim</a>
                </nav>

                <div class="flex items-center gap-2.5">
                    <Link
                        :href="user ? '/admin' : '/login'"
                        class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs sm:text-sm font-bold shadow-sm hover:shadow-md transition"
                    >
                        <ShieldCheck class="w-4 h-4 text-amber-300" />
                        <span>{{ user ? 'Buka Smart Cashier' : 'Masuk Kasir / Admin' }}</span>
                    </Link>
                </div>
            </div>
        </header>

        <!-- Hero Section -->
        <section class="relative overflow-hidden bg-gradient-to-br from-emerald-950 via-emerald-900 to-stone-900 text-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 lg:py-20 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                <div class="lg:col-span-6 space-y-6 animate-fade-up">
                    <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-emerald-800/80 border border-emerald-600/50 text-amber-300 text-xs font-bold tracking-wide">
                        <Sparkles class="w-3.5 h-3.5" />
                        SOLUSI DIGITAL PENGELOLAAN PENJUALAN UMKM
                    </span>

                    <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight leading-tight">
                        <span class="text-amber-300">NaikOmzet</span> Smart Cashier untuk
                        Toko Firman
                    </h1>

                    <p class="text-emerald-100/90 text-base sm:text-lg leading-relaxed max-w-xl">
                        Aplikasi kasir digital terintegrasi untuk mengelola data produk, stok barang otomatis, transaksi penjualan, riwayat transaksi, hingga laporan omzet harian sampai tahunan.
                    </p>

                    <!-- Live Database Metrics (Sesuai Header PPT: Produk | Transaksi | Omzet Rp) -->
                    <div class="grid grid-cols-3 gap-3 max-w-lg pt-1">
                        <div class="rounded-2xl bg-white/10 border border-white/15 p-3.5 backdrop-blur-xs hover:bg-white/15 transition">
                            <div class="text-[11px] text-emerald-200 font-semibold">Produk</div>
                            <div class="text-2xl font-extrabold text-white mt-0.5">{{ liveStats?.total_products || 0 }}</div>
                        </div>
                        <div class="rounded-2xl bg-white/10 border border-white/15 p-3.5 backdrop-blur-xs hover:bg-white/15 transition">
                            <div class="text-[11px] text-emerald-200 font-semibold">Transaksi</div>
                            <div class="text-2xl font-extrabold text-white mt-0.5">{{ liveStats?.total_transactions || 0 }}</div>
                        </div>
                        <div class="rounded-2xl bg-white/10 border border-white/15 p-3.5 backdrop-blur-xs hover:bg-white/15 transition">
                            <div class="text-[11px] text-emerald-200 font-semibold">Omzet</div>
                            <div class="text-base sm:text-lg font-extrabold text-amber-300 mt-1 truncate">
                                {{ formatRupiah(liveStats?.total_revenue || 0) }}
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-3 pt-2">
                        <Link
                            :href="user ? '/admin/kasir' : '/login'"
                            class="inline-flex items-center gap-2 px-6 py-3.5 rounded-xl bg-amber-400 hover:bg-amber-300 text-stone-950 font-extrabold text-sm shadow-lg hover:-translate-y-0.5 transition"
                        >
                            Buka Kasir Sekarang
                            <ArrowRight class="w-4 h-4" />
                        </Link>
                        <a
                            href="#fitur"
                            class="inline-flex items-center gap-2 px-5 py-3.5 rounded-xl bg-white/10 hover:bg-white/20 border border-white/20 text-white font-semibold text-sm transition"
                        >
                            Pelajari Fitur
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-6 animate-fade-up-delay-1">
                    <div class="relative rounded-3xl overflow-hidden shadow-2xl border-4 border-white/10 aspect-16/10 bg-stone-800">
                        <img
                            :src="store.hero_image || '/images/hero-toko.jpg'"
                            alt="Mitra Toko Firman"
                            class="w-full h-full object-cover"
                        />
                        <div class="absolute inset-0 bg-gradient-to-t from-stone-950/80 via-transparent to-transparent"></div>
                        <div class="absolute bottom-4 left-4 right-4 bg-stone-950/80 backdrop-blur-md border border-white/15 rounded-2xl px-4 py-3 flex items-center justify-between gap-3 animate-float-slow">
                            <div>
                                <div class="text-xs text-amber-300 font-bold">MITRA UMKM: TOKO FIRMAN</div>
                                <div class="text-xs sm:text-sm font-medium text-white">
                                    Labuhan Ratu, Kedaton, Bandar Lampung (Seberang Mie Goyang Palapa)
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 6 Fitur Utama (Slide 09) -->
        <section id="fitur" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16">
            <div class="text-center max-w-2xl mx-auto mb-10 animate-fade-up">
                <span class="text-xs font-bold uppercase tracking-wider text-emerald-700">Ruang Lingkup Sistem</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-stone-900 mt-1">
                    6 Fitur Utama Aplikasi NaikOmzet
                </h2>
                <p class="text-sm text-stone-600 mt-2">
                    Mengintegrasikan produk, stok, transaksi penjualan, riwayat, dan laporan omzet dalam satu platform.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                <div
                    v-for="feat in mainFeatures"
                    :key="feat.num"
                    class="group bg-white rounded-2xl p-6 border border-stone-200/90 shadow-xs hover:shadow-lg hover:-translate-y-1 transition duration-300"
                >
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-700 group-hover:bg-emerald-700 group-hover:text-white flex items-center justify-center transition">
                            <component :is="feat.icon" class="w-5 h-5" />
                        </div>
                        <span class="font-mono text-xs font-extrabold text-stone-300 group-hover:text-emerald-600 transition">
                            {{ feat.num }}
                        </span>
                    </div>
                    <h3 class="font-bold text-stone-900 text-base">{{ feat.title }}</h3>
                    <p class="text-xs text-stone-600 mt-1.5 leading-relaxed">{{ feat.desc }}</p>
                </div>
            </div>
        </section>

        <!-- Alur Kerja 6 Langkah (Slide 08 & 10) -->
        <section id="alur" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16">
            <div class="bg-white rounded-3xl border border-stone-200 p-8 sm:p-10 shadow-xs">
                <div class="text-center max-w-xl mx-auto mb-8">
                    <span class="text-xs font-bold uppercase tracking-wider text-emerald-700">Proses Bisnis</span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-stone-900 mt-1">
                        Alur Kerja Terintegrasi NaikOmzet
                    </h2>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
                    <div
                        v-for="flow in systemFlow"
                        :key="flow.step"
                        class="p-4 rounded-2xl bg-stone-50 border border-stone-200/80 text-center hover:border-emerald-500 hover:bg-emerald-50/40 transition"
                    >
                        <div class="w-8 h-8 rounded-full bg-emerald-700 text-white font-extrabold text-xs flex items-center justify-center mx-auto mb-2.5">
                            {{ flow.step }}
                        </div>
                        <div class="font-bold text-stone-900 text-xs sm:text-sm">{{ flow.title }}</div>
                        <div class="text-[11px] text-stone-500 mt-0.5">{{ flow.sub }}</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Etalase Produk Toko Firman -->
        <section id="produk" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-6">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-emerald-700">Database Produk</span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-stone-900 mt-1">
                        Etalase Sembako Toko Firman
                    </h2>
                </div>

                <div class="relative">
                    <Search class="w-4 h-4 text-stone-400 absolute left-3.5 top-1/2 -translate-y-1/2" />
                    <input
                        v-model="searchInput"
                        type="text"
                        placeholder="Cari produk sembako..."
                        class="w-full sm:w-64 pl-10 pr-4 py-2.5 rounded-xl border border-stone-300 bg-white text-sm focus:ring-2 focus:ring-emerald-500 outline-none"
                    />
                </div>
            </div>

            <div class="flex items-center gap-2 overflow-x-auto pb-3 mb-6">
                <button
                    type="button"
                    @click="activeCategory = 'semua'"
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
                    @click="activeCategory = cat.slug"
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

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-4">
                <div
                    v-for="product in filteredProducts"
                    :key="product.id"
                    class="group bg-white rounded-2xl border border-stone-200 overflow-hidden shadow-xs hover:shadow-lg hover:-translate-y-1 transition duration-300 flex flex-col"
                >
                    <div class="relative aspect-4/3 bg-stone-100 overflow-hidden">
                        <img
                            :src="product.image"
                            :alt="product.name"
                            class="w-full h-full object-cover group-hover:scale-105 transition duration-300"
                        />
                        <span class="absolute top-2.5 right-2.5 px-2 py-0.5 rounded-lg bg-emerald-700/90 text-white text-[10px] font-bold">
                            Stok: {{ product.stock }}
                        </span>
                    </div>
                    <div class="p-3.5 flex-1 flex flex-col justify-between">
                        <div>
                            <span class="text-[10px] font-bold uppercase text-emerald-700">{{ product.category?.name }}</span>
                            <h3 class="font-bold text-stone-900 text-sm line-clamp-1 mt-0.5">{{ product.name }}</h3>
                            <p class="text-[11px] text-stone-500">{{ product.unit }}</p>
                        </div>
                        <div class="mt-3 pt-2.5 border-t border-stone-100">
                            <div class="font-extrabold text-emerald-700 text-sm">{{ formatRupiah(product.price) }}</div>
                            <div class="text-[10px] text-amber-700 font-semibold">
                                Grosir {{ formatRupiah(product.wholesale_price) }} (min {{ product.wholesale_min_qty }})
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Profil Mitra & Tim Pengembang (Slide 01 & 07) -->
        <section id="profil" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="bg-white rounded-3xl border border-stone-200 p-7 shadow-xs space-y-4">
                    <span class="text-xs font-bold uppercase tracking-wider text-emerald-700">Profil Mitra UMKM</span>
                    <h3 class="text-xl font-extrabold text-stone-900">Toko Firman</h3>
                    <p class="text-sm text-stone-600 leading-relaxed">
                        UMKM di bidang perdagangan barang kebutuhan sehari-hari, terutama barang sembako seperti beras, minyak goreng, gula, telur, dan kebutuhan rumah tangga lainnya.
                    </p>
                    <div class="p-4 rounded-2xl bg-stone-50 border border-stone-200 text-xs text-stone-700 space-y-2">
                        <div class="flex items-start gap-2">
                            <MapPin class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5" />
                            <span><strong>Lokasi:</strong> Labuhan Ratu, Kecamatan Kedaton, Kota Bandar Lampung, tepat di seberang Mie Goyang Palapa.</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <CheckCircle2 class="w-4 h-4 text-emerald-600 shrink-0" />
                            <span><strong>Calon Pengguna:</strong> Pemilik Toko, Petugas Kasir, dan Pengguna Internal.</span>
                        </div>
                    </div>
                </div>

                <div class="bg-stone-900 text-white rounded-3xl p-7 shadow-xs space-y-4">
                    <span class="text-xs font-bold uppercase tracking-wider text-amber-300">Tim Pengembang &bull; Kelas IF 23 Dx</span>
                    <h3 class="text-xl font-extrabold flex items-center gap-2">
                        <Users class="w-5 h-5 text-emerald-400" />
                        Anggota Kelompok NaikOmzet
                    </h3>
                    <div class="space-y-2.5 pt-1">
                        <div
                            v-for="m in teamMembers"
                            :key="m.npm"
                            class="flex items-center justify-between p-3.5 rounded-2xl bg-white/5 border border-white/10"
                        >
                            <span class="font-bold text-sm">{{ m.name }}</span>
                            <span class="font-mono text-xs px-2.5 py-1 rounded-lg bg-emerald-600/30 text-emerald-300 font-bold">
                                {{ m.npm }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer class="bg-stone-950 text-stone-400 py-6 px-4 text-center text-xs border-t border-stone-800 mt-auto">
            &copy; {{ new Date().getFullYear() }} <strong>NaikOmzet</strong> &bull; Smart Cashier Berbasis Digital untuk <strong>Toko Firman</strong> (IF 23 Dx).
        </footer>
    </div>
</template>
