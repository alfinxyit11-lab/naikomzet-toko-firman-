<script setup>
import { computed, ref } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import {
    LayoutDashboard,
    Package,
    Tags,
    ClipboardList,
    Store,
    LogOut,
    TrendingUp,
    CheckCircle2,
    AlertCircle,
    Calculator,
    BarChart3,
    MonitorSmartphone,
    BellRing,
    Truck,
    ShoppingCart,
    Users,
    Wallet,
    PieChart,
    Settings,
    Palette,
    UserCog,
    Sun,
    Moon,
    Menu,
    X,
} from 'lucide-vue-next';
import CalculatorModal from '../components/CalculatorModal.vue';
import { useAppearance } from '../composables/useAppearance';

const page = usePage();
const user = computed(() => page.props.auth?.user);
const isAdmin = computed(() => user.value?.role === 'admin');
const store = computed(() => page.props.store || {});
const stockAlerts = computed(() => page.props.stockAlerts || { low_count: 0, out_count: 0 });
const totalAlerts = computed(() => (stockAlerts.value.low_count || 0) + (stockAlerts.value.out_count || 0));
const flash = computed(() => page.props.flash || {});
const currentUrl = computed(() => page.url);

const showCalculator = ref(false);
const mobileMenuOpen = ref(false);
const { theme, toggleTheme } = useAppearance();

const navGroups = computed(() => [
    {
        title: 'DASHBOARD',
        items: [
            { href: '/admin', label: 'Dashboard', icon: LayoutDashboard, exact: true },
            {
                href: '/admin/notifikasi-stok',
                label: 'Notifikasi Stok',
                icon: BellRing,
                badge: totalAlerts.value,
            },
        ],
    },
    {
        title: 'OPERASIONAL TOKO',
        items: [
            { href: '/admin/kasir', label: 'Kasir (POS)', icon: MonitorSmartphone },
            { href: '/admin/produk', label: 'Produk dan Stok', icon: Package },
            { href: '/admin/kategori', label: 'Kategori', icon: Tags },
            ...(isAdmin.value
                ? [
                      { href: '/admin/supplier', label: 'Supplier', icon: Truck },
                      { href: '/admin/pembelian', label: 'Pembelian Barang', icon: ShoppingCart },
                  ]
                : []),
        ],
    },
    {
        title: 'MANAJEMEN',
        items: [
            { href: '/admin/pelanggan', label: 'Pelanggan', icon: Users },
            { href: '/admin/pesanan', label: 'Riwayat Transaksi', icon: ClipboardList },
            { href: '/admin/kas-harian', label: 'Kas Harian', icon: Wallet },
            { href: '/admin/analisis-produk', label: 'Analisis Produk', icon: PieChart },
            ...(isAdmin.value
                ? [{ href: '/admin/laporan', label: 'Laporan Pendapatan', icon: BarChart3 }]
                : []),
        ],
    },
    {
        title: 'PENGATURAN',
        items: [
            ...(isAdmin.value
                ? [{ href: '/admin/pengaturan-toko', label: 'Pengaturan Toko', icon: Settings }]
                : []),
            { href: '/admin/tampilan', label: 'Pengaturan Tampilan', icon: Palette },
            ...(isAdmin.value
                ? [{ href: '/admin/pengguna', label: 'Manajemen Pengguna', icon: UserCog }]
                : []),
        ],
    },
]);

const isActive = (item) => {
    if (item.exact) return currentUrl.value === item.href;
    return currentUrl.value.startsWith(item.href);
};
</script>

