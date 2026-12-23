<script setup>
defineProps({
  rating: { type: Number, default: 0 },
  reviewsCount: { type: Number, default: 0 },
  reviews: { type: Array, default: () => [] },
});
const emit = defineEmits(['open-lightbox']);
</script>

<template>
  <section id="reviews-anchor" class="bg-white rounded-3xl border border-stone-200/80 shadow-sm p-5 sm:p-6 space-y-4">
    <div class="flex items-center justify-between">
      <h2 class="font-serif text-2xl font-bold text-stone-900">Отзывы</h2>
      <span class="text-sm font-semibold text-stone-800">
        <span class="text-amber-500">★ {{ rating }}</span> · {{ reviewsCount }} отз.
      </span>
    </div>

    <div v-if="!reviews.length" class="py-8 text-center text-sm text-stone-400 bg-cream rounded-2xl border border-dashed border-stone-300">
      Пока нет отзывов
    </div>

    <div v-else class="space-y-3">
      <article v-for="r in reviews" :key="r.id" class="p-4 rounded-2xl bg-cream border border-stone-200/70 space-y-2">
        <div class="flex justify-between items-start">
          <div>
            <span class="text-sm font-semibold">{{ r.authorName }}</span>
            <span v-if="r.isVerified" class="ml-2 text-[10px] px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 font-medium">
              ✓ Проверенный
            </span>
            <div class="text-[11px] text-stone-400">{{ r.createdAt }}</div>
          </div>
          <div class="text-amber-500 text-xs">{{ '★'.repeat(r.rating) }}{{ '☆'.repeat(5 - r.rating) }}</div>
        </div>
        <p class="text-xs sm:text-sm text-stone-700">{{ r.text }}</p>
        <div v-if="r.photos?.length" class="flex gap-2">
          <img
            v-for="(p, pIdx) in r.photos"
            :key="pIdx"
            :src="p"
            @click="emit('open-lightbox', r.photos, pIdx)"
            class="w-16 h-16 rounded-lg object-cover cursor-zoom-in border"
          />
        </div>
        <div v-if="r.operatorReply" class="p-2.5 rounded-lg bg-white border-l-2 border-wine text-xs text-stone-600">
          <strong class="text-wine">Ответ оператора:</strong> {{ r.operatorReply }}
        </div>
      </article>
    </div>
  </section>
</template>
