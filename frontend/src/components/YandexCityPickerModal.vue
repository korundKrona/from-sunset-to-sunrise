<script setup>
import { ref, onMounted, onBeforeUnmount, watch } from 'vue';
import AppIcon from './AppIcon.vue';

const props = defineProps({
  open: { type: Boolean, default: false },
  initialCity: { type: String, default: '' },
  initialLat: { type: Number, default: 55.0084 },
  initialLng: { type: Number, default: 82.9357 },
});

const emit = defineEmits(['close', 'confirm']);

const mapContainer = ref(null);
const searchQuery = ref(props.initialCity || '');
const selectedCity = ref(props.initialCity || '');
const selectedLat = ref(props.initialLat);
const selectedLng = ref(props.initialLng);
const loadError = ref(false);
const searching = ref(false);

let mapInstance = null;
let placemark = null;

function loadYmapsScript() {
  if (window.ymaps) return Promise.resolve(window.ymaps);
  if (window.__ymapsLoadingPromise) return window.__ymapsLoadingPromise;

  window.__ymapsLoadingPromise = new Promise((resolve, reject) => {
    const apiKey = import.meta.env.VITE_YANDEX_MAPS_API_KEY;
    const keyParam = apiKey ? `&apikey=${encodeURIComponent(apiKey)}` : '';
    const script = document.createElement('script');
    script.src = `https://api-maps.yandex.ru/2.1/?lang=ru_RU${keyParam}`;
    script.async = true;
    script.onload = () => {
      if (window.ymaps) window.ymaps.ready(() => resolve(window.ymaps));
      else reject(new Error('Yandex Maps failed'));
    };
    script.onerror = () => reject(new Error('Failed to load Yandex Maps'));
    document.head.appendChild(script);
  });

  return window.__ymapsLoadingPromise;
}

async function reverseGeocode(ymaps, coords) {
  try {
    const res = await ymaps.geocode(coords, { kind: 'locality', results: 1 });
    const first = res.geoObjects.get(0);
    if (first) {
      const localities = first.getLocalities?.() || [];
      const name = localities[0] || first.properties.get('name') || '';
      if (name) {
        selectedCity.value = name;
        searchQuery.value = name;
      }
    }
  } catch {
    // Геокодирование может быть недоступно без API-ключа — координаты всё равно сохраняются
  }
}

function setMarker(ymaps, coords) {
  selectedLat.value = Number(coords[0].toFixed(6));
  selectedLng.value = Number(coords[1].toFixed(6));

  if (placemark) {
    placemark.geometry.setCoordinates(coords);
  } else if (mapInstance) {
    placemark = new ymaps.Placemark(
      coords,
      { balloonContent: 'Точка посадки' },
      { preset: 'islands#darkRedDotIcon', draggable: true }
    );
    placemark.events.add('dragend', () => {
      const newCoords = placemark.geometry.getCoordinates();
      selectedLat.value = Number(newCoords[0].toFixed(6));
      selectedLng.value = Number(newCoords[1].toFixed(6));
      reverseGeocode(ymaps, newCoords);
    });
    mapInstance.geoObjects.add(placemark);
  }
}

async function initMap() {
  if (!props.open || !mapContainer.value) return;

  try {
    loadError.value = false;
    const ymaps = await loadYmapsScript();

    if (mapInstance) {
      mapInstance.destroy();
      mapInstance = null;
      placemark = null;
    }

    const initialCoords = [Number(selectedLat.value) || 55.0084, Number(selectedLng.value) || 82.9357];
    mapInstance = new ymaps.Map(mapContainer.value, {
      center: initialCoords,
      zoom: 7,
      controls: ['zoomControl', 'searchControl'],
    });

    setMarker(ymaps, initialCoords);

    mapInstance.events.add('click', (e) => {
      const coords = e.get('coords');
      setMarker(ymaps, coords);
      reverseGeocode(ymaps, coords);
    });
  } catch {
    loadError.value = true;
  }
}

