<script setup>
import { ref, computed, onMounted, onBeforeUnmount } from 'vue';
import { payTripOrder, fetchTripOrder, joinTripOrder } from '../api/toursApi.js';
import { fmtRub } from '../utils/format.js';
import YandexRouteMap from './YandexRouteMap.vue';
import AppIcon from './AppIcon.vue';

const props = defineProps({
  tour: { type: Object, required: true },
  order: { type: Object, required: true },
});
const emit = defineEmits(['home', 'order-updated']);

const paying = ref(false);
const joining = ref(false);
const error = ref('');
const linkCopied = ref(false);

const joinForm = ref({
  name: '',
  passportData: '',
});

const nowMs = ref(Date.now());
let timerInterval = null;

onMounted(() => {
  timerInterval = setInterval(() => {
    nowMs.value = Date.now();
  }, 1000);
});

onBeforeUnmount(() => {
  if (timerInterval) clearInterval(timerInterval);
});

const remainingSeconds = computed(() => {
  if (!props.order.payment_deadline) return null;
  const deadlineMs = new Date(props.order.payment_deadline).getTime();
  if (Number.isNaN(deadlineMs)) return null;
  return Math.max(0, Math.floor((deadlineMs - nowMs.value) / 1000));
});

const formattedCountdown = computed(() => {
  if (remainingSeconds.value === null) return '';
  const mins = Math.floor(remainingSeconds.value / 60);
  const secs = remainingSeconds.value % 60;
  return `${String(mins).padStart(2, '0')}:${String(secs).padStart(2, '0')}`;
});

const isExpired = computed(() =>
  props.order.status === 'awaiting_payment' && remainingSeconds.value !== null && remainingSeconds.value <= 0
);

const canPay = computed(() =>
  props.order.status === 'awaiting_payment' && !isExpired.value
);

const statusLabel = computed(() => {
  if (props.order.status === 'confirmed') return 'Статус: ОПЛАЧЕНО И ПОДТВЕРЖДЕНО';
  if (isExpired.value) return 'Статус: ВРЕМЯ ОПЛАТЫ ИСТЕКЛО';
  if (props.order.status === 'awaiting_payment') return 'Статус: ПОДТВЕРЖДЁН ТУРОПЕРАТОРОМ · ДОСТУПНА ОПЛАТА';
  if (props.order.status === 'cancelled') return 'Статус: ОТМЕНЁН';
  return 'Статус: ОЖИДАЕТ ПОДТВЕРЖДЕНИЯ ТУРОПЕРАТОРОМ';
});

const shareUrl = computed(() =>
  `${window.location.origin}/?order=${encodeURIComponent(props.order.invite_code)}`
);

const copyShareLink = () => {
  navigator.clipboard?.writeText(shareUrl.value);
  linkCopied.value = true;
  setTimeout(() => (linkCopied.value = false), 2500);
};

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

