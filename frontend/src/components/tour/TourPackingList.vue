<script setup>
import { computed } from 'vue';
import { CATEGORY_META, PACKING_STATUS_META } from '../../utils/format.js';
import AppIcon from '../AppIcon.vue';

const props = defineProps({
  packingList: { type: Array, default: () => [] },
  weatherNotice: { type: String, default: '' },
});

const grouped = computed(() => {
  const map = {};
  for (const item of props.packingList) {
    if (!map[item.category]) map[item.category] = [];
    map[item.category].push(item);
  }
  return map;
});

const escapeHtml = (str) =>
  String(str ?? '')
    .replaceAll('&', '&amp;')
    .replaceAll('<', '&lt;')
    .replaceAll('>', '&gt;')
    .replaceAll('"', '&quot;');

const printPackingList = () => {
  const sectionsHtml = Object.entries(grouped.value)
    .map(([cat, items]) => {
      const catLabel = CATEGORY_META[cat]?.label || cat;
      const itemsHtml = items
        .map((p) => {
          const statusLabel = PACKING_STATUS_META[p.status]?.label || p.status;
          const note = p.seasonNote ? ` — <em>${escapeHtml(p.seasonNote)}</em>` : '';
          return `<li>☐ <strong>${escapeHtml(p.title)}</strong> [${escapeHtml(statusLabel)}]${note}</li>`;
        })
        .join('');
      return `<h3>${escapeHtml(catLabel)}</h3><ul>${itemsHtml}</ul>`;
    })
    .join('');

  const weatherHtml = props.weatherNotice
    ? `<p style="background:#fef3c7;padding:8px 12px;border-radius:8px;">Погода: ${escapeHtml(props.weatherNotice)}</p>`
    : '';

  const printWin = window.open('', '_blank', 'width=800,height=700');
  if (!printWin) {
    window.print();
    return;
  }

  printWin.document.write(`<!doctype html>
<html lang="ru">
<head>
  <meta charset="utf-8" />
  <title>Что взять с собой</title>
  <style>
    body { font-family: sans-serif; padding: 24px; color: #1c1917; }
    h1 { margin-bottom: 12px; }
    h3 { margin: 16px 0 6px; }
    ul { list-style: none; padding: 0; margin: 0; }
    li { padding: 4px 0; font-size: 14px; }
  </style>
</head>
<body>
  <h1>Что взять с собой</h1>
  ${weatherHtml}
  ${sectionsHtml}
</body>
</html>`);
  printWin.document.close();
  printWin.focus();
  printWin.print();
};
</script>

<template>
  <section v-if="packingList.length" class="bg-white rounded-3xl border border-stone-200/80 shadow-sm p-5 sm:p-6 space-y-4">
    <div class="flex items-center justify-between gap-3">
      <h2 class="font-serif text-2xl font-bold text-stone-900">Что взять с собой</h2>
      <button
        type="button"
        @click="printPackingList"
        class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl border border-stone-200 bg-white hover:border-wine text-xs font-semibold text-stone-700 hover:text-wine transition cursor-pointer"
      >
        <AppIcon name="printer" :size="14" />
        <span>Распечатать</span>
      </button>
    </div>

    <div v-if="weatherNotice" class="flex items-center gap-2 p-3 rounded-xl bg-amber-50 border border-amber-200 text-amber-900 text-xs">
      <AppIcon name="sun" :size="14" class="text-amber-700" />
      <span>{{ weatherNotice }}</span>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
      <div v-for="(items, cat) in grouped" :key="cat" class="space-y-2">
        <div class="text-sm font-bold text-stone-800">
          {{ CATEGORY_META[cat]?.icon || '•' }} {{ CATEGORY_META[cat]?.label || cat }}
        </div>
        <div
          v-for="(p, idx) in items"
          :key="p.id ?? idx"
          class="flex items-start gap-2.5 p-2.5 rounded-xl bg-cream border border-stone-200/60"
        >
          <span class="text-stone-400 text-xs mt-0.5">•</span>
          <div class="text-xs space-y-0.5">
            <div>
              <span class="font-medium text-stone-900">{{ p.title }}</span>
              <span
                class="ml-1.5 px-1.5 py-0.5 rounded-full text-[10px]"
                :class="PACKING_STATUS_META[p.status]?.cls || 'bg-stone-100'"
              >
                {{ PACKING_STATUS_META[p.status]?.label || p.status }}
              </span>
            </div>
            <div v-if="p.seasonNote" class="text-[11px] text-stone-500">
              {{ p.seasonNote }}
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</template>
