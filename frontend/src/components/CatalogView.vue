<script setup>
import { ref, computed } from 'vue';
import { fmtRub, MECHANICS_LABEL } from '../utils/format.js';
import CatalogMap from './CatalogMap.vue';
import AppIcon from './AppIcon.vue';

const props = defineProps({
  tours: { type: Array, required: true },
  search: { type: Object, required: true },
});
const emit = defineEmits(['open-tour', 'update-search']);

const KNOWN_CITIES = [
  'Новосибирск',
  'Иркутск',
  'Барнаул',
  'Бийск',
  'Горно-Алтайск',
  'Шерегеш',
  'Акташ',
  'Хужир',
  'Кош-Агач',
  'Москва',
  'Екатеринбург',
];

const CATEGORIES = [
  { id: '', title: 'Все категории', available: true },
  { id: 'active', title: 'Активный отдых', available: true },
  { id: 'housing', title: 'Проживание', available: true },
  { id: 'culture', title: 'Культура и экскурсии', available: false, badge: 'Скоро' },
  { id: 'extreme', title: 'Экстрим', available: false, badge: 'Скоро' },
];

const category = ref('');
const viewMode = ref('list'); // 'list' | 'map'
const fromCity = ref(props.search.fromCity || '');
const toCity = ref(props.search.toCity || '');
const enRoutePickup = ref(Boolean(props.search.enRoutePickup));
const radiusKm = ref(props.search.radiusKm || 250);
const localStart = ref(props.search.startDate || '2026-07-10');
const localEnd = ref(props.search.endDate || '2026-07-12');
const localAdults = ref(props.search.adults || 2);
const childrenAges = ref(props.search.childrenAges ? [...props.search.childrenAges] : []);
const cityError = ref('');

const availableCities = computed(() => {
  const set = new Set(KNOWN_CITIES);
  for (const t of props.tours) {
    if (t.startCity?.name) set.add(t.startCity.name);
    if (t.endCity?.name) set.add(t.endCity.name);
  }
  return Array.from(set);
});

const citySuggestions = computed(() => {
  const q = fromCity.value.trim().toLowerCase();
  if (!q) return availableCities.value.slice(0, 6);
  return availableCities.value.filter((c) => c.toLowerCase().includes(q)).slice(0, 6);
});

const showSuggestions = ref(false);

const selectFromCity = (city) => {
  fromCity.value = city;
  cityError.value = '';
  showSuggestions.value = false;
};

const addChild = () => {
  childrenAges.value.push(8);
};

const removeChild = (idx) => {
  childrenAges.value.splice(idx, 1);
};

const setNearestWeekend = () => {
  const now = new Date();
  const day = now.getDay();
  const diffToSat = (6 - day + 7) % 7 || 7;
  const sat = new Date(now);
  sat.setDate(now.getDate() + diffToSat);
  const sun = new Date(sat);
  sun.setDate(sat.getDate() + 1);
  localStart.value = sat.toISOString().slice(0, 10);
  localEnd.value = sun.toISOString().slice(0, 10);
};

const filteredTours = computed(() =>
  props.tours.filter((t) => {
    if (category.value && t.categoryId !== category.value) return false;
    if (t.distanceKm > radiusKm.value) return false;
    if (toCity.value.trim()) {
      const needle = toCity.value.trim().toLowerCase();
      if (!(t.endCity?.name || '').toLowerCase().includes(needle)) return false;
    }
    return true;
  })
);

const applySearch = () => {
  const trimmedFrom = fromCity.value.trim();
  if (trimmedFrom !== '') {
    const recognized = availableCities.value.some(
      (c) => c.toLowerCase() === trimmedFrom.toLowerCase()
    );
    if (!recognized) {
      cityError.value = 'Город не распознан. Выберите город из подсказок.';
      return;
    }
  }
  cityError.value = '';

  emit('update-search', {
    fromCity: trimmedFrom,
    toCity: toCity.value.trim(),
    enRoutePickup: enRoutePickup.value,
    radiusKm: Number(radiusKm.value),
    startDate: localStart.value,
    endDate: category.value === 'housing' ? localEnd.value : localStart.value,
    adults: Math.max(1, Number(localAdults.value)),
    children: childrenAges.value.length,
    childrenAges: [...childrenAges.value],
  });
};

