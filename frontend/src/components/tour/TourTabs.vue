<script setup>
import { ref, computed } from 'vue';

const props = defineProps({ tour: { type: Object, required: true } });

const activeTab = ref('description');
const expanded = ref(false);

const tabs = computed(() => [
  { id: 'description', label: 'Описание' },
  { id: 'included', label: 'Что входит' },
  { id: 'terms', label: 'Условия' },
  { id: 'reviews', label: `Отзывы (${props.tour.reviewsCount})` },
]);

const isLong = computed(() => (props.tour.description || '').length > 220);
const visibleDesc = computed(() =>
  !isLong.value || expanded.value ? props.tour.description : props.tour.description.slice(0, 220) + '…'
);
</script>

<template>
  <section class="bg-white rounded-3xl border border-stone-200/80 shadow-sm p-5 sm:p-6 space-y-4">
    <div class="flex gap-6 overflow-x-auto border-b border-stone-200">
      <button
        v-for="tab in tabs"
        :key="tab.id"
        @click="activeTab = tab.id"
        class="pb-3 text-sm whitespace-nowrap cursor-pointer transition"
        :class="activeTab === tab.id ? 'text-wine border-b-2 border-wine font-semibold' : 'text-stone-500 hover:text-stone-800'"
      >
        {{ tab.label }}
      </button>
    </div>

    <div v-if="activeTab === 'description'">
      <p class="text-sm text-stone-700 leading-relaxed whitespace-pre-line">{{ visibleDesc }}</p>
      <button v-if="isLong" @click="expanded = !expanded" class="mt-2 text-xs font-semibold text-wine cursor-pointer">
        {{ expanded ? 'Свернуть' : 'Читать полностью' }}
      </button>
    </div>

    <div v-else-if="activeTab === 'included'" class="grid grid-cols-1 sm:grid-cols-2 gap-3">
      <div v-for="s in tour.includedServices" :key="s.code" class="p-3.5 rounded-xl bg-cream border border-stone-200/70">
        <div class="text-sm font-semibold text-stone-900">✓ {{ s.title }}</div>
        <div class="text-xs text-stone-600 mt-0.5">{{ s.description }}</div>
      </div>
    </div>

    <div v-else-if="activeTab === 'terms'" class="space-y-3">
      <p class="text-sm text-stone-700 leading-relaxed">{{ tour.terms }}</p>
      <div v-if="tour.allowDiy && tour.diyInfo" class="p-3 rounded-xl bg-emerald-50 text-emerald-900 text-xs">
        <strong>Для самостоятельного визита (DIY):</strong>
        парковка <span class="font-mono">{{ tour.diyInfo.parking }}</span>. {{ tour.diyInfo.accessRules }}
      </div>
    </div>

    <div v-else class="text-sm text-stone-600">
      Все отзывы представлены внизу страницы.
      <a href="#reviews-anchor" class="text-wine font-semibold hover:underline">Перейти к отзывам ↓</a>
    </div>
  </section>
</template>
