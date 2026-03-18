<template>
  <div class="w-full bg-gray-900 relative p-4 pb-12 overflow-hidden flex justify-center">

    <!-- Ambient Background Glow (Optional subtle glow to match the theme) -->
    <div
      class="absolute top-0 left-1/3 w-96 h-96 bg-purple-600 rounded-full mix-blend-multiply filter blur-[128px] opacity-20 animate-pulse pointer-events-none">
    </div>

    <div class="w-full max-w-4xl relative z-10 animate-fade-in mt-4">
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        <!-- Card 1: What is Discord Profile Lookup? -->
        <div
          class="backdrop-blur-xl bg-white/5 p-8 rounded-3xl shadow-2xl border border-white/10 transition-all duration-300 hover:shadow-purple-500/10 hover:border-white/20 hover:-translate-y-1 hover:scale-[1.02]">
          <div class="flex items-center gap-3 mb-6">
            <div
              class="p-3 bg-gradient-to-br from-blue-500/20 to-purple-600/20 rounded-xl border border-white/5 text-blue-400">
              <InfoIcon class="w-6 h-6" />
            </div>
            <h2 class="text-xl font-bold text-white tracking-tight">What is Profile Lookup?</h2>
          </div>
          <p class="text-gray-400 text-sm leading-relaxed mb-4">
            Discord Profile Lookup is a tool that allows you to retrieve publicly available information about a Discord
            user using their User ID.
          </p>
          <p class="text-gray-400 text-sm leading-relaxed">
            It helps you quickly view profile details such as username, avatar, and other visible data without needing
            to add or interact with the user.
          </p>
        </div>

        <!-- Card 2: How to Use -->
        <div
          class="backdrop-blur-xl bg-white/5 p-8 rounded-3xl shadow-2xl border border-white/10 transition-all duration-300 hover:shadow-purple-500/10 hover:border-white/20 hover:-translate-y-1 hover:scale-[1.02]">
          <div class="flex items-center gap-3 mb-6">
            <div
              class="p-3 bg-gradient-to-br from-blue-500/20 to-purple-600/20 rounded-xl border border-white/5 text-purple-400">
              <ListIcon class="w-6 h-6" />
            </div>
            <h2 class="text-xl font-bold text-white tracking-tight">How to Use</h2>
          </div>
          <ol class="text-gray-400 text-sm space-y-4 font-medium pl-1">
            <li class="flex items-start gap-3">
              <span
                class="flex-shrink-0 w-6 h-6 flex items-center justify-center rounded-full bg-white/10 text-white text-xs border border-white/10">1</span>
              <span>Open Discord and enable <strong class="text-gray-200">Developer Mode</strong> in settings</span>
            </li>
            <li class="flex items-start gap-3">
              <span
                class="flex-shrink-0 w-6 h-6 flex items-center justify-center rounded-full bg-white/10 text-white text-xs border border-white/10">2</span>
              <span>Right-click on a user and select <strong class="text-gray-200">"Copy User ID"</strong></span>
            </li>
            <li class="flex items-start gap-3">
              <span
                class="flex-shrink-0 w-6 h-6 flex items-center justify-center rounded-full bg-white/10 text-white text-xs border border-white/10">3</span>
              <span>Paste the User ID into the input field</span>
            </li>
            <li class="flex items-start gap-3">
              <span
                class="flex-shrink-0 w-6 h-6 flex items-center justify-center rounded-full bg-white/10 text-white text-xs border border-white/10">4</span>
              <span>Click <strong class="text-gray-200">"View Profil"</strong></span>
            </li>
            <li class="flex items-start gap-3">
              <span
                class="flex-shrink-0 w-6 h-6 flex items-center justify-center rounded-full bg-white/10 text-white text-xs border border-white/10">5</span>
              <span>View the profile instantly</span>
            </li>
          </ol>
        </div>

      </div>


      <div class="mt-8 text-center text-xs text-gray-500 flex items-center justify-center gap-2">
        <ShieldAlertIcon class="w-4 h-4 opacity-70" />
        <span>© 2026 Ananda Galang Saputra. Crafted with code & caffeine.</span>
      </div>

    </div>
  </div>
</template>

<script setup>
import { Info as InfoIcon, List as ListIcon, ShieldAlert as ShieldAlertIcon } from 'lucide-vue-next';
</script>

<style scoped>
.animate-fade-in {
  animation: slideFadeUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards;
  opacity: 0;
}

@keyframes slideFadeUp {
  0% {
    opacity: 0;
    transform: translateY(15px) scale(0.98);
  }

  100% {
    opacity: 1;
    transform: translateY(0) scale(1);
  }
}
</style>
