<script setup>
import { ref, reactive, computed, onMounted } from 'vue';
import { fetchUsers, createTripOrder } from '../api/toursApi.js';
import { fmtRub } from '../utils/format.js';

const props = defineProps({
  tour: { type: Object, required: true },
  search: { type: Object, required: true },
});
const emit = defineEmits(['back', 'order-created']);

const stepIdx = ref(0);
const users = ref([]);
const submitting = ref(false);
const error = ref('');

const steps = [
  { key: 'offer', title: '1. Настройка тура', hint: 'Выберите опции, количество дней, гида и путешественников' },
  { key: 'services', title: '2. Этапы доп. услуг', hint: 'Трансфер, авиа и проживание — любую услугу можно пропустить' },
  { key: 'participants', title: '3. Участники заказа', hint: 'Добавьте зарегистрированных друзей, паспортные данные или сплит-ссылку' },
];

const tourOptionsCatalog = [
  { code: 'meals', title: 'Питание (завтраки и ужины)', price: 3500 },
  { code: 'hot_tub', title: 'Сибирский банный чан', price: 2500 },
  { code: 'snowmobile', title: 'Снегоходная прогулка (опция)', price: 5500 },
  { code: 'guide', title: 'Персональный гид', price: 4000 },
];

const config = reactive({
  departureDate: props.search.startDate || '2026-07-10',
  daysCount: 3,
  travelersCount: Math.max(1, (props.search.adults || 1) + (props.search.children || 0)),
  selectedOptionCodes: ['meals', 'guide'],
  transfer: {
    enabled: true,
    passengers: Math.max(1, (props.search.adults || 1) + (props.search.children || 0)),
    pickupPointId: null,
    pricePerPerson: 2000,
  },
  flight: {
    enabled: false,
    title: 'Авиабилет туда и обратно',
    pricePerPerson: 12000,
  },
  accommodation: {
    enabled: true,
    title: 'Турбаза (2-местное размещение)',
    pricePerPerson: 6000,
  },
  paymentMode: 'split',
  participants: [],
});

const newParticipant = reactive({
  mode: 'registered', // 'registered' | 'passport' | 'split'
  userId: 2,
  name: '',
  passportData: '',
  pickupPointId: null,
});

onMounted(async () => {
  try {
    users.value = await fetchUsers();
    const regularUser = users.value.find((u) => u.role === 'user') || users.value[0];
    if (regularUser) {
      newParticipant.userId = regularUser.id;
      config.participants.push({
        userId: regularUser.id,
        name: regularUser.name,
        pickupPointId: null,
        passportData: null,
        splitInvite: false,
      });
    }
  } catch {
    users.value = [{ id: 2, name: 'Ivan Petrov', role: 'user' }];
    config.participants.push({
      userId: 2,
      name: 'Ivan Petrov',
      pickupPointId: null,
      passportData: null,
      splitInvite: false,
    });
  }
});

const toggleOption = (code) => {
  const idx = config.selectedOptionCodes.indexOf(code);
  if (idx >= 0) config.selectedOptionCodes.splice(idx, 1);
  else config.selectedOptionCodes.push(code);
};

const addParticipant = () => {
  if (newParticipant.mode === 'registered') {
    const u = users.value.find((item) => item.id === Number(newParticipant.userId));
    if (!u) return;
    config.participants.push({
      userId: u.id,
      name: u.name,
      pickupPointId: newParticipant.pickupPointId,
      passportData: null,
      splitInvite: false,
    });
    return;
  }

  if (!newParticipant.name.trim()) return;
  config.participants.push({
    userId: null,
    name: newParticipant.name.trim(),
    pickupPointId: newParticipant.pickupPointId,
    passportData: newParticipant.mode === 'passport' ? newParticipant.passportData.trim() || null : null,
    splitInvite: newParticipant.mode === 'split',
  });
  newParticipant.name = '';
  newParticipant.passportData = '';
};

const selectedOptionsList = computed(() =>
  tourOptionsCatalog.filter((o) => config.selectedOptionCodes.includes(o.code))
);

