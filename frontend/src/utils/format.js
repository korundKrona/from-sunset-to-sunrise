export const fmtRub = (n) => Number(n || 0).toLocaleString('ru-RU') + ' ₽';

export const MECHANICS_LABEL = {
  instant: 'Мгновенная бронь',
  scheduled: 'По расписанию',
  request: 'По заявке',
};

export const OFFER_CTA_LABEL = {
  NIGHTLY: 'Выбрать даты проживания',
  TIMESLOT: 'Выбрать',
  OPEN_TICKET: 'Купить билет',
  REQUEST: 'Оставить заявку',
};

export const CATEGORY_META = {
  clothing: { label: 'Одежда', icon: '🧥' },
  footwear: { label: 'Обувь', icon: '🥾' },
  equipment: { label: 'Экипировка', icon: '🎒' },
  documents: { label: 'Документы', icon: '🪪' },
  personal: { label: 'Личное', icon: '🧴' },
};

export const PACKING_STATUS_META = {
  required: { label: 'Обязательно', cls: 'bg-wine-light text-wine' },
  included: { label: 'Включено', cls: 'bg-emerald-50 text-emerald-700' },
  seasonal: { label: 'По сезону', cls: 'bg-amber-50 text-amber-800' },
};

export const ACTIVITY_ICON = {
  transfer: '🚐',
  lunch: '🍲',
  free_time: '☕',
  activity: '🏔',
};
