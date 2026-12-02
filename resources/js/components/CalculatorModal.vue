<script setup>
import { ref, onMounted, onUnmounted } from 'vue';
import { X, Delete, Calculator } from 'lucide-vue-next';

const props = defineProps({
    open: Boolean,
});

const emit = defineEmits(['close']);

const expression = ref('');
const display = ref('0');

const append = (val) => {
    if (display.value === '0' && !['.', '+', '-', '*', '/'].includes(val)) {
        display.value = val;
    } else if (display.value === 'Error') {
        display.value = val;
    } else {
        display.value += val;
    }
};

const clearAll = () => {
    expression.value = '';
    display.value = '0';
};

const backspace = () => {
    if (display.value.length <= 1 || display.value === 'Error') {
        display.value = '0';
    } else {
        display.value = display.value.slice(0, -1);
    }
};

const calculate = () => {
    try {
        const sanitized = display.value.replace(/[^0-9+\-*/().%]/g, '');
        if (!sanitized) return;
        const normalized = sanitized.replace(/(\d+(?:\.\d+)?)%/g, '($1/100)');
        // Safe arithmetic evaluation for calculator digits/operators only
        const result = Function(`"use strict"; return (${normalized})`)();
        if (Number.isFinite(result)) {
            expression.value = `${display.value} =`;
            display.value = String(Math.round(result * 10000) / 10000);
        } else {
            display.value = 'Error';
        }
    } catch {
        display.value = 'Error';
    }
};

const handleKeydown = (e) => {
    if (!props.open) return;
    if (e.key === 'Escape') emit('close');
    else if (/^[0-9+\-*/.%()]$/.test(e.key)) append(e.key);
    else if (e.key === 'Enter' || e.key === '=') {
        e.preventDefault();
        calculate();
    } else if (e.key === 'Backspace') backspace();
    else if (e.key === 'Delete') clearAll();
};

onMounted(() => window.addEventListener('keydown', handleKeydown));
onUnmounted(() => window.removeEventListener('keydown', handleKeydown));

const buttons = [
    ['C', '(', ')', '/'],
    ['7', '8', '9', '*'],
    ['4', '5', '6', '-'],
    ['1', '2', '3', '+'],
    ['0', '00', '.', '='],
];
</script>

<template>
    <div v-if="open" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-stone-950/50 backdrop-blur-xs">
        <div class="bg-stone-900 text-white rounded-3xl w-full max-w-xs shadow-2xl border border-stone-700 overflow-hidden">
            <div class="px-4 py-3 bg-stone-800 flex items-center justify-between border-b border-stone-700">
                <div class="flex items-center gap-2 text-xs font-bold text-emerald-400">
                    <Calculator class="w-4 h-4" />
                    KALKULATOR TOKO
                </div>
                <button type="button" @click="emit('close')" class="text-stone-400 hover:text-white cursor-pointer">
                    <X class="w-4 h-4" />
                </button>
            </div>

            <div class="p-4 bg-stone-950 text-right">
                <div class="text-xs text-stone-400 h-4 truncate">{{ expression }}</div>
                <div class="text-3xl font-extrabold font-mono tracking-tight mt-1 truncate">
                    {{ display }}
                </div>
            </div>

            <div class="p-3 space-y-2">
                <div class="flex justify-end">
                    <button
                        type="button"
                        @click="backspace"
                        class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-stone-800 hover:bg-stone-700 text-xs text-stone-300 cursor-pointer"
                    >
                        <Delete class="w-3.5 h-3.5" />
                        Hapus
                    </button>
                </div>

                <div v-for="(row, rIdx) in buttons" :key="rIdx" class="grid grid-cols-4 gap-2">
                    <button
                        v-for="btn in row"
                        :key="btn"
                        type="button"
                        @click="
                            btn === 'C'
                                ? clearAll()
                                : btn === '='
                                  ? calculate()
                                  : append(btn)
                        "
                        :class="[
                            btn === '='
                                ? 'bg-emerald-600 hover:bg-emerald-500 text-white'
                                : ['/', '*', '-', '+', '(', ')'].includes(btn)
                                  ? 'bg-amber-500/20 hover:bg-amber-500/30 text-amber-300'
                                  : btn === 'C'
                                    ? 'bg-rose-500/20 hover:bg-rose-500/30 text-rose-300'
                                    : 'bg-stone-800 hover:bg-stone-700 text-white',
                        ]"
                        class="py-3 rounded-xl font-bold text-base transition cursor-pointer"
                    >
                        {{ btn === '*' ? '×' : btn === '/' ? '÷' : btn }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>
