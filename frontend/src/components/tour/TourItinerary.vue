<script setup>
import { reactive } from 'vue';
import { fmtRub, ACTIVITY_ICON } from '../../utils/format.js';

defineProps({ itinerary: { type: Array, default: () => [] } });

const openDays = reactive(new Set([1]));
const toggleDay = (num) => {
  if (openDays.has(num)) openDays.delete(num);
  else openDays.add(num);
};
</script>

<template>
  <section v-if="itinerary.length" class="bg-white rounded-3xl border border-stone-200/80 shadow-sm p-5 sm:p-6 space-y-4">
    <h2 class="font-serif text-2xl font-bold text-stone-900">Программа по дням</h2>
    <div class="space-y-3">
      <div v-for="d in itinerary" :key="d.dayNumber" class="border border-stone-200 rounded-2xl overflow-hidden bg-cream/40">
        <button @click="toggleDay(d.dayNumber)" class="w-full px-4 py-3.5 flex items-center justify-between text-left bg-white hover:bg-stone-50 cursor-pointer">
          <div>
            <span class="text-[11px] font-semibold uppercase tracking-wide text-wine">День {{ d.dayNumber }}</span>
            <div class="font-serif text-lg font-bold text-stone-900">{{ d.title }}</div>
          </div>
          <span class="text-stone-400 text-lg">{{ openDays.has(d.dayNumber) ? '−' : '+' }}</span>
        </button>

        <div v-if="openDays.has(d.dayNumber)" class="px-4 pb-4 pt-2 border-t border-stone-100 space-y-2.5">
          <div class="flex flex-wrap gap-4 text-xs text-stone-600 bg-white p-2.5 rounded-xl border border-stone-100">
            <span v-if="d.departureTime">🚐 Выезд: <strong>{{ d.departureTime }}</strong></span>
            <span v-if="d.arrivalLocation">🏔 Приезд: <strong>{{ d.arrivalLocation }} {{ d.arrivalTime || '' }}</strong></span>
          </div>

          <div
            v-for="(a, idx) in d.activities"
            :key="idx"
            class="flex gap-3 py-2 border-t border-stone-100 first:border-t-0"
          >
            <div class="w-14 shrink-0 text-xs font-mono text-stone-500">{{ a.startTime || '' }}</div>
            <div class="flex-1 text-xs space-y-0.5">
              <div class="flex flex-wrap items-center gap-2">
                <span class="font-semibold text-stone-900">{{ ACTIVITY_ICON[a.type] || '•' }} {{ a.title }}</span>
                <span
                  class="px-2 py-0.5 rounded-full text-[10px] font-medium"
                  :class="
                    a.paymentStatus === 'included'
                      ? 'bg-emerald-50 text-emerald-700'
                      : a.paymentStatus === 'surcharge'
                      ? 'bg-amber-50 text-amber-800'
                      : 'bg-stone-100 text-stone-600'
                  "
                >
                  {{ a.paymentStatus === 'included' ? 'включено' : a.paymentStatus === 'surcharge' ? `доплата ${fmtRub(a.price)}` : 'за свой счёт' }}
                </span>
              </div>
              <div v-if="a.description" class="text-stone-600">{{ a.description }}</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</template>
