import { createInertiaApp } from '@inertiajs/vue3';
import axios from 'axios';
import { createApp, h } from 'vue';

const appName = import.meta.env.VITE_APP_NAME || 'Laravel';

createInertiaApp({
    title: (title) => (title ? `${title} - ${appName}` : appName),
    progress: {
        color: '#4B5563',
    },
    setup({ el, App, props, plugin }) {
        const app = createApp({ render: () => h(App, props) });

        // Подключаем встроенные плагины Inertia
        app.use(plugin);

        // 🌟 Делаем axios глобальным
        app.config.globalProperties.$axios = axios;

        // Монтируем приложение в DOM
        app.mount(el);
    },
});
