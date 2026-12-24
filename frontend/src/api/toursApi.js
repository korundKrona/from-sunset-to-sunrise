const FALLBACK_IMAGE = '/images/tour-1.jpg';

function safeImageUrl(url) {
  if (!url || url.includes('example.com')) {
    return FALLBACK_IMAGE;
  }
  if (url.includes('photo-1506744038136-46273834b3fb')) {
    return '/images/tour-1.jpg';
  }
  if (url.includes('photo-1464822759023-fed622ff2c3b')) {
    return '/images/tour-2.jpg';
  }
  if (url.includes('photo-1470071459604-3b5ec3a7fe05')) {
    return '/images/tour-3.jpg';
  }
  return url;
}

async function requestJson(url, options = {}) {
  const response = await fetch(url, {
    headers: {
      'Content-Type': 'application/json',
      ...(options.headers || {}),
    },
    ...options,
  });

  const data = await response.json().catch(() => ({}));
  if (!response.ok) {
    throw new Error(data.error || `HTTP ${response.status}`);
  }

  return data;
}

export function normalizeCatalogTour(item) {
  const imageUrl = safeImageUrl(item.image_url);

  return {
    id: Number(item.id),
    categoryId: 'active',
    title: item.title,
    shortDescription: item.description || '',
    description: item.description || '',
    imageUrl,
    galleryUrls: [imageUrl],
    bookingMechanics: item.booking_mechanics || 'scheduled',
    offerType: 'TIMESLOT',
    enRoutePickup: Boolean(item.en_route_pickup),
    onlinePayment: Boolean(item.online_payment),
    bookedParticipants: Number(item.booked_participants ?? 0),
    minParticipants: Number(item.min_participants ?? 1),
    availableSeats: Number(item.available_seats ?? 0),
    tourStatus: item.tour_status || 'collecting',
    durationText: '',
    distanceKm: 120,
    travelHours: 2,
    allowDiy: true,
    offersCount: 1,
    basePrice: Number(item.base_price ?? 0),
    startCity: item.start_city || { id: null, name: '' },
    endCity: item.end_city || { id: null, name: '' },
    routePolyline: item.route_polyline || [],
    includedServiceCodes: item.included_services || [],
    includedServices: (item.included_services || []).map((code) => ({
      code,
      title: code,
      description: '',
    })),
    itinerary: [],
    packingList: [],
    rating: 0,
    reviewsCount: 0,
    reviews: [],
  };
}

export function normalizeTourDetail(tour, reviewsData = null) {
  const imageUrl = safeImageUrl(tour.imageUrl || (tour.galleryUrls && tour.galleryUrls[0]));
  const rawGallery = (tour.galleryUrls || []).map(safeImageUrl).filter(Boolean);
  const galleryUrls = rawGallery.length > 0 ? rawGallery : [imageUrl];

  return {
    id: Number(tour.id),
    operatorId: tour.operatorId,
    categoryId: 'active',
    title: tour.title,
    shortDescription: tour.shortDescription || tour.description || '',
    description: tour.description || '',
    imageUrl,
    galleryUrls,
    bookingMechanics: tour.bookingMechanics || 'instant',
    offerType: tour.offerType || 'OPEN_TICKET',
    enRoutePickup: Boolean(tour.enRoutePickup),
    onlinePayment: Boolean(tour.onlinePayment),
    bookedParticipants: Number(tour.bookedParticipants ?? 0),
    minParticipants: Number(tour.minParticipants ?? 1),
    availableSeats: Number(tour.availableSeats ?? 0),
    tourStatus: tour.tourStatus || 'collecting',
    durationText: tour.durationText || '',
    distanceKm: 120,
    basePrice: Number(tour.basePrice ?? 0),
    terms: tour.terms || '',
    weatherNotice: tour.weatherNotice || '',
    startCity: tour.startCity || { id: null, name: '' },
    endCity: tour.endCity || { id: null, name: '' },
    routePolyline: tour.routePolyline || [],
    pickupPoints: tour.pickupPoints || [],
    includedServices: tour.includedServices || [],
    extraOptions: tour.extraOptions || [],
    itinerary: tour.days || [],
    packingList: tour.packingItems || [],
    rating: reviewsData ? Number(reviewsData.averageRating ?? tour.rating ?? 0) : Number(tour.rating ?? 0),
    reviewsCount: reviewsData ? Number(reviewsData.total ?? tour.reviewsCount ?? 0) : Number(tour.reviewsCount ?? 0),
    reviews: reviewsData ? reviewsData.items || [] : [],
  };
}

export async function fetchTours(filters = {}) {
  const params = new URLSearchParams();
  if (filters.city) params.set('city', filters.city);
  if (filters.enRoutePickup !== undefined) params.set('en_route_pickup', String(filters.enRoutePickup));
  if (filters.onlinePayment !== undefined) params.set('online_payment', String(filters.onlinePayment));
  if (filters.minSeats !== undefined) params.set('min_seats', String(filters.minSeats));

  const qs = params.toString();
  const data = await requestJson(`/api/v1/tours${qs ? `?${qs}` : ''}`);
  return (data.items || []).map(normalizeCatalogTour);
}

export async function fetchTourById(id) {
  return requestJson(`/api/v1/tours/${id}`);
}

export async function fetchTourReviews(id, page = 1, limit = 10) {
  return requestJson(`/api/v1/tours/${id}/reviews?page=${page}&limit=${limit}`);
}

export async function createTripOrder(payload) {
  return requestJson('/api/v1/trip-orders', {
    method: 'POST',
    body: JSON.stringify(payload),
  });
}

export async function fetchTripOrder(inviteCode) {
  return requestJson(`/api/v1/trip-orders/${encodeURIComponent(inviteCode)}`);
}

export async function fetchTripOrders() {
  const data = await requestJson('/api/v1/trip-orders');
  return data.items || [];
}

export async function confirmTripOrder(inviteCode, operatorId = 1) {
  return requestJson(`/api/v1/trip-orders/${encodeURIComponent(inviteCode)}/confirm`, {
    method: 'POST',
    body: JSON.stringify({ operatorId }),
  });
}

export async function joinTripOrder(inviteCode, payload) {
  return requestJson(`/api/v1/trip-orders/${encodeURIComponent(inviteCode)}/join`, {
    method: 'POST',
    body: JSON.stringify(payload),
  });
}

export async function payTripOrder(inviteCode, { mode = 'full', participantId = null } = {}) {
  return requestJson(`/api/v1/trip-orders/${encodeURIComponent(inviteCode)}/pay`, {
    method: 'POST',
    body: JSON.stringify({ mode, participantId }),
  });
}

export async function approveTripOrder(inviteCode, payload) {
  return requestJson(`/api/v1/trip-orders/${encodeURIComponent(inviteCode)}/approve`, {
    method: 'POST',
    body: JSON.stringify(payload),
  });
}

export async function fetchUsers() {
  const data = await requestJson('/api/v1/users');
  return data.items || [];
}

export async function createTour(payload) {
  return requestJson('/api/v1/tours', {
    method: 'POST',
    body: JSON.stringify(payload),
  });
}

export async function updateTour(id, payload) {
  return requestJson(`/api/v1/tours/${id}`, {
    method: 'PUT',
    body: JSON.stringify(payload),
  });
}
