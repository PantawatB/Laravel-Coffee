import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

// ///////////////////////////////////////////////////////////
import { createApp } from 'vue';
import App from './components/YourComponent.vue';

if (document.getElementById('app')) {
    createApp(App).mount('#app');
}
