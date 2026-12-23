<script setup>
import { ref, reactive, onMounted } from 'vue';
import { fetchUsers, fetchTours, fetchTourById, createTour, updateTour, fetchTripOrders, confirmTripOrder } from '../api/toursApi.js';
import { fmtRub } from '../utils/format.js';

const emit = defineEmits(['back', 'created', 'open-tour']);

const users = ref([]);
const existingTours = ref([]);
const tripOrders = ref([]);
const confirmingOrderCode = ref('');
const editingTourId = ref(null);
const loadingTour = ref(false);
const submitting = ref(false);
const error = ref('');
const savedTour = ref(null);

const form = reactive({
  operatorId: 1,
  title: '',
  shortDescription: '',
  description: '',
  basePrice: 25000,
  startCity: 'Новосибирск',
  endCity: 'Горно-Алтайск',
  durationText: '3 дня / 2 ночи',
  imageUrl: 'https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=1200&q=80',
  galleryText: '',
  bookingMechanics: 'scheduled',
  offerType: 'TIMESLOT',
  availableSeats: 6,
  minParticipants: 4,
  bookedParticipants: 0,
  tourStatus: 'collecting',
  enRoutePickup: true,
  onlinePayment: true,
  terms: '',
  weatherNotice: '',
  pickupPoints: [],
  routePolyline: [],
  includedServiceItems: [
    { code: 'transfer', title: 'Трансфер на микроавтобусе', description: 'Туда и обратно' },
    { code: 'guide', title: 'Сопровождение гида', description: 'Опытный проводник' },
  ],
  extraOptions: [
    { code: 'meals', title: 'Питание (завтраки и ужины)', price: 3500 },
    { code: 'hot_tub', title: 'Сибирский банный чан', price: 2500 },
    { code: 'snowmobile', title: 'Снегоходная прогулка', price: 5500 },
    { code: 'guide', title: 'Персональный гид', price: 4000 },
  ],
  days: [
    {
      dayNumber: 1,
      title: 'Выезд и обзорные площадки',
      departureTime: '07:00',
      arrivalLocation: 'База отдыха',
      arrivalTime: '19:00',
      cityPickupStatus: 'included',
      cityPickupPrice: 0,
      activities: [
        {
          startTime: '07:00',
          endTime: '11:30',
          type: 'transfer',
          title: 'Выезд по маршруту',
          location: 'Трасса',
          description: 'Посадка участников по пути',
          paymentStatus: 'included',
          price: 0,
        },
      ],
    },
  ],
  packingItems: [
    { category: 'documents', title: 'Паспорт и полис ОМС', status: 'required', seasonNote: '' },
    { category: 'clothing', title: 'Ветровка', status: 'seasonal', seasonNote: 'На перевалах прохладно' },
  ],
});

const loadAdminData = async () => {
  try {
    const [loadedUsers, loadedTours, loadedOrders] = await Promise.all([
      fetchUsers().catch(() => [{ id: 1, name: 'Altai Travel', role: 'tour_operator' }]),
      fetchTours().catch(() => []),
      fetchTripOrders().catch(() => []),
    ]);
    users.value = loadedUsers;
    existingTours.value = loadedTours;
    tripOrders.value = loadedOrders;
    const operator = users.value.find((u) => u.role === 'tour_operator');
    if (operator && !editingTourId.value) {
      form.operatorId = operator.id;
    }
  } catch {
    users.value = [{ id: 1, name: 'Altai Travel', role: 'tour_operator' }];
  }
};

const handleConfirmOrder = async (inviteCode) => {
  confirmingOrderCode.value = inviteCode;
  error.value = '';
  try {
    const updated = await confirmTripOrder(inviteCode, Number(form.operatorId));
    const idx = tripOrders.value.findIndex((o) => o.invite_code === inviteCode);
    if (idx >= 0) tripOrders.value[idx] = updated;
  } catch (err) {
    error.value = err.message || 'Не удалось подтвердить заказ';
  } finally {
    confirmingOrderCode.value = '';
  }
};

onMounted(loadAdminData);