const handleJoin = async () => {
  if (!joinForm.value.name.trim()) return;
  joining.value = true;
  error.value = '';
  try {
    const updated = await joinTripOrder(props.order.invite_code, {
      name: joinForm.value.name.trim(),
      passportData: joinForm.value.passportData.trim() || null,
    });
    joinForm.value.name = '';
    joinForm.value.passportData = '';
    emit('order-updated', updated);
  } catch (err) {
    error.value = err.message || 'Не удалось присоединиться к заказу';
  } finally {
    joining.value = false;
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
            :class="order.status === 'confirmed' ? 'text-emerald-700' : order.status === 'awaiting_payment' && !isExpired ? 'text-emerald-700' : 'text-amber-700'"
          >
            {{ statusLabel }}
          </div>
          <h1 class="font-serif text-3xl font-bold text-stone-900">Заказ #{{ order.id }} · {{ order.invite_code }}</h1>
          <p class="text-xs text-stone-500">
            {{ tour.title }} · Выезд: {{ order.departure_date || 'по согласованию' }} · {{ order.days_count }} дн. · {{ order.travelers_count }} чел.
          </p>
        </div>
        <div class="flex flex-wrap gap-2">
          <button @click="copyShareLink" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-wine-light text-wine text-xs font-semibold hover:bg-wine hover:text-white transition cursor-pointer">
            <AppIcon :name="linkCopied ? 'check' : 'link'" :size="13" />
            <span>{{ linkCopied ? 'Ссылка скопирована' : 'Скопировать ссылку для друзей' }}</span>
          </button>
          <button @click="refresh" class="px-3 py-1.5 rounded-xl border border-stone-200 text-xs font-semibold hover:border-wine cursor-pointer">
            Обновить статусы
          </button>
        </div>
      </div>

      <!-- Таймер 30 минут после подтверждения туроператором -->
      <div
        v-if="order.status === 'awaiting_payment' && remainingSeconds !== null"
        class="p-4 rounded-2xl border flex flex-wrap items-center justify-between gap-3"
        :class="isExpired ? 'bg-red-50 border-red-200 text-red-800' : 'bg-amber-50 border-amber-200 text-amber-900'"
      >
        <div class="inline-flex items-center gap-2 text-xs font-semibold">
          <AppIcon name="clock" :size="15" />
          <span>{{ isExpired ? 'Время на оплату истекло. Создайте новый заказ или обратитесь к оператору.' : 'Осталось времени на оплату после подтверждения оператором:' }}</span>
        </div>
        <div class="text-2xl font-extrabold font-mono">
          {{ formattedCountdown }}
        </div>
      </div>

      <div
        v-else-if="order.status === 'collecting_approvals'"
        class="p-4 rounded-2xl bg-stone-50 border border-stone-200 text-xs text-stone-700"
      >
        Оплата станет доступна сразу после того, как туроператор подтвердит заказ в кабинете туроператора (после этого запустится таймер на 30 минут).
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
          v-if="canPay"
          :disabled="paying"
          @click="payFull"
          class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-xl bg-wine hover:bg-wine-dark disabled:opacity-50 text-white text-xs font-semibold cursor-pointer"
        >
          <AppIcon name="wallet" :size="14" />
          <span>{{ paying ? 'Оплата...' : 'Оплатить полностью' }}</span>
        </button>
      </div>

      <!-- Участники -->
      <div class="space-y-3">
        <h2 class="font-serif text-xl font-bold text-stone-900">Участники и оплата долей ({{ order.participants.length }})</h2>
        <div
          v-for="p in order.participants"
          :key="p.id"
          class="p-4 rounded-2xl border border-stone-200 flex flex-wrap items-center justify-between gap-3 text-xs"
        >
          <div>
            <div class="font-semibold text-sm text-stone-900">{{ p.name }}</div>
            <div class="text-stone-500">
              <span v-if="p.invite_token">Токен: <strong>{{ p.invite_token }}</strong> · </span>
              <span v-if="p.passport_data">Паспорт указан · </span>
              Доля: <strong>{{ fmtRub(p.final_price) }}</strong>
            </div>
          </div>
          <div class="flex items-center gap-2">
            <span v-if="p.is_paid" class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 font-semibold">Оплачено ✓</span>
            <button
              v-else-if="canPay"
              :disabled="paying"
              @click="payShare(p.id)"
              class="px-4 py-1.5 rounded-xl bg-stone-900 hover:bg-stone-800 text-white font-semibold cursor-pointer"
            >
              Оплатить долю
            </button>
            <span v-else-if="order.status !== 'confirmed'" class="text-stone-400">Ожидает подтверждения</span>
          </div>
        </div>

        <!-- Присоединиться по ссылке (сплит) -->
        <form
          v-if="order.status !== 'confirmed' && order.status !== 'cancelled'"
          @submit.prevent="handleJoin"
          class="p-4 rounded-2xl bg-cream border border-stone-200 space-y-3"
        >
          <div class="text-xs font-semibold text-stone-800">Присоединиться к заказу по ссылке (сплит пересчитается автоматически)</div>
          <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
            <input v-model="joinForm.name" required placeholder="Ваше имя" class="rounded-xl border border-stone-200 px-3 py-2 text-xs bg-white" />
            <input v-model="joinForm.passportData" placeholder="Паспортные данные (опционально)" class="rounded-xl border border-stone-200 px-3 py-2 text-xs bg-white" />
            <button
              type="submit"
              :disabled="joining"
              class="px-4 py-2 rounded-xl bg-stone-900 hover:bg-stone-800 disabled:opacity-50 text-white text-xs font-semibold cursor-pointer"
            >
              {{ joining ? 'Добавление...' : '+ Присоединиться к заказу' }}
            </button>
          </div>
        </form>
      </div>

      <!-- Билеты после подтверждения -->
      <div v-if="order.tickets?.length" class="space-y-2 pt-4 border-t border-stone-100">
        <h2 class="font-serif text-xl font-bold text-stone-900 inline-flex items-center gap-2">
          <AppIcon name="ticket" :size="18" class="text-wine" />
          <span>Билеты в заказе</span>
        </h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
          <div v-for="t in order.tickets" :key="t.ticketCode" class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-xs space-y-1">
            <div class="font-bold text-emerald-900">{{ t.ticketCode }}</div>
            <div class="text-emerald-800">Пассажир: {{ t.participantName }}</div>
          </div>
        </div>
      </div>

      <!-- Финальный просмотр маршрута и таймлайна -->
      <div class="space-y-3 pt-4 border-t border-stone-100">
        <h2 class="font-serif text-xl font-bold text-stone-900 inline-flex items-center gap-2">
          <AppIcon name="route" :size="18" class="text-wine" />
          <span>Финальный просмотр маршрута</span>
        </h2>
        <div class="flex items-center gap-1.5 text-xs text-stone-600">
          <AppIcon name="map-pin" :size="13" class="text-wine" />
          <span>Старт: <strong>{{ tour.startCity?.name }}</strong> → <strong>{{ tour.endCity?.name }}</strong></span>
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
          <div v-for="(act, idx) in day.activities || []" :key="idx" class="flex items-center gap-1.5 text-stone-600">
            <AppIcon name="clock" :size="12" class="text-stone-400" />
            <span>{{ act.startTime }} — {{ act.title }}</span>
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
