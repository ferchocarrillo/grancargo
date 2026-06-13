import '../css/app.css';
import './bootstrap';

import { createInertiaApp } from '@inertiajs/vue3';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import { createApp, h } from 'vue';
import { ZiggyVue } from '../../vendor/tightenco/ziggy';

// PrimeVue
import PrimeVue from 'primevue/config';
import Aura from '@primevue/themes/aura';

// Prime Icons
import 'primeicons/primeicons.css';

const appName = import.meta.env.VITE_APP_NAME || 'Gran Cargo SAS';

createInertiaApp({
    title: (title) => `${title} - ${appName}`,

    resolve: (name) =>
        resolvePageComponent(
            `./Pages/${name}.vue`,
            import.meta.glob('./Pages/**/*.vue'),
        ),

    setup({ el, App, props, plugin }) {

        const app = createApp({
            render: () => h(App, props)
        });

        app.use(plugin);

        app.use(ZiggyVue);

        app.use(PrimeVue, {
            theme: {
                preset: Aura
            }
        });

        app.mount(el);
    },

    progress: {
        color: '#2563eb',
    },
});