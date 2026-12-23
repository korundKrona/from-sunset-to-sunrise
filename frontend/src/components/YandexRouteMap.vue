<script setup>
import { ref, computed, onMounted, onBeforeUnmount, watch } from 'vue';
import AppIcon from './AppIcon.vue';

const props = defineProps({
  routePolyline: { type: Array, default: () => [] },
  pickupPoints: { type: Array, default: () => [] },
  startCityName: { type: String, default: '' },
  endCityName: { type: String, default: '' },
});

const mapContainer = ref(null);
const loadError = ref(false);
let mapInstance = null;

const polylineCoords = computed(() =>
  (props.routePolyline || [])
    .filter((p) => Number.isFinite(Number(p.lat)) && Number.isFinite(Number(p.lng)))
    .map((p) => [Number(p.lat), Number(p.lng)])
);

const pickupCoords = computed(() =>
  (props.pickupPoints || [])
    .filter((p) => Number.isFinite(Number(p.lat)) && Number.isFinite(Number(p.lng)))
    .map((p) => ({
      cityName: p.cityName || 'Точка посадки',
      coords: [Number(p.lat), Number(p.lng)],
    }))
);

// Объединяем точки трассы и точки посадки: если у тура нет routePolyline, строим маршрут по pickupPoints;
// если есть оба массива, вставляем точки посадки после стартовой точки, чтобы маршрут соединял их.
const connectedCoords = computed(() => {
  const base = polylineCoords.value;
  const pickups = pickupCoords.value.map((p) => p.coords);

  if (base.length === 0) {
    return pickups;
  }

  if (pickups.length === 0) {
    return base;
  }

  const isSamePoint = (a, b) => Math.abs(a[0] - b[0]) < 0.001 && Math.abs(a[1] - b[1]) < 0.001;
  const extraPickups = pickups.filter((pk) => !base.some((bp) => isSamePoint(bp, pk)));

  if (extraPickups.length === 0) {
    return base;
  }

  if (base.length === 1) {
    return [base[0], ...extraPickups];
  }

  return [base[0], ...extraPickups, ...base.slice(1)];
});

const hasEnoughCoords = computed(() => connectedCoords.value.length >= 2);
const hasAnyCoords = computed(() => connectedCoords.value.length >= 1);

const yandexMapsExternalUrl = computed(() => {
  if (!hasAnyCoords.value) return null;
  const rtext = connectedCoords.value.map(([lat, lng]) => `${lat},${lng}`).join('~');
  return `https://yandex.ru/maps/?rtext=${encodeURIComponent(rtext)}&rtt=auto`;
});

function loadYmapsScript() {
  if (window.ymaps) {
    return Promise.resolve(window.ymaps);
  }
  if (window.__ymapsLoadingPromise) {
    return window.__ymapsLoadingPromise;
  }

  window.__ymapsLoadingPromise = new Promise((resolve, reject) => {
    const apiKey = import.meta.env.VITE_YANDEX_MAPS_API_KEY;
    const keyParam = apiKey ? `&apikey=${encodeURIComponent(apiKey)}` : '';
    const script = document.createElement('script');
    script.src = `https://api-maps.yandex.ru/2.1/?lang=ru_RU${keyParam}`;
    script.async = true;
    script.onload = () => {
      if (window.ymaps) {
        window.ymaps.ready(() => resolve(window.ymaps));
      } else {
        reject(new Error('Yandex Maps failed to initialize'));
      }
    };
    script.onerror = () => reject(new Error('Failed to load Yandex Maps script'));
    document.head.appendChild(script);
  });

  return window.__ymapsLoadingPromise;
}

function drawPolylineFallback(ymaps, coords) {
  const polyline = new ymaps.Polyline(
    coords,
    { balloonContent: `${props.startCityName} → ${props.endCityName}` },
    { strokeColor: '#7f1d1d', strokeWidth: 4, strokeOpacity: 0.85 }
  );
  mapInstance.geoObjects.add(polyline);

  const bounds = polyline.geometry.getBounds();
  if (bounds) {
    mapInstance.setBounds(bounds, { checkZoomRange: true, zoomMargin: 36 });
  }
}

