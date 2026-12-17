import { createApp } from 'vue';
import SimulatorApc from './components/SimulatorApc.vue';

function mountVueComponents() {
    const el = document.getElementById('vue-simulator-apc');
    if (el && !el.__vue_app__) {
        const app = createApp(SimulatorApc);
        app.mount(el);
        el.__vue_app__ = app;
    }
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', mountVueComponents);
} else {
    mountVueComponents();
}

document.addEventListener('livewire:navigated', mountVueComponents);
