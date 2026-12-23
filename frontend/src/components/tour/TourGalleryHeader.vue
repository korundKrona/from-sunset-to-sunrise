<script setup>
import { ref, computed } from 'vue';
import { fmtRub, MECHANICS_LABEL } from '../../utils/format.js';

const props = defineProps({ tour: { type: Object, required: true } });
const emit = defineEmits(['open-lightbox']);

const activeSlide = ref(0);
const gallery = computed(() => (props.tour.galleryUrls?.length ? props.tour.galleryUrls : [props.tour.imageUrl]));
const isConfirmed = computed(
  () => props.tour.tourStatus === 'confirmed' || props.tour.bookedParticipants >= props.tour.minParticipants
);
</script>

<template>
  <section class="bg-white rounded-3xl border border-stone-200/80 shadow-sm p-4 sm:p-6 space-y-5">
    <div>
      <div class="relative h-64 sm:h-96 rounded-2xl overflow-hidden bg-stone-200">
        <img
          :src="gallery[activeSlide]"
          :alt="tour.title"
          @click="emit('open-lightbox', gallery, activeSlide)"
          class="w-full h-full object-cover cursor-zoom-in"
        />
        <div class="absolute bottom-3 right-3 px-2.5 py-1 rounded-lg bg-black/60 text-white text-xs">
          {{ activeSlide + 1 }} / {{ gallery.length }}
        </div>
      </div>
      <div class="flex gap-2 overflow-x-auto mt-3 pb-1">
        <button
          v-for="(url, i) in gallery"
          :key="i"
          @click="activeSlide = i"
          class="shrink-0 w-20 h-14 rounded-lg overflow-hidden border-2 cursor-pointer"
          :class="i === activeSlide ? 'border-wine' : 'border-transparent opacity-70'"
        >
          <img :src="url" class="w-full h-full object-cover" />
        </button>
      </div>
    </div>

    <div class="flex flex-wrap gap-2">
      <span class="px-3 py-1 rounded-full text-xs font-semibold bg-wine-light text-wine">
        {{ MECHANICS_LABEL[tour.bookingMechanics] }}
      </span>
      <span v-if="tour.enRoutePickup" class="px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700">
        🚌 Забирают по пути
      </span>
      <span v-if="tour.onlinePayment" class="px-3 py-1 rounded-full text-xs font-semibold bg-stone-100 text-stone-700">
        💳 Онлайн оплата
      </span>
      <span class="px-3 py-1 rounded-full text-xs font-semibold text-white" :class="isConfirmed ? 'bg-emerald-600' : 'bg-sky-600'">
        👥 {{ tour.bookedParticipants }} из {{ tour.minParticipants }} чел.
      </span>
      <span class="px-3 py-1 rounded-full text-xs font-semibold" :class="isConfirmed ? 'bg-emerald-50 text-emerald-700' : 'bg-sky-50 text-sky-700'">
        {{ isConfirmed ? '🟢 Подтверждён' : '🔵 Идёт набор группы' }}
      </span>
    </div>

    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
      <div>
        <div class="text-xs text-stone-500 mb-1">
          📍 {{ tour.startCity.name }} → {{ tour.endCity.name }} · {{ tour.durationText }} · ★ {{ tour.rating }}
        </div>
        <h1 class="font-serif text-3xl sm:text-4xl font-bold text-stone-900">{{ tour.title }}</h1>
        <p class="text-sm text-stone-600 mt-1">{{ tour.shortDescription }}</p>
      </div>
      <div class="sm:text-right shrink-0">
        <div class="text-xs text-stone-400">Базовая стоимость</div>
        <div class="text-3xl font-extrabold text-wine">{{ fmtRub(tour.basePrice) }}</div>
      </div>
    </div>
  </section>
</template>