const transferPrice = computed(() =>
  config.transfer.enabled ? config.transfer.pricePerPerson * Math.max(1, config.transfer.passengers) : 0
);
const flightPrice = computed(() =>
  config.flight.enabled ? config.flight.pricePerPerson * config.travelersCount : 0
);
const accommodationPrice = computed(() =>
  config.accommodation.enabled ? config.accommodation.pricePerPerson * config.travelersCount : 0
);

const totalPrice = computed(() => {
  const base = Number(props.tour.basePrice || 0) * config.travelersCount;
  const opts = selectedOptionsList.value.reduce((s, o) => s + o.price, 0);
  return base + opts + transferPrice.value + flightPrice.value + accommodationPrice.value;
});

const perPerson = computed(() =>
  Math.round(totalPrice.value / Math.max(1, config.participants.length || config.travelersCount))
);

const createTemporaryBooking = async () => {
  submitting.value = true;
  error.value = '';
  try {
    const organizer = config.participants.find((p) => p.userId !== null) || { userId: 2 };
    const order = await createTripOrder({
      tourId: Number(props.tour.id),
      userId: Number(organizer.userId || 2),
      pickupPointId: config.transfer.enabled ? config.transfer.pickupPointId : null,
      travelersCount: Number(config.travelersCount),
      daysCount: Number(config.daysCount),
      departureDate: config.departureDate || null,
      selectedOptions: selectedOptionsList.value,
      transferOption: {
        enabled: config.transfer.enabled,
        passengers: Number(config.transfer.passengers),
        sharedGroup: Number(config.transfer.passengers) === 1,
        price: transferPrice.value,
      },
      flightOption: {
        enabled: config.flight.enabled,
        title: config.flight.enabled ? config.flight.title : null,
        price: flightPrice.value,
      },
      accommodationOption: {
        enabled: config.accommodation.enabled,
        title: config.accommodation.enabled ? config.accommodation.title : null,
        price: accommodationPrice.value,
      },
      paymentMode: config.paymentMode,
      participants: config.participants,
    });

    emit('order-created', order);
  } catch (err) {
    error.value = err.message || 'Не удалось создать временное бронирование';
  } finally {
    submitting.value = false;
  }
};
</script>