async function searchCityOnMap() {
  if (!searchQuery.value.trim() || !window.ymaps || !mapInstance) return;
  searching.value = true;
  try {
    const res = await window.ymaps.geocode(searchQuery.value.trim(), { results: 1 });
    const first = res.geoObjects.get(0);
    if (first) {
      const coords = first.geometry.getCoordinates();
      const localities = first.getLocalities?.() || [];
      selectedCity.value = localities[0] || first.properties.get('name') || searchQuery.value.trim();
      setMarker(window.ymaps, coords);
      mapInstance.setCenter(coords, 10);
    }
  } catch {
    selectedCity.value = searchQuery.value.trim();
  } finally {
    searching.value = false;
  }
}

const confirmSelection = () => {
  emit('confirm', {
    cityName: (selectedCity.value || searchQuery.value).trim(),
    lat: Number(selectedLat.value),
    lng: Number(selectedLng.value),
  });
};

watch(
  () => props.open,
  (isOpen) => {
    if (isOpen) {
      selectedCity.value = props.initialCity || '';
      searchQuery.value = props.initialCity || '';
      selectedLat.value = props.initialLat;
      selectedLng.value = props.initialLng;
      setTimeout(initMap, 50);
    } else if (mapInstance) {
      mapInstance.destroy();
      mapInstance = null;
      placemark = null;
    }
  }
);

onMounted(() => {
  if (props.open) initMap();
});

onBeforeUnmount(() => {
  if (mapInstance) {
    mapInstance.destroy();
    mapInstance = null;
    placemark = null;
  }
});
</script>

<template>
  <div v-if="open" class="fixed inset-0 z-50 bg-black/50 flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-2xl w-full p-5 sm:p-6 space-y-4 shadow-xl">
      <div class="flex items-center justify-between">
        <h3 class="font-serif text-xl font-bold text-stone-900 inline-flex items-center gap-2">
          <AppIcon name="map-pin" :size="18" class="text-wine" />
          <span>Выбор города на Яндекс Карте</span>
        </h3>
        <button @click="emit('close')" class="text-stone-400 hover:text-stone-700 cursor-pointer">
          <AppIcon name="x" :size="16" />
        </button>
      </div>

      <form @submit.prevent="searchCityOnMap" class="flex gap-2">
        <input
          v-model="searchQuery"
          type="text"
          placeholder="Введите город (например, Бердск) или кликните по карте"
          class="flex-1 rounded-xl border border-stone-200 px-3 py-2 text-xs"
        />
        <button
          type="submit"
          :disabled="searching"
          class="px-4 py-2 rounded-xl bg-stone-900 text-white text-xs font-semibold cursor-pointer"
        >
          {{ searching ? 'Поиск...' : 'Найти' }}
        </button>
      </form>

      <div v-if="loadError" class="p-4 rounded-2xl bg-red-50 border border-red-200 text-xs text-red-700">
        Не удалось загрузить Яндекс Карты. Укажите город и координаты вручную.
      </div>
      <div
        v-else
        ref="mapContainer"
        class="w-full h-72 rounded-2xl overflow-hidden border border-stone-200 bg-stone-100"
      ></div>

      <div class="grid grid-cols-1 sm:grid-cols-3 gap-2 text-xs">
        <div>
          <label class="block text-stone-500 mb-1">Город</label>
          <input v-model="selectedCity" placeholder="Название города" class="w-full rounded-xl border border-stone-200 px-3 py-1.5" />
        </div>
        <div>
          <label class="block text-stone-500 mb-1">Широта (Lat)</label>
          <input v-model.number="selectedLat" type="number" step="0.000001" class="w-full rounded-xl border border-stone-200 px-3 py-1.5" />
        </div>
        <div>
          <label class="block text-stone-500 mb-1">Долгота (Lng)</label>
          <input v-model.number="selectedLng" type="number" step="0.000001" class="w-full rounded-xl border border-stone-200 px-3 py-1.5" />
        </div>
      </div>

      <div class="flex justify-end gap-2 pt-2 border-t border-stone-100">
        <button type="button" @click="emit('close')" class="px-4 py-2 rounded-xl border border-stone-200 text-xs font-semibold text-stone-600 cursor-pointer">
          Отмена
        </button>
        <button
          type="button"
          :disabled="!(selectedCity || searchQuery).trim()"
          @click="confirmSelection"
          class="px-5 py-2 rounded-xl bg-wine hover:bg-wine-dark disabled:opacity-50 text-white text-xs font-semibold cursor-pointer"
        >
          Выбрать эту точку
        </button>
      </div>
    </div>
  </div>
</template>
