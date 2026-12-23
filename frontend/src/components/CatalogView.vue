<script setup>
import { ref, computed } from 'vue';
import { CATEGORIES } from '../data/mockTours.js';
import { fmtRub, MECHANICS_LABEL } from '../utils/format.js';

const props = defineProps({
  tours: { type: Array, required: true },
  search: { type: Object, required: true },
});
const emit = defineEmits(['open-tour', 'update-search']);

const category = ref('');
const localStart = ref(props.search.startDate);
const localEnd = ref(props.search.endDate);
const localAdults = ref(props.search.adults);
const localChildren = ref(props.search.children);

const filteredTours = computed(() =>
  props.tours.filter((t) => (!category.value || t.categoryId === category.value) && t.distanceKm <= props.search.radiusKm)
);

const applySearch = () => {
  emit('update-search', {
    startDate: localStart.value,
    endDate: localEnd.value,
    adults: Math.max(1, Number(localAdults.value)),
    children: Math.max(0, Number(localChildren.value)),
  });
};
</script>

<template>
  <div class="space-y-8">
    <!-- Hero-баннер -->
    <section class="relative rounded-3xl overflow-hidden bg-stone-900 text-white shadow-md">
      <img src="https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=1600&q=80" alt="Горы" class="absolute inset-0 w-full h-full object-cover opacity-55" />
      <div class="relative p-6 sm:p-10 space-y-6">
        <div class="max-w-2xl space-y-2">
          <div class="text-xs uppercase tracking-[0.2em] text-stone-200 font-medium">Урал и Сибирь</div>
          <h1 class="font-serif text-3xl sm:text-5xl font-bold leading-tight">Путешествия выходного дня и маршруты</h1>
        </div>

        <div class="bg-cream text-stone-900 p-2.5 rounded-2xl shadow-lg grid grid-cols-1 sm:grid-cols-4 gap-2">
          <div class="px-3 py-1.5 border-b sm:border-b-0 sm:border-r border-stone-200">
            <label class="block text-[10px] uppercase tracking-wider text-stone-400 font-semibold">Заезд</label>
            <input v-model="localStart" type="date" class="w-full text-sm font-semibold bg-transparent focus:outline-none" />
          </div>
          <div class="px-3 py-1.5 border-b sm:border-b-0 sm:border-r border-stone-200">
            <label class="block text-[10px] uppercase tracking-wider text-stone-400 font-semibold">Выезд</label>
            <input v-model="localEnd" type="date" class="w-full text-sm font-semibold bg-transparent focus:outline-none" />
          </div>
          <div class="px-3 py-1.5 border-b sm:border-b-0 sm:border-r border-stone-200">
            <label class="block text-[10px] uppercase tracking-wider text-stone-400 font-semibold">Участники</label>
            <div class="flex items-center gap-2 text-sm font-semibold">
              <input v-model.number="localAdults" type="number" min="1" class="w-10 bg-white border border-stone-200 rounded text-center" />
              <span class="text-xs font-normal text-stone-500">взр.</span>
              <input v-model.number="localChildren" type="number" min="0" class="w-10 bg-white border border-stone-200 rounded text-center" />
              <span class="text-xs font-normal text-stone-500">дет.</span>
            </div>
          </div>
          <button @click="applySearch" class="w-full py-2.5 px-4 rounded-xl bg-wine hover:bg-wine-dark text-white font-semibold text-sm transition cursor-pointer">
            Найти маршруты
          </button>
        </div>
      </div>
    </section>

    <!-- Категории -->
    <div class="flex flex-wrap items-center justify-between gap-3">
      <div class="flex flex-wrap gap-2">
        <template v-for="c in CATEGORIES" :key="c.id">
          <button v-if="!c.available" disabled class="px-4 py-2 rounded-full text-xs font-medium bg-stone-100 text-stone-400 cursor-not-allowed">
            {{ c.title }} · {{ c.badge }}
          </button>
          <button
            v-else
            @click="category = c.id"
            class="px-4 py-2 rounded-full text-xs font-semibold transition cursor-pointer"
            :class="category === c.id ? 'bg-wine text-white' : 'bg-white border border-stone-200 text-stone-700 hover:border-wine'"
          >
            {{ c.title }}<span v-if="c.count"> ({{ c.count }})</span>
          </button>
        </template>
      </div>
      <div class="text-xs text-stone-500">Радиус: до <strong>{{ search.radiusKm }} км</strong></div>
    </div>

    <!-- Карточки -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
      <article
        v-for="t in filteredTours"
        :key="t.id"
        class="bg-white rounded-3xl border border-stone-200/80 shadow-sm overflow-hidden flex flex-col hover:border-wine/40 transition"
      >
        <div class="relative h-52 bg-stone-200">
          <img :src="t.imageUrl" :alt="t.title" class="w-full h-full object-cover" />
          <div class="absolute top-3 left-3 flex flex-wrap gap-1.5">
            <span class="px-2.5 py-1 rounded-full bg-white/95 text-wine text-[11px] font-semibold backdrop-blur-sm">
              {{ MECHANICS_LABEL[t.bookingMechanics] }}
            </span>
            <span v-if="t.enRoutePickup" class="px-2.5 py-1 rounded-full bg-emerald-600/95 text-white text-[11px] font-semibold">
              🚌 Забирают по пути
            </span>
          </div>
          <div class="absolute bottom-3 right-3 px-2.5 py-1 rounded-lg bg-stone-900/75 text-white text-[11px] font-medium">
            {{ t.tourStatus === 'confirmed' ? '🟢 Подтверждён' : `🔵 ${t.bookedParticipants}/${t.minParticipants} чел.` }}
          </div>
        </div>
        <div class="p-5 flex-1 flex flex-col justify-between gap-4">
          <div class="space-y-1.5">
            <div class="text-xs text-stone-500">📍 {{ t.startCity.name }} → {{ t.endCity.name }} · ~{{ t.distanceKm }} км</div>
            <h2 class="font-serif text-xl font-bold text-stone-900">{{ t.title }}</h2>
            <p class="text-xs sm:text-sm text-stone-600">{{ t.shortDescription }}</p>
          </div>
          <div class="pt-4 border-t border-stone-100 flex items-center justify-between gap-3">
            <div>
              <div class="text-[11px] text-stone-400">Стоимость от</div>
              <div class="text-xl font-extrabold text-wine">{{ fmtRub(t.basePrice) }}</div>
            </div>
            <button @click="emit('open-tour', t)" class="px-5 py-2.5 rounded-xl bg-wine hover:bg-wine-dark text-white font-semibold text-xs transition cursor-pointer">
              Открыть оффер →
            </button>
          </div>
        </div>
      </article>
    </div>
  </div>
</template>
