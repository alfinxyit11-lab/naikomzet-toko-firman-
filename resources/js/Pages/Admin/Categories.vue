<script setup>
import { ref, computed } from 'vue';
import { Head, router, useForm, usePage } from '@inertiajs/vue3';
import { Plus, Trash2, Pencil, Search } from 'lucide-vue-next';
import AdminLayout from '../../Layouts/AdminLayout.vue';

const props = defineProps({
    categories: Array,
});

const page = usePage();
const isAdmin = computed(() => page.props.auth?.user?.role === 'admin');
const search = ref('');
const editing = ref(null);

const filteredCategories = computed(() => {
    const q = search.value.trim().toLowerCase();
    if (!q) return props.categories;
    return props.categories.filter((c) => c.name.toLowerCase().includes(q));
});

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
        form.put(`/admin/kategori/${editing.value.id}`, { onSuccess: () => cancelEdit() });
    } else {
        form.post('/admin/kategori', { onSuccess: () => form.reset() });
    }
};

const remove = (cat) => {
    if (confirm(`Yakin ingin menghapus kategori "${cat.name}"?`)) {
        router.delete(`/admin/kategori/${cat.id}`);
    }
};
</script>

<template>
    <Head title="Kategori Produk" />

    <AdminLayout>
        <template #title>Kelola Kategori Produk</template>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <div v-if="isAdmin" class="lg:col-span-4 bg-white dark:bg-stone-900 rounded-2xl border border-stone-200 dark:border-stone-800 p-5 shadow-xs h-fit">
                <h2 class="font-bold mb-4">{{ editing ? 'Edit Kategori' : 'Tambah Kategori Baru' }}</h2>
                <form @submit.prevent="submit" class="space-y-3 text-sm">
                    <div>
                        <label class="block text-xs font-bold mb-1">Nama Kategori *</label>
                        <input v-model="form.name" type="text" required class="w-full px-3 py-2 rounded-xl border border-stone-300 dark:border-stone-700 bg-white dark:bg-stone-800" />
                    </div>
                    <div>
                        <label class="block text-xs font-bold mb-1">Deskripsi</label>
                        <input v-model="form.description" type="text" class="w-full px-3 py-2 rounded-xl border border-stone-300 dark:border-stone-700 bg-white dark:bg-stone-800" />
                    </div>
                    <div>
                        <label class="block text-xs font-bold mb-1">Urutan Tampil</label>
                        <input v-model.number="form.sort_order" type="number" min="0" class="w-full px-3 py-2 rounded-xl border border-stone-300 dark:border-stone-700 bg-white dark:bg-stone-800" />
                    </div>

                    <div class="flex gap-2 pt-2">
                        <button type="submit" :disabled="form.processing" class="flex-1 inline-flex items-center justify-center gap-1.5 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-bold cursor-pointer">
                            <Plus class="w-4 h-4" />
                            {{ editing ? 'Simpan' : 'Tambah' }}
                        </button>
                        <button v-if="editing" type="button" @click="cancelEdit" class="px-3 py-2.5 rounded-xl bg-stone-100 dark:bg-stone-800 font-semibold cursor-pointer">
                            Batal
                        </button>
                    </div>
                </form>
            </div>

            <div :class="isAdmin ? 'lg:col-span-8' : 'lg:col-span-12'" class="bg-white dark:bg-stone-900 rounded-2xl border border-stone-200 dark:border-stone-800 shadow-xs overflow-hidden">
                <div class="p-4 border-b border-stone-200 dark:border-stone-800 flex items-center justify-between gap-3">
                    <span class="font-bold text-sm">Daftar Kategori ({{ filteredCategories.length }})</span>
                    <div class="relative">
                        <Search class="w-4 h-4 text-stone-400 absolute left-3 top-1/2 -translate-y-1/2" />
                        <input v-model="search" type="text" placeholder="Cari kategori..." class="pl-9 pr-3 py-1.5 rounded-xl border border-stone-300 dark:border-stone-700 bg-white dark:bg-stone-800 text-xs" />
                    </div>
                </div>
                <table class="w-full text-left text-sm">
                    <thead class="bg-stone-50 dark:bg-stone-800/60 border-b border-stone-200 dark:border-stone-800 text-xs uppercase text-stone-500">
                        <tr>
                            <th class="px-4 py-3">Urutan</th>
                            <th class="px-4 py-3">Nama Kategori</th>
                            <th class="px-4 py-3">Jumlah Produk</th>
                            <th v-if="isAdmin" class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100 dark:divide-stone-800">
                        <tr v-for="c in filteredCategories" :key="c.id" class="hover:bg-stone-50/70 dark:hover:bg-stone-800/40">
                            <td class="px-4 py-3 font-mono text-xs text-stone-500">#{{ c.sort_order }}</td>
                            <td class="px-4 py-3">
                                <div class="font-bold">{{ c.name }}</div>
                                <div class="text-xs text-stone-500">{{ c.description }}</div>
                            </td>
                            <td class="px-4 py-3 font-semibold text-emerald-700 dark:text-emerald-400">{{ c.products_count }} produk</td>
                            <td v-if="isAdmin" class="px-4 py-3 text-right space-x-1">
                                <button type="button" @click="startEdit(c)" class="p-2 rounded-lg text-stone-600 dark:text-stone-300 hover:bg-stone-100 dark:hover:bg-stone-800 cursor-pointer">
                                    <Pencil class="w-4 h-4" />
                                </button>
                                <button type="button" @click="remove(c)" class="p-2 rounded-lg text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-950/40 cursor-pointer">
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
