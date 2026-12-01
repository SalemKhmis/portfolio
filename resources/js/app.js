import './bootstrap';
import '../css/app.css';

import { createApp, h } from 'vue';
import { createInertiaApp, router } from '@inertiajs/vue3';

function syncDocumentDirection(props) {
    if (!props) return;
    if (props.locale) {
        document.documentElement.setAttribute('lang', props.locale);
    }
    if (props.dir) {
        document.documentElement.setAttribute('dir', props.dir);
    }
}

router.on('navigate', (event) => {
    syncDocumentDirection(event.detail?.page?.props);
});

createInertiaApp({
    resolve: (name) => {
        const pages = import.meta.glob('./Pages/**/*.vue', { eager: true });
        return pages[`./Pages/${name}.vue`];
    },
    setup({ el, App, props, plugin }) {
        syncDocumentDirection(props.initialPage?.props);

        createApp({ render: () => h(App, props) })
            .use(plugin)
            .mount(el);
    },
    progress: {
        color: '#B35434',
    },
});
