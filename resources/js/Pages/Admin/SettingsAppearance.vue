<script setup>
import { Head } from '@inertiajs/vue3';
import { Sun, Moon, Type } from 'lucide-vue-next';
import AdminLayout from '../../Layouts/AdminLayout.vue';
import { useAppearance } from '../../composables/useAppearance';

const { theme, textSize, setTheme, setTextSize } = useAppearance();
</script>

<template>
    <Head title="Pengaturan Tampilan" />

    <AdminLayout>
        <template #title>Pengaturan Tampilan Aplikasi</template>

        <div class="max-w-xl bg-white dark:bg-stone-900 rounded-2xl border border-stone-200 dark:border-stone-800 p-6 space-y-6">
            <div>
                <h2 class="font-bold text-sm mb-2">Tema Warna</h2>
                <p class="text-xs text-stone-500 mb-3">Preferensi tersimpan otomatis di browser Anda.</p>
                <div class="grid grid-cols-2 gap-3">
                    <button
                        type="button"
                        @click="setTheme('light')"
                        :class="theme === 'light' ? 'border-emerald-600 bg-emerald-50 text-emerald-900' : 'border-stone-200 dark:border-stone-700'"
                        class="p-4 rounded-2xl border flex items-center gap-3 font-bold text-sm cursor-pointer"
                    >
                        <Sun class="w-5 h-5 text-amber-500" />
                        Mode Terang (Light)
                    </button>
                    <button
                        type="button"
                        @click="setTheme('dark')"
                        :class="theme === 'dark' ? 'border-emerald-500 bg-stone-800 text-white' : 'border-stone-200 dark:border-stone-700'"
                        class="p-4 rounded-2xl border flex items-center gap-3 font-bold text-sm cursor-pointer"
                    >
                        <Moon class="w-5 h-5 text-amber-300" />
                        Mode Gelap (Dark)
                    </button>
                </div>
            </div>

            <div>
                <h2 class="font-bold text-sm mb-2 flex items-center gap-2">
                    <Type class="w-4 h-4 text-emerald-600" /> Ukuran Teks
                </h2>
                <div class="grid grid-cols-3 gap-3">
                    <button
                        v-for="sz in [
                            { key: 'sm', label: 'Kecil' },
                            { key: 'md', label: 'Normal' },
                            { key: 'lg', label: 'Besar' },
                        ]"
                        :key="sz.key"
                        type="button"
                        @click="setTextSize(sz.key)"
                        :class="textSize === sz.key ? 'border-emerald-600 bg-emerald-50 dark:bg-emerald-950/50 text-emerald-800 dark:text-emerald-300' : 'border-stone-200 dark:border-stone-700'"
                        class="py-3 rounded-xl border font-bold text-xs cursor-pointer"
                    >
                        {{ sz.label }}
                    </button>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
