<script setup>
import { ref, reactive, onMounted } from 'vue';
import { fetchTours, fetchTourById, fetchTourReviews, fetchTripOrder, normalizeTourDetail } from './api/toursApi.js';
import AppHeader from './components/AppHeader.vue';
import LightboxModal from './components/LightboxModal.vue';
import CatalogView from './components/CatalogView.vue';
import TourDetailView from './components/TourDetailView.vue';
import WizardView from './components/WizardView.vue';
import CheckoutView from './components/CheckoutView.vue';
import OperatorAdminView from './components/OperatorAdminView.vue';

const screen = ref('catalog'); // 'catalog' | 'detail' | 'wizard' | 'checkout' | 'admin'
const tours = ref([]);
const loading = ref(false);
const error = ref('');
const activeTour = ref(null);
const activeOrder = ref(null);

const search = reactive({
  fromCity: '',
  toCity: '',
  enRoutePickup: false,
  startDate: '2026-07-10',
  endDate: '2026-07-12',
  adults: 2,
  children: 0,
  childrenAges: [],
  radiusKm: 250,
});

const lightbox = reactive({
  open: false,
  images: [],
  index: 0,
});

const loadTours = async () => {
  loading.value = true;
  error.value = '';
  try {
    const items = await fetchTours({
      city: search.fromCity || undefined,
      enRoutePickup: search.enRoutePickup ? true : undefined,
      minSeats: Math.max(1, search.adults + search.children),
    });
    tours.value = items;
    if (!activeTour.value && items.length > 0) {
      activeTour.value = items[0];
    }
  } catch (err) {
    error.value = err.message || 'Не удалось загрузить туры';
  } finally {
    loading.value = false;
  }
};

onMounted(async () => {
  const params = new URLSearchParams(window.location.search);
  const orderCode = params.get('order');
  const screenParam = params.get('screen');
  if (orderCode) {
    try {
      const order = await fetchTripOrder(orderCode);
      const detail = await fetchTourById(order.tour_id);
      activeOrder.value = order;
      activeTour.value = normalizeTourDetail(detail);
      screen.value = 'checkout';
    } catch (err) {
      error.value = err.message || 'Заказ по ссылке не найден';
    }
  } else if (screenParam === 'admin') {
    screen.value = 'admin';
  }
  await loadTours();
});

const openLightbox = (images, index = 0) => {
  lightbox.images = images;
  lightbox.index = index;
  lightbox.open = true;
};

const openTour = async (tour) => {
  activeTour.value = tour;
  screen.value = 'detail';
  window.scrollTo({ top: 0, behavior: 'smooth' });

  try {
    const [detail, reviews] = await Promise.all([
      fetchTourById(tour.id),
      fetchTourReviews(tour.id).catch(() => null),
    ]);
    activeTour.value = normalizeTourDetail(detail, reviews);
  } catch (err) {
    error.value = err.message || 'Не удалось загрузить детали тура';
  }
};

const startWizard = () => {
  if (!activeTour.value) return;
  screen.value = 'wizard';
  window.scrollTo({ top: 0, behavior: 'smooth' });
};

const onOrderCreated = async (order) => {
  activeOrder.value = order;
  screen.value = 'checkout';
  window.history.replaceState({}, '', `/?order=${encodeURIComponent(order.invite_code)}`);
  window.scrollTo({ top: 0, behavior: 'smooth' });
  if (activeTour.value?.id) {
    try {
      const [detail, reviews] = await Promise.all([
        fetchTourById(activeTour.value.id),
        fetchTourReviews(activeTour.value.id).catch(() => null),
      ]);
      activeTour.value = normalizeTourDetail(detail, reviews);
    } catch {
      // ignore background refresh error
    }
  }
};

const updateSearch = (payload) => {
  Object.assign(search, payload);
  loadTours();
};
const goHome = () => {
  window.history.replaceState({}, '', '/');
  screen.value = 'catalog';
};

const goAdmin = () => {
  window.history.replaceState({}, '', '/?screen=admin');
  screen.value = 'admin';
};
</script>

<template>
  <div class="min-h-screen flex flex-col">
    <AppHeader
      @go-home="goHome"
      @go-catalog="goHome"
      @go-wizard="screen = 'wizard'"
      @go-admin="goAdmin"
    />

    <main class="flex-1 max-w-6xl w-full mx-auto px-4 sm:px-6 py-6 sm:py-8 pb-28">
      <div v-if="error" class="mb-4 p-4 rounded-2xl bg-red-50 border border-red-200 text-red-700 text-sm">
        {{ error }}
      </div>

      <div v-if="screen === 'catalog' && loading && tours.length === 0" class="py-16 text-center text-stone-500 text-sm">
        Загрузка туров из API...
      </div>

      <CatalogView
        v-else-if="screen === 'catalog'"
        :tours="tours"
        :search="search"
        @open-tour="openTour"
        @update-search="updateSearch"
      />
      <TourDetailView
        v-else-if="screen === 'detail' && activeTour"
        :tour="activeTour"
        @back="screen = 'catalog'"
        @start-wizard="startWizard"
        @open-lightbox="openLightbox"
      />
      <WizardView
        v-else-if="screen === 'wizard' && activeTour"
        :tour="activeTour"
        :search="search"
        @back="screen = 'detail'"
        @order-created="onOrderCreated"
      />
      <CheckoutView
        v-else-if="screen === 'checkout' && activeTour && activeOrder"
        :tour="activeTour"
        :order="activeOrder"
        @home="screen = 'catalog'"
        @order-updated="(o) => (activeOrder = o)"
      />
      <OperatorAdminView
        v-else-if="screen === 'admin'"
        @back="screen = 'catalog'"
        @created="loadTours"
        @open-tour="openTour"
      />
    </main>

    <LightboxModal
      :open="lightbox.open"
      :images="lightbox.images"
      :start-index="lightbox.index"
      @close="lightbox.open = false"
    />
  </div>
</template>
