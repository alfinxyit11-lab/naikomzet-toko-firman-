<script setup>
import { computed, ref, watch } from 'vue';
import { Link, useForm, usePage } from '@inertiajs/vue3';
import {
    ShoppingBag,
    ShoppingCart,
    X,
    Plus,
    Minus,
    Trash2,
    MapPin,
    Clock,
    Phone,
    CheckCircle2,
    Search,
    ShieldCheck,
    MessageCircle,
} from 'lucide-vue-next';
import { useCart, formatRupiah } from '../composables/useCart';

const page = usePage();
const store = computed(() => page.props.store || {});
const user = computed(() => page.props.auth?.user || null);
const flash = computed(() => page.props.flash || {});

const {
    cartItems,
    isCartOpen,
    updateQty,
    removeItem,
    clearCart,
    getEffectivePrice,
    totalItems,
    totalAmount,
    totalSavings,
} = useCart();

const lastSubmittedOrder = ref(null);

const form = useForm({
    customer_name: '',
    customer_phone: '',
    delivery_method: 'pickup',
    customer_address: '',
    notes: '',
    items: [],
});

const submitOrder = () => {
    if (cartItems.value.length === 0) return;

    const snapshotItems = cartItems.value.map((i) => ({
        name: i.name,
        unit: i.unit,
        quantity: i.quantity,
        unit_price: getEffectivePrice(i),
        subtotal: getEffectivePrice(i) * i.quantity,
    }));
    const snapshotTotal = totalAmount.value;
    const snapshotCustomer = {
        name: form.customer_name,
        phone: form.customer_phone,
        delivery_method: form.delivery_method,
        address: form.customer_address,
        notes: form.notes,
    };

    form.items = cartItems.value.map((i) => ({
        product_id: i.product_id,
        quantity: i.quantity,
    }));

    form.post('/pesanan', {
        preserveScroll: true,
        onSuccess: () => {
            lastSubmittedOrder.value = {
                code: page.props.flash?.orderCode || 'BARU',
                customer: snapshotCustomer,
                items: snapshotItems,
                total: snapshotTotal,
            };
            clearCart();
            form.reset();
        },
    });
};

const whatsappConfirmUrl = computed(() => {
    const wa = store.value.whatsapp || '6282280666436';
    if (!lastSubmittedOrder.value) {
        return `https://wa.me/${wa}?text=${encodeURIComponent('Halo Toko Firman, saya ingin bertanya stok & harga grosir.')}`;
    }
    const o = lastSubmittedOrder.value;
    const lines = [
        `Halo *Toko Firman*, saya baru saja membuat pesanan:`,
        `Kode Pesanan: *${o.code}*`,
        `Nama: ${o.customer.name}`,
        `No. WA: ${o.customer.phone}`,
        `Pengiriman: ${o.customer.delivery_method === 'pickup' ? 'Ambil di Toko' : 'Antar ke Alamat (' + o.customer.address + ')'}`,
        ``,
        `*Daftar Barang:*`,
        ...o.items.map(
            (item, idx) =>
                `${idx + 1}. ${item.name} (${item.quantity} x ${formatRupiah(item.unit_price)}) = ${formatRupiah(item.subtotal)}`
        ),
        ``,
        `*Total Estimasi: ${formatRupiah(o.total)}*`,
        o.customer.notes ? `Catatan: ${o.customer.notes}` : '',
        `Mohon konfirmasi ketersediaan stok ya, terima kasih!`,
    ]
        .filter(Boolean)
        .join('\n');

    return `https://wa.me/${wa}?text=${encodeURIComponent(lines)}`;
});

watch(
    () => isCartOpen.value,
    (open) => {
        if (open) lastSubmittedOrder.value = null;
    }
);
</script>

