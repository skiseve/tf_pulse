import './bootstrap';
import 'admin-lte'; // AdminLTE 4 JS (No jQuery!)
import { createApp } from 'vue';

// Explicitly import Bootstrap 5 JS
import * as bootstrap from 'bootstrap'; 
window.bootstrap = bootstrap; // Make it globally available

// Import your Vue components here
import TaskModal from './components/TaskModal.vue';
// import ExampleComponent from './components/ExampleComponent.vue';
// import Welcome from './components/Welcome.vue';

const app = createApp({});
app.component('task-modal', TaskModal);
// app.component('example-component', ExampleComponent);
// app.component('welcome-component', Welcome);

// Mount Vue to an element in your Blade layout
app.mount('#app');

// import Alpine from 'alpinejs';
// window.Alpine = Alpine;
// Alpine.start();

