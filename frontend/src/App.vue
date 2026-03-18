<template>
  <div class="bg-gray-900 min-h-screen">
    <Navbar />
    <DiscordProfile />
    <AboutAndHowToUse />
  </div>
</template>

<script setup>
import Navbar from './components/Navbar.vue';
import DiscordProfile from './components/DiscordProfile.vue';
import AboutAndHowToUse from './components/AboutAndHowToUse.vue';
</script>
