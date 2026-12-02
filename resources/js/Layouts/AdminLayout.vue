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
    ShoppingBag,
    CheckCircle2,
    AlertCircle,
    Calculator,
    BarChart3,
    MonitorSmartphone,
} from 'lucide-vue-next';
import CalculatorModal from '../components/CalculatorModal.vue';

const page = usePage();
const user = computed(() => page.props.auth?.user);
const flash = computed(() => page.props.flash || {});
const currentUrl = computed(() => page.url);
const showCalculator = ref(false);

const navItems = [
    { href: '/admin', label: 'Dashboard', icon: LayoutDashboard, exact: true },
    { href: '/admin/kasir', label: 'Kasir (POS)', icon: MonitorSmartphone },
    { href: '/admin/produk', label: 'Produk & Stok', icon: Package },
    { href: '/admin/kategori', label: 'Kategori', icon: Tags },
    { href: '/admin/pesanan', label: 'Riwayat Transaksi', icon: ClipboardList },
    { href: '/admin/laporan', label: 'Laporan Pendapatan', icon: BarChart3 },
];

const isActive = (item) => {
    if (item.exact) return currentUrl.value === item.href;
    return currentUrl.value.startsWith(item.href);
};
</script>

<template>
    <div class="min-h-screen bg-stone-100 flex flex-col md:flex-row">
        <!-- Sidebar -->
        <aside class="w-full md:w-64 bg-stone-900 text-stone-200 flex flex-col shrink-0 print:hidden">
            <div class="p-5 border-b border-stone-800 flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-emerald-600 text-white flex items-center justify-center">
                    <ShoppingBag class="w-5 h-5" />
                </div>
                <div>
                    <div class="font-extrabold text-white leading-tight">NaikOmzet</div>
                    <div class="text-[11px] text-emerald-400 font-semibold">TOKO FIRMAN &bull; KASIR</div>
                </div>
            </div>

            <nav class="flex-1 p-3 space-y-1">
                <Link
                    v-for="item in navItems"
                    :key="item.href"
                    :href="item.href"
                    :class="
                        isActive(item)
                            ? 'bg-emerald-600 text-white shadow-sm'
                            : 'text-stone-300 hover:bg-stone-800 hover:text-white'
                    "
                    class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition"
                >
                    <component :is="item.icon" class="w-4 h-4" />
                    <span>{{ item.label }}</span>
                </Link>
            </nav>

            <div class="p-3 border-t border-stone-800 space-y-1.5">
                <button
                    type="button"
                    @click="showCalculator = true"
                    class="w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium text-amber-300 hover:bg-stone-800 transition cursor-pointer"
                >
                    <Calculator class="w-4 h-4" />
                    <span>Buka Kalkulator</span>
                </button>
                <Link
                    href="/"
                    class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium text-stone-300 hover:bg-stone-800 hover:text-white transition"
                >
                    <Store class="w-4 h-4 text-emerald-400" />
                    <span>Lihat Halaman Toko</span>
                </Link>
                <Link
                    href="/logout"
                    method="post"
                    as="button"
                    class="w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium text-rose-300 hover:bg-rose-950/60 transition cursor-pointer"
                >
                    <LogOut class="w-4 h-4" />
                    <span>Keluar</span>
                </Link>
            </div>
        </aside>

        <!-- Main Area -->
        <div class="flex-1 flex flex-col min-w-0">
            <header class="bg-white border-b border-stone-200 px-6 py-4 flex items-center justify-between gap-4 print:hidden">
                <h1 class="font-bold text-stone-800 text-lg">
                    <slot name="title">Admin Panel</slot>
                </h1>
                <div class="flex items-center gap-3">
                    <button
                        type="button"
                        @click="showCalculator = true"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-amber-50 hover:bg-amber-100 border border-amber-200 text-amber-900 text-xs font-bold transition cursor-pointer"
                    >
                        <Calculator class="w-3.5 h-3.5" />
                        Kalkulator
                    </button>
                    <div class="text-xs text-stone-500 hidden sm:block">
                        Masuk sebagai <span class="font-bold text-stone-800">{{ user?.name }}</span>
                    </div>
                </div>
            </header>

            <main class="flex-1 p-6 max-w-7xl w-full mx-auto space-y-6">
                <div
                    v-if="flash.success"
                    class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium flex items-center gap-2 print:hidden"
                >
                    <CheckCircle2 class="w-4 h-4 text-emerald-600 shrink-0" />
                    <span>{{ flash.success }}</span>
                </div>
                <div
                    v-if="flash.error"
                    class="p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm font-medium flex items-center gap-2 print:hidden"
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
