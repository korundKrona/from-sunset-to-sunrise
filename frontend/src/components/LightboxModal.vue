<script setup>
import { ref, watch } from 'vue';

const props = defineProps({
  open: Boolean,
  images: { type: Array, default: () => [] },
  startIndex: { type: Number, default: 0 },
});
const emit = defineEmits(['close']);

const index = ref(props.startIndex);
watch(() => props.startIndex, (val) => (index.value = val));

const prev = () => {
  index.value = (index.value - 1 + props.images.length) % props.images.length;
};
const next = () => {
  index.value = (index.value + 1) % props.images.length;
};
</script>

<template>
  <div v-if="open && images.length" class="fixed inset-0 z-50 bg-black/90 flex items-center justify-center p-4">
    <button @click="emit('close')" class="absolute top-5 right-5 w-10 h-10 rounded-full bg-white/15 hover:bg-white/25 text-white text-xl flex items-center justify-center cursor-pointer">✕</button>
    <button v-if="images.length > 1" @click="prev" class="absolute left-4 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/15 hover:bg-white/25 text-white text-xl flex items-center justify-center cursor-pointer">‹</button>
    <img :src="images[index]" alt="" class="max-h-[85vh] max-w-[90vw] rounded-xl object-contain shadow-2xl" />
    <button v-if="images.length > 1" @click="next" class="absolute right-4 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/15 hover:bg-white/25 text-white text-xl flex items-center justify-center cursor-pointer">›</button>
    <div class="absolute bottom-5 text-white/80 text-xs font-medium">{{ index + 1 }} / {{ images.length }}</div>
  </div>
</template>
