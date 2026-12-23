<script setup>
import { fmtRub, OFFER_CTA_LABEL } from '../utils/format.js';
import TourGalleryHeader from './tour/TourGalleryHeader.vue';
import TourTabs from './tour/TourTabs.vue';
import TourItinerary from './tour/TourItinerary.vue';
import TourPackingList from './tour/TourPackingList.vue';
import TourReviews from './tour/TourReviews.vue';

defineProps({ tour: { type: Object, required: true } });
const emit = defineEmits(['back', 'start-wizard', 'open-lightbox']);
</script>

<template>
  <div class="space-y-6">
    <button @click="emit('back')" class="text-xs font-semibold text-wine hover:underline cursor-pointer">
      ← Вернуться в каталог
    </button>

    <TourGalleryHeader :tour="tour" @open-lightbox="(imgs, idx) => emit('open-lightbox', imgs, idx)" />
    <TourTabs :tour="tour" />
    <TourItinerary :itinerary="tour.itinerary" />
    <TourPackingList :packing-list="tour.packingList" :weather-notice="tour.weatherNotice" />
    <TourReviews
      :rating="tour.rating"
      :reviews-count="tour.reviewsCount"
      :reviews="tour.reviews"
      @open-lightbox="(imgs, idx) => emit('open-lightbox', imgs, idx)"
    />

    <!-- Sticky нижняя панель действия -->
    <div class="fixed bottom-0 inset-x-0 z-20 bg-white/95 backdrop-blur border-t border-stone-200">
      <div class="max-w-6xl mx-auto px-4 sm:px-6 py-3 flex items-center justify-between gap-4">
        <div>
          <div class="text-xs text-stone-500">Свободных мест: <strong>{{ tour.availableSeats }}</strong></div>
          <div class="text-lg font-extrabold text-stone-900">от {{ fmtRub(tour.basePrice) }}</div>
        </div>
        <button @click="emit('start-wizard')" class="px-6 py-3 rounded-xl bg-wine hover:bg-wine-dark text-white font-semibold text-sm cursor-pointer">
          {{ OFFER_CTA_LABEL[tour.offerType] || 'Выбрать' }} →
        </button>
      </div>
    </div>
  </div>
</template>
