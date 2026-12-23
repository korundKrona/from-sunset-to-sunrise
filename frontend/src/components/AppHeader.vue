<script setup>
defineEmits(['go-home', 'go-catalog', 'go-wizard', 'go-admin']);
</script>

<template>
  <header class="sticky top-0 z-30 bg-cream/95 backdrop-blur border-b border-stone-200/80">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
      <button @click="$emit('go-home')" class="flex items-center gap-2.5 cursor-pointer group">
        <span class="w-8 h-8 rounded-lg bg-wine text-white font-serif font-bold flex items-center justify-center text-sm">О</span>
        <div class="text-left leading-tight">
          <span class="font-serif font-bold text-lg tracking-tight text-stone-900 block">От заказа до рассвета</span>
          <span class="text-[10px] uppercase tracking-[0.18em] text-stone-500 block -mt-0.5">From Order to Sunrise</span>
        </div>
      </button>

      <nav class="flex items-center gap-2 sm:gap-4 text-xs font-medium text-stone-600">
        <a href="/" @click.prevent="$emit('go-catalog')" class="hover:text-wine transition cursor-pointer">Каталог</a>
        <span class="hidden sm:inline text-stone-300">|</span>
        <button @click="$emit('go-wizard')" class="hidden sm:inline hover:text-wine transition cursor-pointer">Конструктор</button>
        <span class="hidden sm:inline text-stone-300">|</span>
        <a href="/?screen=admin" @click.prevent="$emit('go-admin')" class="hover:text-wine transition cursor-pointer font-semibold text-wine">Кабинет туроператора</a>
        <span class="hidden md:inline px-2.5 py-1 rounded-full bg-wine-light text-wine font-semibold">Vue 3 · SPA</span>
      </nav>
    </div>
  </header>
</template>
