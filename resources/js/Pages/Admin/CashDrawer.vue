<script setup>
import { Head, router, useForm } from '@inertiajs/vue3';
import { Wallet, PlusCircle, MinusCircle, Lock, Printer } from 'lucide-vue-next';
import AdminLayout from '../../Layouts/AdminLayout.vue';
import { formatRupiah } from '../../utils/format';

const props = defineProps({
    todayDrawer: Object,
    summary: Object,
    historyDrawers: Array,
});

const openForm = useForm({
    opening_balance: props.todayDrawer?.opening_balance || 0,
    notes: props.todayDrawer?.notes || '',
});

const txForm = useForm({
    type: 'expense',
    category: 'Operasional Toko',
    payment_method: 'cash',
    amount: 0,
    description: '',
});

const saveOpening = () => openForm.post('/admin/kas-harian/buka');
const submitTx = () => {
    txForm.post('/admin/kas-harian/transaksi', {
        onSuccess: () => {
            txForm.amount = 0;
            txForm.description = '';
        },
    });
};

const closeDrawer = () => {
    if (confirm('Tutup kas harian hari ini? Pastikan uang fisik laci kasir sudah sesuai.')) {
        router.post('/admin/kas-harian/tutup');
    }
};

const expenseCategories = ['Operasional Toko', 'Listrik & Air', 'Plastik & Kemasan', 'Transportasi', 'Lainnya'];
</script>