const resetToNew = () => {
  editingTourId.value = null;
  savedTour.value = null;
  error.value = '';
  form.title = '';
  form.shortDescription = '';
  form.description = '';
  form.basePrice = 25000;
  form.startCity = 'Новосибирск';
  form.endCity = 'Горно-Алтайск';
  form.durationText = '3 дня / 2 ночи';
  form.galleryText = '';
  form.terms = '';
  form.weatherNotice = '';
  form.pickupPoints = [];
  form.routePolyline = [];
  form.includedServiceItems = [
    { code: 'transfer', title: 'Трансфер на микроавтобусе', description: 'Туда и обратно' },
    { code: 'guide', title: 'Сопровождение гида', description: 'Опытный проводник' },
  ];
  form.days = [];
  form.packingItems = [];
};

const startEditTour = async (tourId) => {
  loadingTour.value = true;
  error.value = '';
  savedTour.value = null;
  try {
    const detail = await fetchTourById(tourId);
    editingTourId.value = detail.id;
    form.operatorId = detail.operatorId || form.operatorId;
    form.title = detail.title || '';
    form.shortDescription = detail.shortDescription || '';
    form.description = detail.description || '';
    form.basePrice = Number(detail.basePrice ?? 0);
    form.startCity = detail.startCity?.name || '';
    form.endCity = detail.endCity?.name || '';
    form.durationText = detail.durationText || '';
    form.imageUrl = detail.imageUrl || '';
    form.galleryText = (detail.galleryUrls || []).join('\n');
    form.bookingMechanics = detail.bookingMechanics || 'instant';
    form.offerType = detail.offerType || 'OPEN_TICKET';
    form.availableSeats = Number(detail.availableSeats ?? 0);
    form.minParticipants = Number(detail.minParticipants ?? 1);
    form.bookedParticipants = Number(detail.bookedParticipants ?? 0);
    form.tourStatus = detail.tourStatus || 'collecting';
    form.enRoutePickup = Boolean(detail.enRoutePickup);
    form.onlinePayment = Boolean(detail.onlinePayment);
    form.terms = detail.terms || '';
    form.weatherNotice = detail.weatherNotice || '';
    form.pickupPoints = (detail.pickupPoints || []).map((p) => ({
      cityName: p.cityName,
      lat: Number(p.lat),
      lng: Number(p.lng),
      priceModifier: Number(p.priceModifier ?? 0),
      addedMinutes: Number(p.addedMinutes ?? 0),
    }));
    form.routePolyline = (detail.routePolyline || []).map((pt) => ({
      lat: Number(pt.lat),
      lng: Number(pt.lng),
    }));
    form.includedServiceItems = (detail.includedServices || []).map((s) => ({
      code: s.code,
      title: s.title,
      description: s.description || '',
    }));
    form.extraOptions = (detail.extraOptions || []).map((o) => ({
      code: o.code,
      title: o.title,
      price: Number(o.price ?? 0),
    }));
    form.days = (detail.days || []).map((d) => ({
      dayNumber: d.dayNumber,
      title: d.title,
      departureTime: d.departureTime || '',
      arrivalLocation: d.arrivalLocation || '',
      arrivalTime: d.arrivalTime || '',
      cityPickupStatus: d.cityPickupStatus || 'included',
      cityPickupPrice: Number(d.cityPickupPrice ?? 0),
      activities: (d.activities || []).map((a) => ({
        startTime: a.startTime,
        endTime: a.endTime || '',
        type: a.type,
        title: a.title,
        location: a.location || '',
        description: a.description || '',
        paymentStatus: a.paymentStatus || 'included',
        price: Number(a.price ?? 0),
      })),
    }));
    form.packingItems = (detail.packingItems || []).map((item) => ({
      category: item.category,
      title: item.title,
      status: item.status,
      seasonNote: item.seasonNote || '',
    }));
    window.scrollTo({ top: 0, behavior: 'smooth' });
  } catch (err) {
    error.value = err.message || 'Не удалось загрузить тур для редактирования';
  } finally {
    loadingTour.value = false;
  }
};

