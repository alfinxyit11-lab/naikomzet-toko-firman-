<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ShoppingBag, Lock, ArrowLeft } from 'lucide-vue-next';

const form = useForm({
    email: 'admin@tokofirman.id',
    password: '',
    remember: true,
});

const submit = () => {
    form.post('/login', {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <Head title="Login Admin" />

    <div class="min-h-screen bg-stone-100 flex flex-col items-center justify-center p-4">
        <div class="w-full max-w-md bg-white rounded-3xl border border-stone-200 shadow-lg p-8">
            <div class="flex items-center gap-3 mb-6">
                <div class="w-11 h-11 rounded-2xl bg-emerald-700 text-white flex items-center justify-center">
                    <ShoppingBag class="w-6 h-6" />
                </div>
                <div>
                    <h1 class="font-extrabold text-xl text-stone-900">NaikOmzet</h1>
                    <p class="text-xs text-stone-500">Smart Cashier &bull; Mitra Toko Firman</p>
                </div>
            </div>

            <form @submit.prevent="submit" class="space-y-4">
                <div>
                    <label class="block text-xs font-bold text-stone-700 mb-1">Email</label>
                    <input
                        v-model="form.email"
                        type="email"
                        required
                        class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm focus:ring-2 focus:ring-emerald-500 outline-none"
                    />
                    <p v-if="form.errors.email" class="text-xs text-rose-600 mt-1">{{ form.errors.email }}</p>
                </div>

                <div>
                    <label class="block text-xs font-bold text-stone-700 mb-1">Kata Sandi</label>
                    <input
                        v-model="form.password"
                        type="password"
                        required
                        placeholder="Masukkan kata sandi"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm focus:ring-2 focus:ring-emerald-500 outline-none"
                    />
                </div>

                <div class="p-3 rounded-xl bg-amber-50 border border-amber-200 text-xs text-amber-900">
                    <strong>Akun Demo Admin:</strong><br />
                    Email: <code>admin@tokofirman.id</code> | Sandi: <code>password</code>
                </div>

                <button
                    type="submit"
                    :disabled="form.processing"
                    class="w-full inline-flex items-center justify-center gap-2 py-3 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-sm transition cursor-pointer"
                >
                    <Lock class="w-4 h-4" />
                    {{ form.processing ? 'Memeriksa...' : 'Masuk ke Dashboard' }}
                </button>
            </form>

            <div class="mt-6 pt-4 border-t border-stone-100 text-center">
                <Link href="/" class="inline-flex items-center gap-1.5 text-xs font-semibold text-stone-500 hover:text-emerald-700">
                    <ArrowLeft class="w-3.5 h-3.5" />
                    Kembali ke Halaman Utama
                </Link>
            </div>
        </div>
    </div>
</template>
