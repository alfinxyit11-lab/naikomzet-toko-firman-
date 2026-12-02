<script setup>
import { ref } from 'vue';
import { Head, useForm } from '@inertiajs/vue3';
import { UserPlus, Shield, Pencil } from 'lucide-vue-next';
import AdminLayout from '../../Layouts/AdminLayout.vue';

defineProps({
    users: Array,
});

const editing = ref(null);

const form = useForm({
    name: '',
    email: '',
    role: 'kasir',
    is_active: true,
    password: '',
});

const startEdit = (u) => {
    editing.value = u;
    form.name = u.name;
    form.email = u.email;
    form.role = u.role;
    form.is_active = Boolean(u.is_active);
    form.password = '';
};

const cancelEdit = () => {
    editing.value = null;
    form.reset();
    form.role = 'kasir';
    form.is_active = true;
};

const submit = () => {
    if (editing.value) {
        form.put(`/admin/pengguna/${editing.value.id}`, { onSuccess: () => cancelEdit() });
    } else {
        form.post('/admin/pengguna', { onSuccess: () => cancelEdit() });
    }
};
</script>

<template>
    <Head title="Manajemen Pengguna" />

    <AdminLayout>
        <template #title>Manajemen Pengguna (Admin &amp; Kasir)</template>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <div class="lg:col-span-4 bg-white dark:bg-stone-900 rounded-2xl border border-stone-200 dark:border-stone-800 p-5 h-fit">
                <h2 class="font-bold mb-4 flex items-center gap-2 text-sm">
                    <UserPlus class="w-4 h-4 text-emerald-600" />
                    {{ editing ? 'Edit Pengguna' : 'Tambah Pengguna Baru' }}
                </h2>
                <form @submit.prevent="submit" class="space-y-3 text-sm">
                    <div>
                        <label class="block text-xs font-bold mb-1">Nama *</label>
                        <input v-model="form.name" type="text" required class="w-full px-3 py-2 rounded-xl border border-stone-300 dark:border-stone-700 bg-white dark:bg-stone-800" />
                    </div>
                    <div v-if="!editing">
                        <label class="block text-xs font-bold mb-1">Email *</label>
                        <input v-model="form.email" type="email" required class="w-full px-3 py-2 rounded-xl border border-stone-300 dark:border-stone-700 bg-white dark:bg-stone-800" />
                    </div>
                    <div>
                        <label class="block text-xs font-bold mb-1">Peran (Role) *</label>
                        <select v-model="form.role" class="w-full px-3 py-2 rounded-xl border border-stone-300 dark:border-stone-700 bg-white dark:bg-stone-800">
                            <option value="admin">Admin (Pemilik Toko)</option>
                            <option value="kasir">Kasir (Petugas Kasir)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold mb-1">{{ editing ? 'Kata Sandi Baru (Opsional)' : 'Kata Sandi *' }}</label>
                        <input v-model="form.password" type="password" :required="!editing" class="w-full px-3 py-2 rounded-xl border border-stone-300 dark:border-stone-700 bg-white dark:bg-stone-800" />
                    </div>
                    <label v-if="editing" class="inline-flex items-center gap-2 text-xs font-semibold cursor-pointer">
                        <input v-model="form.is_active" type="checkbox" class="rounded text-emerald-600" />
                        Akun Aktif
                    </label>
                    <div class="flex gap-2 pt-2">
                        <button type="submit" :disabled="form.processing" class="flex-1 py-2.5 rounded-xl bg-emerald-700 text-white font-bold text-xs cursor-pointer">
                            {{ editing ? 'Simpan' : 'Tambah Pengguna' }}
                        </button>
                        <button v-if="editing" type="button" @click="cancelEdit" class="px-3 py-2.5 rounded-xl bg-stone-100 dark:bg-stone-800 text-xs font-semibold cursor-pointer">
                            Batal
                        </button>
                    </div>
                </form>
            </div>

            <div class="lg:col-span-8 bg-white dark:bg-stone-900 rounded-2xl border border-stone-200 dark:border-stone-800 overflow-x-auto">
                <table class="w-full text-left text-xs sm:text-sm">
                    <thead class="bg-stone-50 dark:bg-stone-800/60 border-b border-stone-200 dark:border-stone-800 text-xs uppercase text-stone-500">
                        <tr>
                            <th class="px-4 py-3">Nama &amp; Email</th>
                            <th class="px-4 py-3">Role</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100 dark:divide-stone-800">
                        <tr v-for="u in users" :key="u.id">
                            <td class="px-4 py-3">
                                <div class="font-bold">{{ u.name }}</div>
                                <div class="text-xs text-stone-500">{{ u.email }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <span :class="u.role === 'admin' ? 'bg-emerald-100 text-emerald-800' : 'bg-sky-100 text-sky-800'" class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase">
                                    <Shield class="w-3 h-3" /> {{ u.role }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <span :class="u.is_active ? 'text-emerald-600' : 'text-rose-600'" class="text-xs font-bold">
                                    {{ u.is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right">
                                <button type="button" @click="startEdit(u)" class="p-2 rounded-lg text-stone-600 dark:text-stone-300 hover:bg-stone-100 dark:hover:bg-stone-800 cursor-pointer">
                                    <Pencil class="w-4 h-4" />
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </AdminLayout>
</template>
