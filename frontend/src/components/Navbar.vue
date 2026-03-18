<script setup>
import { ref } from 'vue'

const isMobileMenuOpen = ref(false)

const navLinks = [
  { name: 'Home', path: '/' },
]

const toggleMenu = () => {
  isMobileMenuOpen.value = !isMobileMenuOpen.value
}
</script>

<template>
  <nav
    class=" w-full z-50 top-0 start-0 border-b border-gray-200 dark:border-slate-800 bg-white dark:bg-[#0f1423] shadow-sm transition-colors duration-300">
    <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-between p-4">
      <router-link to="/" class="flex items-center space-x-3 rtl:space-x-reverse group">
        <div class="self-center text-2xl font-bold whitespace-nowrap group-hover:scale-105 transition-transform">
          <span class="text-[#5865F2]">Discord</span>
          <span class="text-white"> Profile
            Lookup</span>
        </div>
      </router-link>
      <div class="flex md:order-2 space-x-3 md:space-x-0 rtl:space-x-reverse gap-4 items-center">
        <button type="button" onclick="window.open('https://github.com/anandagalangsaputra', '_blank')"
          class="hidden md:inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-full shadow-sm text-slate-700 bg-slate-100 hover:bg-slate-200 dark:text-white dark:bg-slate-800 dark:hover:bg-slate-700 focus:outline-none transition-colors">
          Contact Me
        </button>
        <div
          class="hidden md:flex items-center justify-center w-8 h-8 rounded-full bg-red-500 text-white font-bold text-sm">
          G
        </div>
        <button @click="toggleMenu" type="button"
          class="inline-flex items-center p-2 w-10 h-10 justify-center text-sm text-gray-500 rounded-lg md:hidden hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-200 dark:text-gray-400 dark:hover:bg-slate-800 dark:focus:ring-gray-600"
          aria-controls="navbar-sticky" :aria-expanded="isMobileMenuOpen">
          <span class="sr-only">Open main menu</span>
          <Menu v-if="!isMobileMenuOpen" class="w-5 h-5" />
          <X v-else class="w-5 h-5" />
        </button>
      </div>
      <div :class="{ 'hidden': !isMobileMenuOpen, 'block': isMobileMenuOpen }"
        class="items-center justify-between w-full md:flex md:w-auto md:order-1" id="navbar-sticky">
        <ul
          class="flex flex-col p-4 md:p-0 mt-4 font-medium border border-gray-100 rounded-lg bg-gray-50 md:space-x-8 rtl:space-x-reverse md:flex-row md:mt-0 md:border-0 md:bg-transparent dark:bg-slate-900 md:dark:bg-transparent dark:border-slate-800">
          <!-- <li v-for="link in navLinks" :key="link.path">
            <router-link :to="link.path" @click="isMobileMenuOpen = false"
              class="block py-2 px-3 rounded md:p-0 transition-colors font-medium text-sm"
              :class="route.path === link.path ? 'text-primary md:text-primary' : 'text-slate-600 hover:text-slate-900 dark:text-gray-300 dark:hover:text-white md:hover:text-primary'">
              {{ link.name }}
            </router-link>
          </li> -->
        </ul>
      </div>
    </div>
  </nav>
</template>
