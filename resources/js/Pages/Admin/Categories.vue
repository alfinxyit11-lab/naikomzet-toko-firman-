<script setup>
import { ref } from 'vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import { Plus, Trash2, Pencil } from 'lucide-vue-next';
import AdminLayout from '../../Layouts/AdminLayout.vue';

defineProps({
    categories: Array,
});

const editing = ref(null);

const form = useForm({
    name: '',
    description: '',
    sort_order: 1,
});

const startEdit = (cat) => {
    editing.value = cat;
    form.name = cat.name;
    form.description = cat.description || '';
    form.sort_order = cat.sort_order;
};

const cancelEdit = () => {
    editing.value = null;
    form.reset();
};

const submit = () => {
    if (editing.value) {
        form.put(`/admin/kategori/${editing.value.id}`, {
            onSuccess: () => cancelEdit(),
        });
    } else {
        form.post('/admin/kategori', {
            onSuccess: () => form.reset(),
        });
    }
};

const remove = (cat) => {
    if (confirm(`Hapus kategori "${cat.name}"?`)) {
        router.delete(`/admin/kategori/${cat.id}`);
    }
};
</script>

<template>
    <Head title="Kelola Kategori" />

    <AdminLayout>
        <template #title>Kelola Kategori Produk</template>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <!-- Form -->
            <div class="lg:col-span-4 bg-white rounded-2xl border border-stone-200 p-5 shadow-xs h-fit">
                <h2 class="font-bold text-stone-900 mb-4">
                    {{ editing ? 'Edit Kategori' : 'Tambah Kategori Baru' }}
                </h2>
                <form @submit.prevent="submit" class="space-y-3 text-sm">
                    <div>
                        <label class="block text-xs font-bold text-stone-700 mb-1">Nama Kategori *</label>
                        <input v-model="form.name" type="text" required class="w-full px-3 py-2 rounded-xl border border-stone-300" />
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-stone-700 mb-1">Deskripsi</label>
                        <input v-model="form.description" type="text" class="w-full px-3 py-2 rounded-xl border border-stone-300" />
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-stone-700 mb-1">Urutan Tampil</label>
                        <input v-model.number="form.sort_order" type="number" min="0" class="w-full px-3 py-2 rounded-xl border border-stone-300" />
                    </div>

                    <div class="flex gap-2 pt-2">
                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="flex-1 inline-flex items-center justify-center gap-1.5 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-bold cursor-pointer"
                        >
                            <Plus class="w-4 h-4" />
                            {{ editing ? 'Simpan Perubahan' : 'Tambah Kategori' }}
                        </button>
                        <button
                            v-if="editing"
                            type="button"
                            @click="cancelEdit"
                            class="px-3 py-2.5 rounded-xl bg-stone-100 text-stone-700 font-semibold cursor-pointer"
                        >
                            Batal
                        </button>
                    </div>
                </form>
            </div>

            <!-- List -->
            <div class="lg:col-span-8 bg-white rounded-2xl border border-stone-200 shadow-xs overflow-hidden">
                <table class="w-full text-left text-sm">
                    <thead class="bg-stone-50 border-b border-stone-200 text-xs uppercase text-stone-500">
                        <tr>
                            <th class="px-4 py-3">Urutan</th>
                            <th class="px-4 py-3">Nama Kategori</th>
                            <th class="px-4 py-3">Produk</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        <tr v-for="c in categories" :key="c.id" class="hover:bg-stone-50/70">
                            <td class="px-4 py-3 font-mono text-xs text-stone-500">#{{ c.sort_order }}</td>
                            <td class="px-4 py-3">
                                <div class="font-bold text-stone-900">{{ c.name }}</div>
                                <div class="text-xs text-stone-500">{{ c.description }}</div>
                            </td>
                            <td class="px-4 py-3 font-semibold text-emerald-700">{{ c.products_count }} produk</td>
                            <td class="px-4 py-3 text-right space-x-1">
                                <button type="button" @click="startEdit(c)" class="p-2 rounded-lg text-stone-600 hover:bg-stone-100 cursor-pointer">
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
    </AdminLayout>
</template>
