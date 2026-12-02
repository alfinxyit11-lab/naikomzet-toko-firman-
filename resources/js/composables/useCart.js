import { ref, computed, watch } from 'vue';

const STORAGE_KEY = 'toko_firman_cart_v1';

const loadInitialCart = () => {
    try {
        const raw = localStorage.getItem(STORAGE_KEY);
        return raw ? JSON.parse(raw) : [];
    } catch {
        return [];
    }
};

const cartItems = ref(loadInitialCart());
const isCartOpen = ref(false);

watch(
    cartItems,
    (val) => {
        try {
            localStorage.setItem(STORAGE_KEY, JSON.stringify(val));
        } catch {
            // ignore storage quota errors
        }
    },
    { deep: true }
);

export function formatRupiah(amount) {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0,
        maximumFractionDigits: 0,
    }).format(amount || 0);
}

export function useCart() {
    const addItem = (product, qty = 1) => {
        const existing = cartItems.value.find((item) => item.product_id === product.id);
        if (existing) {
            const nextQty = Math.min(product.stock, existing.quantity + qty);
            existing.quantity = nextQty;
            existing.stock = product.stock;
        } else {
            cartItems.value.push({
                product_id: product.id,
                name: product.name,
                slug: product.slug,
                unit: product.unit,
                image: product.image,
                price: Number(product.price),
                wholesale_price: Number(product.wholesale_price),
                wholesale_min_qty: Number(product.wholesale_min_qty),
                stock: Number(product.stock),
                quantity: Math.min(product.stock, Math.max(1, qty)),
            });
        }
        isCartOpen.value = true;
    };

    const updateQty = (productId, qty) => {
        const item = cartItems.value.find((i) => i.product_id === productId);
        if (!item) return;
        if (qty <= 0) {
            removeItem(productId);
            return;
        }
        item.quantity = Math.min(item.stock, qty);
    };

    const removeItem = (productId) => {
        cartItems.value = cartItems.value.filter((i) => i.product_id !== productId);
    };

    const clearCart = () => {
        cartItems.value = [];
    };

    const getEffectivePrice = (item) => {
        return item.quantity >= item.wholesale_min_qty ? item.wholesale_price : item.price;
    };

    const totalItems = computed(() =>
        cartItems.value.reduce((sum, item) => sum + item.quantity, 0)
    );

    const totalAmount = computed(() =>
        cartItems.value.reduce((sum, item) => sum + getEffectivePrice(item) * item.quantity, 0)
    );

    const totalSavings = computed(() =>
        cartItems.value.reduce((sum, item) => {
            const diff = item.price - getEffectivePrice(item);
            return sum + (diff > 0 ? diff * item.quantity : 0);
        }, 0)
    );

    return {
        cartItems,
        isCartOpen,
        addItem,
        updateQty,
        removeItem,
        clearCart,
        getEffectivePrice,
        totalItems,
        totalAmount,
        totalSavings,
    };
}
