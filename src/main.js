import { createApp } from 'vue';
import App from './App.vue';
import router from './router';
import './assets/app.css';

const revealDirective = {
    mounted(el) {
        if (typeof IntersectionObserver === 'undefined') return;
        el.classList.add('reveal-pending');
        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        el.classList.add('reveal-visible');
                        observer.unobserve(el);
                    }
                });
            },
            { threshold: 0.12, rootMargin: '0px 0px -24px 0px' },
        );
        observer.observe(el);
    },
};

const app = createApp(App);
app.directive('reveal', revealDirective);
app.use(router);
app.mount('#app');
