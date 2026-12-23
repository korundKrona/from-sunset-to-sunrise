<script setup>
import { ref } from 'vue';
import { payTripOrder, fetchTripOrder } from '../api/toursApi.js';
import { fmtRub } from '../utils/format.js';
import YandexRouteMap from './YandexRouteMap.vue';

const props = defineProps({
  tour: { type: Object, required: true },
  order: { type: Object, required: true },
});
const emit = defineEmits(['home', 'order-updated']);

const paying = ref(false);
const error = ref('');

const payFull = async () => {
  paying.value = true;
  error.value = '';
  try {
    const updated = await payTripOrder(props.order.invite_code, { mode: 'full' });
    emit('order-updated', updated);
  } catch (err) {
    error.value = err.message || 'Ошибка оплаты';
  } finally {
    paying.value = false;
  }
};

const payShare = async (participantId) => {
  paying.value = true;
  error.value = '';
  try {
    const updated = await payTripOrder(props.order.invite_code, { mode: 'split', participantId });
    emit('order-updated', updated);
  } catch (err) {
    error.value = err.message || 'Ошибка оплаты доли';
  } finally {
    paying.value = false;
  }
};

const refresh = async () => {
  try {
    const updated = await fetchTripOrder(props.order.invite_code);
    emit('order-updated', updated);
  } catch (err) {
    error.value = err.message || 'Ошибка обновления';
  }
};
</script>

<template>
  <div class="max-w-4xl mx-auto space-y-6">
    <div class="bg-white rounded-3xl border border-stone-200/80 shadow-sm p-6 sm:p-8 space-y-6">
      <div class="flex flex-wrap items-start justify-between gap-4">
        <div class="space-y-1">
          <div
            class="text-xs font-semibold uppercase tracking-wide"
            :class="order.status === 'confirmed' ? 'text-emerald-700' : 'text-amber-700'"
          >
            {{ order.status === 'confirmed' ? '✅ Статус: ПОДТВЕРЖДЕНО' : '⏳ Временное бронирование тура' }}
          </div>
          <h1 class="font-serif text-3xl font-bold text-stone-900">Заказ #{{ order.id }} · {{ order.invite_code }}</h1>
          <p class="text-xs text-stone-500">
            {{ tour.title }} · Выезд: {{ order.departure_date || 'по согласованию' }} · {{ order.days_count }} дн. · {{ order.travelers_count }} чел.
          </p>
        </div>
        <button @click="refresh" class="px-3 py-1.5 rounded-xl border border-stone-200 text-xs font-semibold hover:border-wine cursor-pointer">
          Обновить статусы
        </button>
      </div>

      <div v-if="error" class="p-4 rounded-2xl bg-red-50 border border-red-200 text-red-700 text-sm">
        {{ error }}
      </div>

      <div class="p-4 rounded-2xl bg-wine-light/50 border border-wine/20 flex flex-wrap items-center justify-between gap-4">
        <div>
          <div class="text-xs text-stone-600">Общая стоимость заказа ({{ order.payment_mode === 'split' ? 'сплит-оплата' : 'полная оплата' }})</div>
          <div class="text-2xl font-extrabold text-wine">{{ fmtRub(order.total_price) }}</div>
        </div>
        <button
          v-if="order.status !== 'confirmed'"
          :disabled="paying"
          @click="payFull"
          class="px-5 py-2.5 rounded-xl bg-wine hover:bg-wine-dark disabled:opacity-50 text-white text-xs font-semibold cursor-pointer"
        >
          {{ paying ? 'Оплата...' : '💰 Оплатить полностью' }}
        </button>
      </div>

      <!-- Участники -->
      <div class="space-y-2">
        <h2 class="font-serif text-xl font-bold text-stone-900">Участники и оплата долей</h2>
        <div
          v-for="p in order.participants"
          :key="p.id"
          class="p-4 rounded-2xl border border-stone-200 flex flex-wrap items-center justify-between gap-3 text-xs"
        >
          <div>
            <div class="font-semibold text-sm text-stone-900">{{ p.name }}</div>
            <div class="text-stone-500">
              <span v-if="p.invite_token">Сплит-токен: <strong>{{ p.invite_token }}</strong> · </span>
              <span v-if="p.passport_data">Паспорт указан · </span>
              Доля: <strong>{{ fmtRub(p.final_price) }}</strong>
            </div>
          </div>
          <div class="flex items-center gap-2">
            <span v-if="p.is_paid" class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 font-semibold">Оплачено ✓</span>
            <button
              v-else
              :disabled="paying"
              @click="payShare(p.id)"
              class="px-4 py-1.5 rounded-xl bg-stone-900 hover:bg-stone-800 text-white font-semibold cursor-pointer"
            >
              Оплатить долю
            </button>
          </div>
        </div>
      </div>

      <!-- Билеты после подтверждения -->
      <div v-if="order.tickets?.length" class="space-y-2 pt-4 border-t border-stone-100">
        <h2 class="font-serif text-xl font-bold text-stone-900">🎫 Билеты в заказе</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
          <div v-for="t in order.tickets" :key="t.ticketCode" class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-xs space-y-1">
            <div class="font-bold text-emerald-900">{{ t.ticketCode }}</div>
            <div class="text-emerald-800">Пассажир: {{ t.participantName }}</div>
          </div>
        </div>
      </div>

      <!-- Финальный просмотр маршрута и таймлайна -->
      <div class="space-y-3 pt-4 border-t border-stone-100">
        <h2 class="font-serif text-xl font-bold text-stone-900">📊 Финальный просмотр маршрута</h2>
        <div class="text-xs text-stone-600">
          📍 Старт: <strong>{{ tour.startCity?.name }}</strong> → <strong>{{ tour.endCity?.name }}</strong>
          <span v-if="tour.routePolyline?.length"> · Точек маршрута: {{ tour.routePolyline.length }}</span>
        </div>
        <YandexRouteMap
          :route-polyline="tour.routePolyline"
          :pickup-points="tour.pickupPoints"
          :start-city-name="tour.startCity?.name"
          :end-city-name="tour.endCity?.name"
        />
        <div v-for="day in tour.itinerary || []" :key="day.dayNumber" class="p-3 rounded-2xl bg-cream/60 border border-stone-200 text-xs space-y-1">
          <div class="font-semibold text-stone-900">День {{ day.dayNumber }}: {{ day.title }} ({{ day.departureTime || '—' }})</div>
          <div v-for="(act, idx) in day.activities || []" :key="idx" class="text-stone-600">
            ⏱️ {{ act.startTime }} — {{ act.title }}
          </div>
        </div>
      </div>

      <div class="pt-4 border-t border-stone-100 flex justify-between">
        <button @click="emit('home')" class="px-5 py-2.5 rounded-xl border border-stone-300 text-xs font-semibold text-stone-700 hover:bg-stone-50 cursor-pointer">
          ← В каталог
        </button>
      </div>
    </div>
  </div>
</template>
