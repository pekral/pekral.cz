import { createInertiaApp } from '@inertiajs/vue3';
import { createApp, h } from 'vue';
import AdminLayout from './Layouts/AdminLayout.vue';

const pages = import.meta.glob('./Pages/**/*.vue', { eager: true });

createInertiaApp({
    title: (title) => (title ? `${title} · pekral.cz admin` : 'pekral.cz admin'),
    resolve: (name) => {
        const page = pages[`./Pages/${name}.vue`];

        if (!page) {
            throw new Error(`Unknown admin page: ${name}`);
        }

        page.default.layout ??= name.startsWith('Auth/') ? undefined : AdminLayout;

        return page;
    },
    setup({ el, App, props, plugin }) {
        createApp({ render: () => h(App, props) })
            .use(plugin)
            .mount(el);
    },
    progress: {
        includeCSS: false,
        showSpinner: false,
    },
});
