<template>
  <div class="pt-10 bg-gray-900 flex items-center justify-center p-4 overflow-hidden relative">
    <!-- Ambient Background Glow -->
    <div
      class="absolute top-1/4 left-1/4 w-96 h-96 bg-purple-600 rounded-full mix-blend-multiply filter blur-[128px] opacity-40 animate-pulse">
    </div>
    <div
      class="absolute bottom-1/4 right-1/4 w-96 h-96 bg-blue-600 rounded-full mix-blend-multiply filter blur-[128px] opacity-40 animate-pulse"
      style="animation-delay: 2s;"></div>

    <!-- Main Glassmorphism Card -->
    <div
      class="max-w-4xl w-full backdrop-blur-xl bg-white/5 p-8 rounded-3xl shadow-2xl border border-white/10 relative z-10 transition-all duration-300 hover:shadow-purple-500/10 hover:border-white/20">

      <h1
        class="text-3xl font-bold text-center text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-purple-500 mb-2 tracking-tight">
        Explore Discord Profiles
      </h1>

      <h3 class="text-center text-gray-400 mb-8">Enter a User ID to view profile details instantly</h3>



      <!-- Search Form -->
      <form @submit.prevent="fetchProfile" class="mb-8">
        <label class="block text-sm font-medium text-gray-400 mb-2 ml-1">Discord User ID</label>
        <div class="flex gap-3">
          <input v-model="userId" type="text" placeholder="Type a Discord User ID...: 123456789012345678"
            class="w-full bg-black/40 border border-white/10 rounded-xl px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all font-mono"
            required>
          <button type="submit" :disabled="loading"
            class="bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-500 hover:to-purple-500 text-white px-6 py-3 rounded-xl font-semibold transition-all shadow-lg shadow-purple-500/25 disabled:opacity-50 flex items-center justify-center min-w-[120px] active:scale-95">
            <span v-if="!loading">View Profil</span>
            <svg v-else class="animate-spin h-5 w-5 text-white shadow-sm" xmlns="http://www.w3.org/2000/svg" fill="none"
              viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
              <path class="opacity-75" fill="currentColor"
                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
              </path>
            </svg>
          </button>
        </div>
      </form>

      <!-- Error State -->
      <div v-if="error"
        class="bg-red-500/10 border border-red-500/30 text-red-300 px-4 py-3 rounded-xl mb-6 backdrop-blur-md animate-fade-in flex items-center gap-3">
        <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
          <path fill-rule="evenodd"
            d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
            clip-rule="evenodd"></path>
        </svg>
        <p class="text-sm font-medium">{{ error }}</p>
      </div>

      <!-- Result Card -->
      <div v-if="profile && !loading"
        class="bg-black/30 rounded-2xl p-6 border border-white/5 animate-fade-in shadow-inner">
        <div class="flex flex-col items-center">

          <!-- Avatar Box -->
          <div class="relative mb-5 group cursor-pointer" @click="isModalOpen = true">
            <div
              class="absolute -inset-1 bg-gradient-to-r from-blue-500 to-purple-600 rounded-full blur opacity-50 group-hover:opacity-100 transition duration-500">
            </div>
            <img :src="avatarUrl" :alt="profile.username"
              class="relative w-28 h-28 rounded-full border-2 border-gray-900 object-cover bg-gray-800 transition-transform duration-300 group-hover:scale-105">
            <!-- Badge / Status indicator aesthetic -->
            <div
              class="absolute bottom-1 right-1 w-5 h-5 bg-green-500 rounded-full border-[3px] border-gray-900 shadow-sm">
            </div>
          </div>

          <!-- Name & Discriminator -->
          <h2 class="text-2xl font-bold text-white mb-1 flex items-center gap-1 justify-center flex-wrap">
            {{ profile.global_name || profile.username }}
            <span v-if="profile.discriminator && profile.discriminator !== '0'"
              class="text-gray-400 text-lg font-medium">
              #{{ profile.discriminator }}
            </span>
          </h2>
          <div v-if="profile.global_name" class="text-sm text-gray-400 mb-2">@{{ profile.username }}</div>

          <!-- User ID Badge -->
          <div
            class="text-xs text-gray-400 font-mono bg-black/50 px-3 py-1.5 rounded-full mt-3 border border-white/5 flex items-center gap-2">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path>
            </svg>
            ID: {{ profile.id }}
          </div>

          <!-- Extra Info Grid -->
          <div class="mt-6 w-full grid grid-cols-2 gap-3 text-center">
            <div class="bg-white/5 rounded-xl p-3 border border-white/5 hover:bg-white/10 transition-colors">
              <div class="text-[10px] text-gray-400 uppercase tracking-widest mb-1 font-semibold">Tipe Akun</div>
              <div class="text-white font-medium">
                <span v-if="profile.bot" class="text-blue-400 flex items-center justify-center gap-1 text-sm">
                  <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                    <path
                      d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z">
                    </path>
                  </svg>
                  BOT
                </span>
                <span v-else class="text-gray-300 text-sm">USER</span>
              </div>
            </div>

            <div class="bg-white/5 rounded-xl p-3 border border-white/5 hover:bg-white/10 transition-colors">
              <div class="text-[10px] text-gray-400 uppercase tracking-widest mb-1 font-semibold">Avatar Hash</div>
              <div class="text-white font-mono text-xs mt-1 truncate px-1">
                {{ profile.avatar ? profile.avatar.substring(0, 8) + '...' : 'Default' }}
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>

    <!-- Fullscreen HD Avatar Modal -->
    <div v-if="isModalOpen && profile"
      class="fixed inset-0 z-50 flex items-center justify-center bg-black/80 backdrop-blur-sm animate-fade-in p-4"
      @click.self="isModalOpen = false">
      <div class="relative max-w-2xl w-full flex flex-col items-center gap-6">
        <!-- Close Button -->
        <button @click="isModalOpen = false"
          class="absolute -top-12 right-0 text-white/70 hover:text-white transition-colors p-2">
          <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
          </svg>
        </button>

        <!-- HD Avatar Image -->
        <div
          class="relative group w-full max-w-md aspect-square rounded-2xl overflow-hidden shadow-2xl shadow-purple-900/50 border border-white/10 bg-gray-900">
          <img :src="highResAvatarUrl" :alt="profile.username" class="w-full h-full object-contain">
        </div>

        <!-- Action Buttons -->
        <div class="flex gap-4 w-full max-w-md justify-center">
          <button @click="downloadAvatar"
            class="flex-1 bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-500 hover:to-purple-500 text-white px-4 py-3 rounded-xl font-semibold transition-all shadow-lg shadow-purple-500/25 active:scale-95 flex items-center justify-center gap-2 max-sm:text-sm">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
            </svg>
            Download HD
          </button>
          <a :href="highResAvatarUrl" target="_blank"
            class="flex-1 bg-white/10 hover:bg-white/20 text-white px-4 py-3 rounded-xl font-semibold transition-all border border-white/10 active:scale-95 flex items-center justify-center gap-2 text-center max-sm:text-sm">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
            </svg>
            Buka di Tab Baru
          </a>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import axios from 'axios';