<template>
    <Head title="Kas Harian" />

    <AdminLayout>
        <template #title>Manajemen Kas Harian</template>

        <!-- Ringkasan Kas Hari Ini (Pisah Tunai vs Non-Tunai) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
            <div class="bg-white dark:bg-stone-900 rounded-2xl p-4 border border-stone-200 dark:border-stone-800">
                <div class="text-xs text-stone-500 font-semibold">Modal Awal Laci</div>
                <div class="text-xl font-extrabold mt-1">{{ formatRupiah(summary.opening_balance) }}</div>
            </div>
            <div class="bg-white dark:bg-stone-900 rounded-2xl p-4 border border-stone-200 dark:border-stone-800">
                <div class="text-xs text-stone-500 font-semibold">Pemasukan Tunai</div>
                <div class="text-xl font-extrabold text-emerald-700 dark:text-emerald-400 mt-1">+{{ formatRupiah(summary.cash_income) }}</div>
            </div>
            <div class="bg-white dark:bg-stone-900 rounded-2xl p-4 border border-stone-200 dark:border-stone-800">
                <div class="text-xs text-stone-500 font-semibold">Pemasukan Non-Tunai (Transfer/QRIS)</div>
                <div class="text-xl font-extrabold text-sky-600 mt-1">{{ formatRupiah(summary.non_cash_income) }}</div>
                <div class="text-[10px] text-stone-400">Tidak masuk laci fisik</div>
            </div>
            <div class="bg-white dark:bg-stone-900 rounded-2xl p-4 border border-stone-200 dark:border-stone-800">
                <div class="text-xs text-stone-500 font-semibold">Pengeluaran Tunai</div>
                <div class="text-xl font-extrabold text-rose-600 mt-1">-{{ formatRupiah(summary.cash_expense) }}</div>
            </div>
            <div class="bg-emerald-700 text-white rounded-2xl p-4 shadow-sm">
                <div class="text-xs text-emerald-100 font-semibold">Saldo Akhir Kas Tunai</div>
                <div class="text-xl font-extrabold mt-1">{{ formatRupiah(summary.expected_cash_closing) }}</div>
                <div class="text-[10px] text-emerald-200">Modal + Masuk Tunai - Keluar Tunai</div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 print:hidden">
            <!-- Modal Awal & Catat Kas -->
            <div class="lg:col-span-5 space-y-5">
                <div class="bg-white dark:bg-stone-900 rounded-2xl border border-stone-200 dark:border-stone-800 p-5">
                    <h2 class="font-bold mb-3 flex items-center gap-2 text-sm">
                        <Wallet class="w-4 h-4 text-emerald-600" />
                        Modal Awal Kasir Hari Ini
                    </h2>
                    <form @submit.prevent="saveOpening" class="space-y-3 text-sm">
                        <div>
                            <label class="block text-xs font-bold mb-1">Nominal Modal Awal (Rp)</label>
                            <input v-model.number="openForm.opening_balance" type="number" min="0" required class="w-full px-3 py-2 rounded-xl border border-stone-300 dark:border-stone-700 bg-white dark:bg-stone-800 font-bold" />
                        </div>
                        <button type="submit" :disabled="openForm.processing" class="w-full py-2.5 rounded-xl bg-stone-900 dark:bg-emerald-700 text-white text-xs font-bold cursor-pointer">
                            Simpan Modal Awal
                        </button>
                    </form>
                </div>

                <div class="bg-white dark:bg-stone-900 rounded-2xl border border-stone-200 dark:border-stone-800 p-5">
                    <h2 class="font-bold mb-3 text-sm">Catat Pemasukan / Pengeluaran Kas</h2>
                    <form @submit.prevent="submitTx" class="space-y-3 text-sm">
                        <div class="grid grid-cols-2 gap-2">
                            <button type="button" @click="txForm.type = 'income'" :class="txForm.type === 'income' ? 'bg-emerald-50 border-emerald-600 text-emerald-800 font-bold' : 'border-stone-200 dark:border-stone-700'" class="py-2 rounded-xl border text-xs flex items-center justify-center gap-1 cursor-pointer">
                                <PlusCircle class="w-3.5 h-3.5" /> Pemasukan
                            </button>
                            <button type="button" @click="txForm.type = 'expense'" :class="txForm.type === 'expense' ? 'bg-rose-50 border-rose-600 text-rose-800 font-bold' : 'border-stone-200 dark:border-stone-700'" class="py-2 rounded-xl border text-xs flex items-center justify-center gap-1 cursor-pointer">
                                <MinusCircle class="w-3.5 h-3.5" /> Pengeluaran
                            </button>
                        </div>

                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label class="block text-xs font-bold mb-1">Kategori</label>
                                <input v-model="txForm.category" list="exp-cats" required class="w-full px-3 py-2 rounded-xl border border-stone-300 dark:border-stone-700 bg-white dark:bg-stone-800 text-xs" />
                                <datalist id="exp-cats">
                                    <option v-for="c in expenseCategories" :key="c" :value="c" />
                                </datalist>
                            </div>
                            <div>
                                <label class="block text-xs font-bold mb-1">Metode</label>
                                <select v-model="txForm.payment_method" class="w-full px-3 py-2 rounded-xl border border-stone-300 dark:border-stone-700 bg-white dark:bg-stone-800 text-xs">
                                    <option value="cash">Tunai (Laci)</option>
                                    <option value="transfer">Transfer Bank</option>
                                    <option value="qris">QRIS</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold mb-1">Nominal (Rp) *</label>
                            <input v-model.number="txForm.amount" type="number" min="1" required class="w-full px-3 py-2 rounded-xl border border-stone-300 dark:border-stone-700 bg-white dark:bg-stone-800 font-bold" />
                        </div>
                        <div>
                            <label class="block text-xs font-bold mb-1">Keterangan</label>
                            <input v-model="txForm.description" type="text" placeholder="Contoh: Beli plastik kresek" class="w-full px-3 py-2 rounded-xl border border-stone-300 dark:border-stone-700 bg-white dark:bg-stone-800 text-xs" />
                        </div>

                        <button type="submit" :disabled="txForm.processing" class="w-full py-2.5 rounded-xl bg-emerald-700 text-white text-xs font-bold cursor-pointer">
                            Catat Transaksi Kas
                        </button>
                    </form>
                </div>
            </div>

            <!-- Riwayat Kas Hari Ini + Penutupan -->
            <div class="lg:col-span-7 space-y-5">
                <div class="bg-white dark:bg-stone-900 rounded-2xl border border-stone-200 dark:border-stone-800 p-5 space-y-4">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <h2 class="font-bold text-sm">Mutasi Kas Hari Ini</h2>
                            <span class="text-xs text-stone-500">Status: <strong class="uppercase">{{ todayDrawer?.status || 'open' }}</strong></span>
                        </div>
                        <div class="flex gap-2">
                            <button type="button" @click="window.print()" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-stone-100 dark:bg-stone-800 text-xs font-bold cursor-pointer">
                                <Printer class="w-3.5 h-3.5" /> Cetak Penutupan
                            </button>
                            <button
                                v-if="todayDrawer && todayDrawer.status !== 'closed'"
                                type="button"
                                @click="closeDrawer"
                                class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-rose-600 text-white text-xs font-bold cursor-pointer"
                            >
                                <Lock class="w-3.5 h-3.5" /> Tutup Kas Hari Ini
                            </button>
                        </div>
                    </div>

                    <div v-if="!todayDrawer?.transactions?.length" class="text-xs text-stone-500 py-8 text-center">
                        Belum ada catatan kas hari ini.
                    </div>
                    <div v-else class="space-y-2 max-h-80 overflow-y-auto">
                        <div v-for="tx in todayDrawer.transactions" :key="tx.id" class="p-3 rounded-xl bg-stone-50 dark:bg-stone-800/60 flex items-center justify-between text-xs">
                            <div>
                                <div class="font-bold">{{ tx.category }} <span class="text-[10px] uppercase px-1.5 py-0.5 rounded bg-stone-200 dark:bg-stone-700 ml-1">{{ tx.payment_method }}</span></div>
                                <div class="text-stone-500">{{ tx.description || '-' }}</div>
                            </div>
                            <span :class="tx.type === 'income' ? 'text-emerald-700 dark:text-emerald-400' : 'text-rose-600'" class="font-extrabold">
                                {{ tx.type === 'income' ? '+' : '-' }}{{ formatRupiah(tx.amount) }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Riwayat Penutupan Kas -->
                <div class="bg-white dark:bg-stone-900 rounded-2xl border border-stone-200 dark:border-stone-800 p-5 overflow-x-auto">
                    <h2 class="font-bold text-sm mb-3">Riwayat Kas Harian</h2>
                    <table class="w-full text-left text-xs">
                        <thead class="border-b border-stone-200 dark:border-stone-800 text-stone-500 uppercase">
                            <tr>
                                <th class="py-2">Tanggal</th>
                                <th class="py-2">Modal</th>
                                <th class="py-2">Masuk Tunai</th>
                                <th class="py-2">Keluar</th>
                                <th class="py-2">Saldo Akhir</th>
                                <th class="py-2">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-100 dark:divide-stone-800">
                            <tr v-for="h in historyDrawers" :key="h.id">
                                <td class="py-2 font-mono">{{ h.date }}</td>
                                <td class="py-2">{{ formatRupiah(h.opening_balance) }}</td>
                                <td class="py-2 text-emerald-700 dark:text-emerald-400">+{{ formatRupiah(h.cash_income) }}</td>
                                <td class="py-2 text-rose-600">-{{ formatRupiah(h.cash_expense) }}</td>
                                <td class="py-2 font-bold">{{ formatRupiah(h.expected_cash_closing) }}</td>
                                <td class="py-2 uppercase font-bold">{{ h.status }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
