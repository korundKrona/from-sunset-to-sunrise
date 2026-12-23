<script setup>
import { ref, onMounted, onBeforeUnmount, watch } from 'vue';
import { fmtRub } from '../utils/format.js';

const props = defineProps({
  tours: { type: Array, required: true },
});
const emit = defineEmits(['open-tour']);

const mapContainer = ref(null);
const loadError = ref(false);
let mapInstance = null;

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

const CITY_FALLBACK_COORDS = {
  Новосибирск: [55.0084, 82.9357],
  Иркутск: [52.2869, 104.305],
  Барнаул: [53.3548, 83.7698],
  Бийск: [52.5394, 85.2072],
  'Горно-Алтайск': [51.9578, 85.9606],
  Шерегеш: [52.9203, 87.9866],
};

function resolveTourCoords(tour) {
  if (tour.routePolyline && tour.routePolyline.length > 0) {
    return [Number(tour.routePolyline[0].lat), Number(tour.routePolyline[0].lng)];
  }
  const cityName = tour.startCity?.name;
  return CITY_FALLBACK_COORDS[cityName] || [55.0084, 82.9357];
}

async function renderMap() {
  if (!mapContainer.value) return;
  try {
    loadError.value = false;
    const ymaps = await loadYmapsScript();

    if (mapInstance) {
      mapInstance.destroy();
      mapInstance = null;
    }

    const firstCoords = props.tours.length > 0 ? resolveTourCoords(props.tours[0]) : [55.0084, 82.9357];
    mapInstance = new ymaps.Map(mapContainer.value, {
      center: firstCoords,
      zoom: 5,
      controls: ['zoomControl', 'fullscreenControl'],
    });

    const clusterer = new ymaps.Clusterer({
      preset: 'islands#darkRedClusterIcons',
      groupByCoordinates: false,
      clusterDisableClickZoom: false,
    });

    const placemarks = props.tours.map((tour) => {
      const coords = resolveTourCoords(tour);
      const pm = new ymaps.Placemark(
        coords,
        {
          balloonContentHeader: tour.title,
          balloonContentBody: `${tour.startCity?.name || ''} → ${tour.endCity?.name || ''}<br/>От <strong>${fmtRub(tour.basePrice)}</strong>`,
          clusterCaption: tour.title,
        },
        { preset: 'islands#darkRedDotIcon' }
      );
      pm.events.add('click', () => {
        emit('open-tour', tour);
      });
      return pm;
    });

    clusterer.add(placemarks);
    mapInstance.geoObjects.add(clusterer);

    if (placemarks.length > 1) {
      const bounds = clusterer.getBounds();
      if (bounds) {
        mapInstance.setBounds(bounds, { checkZoomRange: true, zoomMargin: 40 });
      }
    }
  } catch {
    loadError.value = true;
  }
}

onMounted(renderMap);
watch(() => props.tours, renderMap, { deep: true });

onBeforeUnmount(() => {
  if (mapInstance) {
    mapInstance.destroy();
    mapInstance = null;
  }
});
</script>

<template>
  <div class="space-y-3">
    <div v-if="loadError" class="p-6 rounded-3xl bg-red-50 border border-red-200 text-xs text-red-700">
      Не удалось загрузить интерактивную карту Яндекс Карт. Переключитесь в режим «Список».
    </div>
    <div
      v-else
      ref="mapContainer"
      class="w-full h-[460px] rounded-3xl overflow-hidden border border-stone-200 bg-stone-100 shadow-sm"
    ></div>
  </div>
</template>