const userId = ref('');
const profile = ref(null);
const loading = ref(false);
const error = ref('');
const isModalOpen = ref(false);

// Computed property untuk merender High-Res Avatar
const avatarUrl = computed(() => {
  if (!profile.value) return '';

  if (!profile.value.avatar) {
    // Logic Discord untuk default avatar jika user tidak pasang foto profil
    const defaultAvatarId = profile.value.discriminator !== '0'
      ? profile.value.discriminator % 5
      : (BigInt(profile.value.id) >> 22n) % 6n;
    return `https://cdn.discordapp.com/embed/avatars/${defaultAvatarId}.png`;
  }

  // Deteksi GIF jika hash diawali dengan "a_" (Avatar animasi)
  const isAnimated = profile.value.avatar.startsWith('a_');
  const extension = isAnimated ? 'gif' : 'png';

  return `https://cdn.discordapp.com/avatars/${profile.value.id}/${profile.value.avatar}.${extension}?size=512`;
});

// Computed property untuk resolusi maksimal (HD)
const highResAvatarUrl = computed(() => {
  if (!profile.value) return '';
  if (!profile.value.avatar) return avatarUrl.value; // Fallback ke default avatar

  const isAnimated = profile.value.avatar.startsWith('a_');
  const extension = isAnimated ? 'gif' : 'png';
  return `https://cdn.discordapp.com/avatars/${profile.value.id}/${profile.value.avatar}.${extension}?size=4096`;
});

const downloadAvatar = async () => {
  try {
    const response = await fetch(highResAvatarUrl.value);
    const blob = await response.blob();
    const url = window.URL.createObjectURL(blob);
    const link = document.createElement('a');
    link.href = url;

    const isAnimated = profile.value?.avatar?.startsWith('a_');
    const extension = isAnimated ? 'gif' : 'png';
    link.download = `${profile.value.username}_avatar.${extension}`;

    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
    window.URL.revokeObjectURL(url);
  } catch (err) {
    console.error('Gagal mendownload gambar via blob, membuka di tab baru', err);
    window.open(highResAvatarUrl.value, '_blank');
  }
};

const fetchProfile = async () => {
  if (!userId.value.trim()) return;

  loading.value = true;
  error.value = '';
  profile.value = null;

  try {
    const response = await axios.get(`http://127.0.0.1:8000/api/discord/${userId.value.trim()}`);
    profile.value = response.data;
  } catch (err) {
    error.value = err.response?.data?.error || 'Koneksi ke server gagal. Pastikan API backend berjalan.';
  } finally {
    loading.value = false;
  }
};
</script>

<style scoped>
.animate-fade-in {
  animation: slideFadeUp 0.5s cubic-bezier(0.16, 1, 0.3, 1) forwards;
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
