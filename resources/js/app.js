import { createApp, h } from 'vue';
import { createInertiaApp } from '@inertiajs/vue3';
import { applyAppearance } from './composables/useAppearance';

applyAppearance();

createInertiaApp({
    title: (title) => (title ? `${title} — NaikOmzet` : 'NaikOmzet — Smart Cashier Toko Firman'),
    resolve: (name) => {
        const pages = import.meta.glob('./Pages/**/*.vue', { eager: true });
        return pages[`./Pages/${name}.vue`];
    },
    setup({ el, App, props, plugin }) {
        createApp({ render: () => h(App, props) })
            .use(plugin)
            .mount(el);
    },
    progress: {
        color: '#059669',
    },
});