const fillDemo = () => {
  form.title = 'Алтай: перевал Кату-Ярык';
  form.shortDescription = '3 дня по Чулышманской долине, водопады и панорамные стоянки.';
  form.description = 'Насыщенный автотур с выездом из Новосибирска и попутной посадкой в Барнауле и Бийске.';
  form.basePrice = 27500;
  form.startCity = 'Новосибирск';
  form.endCity = 'Акташ';
  form.durationText = '3 дня / 2 ночи';
  form.galleryText = [
    'https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=1200&q=80',
    'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=1200&q=80',
  ].join('\n');
  form.terms = 'Предоплата 30% после сбора группы. Бесплатная отмена за 7 дней.';
  form.weatherNotice = 'В горах возможен ветер и перепады температуры.';
  form.pickupPoints = [
    { cityName: 'Барнаул', lat: 53.3548, lng: 83.7698, priceModifier: -1500, addedMinutes: 20 },
  ];
  form.routePolyline = [
    { lat: 55.0084, lng: 82.9357 },
    { lat: 53.3548, lng: 83.7698 },
    { lat: 50.2783, lng: 87.6512 },
  ];
};

const addPickupPoint = () => {
  form.pickupPoints.push({ cityName: '', lat: 53.35, lng: 83.76, priceModifier: 0, addedMinutes: 15 });
};

const addPolylinePoint = () => {
  form.routePolyline.push({ lat: 55.0, lng: 82.9 });
};

const addServiceItem = () => {
  form.includedServiceItems.push({ code: 'meals', title: '', description: '' });
};

const addExtraOption = () => {
  form.extraOptions.push({ code: 'custom_option', title: '', price: 1500 });
};

const addDay = () => {
  form.days.push({
    dayNumber: form.days.length + 1,
    title: '',
    departureTime: '08:00',
    arrivalLocation: '',
    arrivalTime: '18:00',
    cityPickupStatus: 'included',
    cityPickupPrice: 0,
    activities: [],
  });
};

const addActivity = (day) => {
  day.activities.push({
    startTime: '10:00',
    endTime: '12:00',
    type: 'activity',
    title: '',
    location: '',
    description: '',
    paymentStatus: 'included',
    price: 0,
  });
};

const addPackingItem = () => {
  form.packingItems.push({ category: 'clothing', title: '', status: 'required', seasonNote: '' });
};

const submit = async () => {
  submitting.value = true;
  error.value = '';
  savedTour.value = null;

  try {
    const galleryUrls = form.galleryText
      .split('\n')
      .map((s) => s.trim())
      .filter(Boolean)
      .slice(0, 10);

    const payload = {
      operatorId: Number(form.operatorId),
      title: form.title,
      shortDescription: form.shortDescription || null,
      description: form.description || null,
      basePrice: Number(form.basePrice),
      startCity: form.startCity,
      endCity: form.endCity,
      durationText: form.durationText || null,
      imageUrl: form.imageUrl || null,
      galleryUrls,
      bookingMechanics: form.bookingMechanics,
      offerType: form.offerType,
      availableSeats: Number(form.availableSeats),
      minParticipants: Number(form.minParticipants),
      bookedParticipants: Number(form.bookedParticipants),
      tourStatus: form.tourStatus,
      enRoutePickup: Boolean(form.enRoutePickup),
      onlinePayment: Boolean(form.onlinePayment),
      terms: form.terms || null,
      weatherNotice: form.weatherNotice || null,
      pickupPoints: form.pickupPoints.map((p) => ({
        cityName: p.cityName,
        lat: Number(p.lat),
        lng: Number(p.lng),
        priceModifier: Number(p.priceModifier),
        addedMinutes: Number(p.addedMinutes),
      })),
      routePolyline: form.routePolyline.map((pt) => ({
        lat: Number(pt.lat),
        lng: Number(pt.lng),
      })),
      includedServiceItems: form.includedServiceItems,
      extraOptions: form.extraOptions.map((o) => ({
        code: o.code,
        title: o.title,
        price: Number(o.price),
      })),
      days: form.days.map((d) => ({
        ...d,
        dayNumber: Number(d.dayNumber),
        cityPickupPrice: Number(d.cityPickupPrice),
        activities: d.activities.map((a) => ({
          ...a,
          price: Number(a.price),
        })),
      })),
      packingItems: form.packingItems,
    };

    const result = editingTourId.value
      ? await updateTour(editingTourId.value, payload)
      : await createTour(payload);
    savedTour.value = result;
    editingTourId.value = result.id;
    await loadAdminData();
    emit('created');
  } catch (err) {
    error.value = err.message || 'Ошибка при сохранении тура';
  } finally {
    submitting.value = false;
  }
};
</script>

