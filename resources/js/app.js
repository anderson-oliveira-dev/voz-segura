import { createApp } from 'vue';
import router from './router';
import App from './App.vue';

import 'bootstrap/dist/css/bootstrap.min.css';
import 'bootstrap-icons/font/bootstrap-icons.css';
import 'bootstrap/dist/js/bootstrap.bundle.min.js';

import { vTooltip } from './directives/tooltips.js';

const app = createApp(App);

app.use(router);
app.directive('tooltip', vTooltip);

app.mount('#app');