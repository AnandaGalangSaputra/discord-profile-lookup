import './bootstrap';
import { createApp } from 'vue';
import DiscordProfile from './components/DiscordProfile.vue';

const app = createApp({});
app.component('discord-profile', DiscordProfile);
app.mount('#app');
