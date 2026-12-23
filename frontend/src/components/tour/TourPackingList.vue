<script setup>
import { reactive, computed } from 'vue';
import { CATEGORY_META, PACKING_STATUS_META } from '../../utils/format.js';

const props = defineProps({
  packingList: { type: Array, default: () => [] },
  weatherNotice: { type: String, default: '' },
});

const checked = reactive(new Set());
const toggle = (id) => {
  if (checked.has(id)) checked.delete(id);
  else checked.add(id);
};

const grouped = computed(() => {
  const map = {};
  for (const item of props.packingList) {
    if (!map[item.category]) map[item.category] = [];
    map[item.category].push(item);
  }
  return map;
});
</script>

<template>
  <section v-if="packingList.length" class="bg-white rounded-3xl border border-stone-200/80 shadow-sm p-5 sm:p-6 space-y-4">
    <h2 class="font-serif text-2xl font-bold text-stone-900">Что взять с собой</h2>
    <div v-if="weatherNotice" class="p-3 rounded-xl bg-amber-50 border border-amber-200 text-amber-900 text-xs">
      🌤 {{ weatherNotice }}
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
      <div v-for="(items, cat) in grouped" :key="cat" class="space-y-2">
        <div class="text-sm font-bold text-stone-800">
          {{ CATEGORY_META[cat]?.icon || '•' }} {{ CATEGORY_META[cat]?.label || cat }}
        </div>
        <label
          v-for="p in items"
          :key="p.id"
          class="flex items-start gap-2.5 p-2.5 rounded-xl bg-cream border border-stone-200/60 cursor-pointer"
        >
          <input type="checkbox" :checked="checked.has(p.id)" @change="toggle(p.id)" class="mt-0.5 accent-[#6B1D2A]" />
          <div class="text-xs">
            <span class="font-medium" :class="checked.has(p.id) ? 'line-through text-stone-400' : 'text-stone-900'">
              {{ p.title }}
            </span>
            <span
              class="ml-1.5 px-1.5 py-0.5 rounded-full text-[10px]"
              :class="PACKING_STATUS_META[p.status]?.cls || 'bg-stone-100'"
            >
              {{ PACKING_STATUS_META[p.status]?.label || p.status }}
            </span>
          </div>
        </label>
      </div>
    </div>
  </section>
</template>