<template>
    <div class="min-h-screen flex flex-col bg-stone-50 text-stone-900">
        <!-- Top Info Bar -->
        <div class="bg-emerald-900 text-emerald-50 text-xs py-2 px-4">
            <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-between gap-2">
                <div class="flex items-center gap-4">
                    <span class="inline-flex items-center gap-1.5">
                        <Clock class="w-3.5 h-3.5 text-amber-300" />
                        {{ store.open_hours || 'Setiap Hari, 06.00 – 17.00 WIB' }}
                    </span>
                    <span class="hidden sm:inline-flex items-center gap-1.5">
                        <MapPin class="w-3.5 h-3.5 text-amber-300" />
                        {{ store.address || 'Bandar Lampung' }}
                    </span>
                </div>
                <div class="flex items-center gap-3">
                    <a
                        :href="`https://wa.me/${store.whatsapp || '6282280666436'}`"
                        target="_blank"
                        class="inline-flex items-center gap-1 hover:text-amber-300 transition"
                    >
                        <Phone class="w-3.5 h-3.5" />
                        WhatsApp: +{{ store.whatsapp || '6282280666436' }}
                    </a>
                </div>
            </div>
        </div>

        <!-- Sticky Navbar -->
        <header class="sticky top-0 z-40 bg-white/90 backdrop-blur-md border-b border-stone-200/80">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
                <Link href="/" class="flex items-center gap-2.5 group">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-emerald-600 to-emerald-800 text-white flex items-center justify-center shadow-sm group-hover:scale-105 transition">
                        <ShoppingBag class="w-5 h-5" />
                    </div>
                    <div>
                        <span class="font-extrabold text-lg tracking-tight text-stone-900 block leading-none">
                            {{ store.store_name || 'Toko Firman' }}
                        </span>
                        <span class="text-[11px] font-medium text-emerald-700 tracking-wide">
                            GROSIR & SEMBAKO
                        </span>
                    </div>
                </Link>

                <nav class="hidden md:flex items-center gap-6 text-sm font-medium text-stone-600">
                    <Link href="/" class="hover:text-emerald-700 transition">Katalog Produk</Link>
                    <a href="/#keunggulan" class="hover:text-emerald-700 transition">Keunggulan</a>
                    <a href="/#cara-pesan" class="hover:text-emerald-700 transition">Cara Pesan</a>
                    <Link href="/lacak-pesanan" class="inline-flex items-center gap-1.5 hover:text-emerald-700 transition">
                        <Search class="w-4 h-4" />
                        Lacak Pesanan
                    </Link>
                </nav>

                <div class="flex items-center gap-2.5">
                    <Link
                        v-if="user"
                        href="/admin"
                        class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl text-xs font-semibold bg-stone-100 hover:bg-stone-200 text-stone-800 transition"
                    >
                        <ShieldCheck class="w-4 h-4 text-emerald-700" />
                        <span class="hidden sm:inline">Panel Admin</span>
                    </Link>
                    <Link
                        v-else
                        href="/login"
                        class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl text-xs font-semibold text-stone-600 hover:bg-stone-100 transition"
                    >
                        <ShieldCheck class="w-4 h-4" />
                        <span class="hidden sm:inline">Admin</span>
                    </Link>

                    <button
                        type="button"
                        @click="isCartOpen = true"
                        class="relative inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-semibold shadow-sm transition cursor-pointer"
                    >
                        <ShoppingCart class="w-4 h-4" />
                        <span>Keranjang</span>
                        <span
                            v-if="totalItems > 0"
                            class="ml-0.5 px-2 py-0.5 text-xs font-bold rounded-full bg-amber-400 text-stone-900"
                        >
                            {{ totalItems }}
                        </span>
                    </button>
                </div>
            </div>
        </header>

        <!-- Flash Notification -->
        <div v-if="flash.success && !isCartOpen" class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 mt-4">
            <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 flex items-center justify-between gap-3">
                <div class="flex items-center gap-2.5 text-sm font-medium">
                    <CheckCircle2 class="w-5 h-5 text-emerald-600 shrink-0" />
                    <span>{{ flash.success }}</span>
                </div>
                <Link
                    v-if="flash.orderCode"
                    :href="`/lacak-pesanan?q=${flash.orderCode}`"
                    class="text-xs font-bold px-3 py-1.5 rounded-lg bg-emerald-700 text-white hover:bg-emerald-800 shrink-0"
                >
                    Lacak Pesanan
                </Link>
            </div>
        </div>

        <!-- Main Content -->
        <main class="flex-1">
            <slot />
        </main>

        <!-- Footer -->
        <footer class="bg-stone-900 text-stone-300 mt-16 border-t border-stone-800">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <div class="flex items-center gap-2.5 mb-3">
                        <div class="w-9 h-9 rounded-xl bg-emerald-600 text-white flex items-center justify-center">
                            <ShoppingBag class="w-5 h-5" />
                        </div>
                        <span class="font-bold text-lg text-white">{{ store.store_name || 'Toko Firman' }}</span>
                    </div>
                    <p class="text-sm text-stone-400 leading-relaxed">
                        {{ store.tagline || 'Pusat belanja sembako dan grosir kebutuhan warung dengan harga bersaing dan stok selalu segar.' }}
                    </p>
                </div>

                <div>
                    <h3 class="text-sm font-bold text-white uppercase tracking-wider mb-3">Navigasi Cepat</h3>
                    <ul class="space-y-2 text-sm">
                        <li><Link href="/" class="hover:text-emerald-400 transition">Katalog Produk</Link></li>
                        <li><Link href="/lacak-pesanan" class="hover:text-emerald-400 transition">Lacak Status Pesanan</Link></li>
                        <li><Link href="/login" class="hover:text-emerald-400 transition">Login Admin Toko</Link></li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-sm font-bold text-white uppercase tracking-wider mb-3">Hubungi Kami</h3>
                    <ul class="space-y-2.5 text-sm text-stone-400">
                        <li class="flex items-start gap-2">
                            <MapPin class="w-4 h-4 text-emerald-400 shrink-0 mt-0.5" />
                            <span>{{ store.address }}</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <Clock class="w-4 h-4 text-emerald-400 shrink-0" />
                            <span>{{ store.open_hours }}</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <Phone class="w-4 h-4 text-emerald-400 shrink-0" />
                            <a
                                :href="`https://wa.me/${store.whatsapp || '6282280666436'}`"
                                target="_blank"
                                class="text-emerald-400 hover:underline font-medium"
                            >
                                +{{ store.whatsapp || '6282280666436' }} (WhatsApp)
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-stone-800 py-4 text-center text-xs text-stone-500">
                &copy; {{ new Date().getFullYear() }} {{ store.store_name || 'Toko Firman' }}. Dibangun dengan Laravel, Inertia.js, dan Vue 3.
            </div>
        </footer>

        <!-- Slide-over Cart & Checkout Drawer -->
        <div v-if="isCartOpen" class="fixed inset-0 z-50 flex justify-end">
            <div class="fixed inset-0 bg-stone-950/50 backdrop-blur-xs" @click="isCartOpen = false"></div>

            <div class="relative w-full max-w-md bg-white h-full shadow-2xl flex flex-col z-10">
                <div class="px-5 py-4 border-b border-stone-200 flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <ShoppingCart class="w-5 h-5 text-emerald-700" />
                        <h2 class="font-bold text-lg text-stone-900">Keranjang Belanja</h2>
                    </div>
                    <button
                        type="button"
                        @click="isCartOpen = false"
                        class="p-1.5 rounded-lg text-stone-400 hover:text-stone-700 hover:bg-stone-100 cursor-pointer"
                    >
                        <X class="w-5 h-5" />
                    </button>
                </div>

                <!-- Order Success State -->
                <div v-if="lastSubmittedOrder" class="flex-1 overflow-y-auto p-6 flex flex-col items-center justify-center text-center">
                    <div class="w-16 h-16 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center mb-4">
                        <CheckCircle2 class="w-9 h-9" />
                    </div>
                    <h3 class="text-xl font-extrabold text-stone-900">Pesanan Tercatat!</h3>
                    <p class="text-sm text-stone-600 mt-1">
                        Kode pesanan Anda:
                        <span class="font-mono font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded">
                            {{ lastSubmittedOrder.code }}
                        </span>
                    </p>
                    <p class="text-xs text-stone-500 mt-3 leading-relaxed">
                        Total estimasi <strong>{{ formatRupiah(lastSubmittedOrder.total) }}</strong>. Klik tombol di bawah untuk mengirim rincian pesanan langsung ke WhatsApp Toko Firman.
                    </p>

                    <div class="w-full mt-6 space-y-2.5">
                        <a
                            :href="whatsappConfirmUrl"
                            target="_blank"
                            class="w-full inline-flex items-center justify-center gap-2 px-4 py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm shadow-sm transition"
                        >
                            <MessageCircle class="w-4 h-4" />
                            Kirim Struk ke WhatsApp
                        </a>
                        <Link
                            :href="`/lacak-pesanan?q=${lastSubmittedOrder.code}`"
                            @click="isCartOpen = false"
                            class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-stone-100 hover:bg-stone-200 text-stone-800 font-semibold text-sm transition"
                        >
                            Lacak Status Pesanan
                        </Link>
                    </div>
                </div>

                <!-- Empty Cart -->
                <div v-else-if="cartItems.length === 0" class="flex-1 p-6 flex flex-col items-center justify-center text-center text-stone-500">
                    <ShoppingBag class="w-14 h-14 text-stone-300 mb-3" />
                    <p class="font-semibold text-stone-700">Keranjang masih kosong</p>
                    <p class="text-xs mt-1 max-w-xs">
                        Pilih produk sembako dari katalog untuk mendapatkan harga eceran maupun grosir otomatis.
                    </p>
                </div>

                <!-- Cart Items + Checkout Form -->
                <div v-else class="flex-1 overflow-y-auto p-5 space-y-5">
                    <div class="space-y-3">
                        <div
                            v-for="item in cartItems"
                            :key="item.product_id"
                            class="flex gap-3 p-3 rounded-2xl border border-stone-200 bg-stone-50/70"
                        >
                            <img
                                :src="item.image"
                                :alt="item.name"
                                class="w-16 h-16 rounded-xl object-cover bg-white border border-stone-200 shrink-0"
                            />
                            <div class="flex-1 min-w-0">
                                <div class="flex items-start justify-between gap-2">
                                    <h4 class="font-bold text-sm text-stone-900 truncate">{{ item.name }}</h4>
                                    <button
                                        type="button"
                                        @click="removeItem(item.product_id)"
                                        class="text-stone-400 hover:text-rose-600 cursor-pointer"
                                    >
                                        <Trash2 class="w-4 h-4" />
                                    </button>
                                </div>
                                <p class="text-xs text-stone-500">{{ item.unit }}</p>

                                <div class="mt-1.5 flex items-center gap-2">
                                    <span class="font-bold text-sm text-emerald-700">
                                        {{ formatRupiah(getEffectivePrice(item)) }}
                                    </span>
                                    <span
                                        v-if="item.quantity >= item.wholesale_min_qty"
                                        class="text-[10px] font-bold px-1.5 py-0.5 rounded bg-amber-100 text-amber-800"
                                    >
                                        Harga Grosir!
                                    </span>
                                    <span
                                        v-else
                                        class="text-[10px] text-stone-400"
                                    >
                                        Min {{ item.wholesale_min_qty }} grosir
                                    </span>
                                </div>

                                <div class="mt-2 flex items-center justify-between">
                                    <div class="inline-flex items-center border border-stone-300 rounded-lg bg-white">
                                        <button
                                            type="button"
                                            @click="updateQty(item.product_id, item.quantity - 1)"
                                            class="p-1.5 text-stone-600 hover:bg-stone-100 rounded-l-lg cursor-pointer"
                                        >
                                            <Minus class="w-3.5 h-3.5" />
                                        </button>
                                        <span class="px-3 text-xs font-bold">{{ item.quantity }}</span>
                                        <button
                                            type="button"
                                            @click="updateQty(item.product_id, item.quantity + 1)"
                                            class="p-1.5 text-stone-600 hover:bg-stone-100 rounded-r-lg cursor-pointer"
                                        >
                                            <Plus class="w-3.5 h-3.5" />
                                        </button>
                                    </div>
                                    <span class="text-xs font-bold text-stone-800">
                                        {{ formatRupiah(getEffectivePrice(item) * item.quantity) }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Summary -->
                    <div class="p-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 space-y-1.5 text-sm">
                        <div v-if="totalSavings > 0" class="flex justify-between text-xs text-emerald-700 font-semibold">
                            <span>Hemat Harga Grosir</span>
                            <span>-{{ formatRupiah(totalSavings) }}</span>
                        </div>
                        <div class="flex justify-between font-extrabold text-stone-900 text-base">
                            <span>Total Estimasi</span>
                            <span class="text-emerald-700">{{ formatRupiah(totalAmount) }}</span>
                        </div>
                    </div>

                    <!-- Checkout Form -->
                    <form @submit.prevent="submitOrder" class="space-y-3 pt-2 border-t border-stone-200">
                        <h3 class="font-bold text-sm text-stone-900">Data Pemesan</h3>

                        <div>
                            <label class="block text-xs font-semibold text-stone-700 mb-1">Nama / Nama Warung *</label>
                            <input
                                v-model="form.customer_name"
                                type="text"
                                required
                                placeholder="Contoh: Warung Pak Budi"
                                class="w-full px-3 py-2 rounded-xl border border-stone-300 text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none"
                            />
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-stone-700 mb-1">Nomor WhatsApp *</label>
                            <input
                                v-model="form.customer_phone"
                                type="text"
                                required
                                placeholder="08xxxxxxxxxx"
                                class="w-full px-3 py-2 rounded-xl border border-stone-300 text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none"
                            />
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-stone-700 mb-1">Metode Pengambilan *</label>
                            <div class="grid grid-cols-2 gap-2">
                                <button
                                    type="button"
                                    @click="form.delivery_method = 'pickup'"
                                    :class="
                                        form.delivery_method === 'pickup'
                                            ? 'border-emerald-600 bg-emerald-50 text-emerald-800 font-bold'
                                            : 'border-stone-200 bg-white text-stone-600'
                                    "
                                    class="py-2 px-3 rounded-xl border text-xs transition cursor-pointer"
                                >
                                    Ambil di Toko
                                </button>
                                <button
                                    type="button"
                                    @click="form.delivery_method = 'delivery'"
                                    :class="
                                        form.delivery_method === 'delivery'
                                            ? 'border-emerald-600 bg-emerald-50 text-emerald-800 font-bold'
                                            : 'border-stone-200 bg-white text-stone-600'
                                    "
                                    class="py-2 px-3 rounded-xl border text-xs transition cursor-pointer"
                                >
                                    Antar ke Alamat
                                </button>
                            </div>
                        </div>

                        <div v-if="form.delivery_method === 'delivery'">
                            <label class="block text-xs font-semibold text-stone-700 mb-1">Alamat Pengiriman *</label>
                            <textarea
                                v-model="form.customer_address"
                                rows="2"
                                required
                                placeholder="Tulis alamat lengkap..."
                                class="w-full px-3 py-2 rounded-xl border border-stone-300 text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none"
                            ></textarea>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-stone-700 mb-1">Catatan (Opsional)</label>
                            <input
                                v-model="form.notes"
                                type="text"
                                placeholder="Misal: Minta nota terpisah"
                                class="w-full px-3 py-2 rounded-xl border border-stone-300 text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none"
                            />
                        </div>

                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="w-full py-3 px-4 rounded-xl bg-emerald-700 hover:bg-emerald-800 disabled:opacity-50 text-white font-bold text-sm shadow-sm transition cursor-pointer"
                        >
                            {{ form.processing ? 'Menyimpan Pesanan...' : 'Buat Pesanan Sekarang' }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</template>