<template>
  <div class="space-y-5">
    <div class="flex items-center justify-between">
      <button @click="emit('back')" class="text-xs font-semibold text-wine hover:underline cursor-pointer">
        ← К описанию тура
      </button>
      <div class="text-xs text-stone-500">
        {{ tour.title }} · {{ tour.startCity?.name }} → {{ tour.endCity?.name }}
      </div>
    </div>

    <div v-if="error" class="p-4 rounded-2xl bg-red-50 border border-red-200 text-red-700 text-sm">
      {{ error }}
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
      <div class="lg:col-span-7 bg-white rounded-3xl border border-stone-200/80 shadow-sm p-5 sm:p-6 space-y-5">
        <div>
          <div class="text-xs text-wine font-semibold uppercase tracking-wide">
            Шаг {{ stepIdx + 1 }} из {{ steps.length }} · Конструктор поездки
          </div>
          <h2 class="font-serif text-2xl font-bold text-stone-900 mt-1">{{ steps[stepIdx].title }}</h2>
          <p class="text-xs text-stone-500">{{ steps[stepIdx].hint }}</p>
        </div>

        <!-- Шаг 1: Настройка тура -->
        <div v-if="stepIdx === 0" class="space-y-4">
          <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <div>
              <label class="block text-xs font-semibold text-stone-600 mb-1">Дата отъезда</label>
              <input v-model="config.departureDate" type="date" class="w-full rounded-xl border border-stone-200 px-3 py-2 text-sm" />
            </div>
            <div>
              <label class="block text-xs font-semibold text-stone-600 mb-1">Кол-во дней</label>
              <input v-model.number="config.daysCount" type="number" min="1" max="14" class="w-full rounded-xl border border-stone-200 px-3 py-2 text-sm" />
            </div>
            <div>
              <label class="block text-xs font-semibold text-stone-600 mb-1">Путешественников</label>
              <input v-model.number="config.travelersCount" type="number" min="1" max="20" class="w-full rounded-xl border border-stone-200 px-3 py-2 text-sm" />
            </div>
          </div>

          <div class="space-y-2">
            <div class="text-xs font-semibold text-stone-600">Опции тура</div>
            <div
              v-for="opt in tourOptionsCatalog"
              :key="opt.code"
              class="p-3.5 rounded-2xl border flex items-center justify-between gap-3"
              :class="config.selectedOptionCodes.includes(opt.code) ? 'border-wine bg-wine-light/40' : 'border-stone-200'"
            >
              <div>
                <div class="text-sm font-semibold text-stone-900">{{ opt.title }}</div>
                <div class="text-xs text-stone-500">{{ fmtRub(opt.price) }}</div>
              </div>
              <button
                type="button"
                @click="toggleOption(opt.code)"
                class="px-3.5 py-1.5 rounded-lg text-xs font-semibold cursor-pointer"
                :class="config.selectedOptionCodes.includes(opt.code) ? 'bg-stone-200 text-stone-800' : 'bg-wine text-white'"
              >
                {{ config.selectedOptionCodes.includes(opt.code) ? 'Убрать' : 'Добавить' }}
              </button>
            </div>
          </div>
        </div>

        <!-- Шаг 2: Этапы доп услуг -->
        <div v-else-if="stepIdx === 1" class="space-y-4">
          <!-- 1. Трансфер -->
          <div class="p-4 rounded-2xl border border-stone-200 space-y-3">
            <div class="flex items-center justify-between gap-3">
              <div>
                <div class="text-sm font-semibold text-stone-900">1️⃣ Трансфер до места отправки</div>
                <div class="text-xs text-stone-500">{{ fmtRub(config.transfer.pricePerPerson) }} / чел.</div>
              </div>
              <div class="flex gap-2">
                <button
                  type="button"
                  @click="config.transfer.enabled = false"
                  class="px-3 py-1.5 rounded-lg text-xs font-semibold cursor-pointer"
                  :class="!config.transfer.enabled ? 'bg-stone-800 text-white' : 'bg-stone-100 text-stone-700'"
                >
                  Отказаться
                </button>
                <button
                  type="button"
                  @click="config.transfer.enabled = true"
                  class="px-3 py-1.5 rounded-lg text-xs font-semibold cursor-pointer"
                  :class="config.transfer.enabled ? 'bg-wine text-white' : 'bg-stone-100 text-stone-700'"
                >
                  Выбрать
                </button>
              </div>
            </div>
            <div v-if="config.transfer.enabled" class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2 border-t border-stone-100">
              <div>
                <label class="block text-xs text-stone-500 mb-1">Мест в трансфере</label>
                <input v-model.number="config.transfer.passengers" type="number" min="1" class="w-full rounded-xl border border-stone-200 px-3 py-1.5 text-xs" />
              </div>
              <div v-if="tour.pickupPoints?.length">
                <label class="block text-xs text-stone-500 mb-1">Точка посадки</label>
                <select v-model="config.transfer.pickupPointId" class="w-full rounded-xl border border-stone-200 px-3 py-1.5 text-xs bg-white">
                  <option :value="null">Старт маршрута ({{ tour.startCity?.name }})</option>
                  <option v-for="p in tour.pickupPoints" :key="p.id" :value="p.id">
                    {{ p.cityName }} ({{ p.priceModifier >= 0 ? '+' : '' }}{{ fmtRub(p.priceModifier) }})
                  </option>
                </select>
              </div>
              <div v-if="config.transfer.passengers === 1" class="sm:col-span-2 text-xs text-amber-800 bg-amber-50 border border-amber-200 rounded-xl p-2.5">
                💡 На одного: добавляется к остальным, остальные места открыты для других клиентов.
              </div>
            </div>
          </div>

          <!-- 2. Авиа -->
          <div class="p-4 rounded-2xl border border-stone-200 flex items-center justify-between gap-3">
            <div>
              <div class="text-sm font-semibold text-stone-900">2️⃣ Авиа</div>
              <div class="text-xs text-stone-500">{{ fmtRub(config.flight.pricePerPerson) }} × {{ config.travelersCount }} чел.</div>
            </div>
            <div class="flex gap-2">
              <button
                type="button"
                @click="config.flight.enabled = false"
                class="px-3 py-1.5 rounded-lg text-xs font-semibold cursor-pointer"
                :class="!config.flight.enabled ? 'bg-stone-800 text-white' : 'bg-stone-100 text-stone-700'"
              >
                Отказаться
              </button>
              <button
                type="button"
                @click="config.flight.enabled = true"
                class="px-3 py-1.5 rounded-lg text-xs font-semibold cursor-pointer"
                :class="config.flight.enabled ? 'bg-wine text-white' : 'bg-stone-100 text-stone-700'"
              >
                Забронировать
              </button>
            </div>
          </div>

          <!-- 3. Проживание -->
          <div class="p-4 rounded-2xl border border-stone-200 flex items-center justify-between gap-3">
            <div>
              <div class="text-sm font-semibold text-stone-900">3️⃣ Проживание</div>
              <div class="text-xs text-stone-500">{{ fmtRub(config.accommodation.pricePerPerson) }} × {{ config.travelersCount }} чел.</div>
            </div>
            <div class="flex gap-2">
              <button
                type="button"
                @click="config.accommodation.enabled = false"
                class="px-3 py-1.5 rounded-lg text-xs font-semibold cursor-pointer"
                :class="!config.accommodation.enabled ? 'bg-stone-800 text-white' : 'bg-stone-100 text-stone-700'"
              >
                Отказаться
              </button>
              <button
                type="button"
                @click="config.accommodation.enabled = true"
                class="px-3 py-1.5 rounded-lg text-xs font-semibold cursor-pointer"
                :class="config.accommodation.enabled ? 'bg-wine text-white' : 'bg-stone-100 text-stone-700'"
              >
                Забронировать
              </button>
            </div>
          </div>
        </div>

        <!-- Шаг 3: Участники и способ оплаты -->
        <div v-else class="space-y-4">
          <div class="space-y-2">
            <div
              v-for="(p, idx) in config.participants"
              :key="idx"
              class="p-3 rounded-2xl bg-cream/60 border border-stone-200 flex items-center justify-between gap-2 text-xs"
            >
              <div>
                <div class="font-semibold text-stone-900">{{ p.name }}</div>
                <div class="text-stone-500">
                  <span v-if="p.userId">Зарегистрирован (ID {{ p.userId }})</span>
                  <span v-else-if="p.passportData">Паспорт: {{ p.passportData }}</span>
                  <span v-else-if="p.splitInvite">Сплит-ссылка (будет создана при бронировании)</span>
                </div>
              </div>
              <button v-if="config.participants.length > 1" type="button" @click="config.participants.splice(idx, 1)" class="text-red-600 cursor-pointer">✕</button>
            </div>
          </div>

          <div class="p-4 rounded-2xl border border-stone-200 space-y-3">
            <div class="text-xs font-semibold text-stone-700">Добавить участника</div>
            <div class="flex flex-wrap gap-2 text-xs">
              <button type="button" @click="newParticipant.mode = 'registered'" class="px-3 py-1.5 rounded-lg cursor-pointer" :class="newParticipant.mode === 'registered' ? 'bg-wine text-white' : 'bg-stone-100'">
                Зарегистрирован
              </button>
              <button type="button" @click="newParticipant.mode = 'passport'" class="px-3 py-1.5 rounded-lg cursor-pointer" :class="newParticipant.mode === 'passport' ? 'bg-wine text-white' : 'bg-stone-100'">
                Паспортные данные
              </button>
              <button type="button" @click="newParticipant.mode = 'split'" class="px-3 py-1.5 rounded-lg cursor-pointer" :class="newParticipant.mode === 'split' ? 'bg-wine text-white' : 'bg-stone-100'">
                Ссылка на сплит
              </button>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
              <select v-if="newParticipant.mode === 'registered'" v-model.number="newParticipant.userId" class="rounded-xl border border-stone-200 px-3 py-2 text-xs bg-white">
                <option v-for="u in users" :key="u.id" :value="u.id">{{ u.name }} ({{ u.role }})</option>
              </select>
              <input v-else v-model="newParticipant.name" placeholder="Имя участника" class="rounded-xl border border-stone-200 px-3 py-2 text-xs" />
              <input v-if="newParticipant.mode === 'passport'" v-model="newParticipant.passportData" placeholder="Серия и номер паспорта" class="rounded-xl border border-stone-200 px-3 py-2 text-xs" />
            </div>

            <button type="button" @click="addParticipant" class="px-4 py-2 rounded-xl bg-stone-900 text-white text-xs font-semibold cursor-pointer">
              + Добавить в заказ
            </button>
          </div>

          <div class="p-4 rounded-2xl border border-stone-200 space-y-2">
            <div class="text-xs font-semibold text-stone-700">Способ оплаты</div>
            <div class="grid grid-cols-2 gap-2 text-xs">
              <button
                type="button"
                @click="config.paymentMode = 'full'"
                class="p-3 rounded-xl border font-semibold cursor-pointer"
                :class="config.paymentMode === 'full' ? 'border-wine bg-wine-light text-wine' : 'border-stone-200'"
              >
                💰 Полная оплата
              </button>
              <button
                type="button"
                @click="config.paymentMode = 'split'"
                class="p-3 rounded-xl border font-semibold cursor-pointer"
                :class="config.paymentMode === 'split' ? 'border-wine bg-wine-light text-wine' : 'border-stone-200'"
              >
                👥 Сплит оплата
              </button>
            </div>
          </div>
        </div>

        <div class="pt-4 border-t border-stone-100 flex justify-between">
          <button @click="stepIdx === 0 ? emit('back') : stepIdx--" class="px-4 py-2 rounded-xl text-xs font-semibold text-stone-600 hover:bg-stone-100 cursor-pointer">
            ← Назад
          </button>
          <button
            v-if="stepIdx < steps.length - 1"
            @click="stepIdx++"
            class="px-5 py-2.5 rounded-xl bg-wine hover:bg-wine-dark text-white text-xs font-semibold cursor-pointer"
          >
            Далее →
          </button>
          <button
            v-else
            :disabled="submitting"
            @click="createTemporaryBooking"
            class="px-5 py-2.5 rounded-xl bg-wine hover:bg-wine-dark disabled:opacity-50 text-white text-xs font-semibold cursor-pointer"
          >
            {{ submitting ? 'Бронирование...' : 'Создать временное бронирование →' }}
          </button>
        </div>
      </div>

      <!-- Смета -->
      <aside class="lg:col-span-5 bg-white rounded-3xl border border-stone-200/80 shadow-sm p-5 space-y-4 lg:sticky lg:top-20">
        <h3 class="font-serif text-xl font-bold text-stone-900">Ваша смета</h3>
        <div class="space-y-2 text-xs">
          <div class="flex justify-between py-1.5 border-b border-stone-100">
            <span>Тур × {{ config.travelersCount }} чел.</span>
            <strong>{{ fmtRub(tour.basePrice * config.travelersCount) }}</strong>
          </div>
          <div v-for="o in selectedOptionsList" :key="o.code" class="flex justify-between py-1.5 border-b border-stone-100">
            <span>{{ o.title }}</span>
            <strong>{{ fmtRub(o.price) }}</strong>
          </div>
          <div v-if="config.transfer.enabled" class="flex justify-between py-1.5 border-b border-stone-100">
            <span>Трансфер ({{ config.transfer.passengers }} чел.)</span>
            <strong>{{ fmtRub(transferPrice) }}</strong>
          </div>
          <div v-if="config.flight.enabled" class="flex justify-between py-1.5 border-b border-stone-100">
            <span>Авиа</span>
            <strong>{{ fmtRub(flightPrice) }}</strong>
          </div>
          <div v-if="config.accommodation.enabled" class="flex justify-between py-1.5 border-b border-stone-100">
            <span>Проживание</span>
            <strong>{{ fmtRub(accommodationPrice) }}</strong>
          </div>
        </div>
        <div class="pt-2 border-t border-stone-200 flex justify-between items-baseline">
          <span class="text-sm font-bold">Итого:</span>
          <div class="text-right">
            <div class="text-xl font-extrabold text-wine">{{ fmtRub(totalPrice) }}</div>
            <div class="text-[11px] text-stone-500">~{{ fmtRub(perPerson) }} на 1 участника</div>
          </div>
        </div>
      </aside>
    </div>
  </div>
</template>