<template>
  <div class="max-w-4xl mx-auto space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
      <div>
        <button @click="emit('back')" class="text-xs font-semibold text-wine hover:underline cursor-pointer">
          ← Вернуться в каталог
        </button>
        <h1 class="font-serif text-3xl font-bold text-stone-900 mt-1">
          {{ editingTourId ? `Кабинет туроператора · Редактирование #${editingTourId}` : 'Кабинет туроператора · Новый тур' }}
        </h1>
      </div>
      <div class="flex gap-2">
        <button
          v-if="editingTourId"
          type="button"
          @click="resetToNew"
          class="px-4 py-2 rounded-xl border border-wine text-xs font-semibold text-wine bg-white hover:bg-wine-light cursor-pointer"
        >
          + Новый тур
        </button>
        <button
          type="button"
          @click="fillDemo"
          class="px-4 py-2 rounded-xl border border-stone-300 bg-white text-xs font-semibold text-stone-700 hover:bg-stone-50 cursor-pointer"
        >
          Заполнить демо-данными
        </button>
      </div>
    </div>

    <!-- Заказы туристов (подтверждение туроператором) -->
    <section class="bg-white rounded-3xl border border-stone-200/80 p-5 space-y-3">
      <div class="flex items-center justify-between">
        <h2 class="font-serif text-lg font-bold text-stone-900">Заказы туристов ({{ tripOrders.length }})</h2>
        <button type="button" @click="loadAdminData" class="text-xs font-semibold text-wine hover:underline cursor-pointer">
          Обновить
        </button>
      </div>
      <div v-if="tripOrders.length === 0" class="text-xs text-stone-500">Заказов пока нет.</div>
      <div v-else class="space-y-2 max-h-64 overflow-y-auto pr-1">
        <div
          v-for="ord in tripOrders"
          :key="ord.id"
          class="p-3 rounded-2xl border border-stone-200 flex flex-wrap items-center justify-between gap-3 text-xs"
        >
          <div>
            <div class="font-semibold text-stone-900">
              Заказ #{{ ord.id }} · {{ ord.invite_code }} · Тур #{{ ord.tour_id }}
            </div>
            <div class="text-stone-500">
              Статус: <strong>{{ ord.status }}</strong> · Участников: {{ ord.participants?.length || 0 }} · Сумма: <strong>{{ fmtRub(ord.total_price) }}</strong>
            </div>
          </div>
          <div class="flex items-center gap-2">
            <span v-if="ord.status === 'awaiting_payment'" class="px-3 py-1 rounded-full bg-amber-100 text-amber-800 font-semibold">
              Ожидает оплаты (30 мин)
            </span>
            <span v-else-if="ord.status === 'confirmed'" class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 font-semibold">
              Оплачен и подтверждён
            </span>
            <button
              v-else-if="ord.status === 'collecting_approvals'"
              type="button"
              :disabled="confirmingOrderCode === ord.invite_code"
              @click="handleConfirmOrder(ord.invite_code)"
              class="px-3.5 py-1.5 rounded-xl bg-wine hover:bg-wine-dark disabled:opacity-50 text-white font-semibold cursor-pointer"
            >
              {{ confirmingOrderCode === ord.invite_code ? 'Подтверждение...' : 'Подтвердить заказ' }}
            </button>
          </div>
        </div>
      </div>
    </section>

    <!-- Список существующих туров для редактирования -->
    <section v-if="existingTours.length" class="bg-white rounded-3xl border border-stone-200/80 p-5 space-y-3">
      <div class="flex items-center justify-between">
        <h2 class="font-serif text-lg font-bold text-stone-900">Туры в базе ({{ existingTours.length }})</h2>
        <span v-if="loadingTour" class="text-xs text-stone-500">Загрузка...</span>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 max-h-56 overflow-y-auto pr-1">
        <div
          v-for="t in existingTours"
          :key="t.id"
          class="p-3 rounded-2xl border flex items-center justify-between gap-2 text-xs"
          :class="editingTourId === t.id ? 'border-wine bg-wine-light/40' : 'border-stone-200'"
        >
          <div class="min-w-0">
            <div class="font-semibold text-stone-900 truncate">#{{ t.id }} · {{ t.title }}</div>
            <div class="text-stone-500 truncate">{{ t.startCity?.name }} → {{ t.endCity?.name }}</div>
          </div>
          <button
            type="button"
            @click="startEditTour(t.id)"
            class="px-3 py-1.5 rounded-lg bg-stone-900 text-white font-semibold shrink-0 cursor-pointer"
          >
            Редактировать
          </button>
        </div>
      </div>
    </section>

    <div v-if="error" class="p-4 rounded-2xl bg-red-50 border border-red-200 text-red-700 text-sm">
      {{ error }}
    </div>

    <div v-if="savedTour" class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-sm flex flex-wrap items-center justify-between gap-3">
      <div>
        Тур <strong>«{{ savedTour.title }}»</strong> сохранён (ID: {{ savedTour.id }}).
      </div>
      <button
        type="button"
        @click="emit('open-tour', savedTour)"
        class="px-4 py-2 rounded-xl bg-emerald-700 text-white text-xs font-semibold cursor-pointer"
      >
        Открыть карточку тура →
      </button>
    </div>

    <form @submit.prevent="submit" class="space-y-6">
      <!-- Основное -->
      <section class="bg-white rounded-3xl border border-stone-200/80 p-6 space-y-4">
        <h2 class="font-serif text-xl font-bold text-stone-900">Основная информация</h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label class="block text-xs font-semibold text-stone-600 mb-1">Туроператор</label>
            <select v-model.number="form.operatorId" class="w-full rounded-xl border border-stone-200 px-3 py-2 text-sm bg-white">
              <option v-for="u in users" :key="u.id" :value="u.id">
                {{ u.name }} ({{ u.role }})
              </option>
            </select>
          </div>
          <div>
            <label class="block text-xs font-semibold text-stone-600 mb-1">Название тура *</label>
            <input v-model="form.title" required type="text" placeholder="Выходные на Алтае" class="w-full rounded-xl border border-stone-200 px-3 py-2 text-sm" />
          </div>
          <div>
            <label class="block text-xs font-semibold text-stone-600 mb-1">Город старта *</label>
            <input v-model="form.startCity" required type="text" class="w-full rounded-xl border border-stone-200 px-3 py-2 text-sm" />
          </div>
          <div>
            <label class="block text-xs font-semibold text-stone-600 mb-1">Конечная точка *</label>
            <input v-model="form.endCity" required type="text" class="w-full rounded-xl border border-stone-200 px-3 py-2 text-sm" />
          </div>
          <div>
            <label class="block text-xs font-semibold text-stone-600 mb-1">Базовая цена (₽)</label>
            <input v-model.number="form.basePrice" required type="number" min="0" class="w-full rounded-xl border border-stone-200 px-3 py-2 text-sm" />
          </div>
          <div>
            <label class="block text-xs font-semibold text-stone-600 mb-1">Длительность</label>
            <input v-model="form.durationText" type="text" placeholder="3 дня / 2 ночи" class="w-full rounded-xl border border-stone-200 px-3 py-2 text-sm" />
          </div>
        </div>

        <div>
          <label class="block text-xs font-semibold text-stone-600 mb-1">Краткое описание (шапка)</label>
          <input v-model="form.shortDescription" type="text" class="w-full rounded-xl border border-stone-200 px-3 py-2 text-sm" />
        </div>

        <div>
          <label class="block text-xs font-semibold text-stone-600 mb-1">Полное описание</label>
          <textarea v-model="form.description" rows="3" class="w-full rounded-xl border border-stone-200 px-3 py-2 text-sm"></textarea>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label class="block text-xs font-semibold text-stone-600 mb-1">Обложка (imageUrl)</label>
            <input v-model="form.imageUrl" type="url" class="w-full rounded-xl border border-stone-200 px-3 py-2 text-sm" />
          </div>
          <div>
            <label class="block text-xs font-semibold text-stone-600 mb-1">Галерея (по 1 URL в строке, до 10)</label>
            <textarea v-model="form.galleryText" rows="2" class="w-full rounded-xl border border-stone-200 px-3 py-2 text-xs"></textarea>
          </div>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
          <div>
            <label class="block text-xs font-semibold text-stone-600 mb-1">Механика</label>
            <select v-model="form.bookingMechanics" class="w-full rounded-xl border border-stone-200 px-3 py-2 text-sm bg-white">
              <option value="instant">instant</option>
              <option value="scheduled">scheduled</option>
              <option value="request">request</option>
            </select>
          </div>
          <div>
            <label class="block text-xs font-semibold text-stone-600 mb-1">Тип оффера</label>
            <select v-model="form.offerType" class="w-full rounded-xl border border-stone-200 px-3 py-2 text-sm bg-white">
              <option value="OPEN_TICKET">OPEN_TICKET</option>
              <option value="TIMESLOT">TIMESLOT</option>
              <option value="NIGHTLY">NIGHTLY</option>
              <option value="REQUEST">REQUEST</option>
            </select>
          </div>
          <div>
            <label class="block text-xs font-semibold text-stone-600 mb-1">Свободных мест</label>
            <input v-model.number="form.availableSeats" type="number" min="0" class="w-full rounded-xl border border-stone-200 px-3 py-2 text-sm" />
          </div>
          <div>
            <label class="block text-xs font-semibold text-stone-600 mb-1">Мин. участников</label>
            <input v-model.number="form.minParticipants" type="number" min="1" class="w-full rounded-xl border border-stone-200 px-3 py-2 text-sm" />
          </div>
        </div>

        <div class="flex flex-wrap gap-6 pt-1">
          <label class="flex items-center gap-2 text-sm text-stone-700 cursor-pointer">
            <input v-model="form.enRoutePickup" type="checkbox" class="rounded" />
            Попутная посадка (En-route Pickup)
          </label>
          <label class="flex items-center gap-2 text-sm text-stone-700 cursor-pointer">
            <input v-model="form.onlinePayment" type="checkbox" class="rounded" />
            Онлайн-оплата
          </label>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label class="block text-xs font-semibold text-stone-600 mb-1">Условия отмены / оплаты</label>
            <textarea v-model="form.terms" rows="2" class="w-full rounded-xl border border-stone-200 px-3 py-2 text-sm"></textarea>
          </div>
          <div>
            <label class="block text-xs font-semibold text-stone-600 mb-1">Погодное предупреждение</label>
            <textarea v-model="form.weatherNotice" rows="2" class="w-full rounded-xl border border-stone-200 px-3 py-2 text-sm"></textarea>
          </div>
        </div>
      </section>

      <!-- Точки посадки и маршрут -->
      <section class="bg-white rounded-3xl border border-stone-200/80 p-6 space-y-4">
        <div class="flex items-center justify-between">
          <h2 class="font-serif text-xl font-bold text-stone-900">Точки посадки по пути</h2>
          <button type="button" @click="addPickupPoint" class="text-xs font-semibold text-wine hover:underline cursor-pointer">+ Добавить город</button>
        </div>
        <div v-for="(p, idx) in form.pickupPoints" :key="idx" class="grid grid-cols-2 sm:grid-cols-6 gap-2 items-center">
          <input v-model="p.cityName" placeholder="Город" class="col-span-2 rounded-xl border border-stone-200 px-3 py-1.5 text-xs" />
          <input v-model.number="p.lat" type="number" step="0.0001" placeholder="Lat" class="rounded-xl border border-stone-200 px-3 py-1.5 text-xs" />
          <input v-model.number="p.lng" type="number" step="0.0001" placeholder="Lng" class="rounded-xl border border-stone-200 px-3 py-1.5 text-xs" />
          <input v-model.number="p.priceModifier" type="number" placeholder="Наценка/скидка" class="rounded-xl border border-stone-200 px-3 py-1.5 text-xs" />
          <div class="flex items-center gap-1">
            <input v-model.number="p.addedMinutes" type="number" min="0" placeholder="Мин" class="w-full rounded-xl border border-stone-200 px-2 py-1.5 text-xs" />
            <button type="button" @click="form.pickupPoints.splice(idx, 1)" class="text-xs text-red-600 px-1 cursor-pointer">✕</button>
          </div>
        </div>

        <div class="pt-3 border-t border-stone-100 flex items-center justify-between">
          <h3 class="text-sm font-semibold text-stone-800">Координаты трассы (routePolyline)</h3>
          <button type="button" @click="addPolylinePoint" class="text-xs font-semibold text-wine hover:underline cursor-pointer">+ Точка</button>
        </div>
        <div v-for="(pt, idx) in form.routePolyline" :key="idx" class="flex items-center gap-2">
          <input v-model.number="pt.lat" type="number" step="0.0001" placeholder="Lat" class="rounded-xl border border-stone-200 px-3 py-1.5 text-xs" />
          <input v-model.number="pt.lng" type="number" step="0.0001" placeholder="Lng" class="rounded-xl border border-stone-200 px-3 py-1.5 text-xs" />
          <button type="button" @click="form.routePolyline.splice(idx, 1)" class="text-xs text-red-600 px-1 cursor-pointer">✕</button>
        </div>
      </section>

      <!-- Что входит -->
      <section class="bg-white rounded-3xl border border-stone-200/80 p-6 space-y-3">
        <div class="flex items-center justify-between">
          <h2 class="font-serif text-xl font-bold text-stone-900">Что входит в стоимость</h2>
          <button type="button" @click="addServiceItem" class="text-xs font-semibold text-wine hover:underline cursor-pointer">+ Услуга</button>
        </div>
        <div v-for="(s, idx) in form.includedServiceItems" :key="idx" class="grid grid-cols-1 sm:grid-cols-4 gap-2 items-center">
          <select v-model="s.code" class="rounded-xl border border-stone-200 px-3 py-1.5 text-xs bg-white">
            <option value="transfer">transfer</option>
            <option value="guide">guide</option>
            <option value="meals">meals</option>
            <option value="accommodation">accommodation</option>
            <option value="flight">flight</option>
          </select>
          <input v-model="s.title" placeholder="Название" class="rounded-xl border border-stone-200 px-3 py-1.5 text-xs" />
          <input v-model="s.description" placeholder="Пояснение" class="rounded-xl border border-stone-200 px-3 py-1.5 text-xs" />
          <button type="button" @click="form.includedServiceItems.splice(idx, 1)" class="text-xs text-red-600 text-left cursor-pointer">Удалить</button>
        </div>

        <div class="pt-4 border-t border-stone-100 flex items-center justify-between">
          <h3 class="text-sm font-semibold text-stone-800">Опции конструктора (добавляются туристом при заказе)</h3>
          <button type="button" @click="addExtraOption" class="text-xs font-semibold text-wine hover:underline cursor-pointer">+ Опция</button>
        </div>
        <div v-for="(opt, idx) in form.extraOptions" :key="idx" class="grid grid-cols-1 sm:grid-cols-4 gap-2 items-center">
          <input v-model="opt.code" placeholder="Код (hot_tub, meals...)" class="rounded-xl border border-stone-200 px-3 py-1.5 text-xs" />
          <input v-model="opt.title" placeholder="Название опции" class="rounded-xl border border-stone-200 px-3 py-1.5 text-xs" />
          <input v-model.number="opt.price" type="number" min="0" placeholder="Цена ₽" class="rounded-xl border border-stone-200 px-3 py-1.5 text-xs" />
          <button type="button" @click="form.extraOptions.splice(idx, 1)" class="text-xs text-red-600 text-left cursor-pointer">Удалить</button>
        </div>
      </section>

      <!-- Программа по дням -->
      <section class="bg-white rounded-3xl border border-stone-200/80 p-6 space-y-4">
        <div class="flex items-center justify-between">
          <h2 class="font-serif text-xl font-bold text-stone-900">Программа по дням</h2>
          <button type="button" @click="addDay" class="text-xs font-semibold text-wine hover:underline cursor-pointer">+ День</button>
        </div>
        <div v-for="(day, dIdx) in form.days" :key="dIdx" class="p-4 rounded-2xl bg-cream/60 border border-stone-200 space-y-3">
          <div class="grid grid-cols-1 sm:grid-cols-5 gap-2">
            <input v-model.number="day.dayNumber" type="number" min="1" placeholder="День" class="rounded-xl border border-stone-200 px-3 py-1.5 text-xs bg-white" />
            <input v-model="day.title" placeholder="Заголовок дня" class="sm:col-span-2 rounded-xl border border-stone-200 px-3 py-1.5 text-xs bg-white" />
            <input v-model="day.departureTime" placeholder="Выезд (07:00)" class="rounded-xl border border-stone-200 px-3 py-1.5 text-xs bg-white" />
            <button type="button" @click="form.days.splice(dIdx, 1)" class="text-xs text-red-600 cursor-pointer">Удалить день</button>
          </div>
          <div class="space-y-2">
            <div class="flex items-center justify-between text-xs text-stone-600">
              <span>Активности дня</span>
              <button type="button" @click="addActivity(day)" class="font-semibold text-wine hover:underline cursor-pointer">+ Активность</button>
            </div>
            <div v-for="(act, aIdx) in day.activities" :key="aIdx" class="grid grid-cols-2 sm:grid-cols-6 gap-2 items-center">
              <input v-model="act.startTime" placeholder="09:00" class="rounded-xl border border-stone-200 px-2 py-1 text-xs bg-white" />
              <select v-model="act.type" class="rounded-xl border border-stone-200 px-2 py-1 text-xs bg-white">
                <option value="activity">activity</option>
                <option value="transfer">transfer</option>
                <option value="lunch">lunch</option>
                <option value="free_time">free_time</option>
              </select>
              <input v-model="act.title" placeholder="Название" class="col-span-2 rounded-xl border border-stone-200 px-2 py-1 text-xs bg-white" />
              <select v-model="act.paymentStatus" class="rounded-xl border border-stone-200 px-2 py-1 text-xs bg-white">
                <option value="included">included</option>
                <option value="surcharge">surcharge</option>
                <option value="self_paid">self_paid</option>
              </select>
              <button type="button" @click="day.activities.splice(aIdx, 1)" class="text-xs text-red-600 cursor-pointer">✕</button>
            </div>
          </div>
        </div>
      </section>

      <!-- Что взять с собой -->
      <section class="bg-white rounded-3xl border border-stone-200/80 p-6 space-y-3">
        <div class="flex items-center justify-between">
          <h2 class="font-serif text-xl font-bold text-stone-900">Что взять с собой</h2>
          <button type="button" @click="addPackingItem" class="text-xs font-semibold text-wine hover:underline cursor-pointer">+ Вещь</button>
        </div>
        <div v-for="(item, idx) in form.packingItems" :key="idx" class="grid grid-cols-1 sm:grid-cols-5 gap-2 items-center">
          <select v-model="item.category" class="rounded-xl border border-stone-200 px-3 py-1.5 text-xs bg-white">
            <option value="clothing">clothing</option>
            <option value="footwear">footwear</option>
            <option value="equipment">equipment</option>
            <option value="documents">documents</option>
            <option value="personal">personal</option>
          </select>
          <input v-model="item.title" placeholder="Название" class="rounded-xl border border-stone-200 px-3 py-1.5 text-xs" />
          <select v-model="item.status" class="rounded-xl border border-stone-200 px-3 py-1.5 text-xs bg-white">
            <option value="required">required</option>
            <option value="included">included</option>
            <option value="seasonal">seasonal</option>
          </select>
          <input v-model="item.seasonNote" placeholder="Примечание" class="rounded-xl border border-stone-200 px-3 py-1.5 text-xs" />
          <button type="button" @click="form.packingItems.splice(idx, 1)" class="text-xs text-red-600 cursor-pointer">Удалить</button>
        </div>
      </section>

      <div class="flex justify-end gap-3">
        <button
          type="submit"
          :disabled="submitting"
          class="px-8 py-3 rounded-xl bg-wine hover:bg-wine-dark disabled:opacity-50 text-white font-semibold text-sm cursor-pointer"
        >
          {{ submitting ? 'Сохранение...' : editingTourId ? 'Сохранить изменения' : 'Создать тур' }}
        </button>
      </div>
    </form>
  </div>
</template>
