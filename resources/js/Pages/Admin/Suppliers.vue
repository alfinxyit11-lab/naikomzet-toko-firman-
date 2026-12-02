<script setup>
import { ref } from 'vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import { Plus, Pencil, Trash2, Truck } from 'lucide-vue-next';
import AdminLayout from '../../Layouts/AdminLayout.vue';
import { formatRupiah } from '../../utils/format';

defineProps({
    suppliers: Array,
});

const editing = ref(null);

const form = useForm({
    name: '',
    company: '',
    phone: '',
    address: '',
    notes: '',
});

const startEdit = (s) => {
    editing.value = s;
    form.name = s.name;
    form.company = s.company || '';
    form.phone = s.phone || '';
    form.address = s.address || '';
    form.notes = s.notes || '';
};

const cancelEdit = () => {
    editing.value = null;
    form.reset();
};

const submit = () => {
    if (editing.value) {
        form.put(`/admin/supplier/${editing.value.id}`, { onSuccess: () => cancelEdit() });
    } else {
        form.post('/admin/supplier', { onSuccess: () => form.reset() });
    }
};

const remove = (s) => {
    if (confirm(`Yakin ingin menghapus supplier "${s.name}"?`)) {
        router.delete(`/admin/supplier/${s.id}`);
    }
};
</script>

<template>
    <Head title="Manajemen Supplier" />

    <AdminLayout>
        <template #title>Manajemen Supplier</template>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <div class="lg:col-span-4 bg-white dark:bg-stone-900 rounded-2xl border border-stone-200 dark:border-stone-800 p-5 h-fit">
                <h2 class="font-bold mb-4 flex items-center gap-2">
                    <Truck class="w-4 h-4 text-emerald-600" />
                    {{ editing ? 'Edit Supplier' : 'Tambah Supplier Baru' }}
                </h2>
                <form @submit.prevent="submit" class="space-y-3 text-sm">
                    <div>
                        <label class="block text-xs font-bold mb-1">Nama Supplier *</label>
                        <input v-model="form.name" type="text" required class="w-full px-3 py-2 rounded-xl border border-stone-300 dark:border-stone-700 bg-white dark:bg-stone-800" />
                    </div>
                    <div>
                        <label class="block text-xs font-bold mb-1">Nama Perusahaan (Opsional)</label>
                        <input v-model="form.company" type="text" class="w-full px-3 py-2 rounded-xl border border-stone-300 dark:border-stone-700 bg-white dark:bg-stone-800" />
                    </div>
                    <div>
                        <label class="block text-xs font-bold mb-1">Nomor Telepon</label>
                        <input v-model="form.phone" type="text" class="w-full px-3 py-2 rounded-xl border border-stone-300 dark:border-stone-700 bg-white dark:bg-stone-800" />
                    </div>
                    <div>
                        <label class="block text-xs font-bold mb-1">Alamat</label>
                        <textarea v-model="form.address" rows="2" class="w-full px-3 py-2 rounded-xl border border-stone-300 dark:border-stone-700 bg-white dark:bg-stone-800"></textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-bold mb-1">Catatan</label>
                        <input v-model="form.notes" type="text" class="w-full px-3 py-2 rounded-xl border border-stone-300 dark:border-stone-700 bg-white dark:bg-stone-800" />
                    </div>
                    <div class="flex gap-2 pt-2">
                        <button type="submit" :disabled="form.processing" class="flex-1 inline-flex items-center justify-center gap-1.5 py-2.5 rounded-xl bg-emerald-700 text-white font-bold cursor-pointer">
                            <Plus class="w-4 h-4" />
                            {{ editing ? 'Simpan' : 'Tambah Supplier' }}
                        </button>
                        <button v-if="editing" type="button" @click="cancelEdit" class="px-3 py-2.5 rounded-xl bg-stone-100 dark:bg-stone-800 font-semibold cursor-pointer">
                            Batal
                        </button>
                    </div>
                </form>
            </div>

            <div class="lg:col-span-8 bg-white dark:bg-stone-900 rounded-2xl border border-stone-200 dark:border-stone-800 overflow-x-auto">
                <div v-if="suppliers.length === 0" class="p-10 text-center text-sm text-stone-500">
                    Belum ada data supplier.
                </div>
                <table v-else class="w-full text-left text-xs sm:text-sm">
                    <thead class="bg-stone-50 dark:bg-stone-800/60 border-b border-stone-200 dark:border-stone-800 text-xs uppercase text-stone-500">
                        <tr>
                            <th class="px-4 py-3">Supplier</th>
                            <th class="px-4 py-3">Kontak &amp; Alamat</th>
                            <th class="px-4 py-3">Total Pembelian</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100 dark:divide-stone-800">
                        <tr v-for="s in suppliers" :key="s.id">
                            <td class="px-4 py-3">
                                <div class="font-bold">{{ s.name }}</div>
                                <div class="text-xs text-stone-500">{{ s.company || '-' }}</div>
                            </td>
                            <td class="px-4 py-3 text-xs">
                                <div>{{ s.phone || '-' }}</div>
                                <div class="text-stone-500">{{ s.address || '-' }}</div>
                            </td>
                            <td class="px-4 py-3 text-xs">
                                <div class="font-bold text-emerald-700 dark:text-emerald-400">{{ formatRupiah(s.purchases_sum_total_amount || 0) }}</div>
                                <div class="text-stone-500">{{ s.purchases_count }} transaksi</div>
                            </td>
                            <td class="px-4 py-3 text-right space-x-1">
                                <button type="button" @click="startEdit(s)" class="p-2 rounded-lg text-stone-600 dark:text-stone-300 hover:bg-stone-100 dark:hover:bg-stone-800 cursor-pointer">
                                    <Pencil class="w-4 h-4" />
                                </button>
                                <button type="button" @click="remove(s)" class="p-2 rounded-lg text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-950/40 cursor-pointer">
                                    <Trash2 class="w-4 h-4" />
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </AdminLayout>
</template>
