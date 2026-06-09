import 'bootstrap/dist/css/bootstrap.min.css';
import 'bootstrap';
import { createApp, h } from 'vue';
import { createInertiaApp } from '@inertiajs/vue3';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';

createInertiaApp({
    title: (title) => `${title} — Geatel ERP`,
    resolve: (name) => {
        const pages = import.meta.glob([
            './Pages/**/*.vue',
            '../../Modules/*/resources/js/Pages/**/*.vue',
        ]);

        const [module, ...rest] = name.split('/');
        const modulePath = `../../Modules/${module}/resources/js/Pages/${rest.join('/')}.vue`;

        if (pages[modulePath]) {
            return pages[modulePath]();
        }

        return pages[`./Pages/${name}.vue`]();
    },
    setup({ el, App, props, plugin }) {
        createApp({ render: () => h(App, props) })
            .use(plugin)
            .mount(el);
    },
    progress: {
        color: '#3b82f6',
    },
});
