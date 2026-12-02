<script setup>
import { ref } from 'vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import { Plus, Pencil, Trash2, Users, Eye, X } from 'lucide-vue-next';
import AdminLayout from '../../Layouts/AdminLayout.vue';
import { formatRupiah } from '../../utils/format';

defineProps({
    customers: Array,
});

const editing = ref(null);
const selectedCustomer = ref(null);

const form = useForm({
    name: '',
    phone: '',
    address: '',
    notes: '',
});

const startEdit = (c) => {
    editing.value = c;
    form.name = c.name || '';
    form.phone = c.phone || '';
    form.address = c.address || '';
    form.notes = c.notes || '';
};

const cancelEdit = () => {
    editing.value = null;
    form.reset();
};

const submit = () => {
    if (editing.value) {
        form.put(`/admin/pelanggan/${editing.value.id}`, { onSuccess: () => cancelEdit() });
    } else {
        form.post('/admin/pelanggan', { onSuccess: () => form.reset() });
    }
};

const remove = (c) => {
    if (confirm(`Yakin ingin menghapus pelanggan "${c.name || 'Pelanggan Umum'}"?`)) {
        router.delete(`/admin/pelanggan/${c.id}`);
    }
};
</script>

<template>
    <Head title="Manajemen Pelanggan" />

    <AdminLayout>
        <template #title>Manajemen Pelanggan (Nama Opsional)</template>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <div class="lg:col-span-4 bg-white dark:bg-stone-900 rounded-2xl border border-stone-200 dark:border-stone-800 p-5 h-fit">
                <h2 class="font-bold mb-2 flex items-center gap-2">
                    <Users class="w-4 h-4 text-emerald-600" />
                    {{ editing ? 'Edit Pelanggan' : 'Tambah Pelanggan' }}
                </h2>
                <p class="text-[11px] text-stone-500 mb-4">
                    Nama, nomor telepon, dan alamat bersifat opsional. Jika dikosongkan akan tercatat sebagai <strong>Pelanggan Umum</strong>.
                </p>
                <form @submit.prevent="submit" class="space-y-3 text-sm">
                    <div>
                        <label class="block text-xs font-bold mb-1">Nama Pelanggan (Opsional)</label>
                        <input v-model="form.name" type="text" placeholder="Kosongkan = Pelanggan Umum" class="w-full px-3 py-2 rounded-xl border border-stone-300 dark:border-stone-700 bg-white dark:bg-stone-800" />
                    </div>
                    <div>
                        <label class="block text-xs font-bold mb-1">Nomor Telepon (Opsional)</label>
                        <input v-model="form.phone" type="text" class="w-full px-3 py-2 rounded-xl border border-stone-300 dark:border-stone-700 bg-white dark:bg-stone-800" />
                    </div>
                    <div>
                        <label class="block text-xs font-bold mb-1">Alamat (Opsional)</label>
                        <textarea v-model="form.address" rows="2" class="w-full px-3 py-2 rounded-xl border border-stone-300 dark:border-stone-700 bg-white dark:bg-stone-800"></textarea>
                    </div>
                    <div class="flex gap-2 pt-2">
                        <button type="submit" :disabled="form.processing" class="flex-1 inline-flex items-center justify-center gap-1.5 py-2.5 rounded-xl bg-emerald-700 text-white font-bold cursor-pointer">
                            <Plus class="w-4 h-4" />
                            {{ editing ? 'Simpan' : 'Tambah' }}
                        </button>
                        <button v-if="editing" type="button" @click="cancelEdit" class="px-3 py-2.5 rounded-xl bg-stone-100 dark:bg-stone-800 font-semibold cursor-pointer">
                            Batal
                        </button>
                    </div>
                </form>
            </div>

            <div class="lg:col-span-8 bg-white dark:bg-stone-900 rounded-2xl border border-stone-200 dark:border-stone-800 overflow-x-auto">
                <div v-if="customers.length === 0" class="p-10 text-center text-sm text-stone-500">
                    Belum ada data pelanggan.
                </div>
                <table v-else class="w-full text-left text-xs sm:text-sm">
                    <thead class="bg-stone-50 dark:bg-stone-800/60 border-b border-stone-200 dark:border-stone-800 text-xs uppercase text-stone-500">
                        <tr>
                            <th class="px-4 py-3">Pelanggan</th>
                            <th class="px-4 py-3">Kontak</th>
                            <th class="px-4 py-3">Total Belanja</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100 dark:divide-stone-800">
                        <tr v-for="c in customers" :key="c.id">
                            <td class="px-4 py-3 font-bold">{{ c.name || 'Pelanggan Umum' }}</td>
                            <td class="px-4 py-3 text-xs text-stone-500">
                                <div>{{ c.phone || '-' }}</div>
                                <div>{{ c.address || '-' }}</div>
                            </td>
                            <td class="px-4 py-3 text-xs">
                                <div class="font-bold text-emerald-700 dark:text-emerald-400">{{ formatRupiah(c.orders_sum_total_amount || 0) }}</div>
                                <div class="text-stone-500">{{ c.orders_count }} transaksi</div>
                            </td>
                            <td class="px-4 py-3 text-right space-x-1">
                                <button type="button" @click="selectedCustomer = c" class="p-2 rounded-lg text-emerald-700 hover:bg-emerald-50 cursor-pointer" title="Riwayat">
                                    <Eye class="w-4 h-4" />
                                </button>
                                <button type="button" @click="startEdit(c)" class="p-2 rounded-lg text-stone-600 dark:text-stone-300 hover:bg-stone-100 dark:hover:bg-stone-800 cursor-pointer">
                                    <Pencil class="w-4 h-4" />
                                </button>
                                <button type="button" @click="remove(c)" class="p-2 rounded-lg text-rose-600 hover:bg-rose-50 cursor-pointer">
                                    <Trash2 class="w-4 h-4" />
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Modal Riwayat Transaksi Pelanggan -->
        <div v-if="selectedCustomer" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-stone-950/60">
            <div class="bg-white dark:bg-stone-900 rounded-3xl max-w-md w-full p-6 space-y-4 border border-stone-200 dark:border-stone-800">
                <div class="flex items-center justify-between pb-2 border-b border-stone-200 dark:border-stone-800">
                    <h3 class="font-extrabold">Riwayat: {{ selectedCustomer.name }}</h3>
                    <button type="button" @click="selectedCustomer = null" class="cursor-pointer"><X class="w-5 h-5" /></button>
                </div>
                <div v-if="!selectedCustomer.orders?.length" class="text-sm text-stone-500 py-4 text-center">
                    Belum ada transaksi untuk pelanggan ini.
                </div>
                <div v-else class="space-y-2 max-h-72 overflow-y-auto text-xs">
                    <div v-for="o in selectedCustomer.orders" :key="o.id" class="p-3 rounded-xl bg-stone-50 dark:bg-stone-800 flex justify-between">
                        <div>
                            <div class="font-mono font-bold">{{ o.order_code }}</div>
                            <div class="text-stone-500">{{ new Date(o.created_at).toLocaleDateString('id-ID') }}</div>
                        </div>
                        <span class="font-bold text-emerald-700 dark:text-emerald-400">{{ formatRupiah(o.total_amount) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