const isMinReached = (t) => t.bookedParticipants >= t.minParticipants;
</script>

<template>
  <div class="space-y-7">
    <!-- Hero-баннер и форма поиска (US-1.1 — US-1.5) -->
    <section class="relative rounded-3xl overflow-hidden bg-stone-900 text-white shadow-md">
      <img src="https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=1600&q=80" alt="Горы" class="absolute inset-0 w-full h-full object-cover opacity-55" />
      <div class="relative p-6 sm:p-9 space-y-5">
        <div class="max-w-2xl space-y-1.5">
          <div class="text-xs uppercase tracking-[0.2em] text-stone-200 font-medium">Урал и Сибирь</div>
          <h1 class="font-serif text-3xl sm:text-5xl font-bold leading-tight">Путешествия выходного дня и маршруты</h1>
        </div>

        <div class="bg-cream text-stone-900 p-4 rounded-2xl shadow-lg space-y-3">
          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
            <!-- US-1.2 Откуда + автодополнение -->
            <div class="relative">
              <label class="block text-[10px] uppercase tracking-wider text-stone-500 font-semibold mb-1">Откуда</label>
              <input
                v-model="fromCity"
                @focus="showSuggestions = true"
                @blur="setTimeout(() => (showSuggestions = false), 150)"
                @input="cityError = ''"
                type="text"
                placeholder="Любой город (напр. Новосибирск)"
                class="w-full rounded-xl bg-white border px-3 py-2 text-xs font-semibold focus:outline-none"
                :class="cityError ? 'border-red-500' : 'border-stone-200'"
              />
              <div
                v-if="showSuggestions && citySuggestions.length"
                class="absolute z-20 mt-1 w-full bg-white border border-stone-200 rounded-xl shadow-lg overflow-hidden"
              >
                <button
                  v-for="city in citySuggestions"
                  :key="city"
                  type="button"
                  @mousedown.prevent="selectFromCity(city)"
                  class="w-full text-left px-3 py-1.5 text-xs hover:bg-wine-light hover:text-wine cursor-pointer"
                >
                  {{ city }}
                </button>
              </div>
              <div v-if="cityError" class="text-[11px] text-red-600 mt-1">{{ cityError }}</div>
            </div>

            <!-- US-1.5 Куда -->
            <div>
              <label class="block text-[10px] uppercase tracking-wider text-stone-500 font-semibold mb-1">Куда именно</label>
              <input
                v-model="toCity"
                type="text"
                placeholder="Напр. Горно-Алтайск"
                class="w-full rounded-xl bg-white border border-stone-200 px-3 py-2 text-xs font-semibold focus:outline-none"
              />
            </div>

            <!-- US-1.4 Радиус -->
            <div>
              <label class="block text-[10px] uppercase tracking-wider text-stone-500 font-semibold mb-1">Радиус поиска</label>
              <select v-model.number="radiusKm" class="w-full rounded-xl bg-white border border-stone-200 px-3 py-2 text-xs font-semibold">
                <option :value="100">до 100 км</option>
                <option :value="140">до 2 ч на авто (~140 км)</option>
                <option :value="250">до 250 км</option>
              </select>
            </div>

            <!-- US-1.5 Когда (адаптируется под категорию) -->
            <div>
              <div class="flex items-center justify-between mb-1">
                <label class="text-[10px] uppercase tracking-wider text-stone-500 font-semibold">
                  {{ category === 'housing' ? 'Заезд / Выезд' : 'Когда' }}
                </label>
                <button
                  v-if="category !== 'housing'"
                  type="button"
                  @click="setNearestWeekend"
                  class="text-[10px] font-semibold text-wine hover:underline cursor-pointer"
                >
                  Ближайшие выходные
                </button>
              </div>
              <div v-if="category === 'housing'" class="grid grid-cols-2 gap-1.5">
                <input v-model="localStart" type="date" class="rounded-xl bg-white border border-stone-200 px-2 py-1.5 text-[11px] font-semibold" />
                <input v-model="localEnd" type="date" class="rounded-xl bg-white border border-stone-200 px-2 py-1.5 text-[11px] font-semibold" />
              </div>
              <input v-else v-model="localStart" type="date" class="w-full rounded-xl bg-white border border-stone-200 px-3 py-2 text-xs font-semibold" />
            </div>
          </div>

          <div class="flex flex-wrap items-center justify-between gap-3 pt-2 border-t border-stone-200/80">
            <div class="flex flex-wrap items-center gap-4">
              <!-- US-1.3 Чекбокс «Забрать по пути» (по умолчанию выкл.) -->
              <label class="flex items-center gap-1.5 text-xs font-semibold text-stone-700 cursor-pointer">
                <input v-model="enRoutePickup" type="checkbox" class="rounded border-stone-300" />
                <AppIcon name="bus" :size="14" class="text-wine" />
                <span>Забрать по пути</span>
              </label>

              <!-- US-1.5 Состав группы: взрослые + дети с возрастом -->
              <div class="flex flex-wrap items-center gap-2 text-xs">
                <span class="text-stone-500 font-semibold">Взрослые:</span>
                <input v-model.number="localAdults" type="number" min="1" max="20" class="w-12 bg-white border border-stone-200 rounded-lg px-2 py-1 text-center font-semibold" />
                <span class="text-stone-500 font-semibold">Дети:</span>
                <div v-for="(age, idx) in childrenAges" :key="idx" class="inline-flex items-center gap-1 bg-white border border-stone-200 rounded-lg px-2 py-0.5">
                  <input v-model.number="childrenAges[idx]" type="number" min="0" max="17" class="w-8 text-center font-semibold text-xs" title="Возраст ребёнка" />
                  <span class="text-[10px] text-stone-400">л.</span>
                  <button type="button" @click="removeChild(idx)" class="text-red-500 text-[10px] cursor-pointer">✕</button>
                </div>
                <button type="button" @click="addChild" class="px-2 py-1 rounded-lg bg-white border border-stone-200 text-[11px] font-semibold hover:border-wine cursor-pointer">
                  + Ребёнок
                </button>
              </div>
            </div>

            <button @click="applySearch" class="px-6 py-2.5 rounded-xl bg-wine hover:bg-wine-dark text-white font-semibold text-xs transition cursor-pointer">
              Найти маршруты
            </button>
          </div>
        </div>
      </div>
    </section>

    <!-- Категории (US-1.1, US-1.5) и переключатель Список / Карта (US-1.6) -->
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
            {{ c.title }}
          </button>
        </template>
      </div>

      <div class="inline-flex rounded-xl bg-white border border-stone-200 p-1 text-xs font-semibold">
        <button
          @click="viewMode = 'list'"
          class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg transition cursor-pointer"
          :class="viewMode === 'list' ? 'bg-wine text-white' : 'text-stone-600 hover:text-wine'"
        >
          <AppIcon name="list" :size="14" />
          <span>Список ({{ filteredTours.length }})</span>
        </button>
        <button
          @click="viewMode = 'map'"
          class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg transition cursor-pointer"
          :class="viewMode === 'map' ? 'bg-wine text-white' : 'text-stone-600 hover:text-wine'"
        >
          <AppIcon name="map" :size="14" />
          <span>Карта</span>
        </button>
      </div>
    </div>

    <!-- Выдача: Карта с кластеризацией -->
    <CatalogMap v-if="viewMode === 'map'" :tours="filteredTours" @open-tour="(t) => emit('open-tour', t)" />

    <!-- Выдача: Список карточек (US-1.6 — US-1.9) -->
    <div v-else class="grid grid-cols-1 md:grid-cols-2 gap-6">
      <div v-if="filteredTours.length === 0" class="md:col-span-2 p-10 rounded-3xl bg-white border border-stone-200 text-center text-sm text-stone-500">
        По заданным параметрам маршруты не найдены. Попробуйте изменить фильтры.
      </div>

      <article
        v-for="t in filteredTours"
        :key="t.id"
        class="bg-white rounded-3xl border border-stone-200/80 shadow-sm overflow-hidden flex flex-col hover:border-wine/40 transition"
      >
        <div class="relative h-52 bg-stone-200">
          <img :src="t.imageUrl" :alt="t.title" class="w-full h-full object-cover" />
          <div class="absolute top-3 left-3 flex flex-wrap gap-1.5">
            <!-- US-1.8 Бейдж механики -->
            <span class="px-2.5 py-1 rounded-full bg-white/95 text-wine text-[11px] font-semibold backdrop-blur-sm">
              {{ MECHANICS_LABEL[t.bookingMechanics] || 'По расписанию' }}
            </span>
            <!-- US-1.8 Бейдж «Забирают по пути» -->
            <span v-if="t.enRoutePickup" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-wine text-white text-[11px] font-semibold">
              <AppIcon name="bus" :size="12" />
              <span>Забирают по пути</span>
            </span>
            <!-- US-1.9 Плашка «Онлайн оплата» -->
            <span
              v-if="t.onlinePayment"
              title="Оплата банковской картой онлайн с безопасным холдом"
              class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-white/95 text-stone-800 text-[11px] font-semibold backdrop-blur-sm cursor-help"
            >
              <AppIcon name="credit-card" :size="12" class="text-wine" />
              <span>Онлайн оплата</span>
            </span>
          </div>

          <!-- US-1.7 Плашка набора группы (синий / зелёный + подсказка) -->
          <div
            :title="`Набрано ${t.bookedParticipants} из ${t.minParticipants}. Тур подтвердится, когда наберётся минимум`"
            class="absolute bottom-3 right-3 inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-white text-[11px] font-semibold cursor-help"
            :class="isMinReached(t) ? 'bg-emerald-700/95' : 'bg-stone-900/85'"
          >
            <span class="w-2 h-2 rounded-full" :class="isMinReached(t) ? 'bg-emerald-300' : 'bg-amber-300'"></span>
            <span>{{ t.bookedParticipants }} из {{ t.minParticipants }} чел.</span>
          </div>
        </div>

        <div class="p-5 flex-1 flex flex-col justify-between gap-4">
          <div class="space-y-2">
            <div class="flex items-center justify-between gap-2 text-xs text-stone-500">
              <span class="inline-flex items-center gap-1">
                <AppIcon name="map-pin" :size="13" class="text-wine" />
                <span>{{ t.startCity.name }} → {{ t.endCity.name }} · ~{{ t.distanceKm }} км (~{{ t.travelHours }} ч)</span>
              </span>
              <!-- US-1.6 Иконки состава -->
              <span class="flex items-center gap-2 text-stone-600">
                <span v-if="t.includedServiceCodes?.includes('flight')" title="Перелёт включён"><AppIcon name="plane" :size="15" /></span>
                <span v-if="t.includedServiceCodes?.includes('transfer')" title="Трансфер включён"><AppIcon name="bus" :size="15" /></span>
                <span v-if="t.includedServiceCodes?.includes('accommodation')" title="Проживание включено"><AppIcon name="home" :size="15" /></span>
              </span>
            </div>
            <h2 class="font-serif text-xl font-bold text-stone-900">{{ t.title }}</h2>
            <p class="text-xs sm:text-sm text-stone-600 line-clamp-2">{{ t.shortDescription }}</p>
          </div>

          <div class="pt-4 border-t border-stone-100 flex items-center justify-between gap-3">
            <!-- US-1.7 Плашка цены или DIY -->
            <div v-if="t.basePrice > 0">
              <div class="text-[11px] text-stone-400">От {{ fmtRub(t.basePrice) }} · {{ t.offersCount }} предлож.</div>
              <div class="text-xl font-extrabold text-wine">{{ fmtRub(t.basePrice) }}</div>
            </div>
            <div v-else-if="t.allowDiy" class="text-xs font-semibold text-stone-700 bg-stone-100 px-3 py-1.5 rounded-xl">
              Можно организовать самому
            </div>

            <button @click="emit('open-tour', t)" class="px-5 py-2.5 rounded-xl bg-wine hover:bg-wine-dark text-white font-semibold text-xs transition cursor-pointer">
              Подробнее →
            </button>
          </div>
        </div>
      </article>
    </div>
  </div>
</template>
