<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import { Store, Upload } from 'lucide-vue-next';
import AdminLayout from '../../Layouts/AdminLayout.vue';

const props = defineProps({
    settings: Object,
});

const form = useForm({
    store_name: props.settings?.store_name || 'Toko Firman',
    tagline: props.settings?.tagline || '',
    address: props.settings?.address || '',
    whatsapp: props.settings?.whatsapp || '',
    open_hours: props.settings?.open_hours || '',
    logo_file: null,
});

const submit = () => {
    form.post('/admin/pengaturan-toko', { forceFormData: true });
};
</script>

<template>
    <Head title="Pengaturan Toko" />

    <AdminLayout>
        <template #title>Pengaturan Profil Toko Firman</template>

        <div class="max-w-2xl bg-white dark:bg-stone-900 rounded-2xl border border-stone-200 dark:border-stone-800 p-6 shadow-xs">
            <h2 class="font-bold mb-4 flex items-center gap-2">
                <Store class="w-4 h-4 text-emerald-600" />
                Informasi Toko
            </h2>
            <form @submit.prevent="submit" class="space-y-4 text-sm">
                <div>
                    <label class="block text-xs font-bold mb-1">Nama Toko *</label>
                    <input v-model="form.store_name" type="text" required class="w-full px-3.5 py-2 rounded-xl border border-stone-300 dark:border-stone-700 bg-white dark:bg-stone-800" />
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1">Tagline</label>
                    <input v-model="form.tagline" type="text" class="w-full px-3.5 py-2 rounded-xl border border-stone-300 dark:border-stone-700 bg-white dark:bg-stone-800" />
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1">Alamat Lengkap *</label>
                    <textarea v-model="form.address" rows="2" required class="w-full px-3.5 py-2 rounded-xl border border-stone-300 dark:border-stone-700 bg-white dark:bg-stone-800"></textarea>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold mb-1">Nomor Telepon / WA *</label>
                        <input v-model="form.whatsapp" type="text" required class="w-full px-3.5 py-2 rounded-xl border border-stone-300 dark:border-stone-700 bg-white dark:bg-stone-800" />
                    </div>
                    <div>
                        <label class="block text-xs font-bold mb-1">Jam Operasional</label>
                        <input v-model="form.open_hours" type="text" class="w-full px-3.5 py-2 rounded-xl border border-stone-300 dark:border-stone-700 bg-white dark:bg-stone-800" />
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1">Logo Toko (Opsional)</label>
                    <label class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-stone-100 dark:bg-stone-800 text-xs font-bold cursor-pointer">
                        <Upload class="w-4 h-4" />
                        Pilih File Logo
                        <input type="file" accept="image/*" @change="(e) => (form.logo_file = e.target.files[0])" class="hidden" />
                    </label>
                </div>

                <button type="submit" :disabled="form.processing" class="px-6 py-2.5 rounded-xl bg-emerald-700 text-white font-bold text-sm cursor-pointer">
                    {{ form.processing ? 'Menyimpan...' : 'Simpan Pengaturan' }}
                </button>
            </form>
        </div>
    </AdminLayout>
</template>