async function renderMap() {
  if (!mapContainer.value || !hasAnyCoords.value) return;

  try {
    loadError.value = false;
    const ymaps = await loadYmapsScript();

    if (mapInstance) {
      mapInstance.destroy();
      mapInstance = null;
    }

    const coords = connectedCoords.value;
    mapInstance = new ymaps.Map(mapContainer.value, {
      center: coords[0],
      zoom: 6,
      controls: ['zoomControl', 'fullscreenControl'],
    });

    if (coords.length >= 2 && ymaps.multiRouter?.MultiRoute) {
      const multiRoute = new ymaps.multiRouter.MultiRoute(
        {
          referencePoints: coords,
          params: { routingMode: 'auto' },
        },
        {
          boundsAutoApply: true,
          routeActiveStrokeWidth: 4,
          routeActiveStrokeColor: '#7f1d1d',
        }
      );

      multiRoute.model.events.add('requestfail', () => {
        mapInstance?.geoObjects.remove(multiRoute);
        drawPolylineFallback(ymaps, coords);
      });

      mapInstance.geoObjects.add(multiRoute);
    } else {
      drawPolylineFallback(ymaps, coords);
    }

    mapInstance.geoObjects.add(
      new ymaps.Placemark(
        coords[0],
        { balloonContent: `Старт: ${props.startCityName || 'Начало маршрута'}` },
        { preset: 'islands#darkGreenDotIcon' }
      )
    );

    if (coords.length > 1) {
      mapInstance.geoObjects.add(
        new ymaps.Placemark(
          coords[coords.length - 1],
          { balloonContent: `Финиш: ${props.endCityName || 'Конец маршрута'}` },
          { preset: 'islands#redDotIcon' }
        )
      );
    }

    for (const point of pickupCoords.value) {
      mapInstance.geoObjects.add(
        new ymaps.Placemark(
          point.coords,
          { balloonContent: `Посадка: ${point.cityName}` },
          { preset: 'islands#blueDotIcon' }
        )
      );
    }
  } catch {
    loadError.value = true;
  }
}

onMounted(renderMap);
watch(() => [props.routePolyline, props.pickupPoints], renderMap, { deep: true });

onBeforeUnmount(() => {
  if (mapInstance) {
    mapInstance.destroy();
    mapInstance = null;
  }
});
</script>

<template>
  <div class="space-y-2">
    <div class="flex items-center justify-between text-xs">
      <span class="font-semibold text-stone-700">Карта маршрута (Яндекс Карты)</span>
      <a
        v-if="yandexMapsExternalUrl"
        :href="yandexMapsExternalUrl"
        target="_blank"
        rel="noopener noreferrer"
        class="text-wine font-semibold hover:underline"
      >
        Открыть в Яндекс Картах ↗
      </a>
    </div>

    <div
      v-if="!hasAnyCoords"
      class="flex items-center gap-2 p-4 rounded-2xl bg-red-50 border border-red-200 text-xs text-red-700"
    >
      <AppIcon name="alert" :size="15" />
      <span>Ошибка построения маршрута: у тура не указаны координаты трассы и точек посадки.</span>
    </div>

    <template v-else>
      <div
        v-if="!hasEnoughCoords"
        class="flex items-center gap-2 p-3 rounded-2xl bg-amber-50 border border-amber-200 text-xs text-amber-800"
      >
        <AppIcon name="alert" :size="15" />
        <span>Указана только одна координата — линия маршрута не может быть построена, отображена только метка на карте.</span>
      </div>

      <div
        v-if="loadError"
        class="p-4 rounded-2xl bg-stone-50 border border-stone-200 text-xs text-stone-600 flex items-center justify-between gap-3"
      >
        <span>Не удалось загрузить интерактивную карту. Вы можете открыть маршрут напрямую в Яндекс Картах.</span>
        <a
          v-if="yandexMapsExternalUrl"
          :href="yandexMapsExternalUrl"
          target="_blank"
          rel="noopener noreferrer"
          class="px-3 py-1.5 rounded-xl bg-wine text-white font-semibold shrink-0"
        >
          Открыть маршрут ↗
        </a>
      </div>

      <div
        v-else
        ref="mapContainer"
        class="w-full h-72 rounded-2xl overflow-hidden border border-stone-200 bg-stone-100"
      ></div>
    </template>
  </div>
</template>