<template>
    <div class="min-h-screen bg-stone-100 dark:bg-stone-950 text-stone-900 dark:text-stone-100 flex flex-col md:flex-row transition-colors">
        <!-- Mobile Overlay -->
        <div
            v-if="mobileMenuOpen"
            @click="mobileMenuOpen = false"
            class="fixed inset-0 z-40 bg-stone-950/60 md:hidden"
        ></div>

        <!-- Sidebar -->
        <aside
            :class="mobileMenuOpen ? 'translate-x-0' : '-translate-x-full md:translate-x-0'"
            class="fixed md:sticky top-0 left-0 z-50 h-screen w-64 bg-stone-900 dark:bg-stone-900 text-stone-200 flex flex-col shrink-0 transition-transform duration-200 print:hidden"
        >
            <div class="p-4 border-b border-stone-800 flex items-center justify-between gap-2">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-xl bg-emerald-600 text-white flex items-center justify-center shrink-0">
                        <TrendingUp class="w-5 h-5" />
                    </div>
                    <div class="min-w-0">
                        <div class="font-extrabold text-white leading-tight truncate">NaikOmzet</div>
                        <div class="text-[10px] text-emerald-400 font-semibold truncate uppercase">
                            {{ store.store_name || 'Toko Firman' }}
                        </div>
                    </div>
                </div>
                <button type="button" @click="mobileMenuOpen = false" class="md:hidden text-stone-400 hover:text-white">
                    <X class="w-5 h-5" />
                </button>
            </div>

            <nav class="flex-1 overflow-y-auto p-3 space-y-5">
                <div v-for="group in navGroups" :key="group.title">
                    <div class="px-3 mb-1.5 text-[10px] font-extrabold tracking-wider text-stone-500 uppercase">
                        {{ group.title }}
                    </div>
                    <div class="space-y-0.5">
                        <Link
                            v-for="item in group.items"
                            :key="item.href"
                            :href="item.href"
                            @click="mobileMenuOpen = false"
                            :class="
                                isActive(item)
                                    ? 'bg-emerald-600 text-white shadow-sm'
                                    : 'text-stone-300 hover:bg-stone-800 hover:text-white'
                            "
                            class="flex items-center justify-between gap-2 px-3 py-2 rounded-xl text-xs font-semibold transition"
                        >
                            <span class="flex items-center gap-2.5 truncate">
                                <component :is="item.icon" class="w-4 h-4 shrink-0" />
                                <span class="truncate">{{ item.label }}</span>
                            </span>
                            <span
                                v-if="item.badge > 0"
                                class="px-1.5 py-0.5 rounded-full bg-rose-500 text-white text-[10px] font-extrabold"
                            >
                                {{ item.badge }}
                            </span>
                        </Link>
                    </div>
                </div>
            </nav>

            <div class="p-3 border-t border-stone-800 space-y-1">
                <Link
                    href="/"
                    class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-medium text-stone-300 hover:bg-stone-800 hover:text-white transition"
                >
                    <Store class="w-4 h-4 text-emerald-400" />
                    <span>Halaman Depan</span>
                </Link>
                <Link
                    href="/logout"
                    method="post"
                    as="button"
                    class="w-full flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-medium text-rose-300 hover:bg-rose-950/60 transition cursor-pointer"
                >
                    <LogOut class="w-4 h-4" />
                    <span>Keluar</span>
                </Link>
            </div>
        </aside>

        <!-- Main Area -->
        <div class="flex-1 flex flex-col min-w-0">
            <header class="bg-white dark:bg-stone-900 border-b border-stone-200 dark:border-stone-800 px-4 sm:px-6 py-3.5 flex items-center justify-between gap-3 print:hidden">
                <div class="flex items-center gap-3 min-w-0">
                    <button
                        type="button"
                        @click="mobileMenuOpen = true"
                        class="md:hidden p-2 rounded-xl bg-stone-100 dark:bg-stone-800 text-stone-700 dark:text-stone-200"
                    >
                        <Menu class="w-5 h-5" />
                    </button>
                    <h1 class="font-bold text-stone-800 dark:text-stone-100 text-base sm:text-lg truncate">
                        <slot name="title">NaikOmzet Smart Cashier</slot>
                    </h1>
                </div>

                <div class="flex items-center gap-2">
                    <Link
                        href="/admin/notifikasi-stok"
                        class="relative p-2 rounded-xl bg-stone-100 dark:bg-stone-800 hover:bg-stone-200 dark:hover:bg-stone-700 text-stone-700 dark:text-stone-200 transition"
                        title="Notifikasi Stok"
                    >
                        <BellRing class="w-4 h-4" />
                        <span
                            v-if="totalAlerts > 0"
                            class="absolute -top-1 -right-1 w-4 h-4 rounded-full bg-rose-600 text-white text-[10px] font-bold flex items-center justify-center"
                        >
                            {{ totalAlerts }}
                        </span>
                    </Link>

                    <button
                        type="button"
                        @click="toggleTheme"
                        class="p-2 rounded-xl bg-stone-100 dark:bg-stone-800 hover:bg-stone-200 dark:hover:bg-stone-700 text-stone-700 dark:text-amber-300 transition cursor-pointer"
                        title="Ubah Mode Terang/Gelap"
                    >
                        <Sun v-if="theme === 'dark'" class="w-4 h-4" />
                        <Moon v-else class="w-4 h-4" />
                    </button>

                    <button
                        type="button"
                        @click="showCalculator = true"
                        class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl bg-amber-50 dark:bg-amber-950/50 hover:bg-amber-100 border border-amber-200 dark:border-amber-800 text-amber-900 dark:text-amber-300 text-xs font-bold transition cursor-pointer"
                    >
                        <Calculator class="w-3.5 h-3.5" />
                        <span class="hidden sm:inline">Kalkulator</span>
                    </button>

                    <div class="hidden lg:flex items-center gap-2 pl-2 border-l border-stone-200 dark:border-stone-700 text-xs">
                        <span class="font-bold text-stone-800 dark:text-stone-100">{{ user?.name }}</span>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase bg-emerald-100 dark:bg-emerald-900/60 text-emerald-800 dark:text-emerald-300">
                            {{ user?.role }}
                        </span>
                    </div>
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-6 max-w-7xl w-full mx-auto space-y-6">
                <div
                    v-if="flash.success"
                    class="p-3.5 rounded-xl bg-emerald-50 dark:bg-emerald-950/60 border border-emerald-200 dark:border-emerald-800 text-emerald-800 dark:text-emerald-200 text-sm font-medium flex items-center gap-2 print:hidden"
                >
                    <CheckCircle2 class="w-4 h-4 text-emerald-600 shrink-0" />
                    <span>{{ flash.success }}</span>
                </div>
                <div
                    v-if="flash.error"
                    class="p-3.5 rounded-xl bg-rose-50 dark:bg-rose-950/60 border border-rose-200 dark:border-rose-800 text-rose-800 dark:text-rose-200 text-sm font-medium flex items-center gap-2 print:hidden"
                >
                    <AlertCircle class="w-4 h-4 text-rose-600 shrink-0" />
                    <span>{{ flash.error }}</span>
                </div>

                <slot />
            </main>
        </div>

        <CalculatorModal :open="showCalculator" @close="showCalculator = false" />
    </div>
</template>
