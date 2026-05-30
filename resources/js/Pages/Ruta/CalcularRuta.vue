<template>
    <div class="min-h-screen bg-surface">
        <!-- Decorative background -->
        <div class="fixed inset-0 pointer-events-none overflow-hidden">
            <div class="absolute -top-40 -right-40 w-[500px] h-[500px] rounded-full bg-brand/5 blur-3xl"></div>
            <div class="absolute -bottom-40 -left-40 w-[500px] h-[500px] rounded-full bg-brand-light/5 blur-3xl"></div>
            <div class="absolute top-1/3 left-1/2 w-[400px] h-[400px] rounded-full bg-brand/3 blur-2xl"></div>
        </div>

        <div class="relative min-h-screen flex flex-col">
            <!-- Header -->
            <header class="text-center pt-16 pb-12 px-8">
                <div
                    class="inline-flex items-center justify-center size-16 rounded-2xl bg-brand text-white mb-6 shadow-xl shadow-brand/20">
                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z" />
                        <circle cx="12" cy="10" r="3" />
                    </svg>
                </div>
                <h1 class="font-display text-6xl text-ink tracking-tight">
                    Calculadora de Rutas
                </h1>
                <p class="mt-4 text-ink-muted text-lg max-w-xl mx-auto leading-relaxed">
                    Encuentra la mejor ruta entre ciudades de Colombia. Calcula distancias, tiempos y conoce los tramos
                    del viaje.
                </p>
            </header>

            <main class="flex-1 w-full max-w-5xl mx-auto px-8 pb-16">
                <!-- Search Card -->
                <section class="bg-white rounded-2xl shadow-sm border border-ink/5 p-8 mb-8">
                    <div class="grid grid-cols-2 gap-6 mb-6">
                        <div>
                            <label for="origin" class="block text-sm font-medium text-ink mb-2">
                                Origen
                            </label>
                            <div class="relative">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-ink-muted">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <circle cx="12" cy="10" r="3" />
                                        <path d="M12 21.7C17.3 17 20 13 20 10a8 8 0 0 0-16 0c0 3 2.7 6.9 8 11.7z" />
                                    </svg>
                                </span>
                                <input id="origin" v-model="origin" type="text" placeholder="Ej: Bogotá"
                                    class="w-full pl-11 pr-4 py-3 bg-muted/40 border border-ink/10 rounded-xl text-ink placeholder:text-ink-muted/50 focus:outline-none focus:ring-2 focus:ring-brand/30 focus:border-brand/40 transition-all"
                                    @keyup.enter="calcularRuta" />
                            </div>
                        </div>
                        <div>
                            <label for="destination" class="block text-sm font-medium text-ink mb-2">
                                Destino
                            </label>
                            <div class="relative">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-ink-muted">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z" />
                                        <circle cx="12" cy="10" r="3" />
                                    </svg>
                                </span>
                                <input id="destination" v-model="destination" type="text" placeholder="Ej: Medellín"
                                    class="w-full pl-11 pr-4 py-3 bg-muted/40 border border-ink/10 rounded-xl text-ink placeholder:text-ink-muted/50 focus:outline-none focus:ring-2 focus:ring-brand/30 focus:border-brand/40 transition-all"
                                    @keyup.enter="calcularRuta" />
                            </div>
                        </div>
                    </div>

                    <!-- Waypoints -->
                    <div class="mb-6">
                        <div class="flex items-center justify-between mb-3">
                            <label class="text-sm font-medium text-ink">Ciudades intermedias</label>
                            <button type="button" @click="agregarWaypoint"
                                class="text-sm text-brand hover:text-brand-dark font-medium transition-colors">
                                + Agregar
                            </button>
                        </div>
                        <div class="space-y-2">
                            <div v-for="(wp, i) in waypoints" :key="i" class="flex items-center gap-2">
                                <span class="text-xs text-ink-muted/50 w-4 shrink-0 text-right">{{ i + 1 }}.</span>
                                <input v-model="waypoints[i]" type="text" placeholder="Ej: Facatativá"
                                    class="flex-1 pl-4 pr-4 py-2.5 bg-muted/40 border border-ink/10 rounded-xl text-ink placeholder:text-ink-muted/50 focus:outline-none focus:ring-2 focus:ring-brand/30 focus:border-brand/40 transition-all text-sm"
                                    @keyup.enter="calcularRuta" />
                                <button type="button" @click="quitarWaypoint(i)"
                                    class="size-9 flex items-center justify-center rounded-xl text-ink-muted/40 hover:text-red-400 hover:bg-red-50 transition-all shrink-0">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <line x1="18" y1="6" x2="6" y2="18" />
                                        <line x1="6" y1="6" x2="18" y2="18" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="flex gap-3">
                        <button @click="calcularRuta" :disabled="loading || !origin || !destination"
                            class="flex-1 flex items-center justify-center gap-2 px-6 py-3.5 bg-brand text-white font-medium rounded-xl hover:bg-brand-dark disabled:opacity-40 disabled:cursor-not-allowed transition-all active:scale-[0.98] shadow-lg shadow-brand/20 text-base">
                            <svg v-if="loading" class="animate-spin size-5" xmlns="http://www.w3.org/2000/svg" fill="none"
                                viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                                <path class="opacity-75" fill="currentColor"
                                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z" />
                            </svg>
                            <svg v-else xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <polyline points="22 12 18 12 15 21 9 3 6 12 2 12" />
                            </svg>
                            <span>{{ loading ? 'Calculando...' : 'Calcular ruta' }}</span>
                        </button>
                        <button @click="toggleHistorial"
                            class="px-4 py-3.5 bg-white border border-ink/10 text-ink-muted hover:text-ink hover:border-ink/20 rounded-xl transition-all font-medium text-sm flex items-center gap-2 shrink-0"
                            :class="{ 'border-brand/40 text-brand': mostrandoHistorial }">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10" />
                                <polyline points="12 6 12 12 16 14" />
                            </svg>
                            Historial
                        </button>
                    </div>
                </section>

                <!-- Historial Panel -->
                <section v-if="mostrandoHistorial" class="bg-white rounded-2xl shadow-sm border border-ink/5 p-8 mb-8">
                    <div class="flex items-center justify-between mb-6">
                        <div class="flex items-center gap-3">
                            <span class="flex items-center justify-center size-9 rounded-xl bg-brand/10 text-brand shrink-0">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10" />
                                    <polyline points="12 6 12 12 16 14" />
                                </svg>
                            </span>
                            <div>
                                <h2 class="font-display text-lg text-ink">Historial de rutas</h2>
                                <p class="text-xs text-ink-muted">{{ historial.length }} ruta{{ historial.length !== 1 ? 's' : '' }} guardada{{ historial.length !== 1 ? 's' : '' }}</p>
                            </div>
                        </div>
                        <button @click="mostrandoHistorial = false"
                            class="size-8 flex items-center justify-center rounded-lg text-ink-muted/40 hover:text-ink-muted hover:bg-muted/40 transition-all">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="18" y1="6" x2="6" y2="18" />
                                <line x1="6" y1="6" x2="18" y2="18" />
                            </svg>
                        </button>
                    </div>

                    <div v-if="historialCargando" class="flex items-center justify-center py-8">
                        <svg class="animate-spin size-6 text-brand" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z" />
                        </svg>
                    </div>

                    <div v-else-if="historial.length === 0" class="text-center py-8">
                        <p class="text-sm text-ink-muted">Aún no hay rutas guardadas. Calcula una ruta primero.</p>
                    </div>

                    <div v-else class="space-y-2">
                        <button
                            v-for="item in historial" :key="item.id"
                            @click="cargarDelHistorial(item)"
                            class="w-full flex items-center gap-4 p-4 rounded-xl hover:bg-muted/40 transition-all text-left group"
                            :class="{ 'bg-brand/5 ring-1 ring-brand/20': ruta?.id === item.id }"
                        >
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center gap-2 text-sm font-medium text-ink">
                                    <span class="truncate">{{ item.origin_address }}</span>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-ink-muted/30 shrink-0">
                                        <line x1="5" y1="12" x2="19" y2="12" />
                                        <polyline points="12 5 19 12 12 19" />
                                    </svg>
                                    <span class="truncate">{{ item.destination_address }}</span>
                                </div>
                                <div class="flex items-center gap-3 mt-1 text-xs text-ink-muted">
                                    <span>{{ item.total_distance_text }}</span>
                                    <span class="size-1 rounded-full bg-ink/15"></span>
                                    <span>{{ item.total_duration_text }}</span>
                                </div>
                            </div>
                            <div class="text-xs text-ink-muted/50 text-right shrink-0 group-hover:text-ink-muted transition-colors">
                                {{ formatDate(item.created_at) }}
                            </div>
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-brand opacity-0 group-hover:opacity-100 transition-opacity shrink-0">
                                <polyline points="9 18 15 12 9 6" />
                            </svg>
                        </button>
                    </div>
                </section>

                <!-- Empty State -->
                <section v-if="!ruta && !loading && !error" class="text-center py-24">
                    <div
                        class="inline-flex items-center justify-center size-24 rounded-full bg-muted/60 text-ink-muted/40 mb-6">
                        <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="22 12 18 12 15 21 9 3 6 12 2 12" />
                        </svg>
                    </div>
                    <h2 class="font-display text-2xl text-ink mb-3">¿A dónde vas?</h2>
                    <p class="text-ink-muted max-w-md mx-auto leading-relaxed">
                        Ingresa el origen y destino de tu viaje y te mostraremos la ruta más rápida con todos los tramos
                        y tiempos estimados.
                    </p>
                </section>

                <!-- Loading Skeleton -->
                <section v-if="loading" class="space-y-6 animate-pulse">
                    <div class="bg-white rounded-2xl border border-ink/5 p-8">
                        <div class="h-6 bg-muted/60 rounded-lg w-2/3 mb-5"></div>
                        <div class="h-5 bg-muted/60 rounded-lg w-1/3 mb-8"></div>
                        <div class="flex gap-6">
                            <div class="h-16 bg-muted/60 rounded-xl flex-1"></div>
                            <div class="h-16 bg-muted/60 rounded-xl flex-1"></div>
                        </div>
                    </div>
                    <div class="bg-white rounded-2xl border border-ink/5 p-8">
                        <div class="h-5 bg-muted/60 rounded-lg w-1/4 mb-8"></div>
                        <div class="space-y-6">
                            <div v-for="i in 3" :key="i" class="flex gap-5">
                                <div class="size-12 rounded-xl bg-muted/60 shrink-0"></div>
                                <div class="flex-1 space-y-3">
                                    <div class="h-5 bg-muted/60 rounded-lg w-2/3"></div>
                                    <div class="h-4 bg-muted/40 rounded-lg w-1/3"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Error State -->
                <section v-if="error" class="bg-white rounded-2xl border border-red-200 p-8 text-center">
                    <div
                        class="inline-flex items-center justify-center size-16 rounded-full bg-red-50 text-red-400 mb-5">
                        <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10" />
                            <line x1="12" y1="8" x2="12" y2="12" />
                            <line x1="12" y1="16" x2="12.01" y2="16" />
                        </svg>
                    </div>
                    <h3 class="font-display text-xl text-ink mb-2">No pudimos calcular la ruta</h3>
                    <p class="text-ink-muted mb-5">{{ error }}</p>
                    <button @click="error = null"
                        class="text-sm font-medium text-brand hover:text-brand-dark transition-colors">
                        Intentar de nuevo
                    </button>
                </section>

                <!-- Results -->
                <section v-if="ruta" class="space-y-6">
                    <!-- Summary Card -->
                    <div class="bg-white rounded-2xl border border-ink/5 p-8">
                        <div class="flex items-center gap-4 mb-6">
                            <span
                                class="flex items-center justify-center size-10 rounded-xl bg-brand/10 text-brand shrink-0">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <polyline points="22 12 18 12 15 21 9 3 6 12 2 12" />
                                </svg>
                            </span>
                            <div>
                                <h2 class="font-display text-xl text-ink">Resumen del viaje</h2>
                                <p class="text-sm text-ink-muted">Ruta calculada al instante</p>
                            </div>
                        </div>

                        <!-- Route Line -->
                        <div class="flex items-center gap-4 mb-6 p-5 bg-muted/40 rounded-xl">
                            <div class="flex-1 min-w-0">
                                <p class="text-base font-medium text-ink truncate">{{ ruta.origin_address }}</p>
                            </div>
                            <div class="flex items-center gap-2 shrink-0">
                                <span class="size-2.5 rounded-full bg-brand"></span>
                                <span class="w-14 h-px bg-brand/30 relative">
                                    <span
                                        class="absolute right-0 top-1/2 -translate-y-1/2 size-2 rotate-45 border-t border-r border-brand/40"></span>
                                </span>
                                <span class="size-2.5 rounded-full bg-brand-dark"></span>
                            </div>
                            <div class="flex-1 min-w-0 text-right">
                                <p class="text-base font-medium text-ink truncate">{{ ruta.destination_address }}</p>
                            </div>
                        </div>

                        <!-- Stats -->
                        <div class="grid grid-cols-2 gap-5">
                            <div class="bg-muted/30 rounded-xl p-5">
                                <p class="text-sm text-ink-muted mb-1">Distancia total</p>
                                <p class="text-2xl font-display text-ink">{{ ruta.total_distance_text }}</p>
                            </div>
                            <div class="bg-muted/30 rounded-xl p-5">
                                <p class="text-sm text-ink-muted mb-1">Duración total</p>
                                <p class="text-2xl font-display text-ink">{{ ruta.total_duration_text }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Tramos Timeline -->
                    <div class="bg-white rounded-2xl border border-ink/5 p-8">
                        <div class="flex items-center gap-4 mb-8">
                            <span
                                class="flex items-center justify-center size-10 rounded-xl bg-brand/10 text-brand shrink-0">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <polyline points="16 3 21 3 21 8" />
                                    <line x1="4" y1="20" x2="21" y2="3" />
                                    <polyline points="21 16 21 21 16 21" />
                                    <line x1="15" y1="15" x2="21" y2="21" />
                                    <line x1="3" y1="3" x2="9" y2="9" />
                                </svg>
                            </span>
                            <div>
                                <h2 class="font-display text-xl text-ink">Tramos del viaje</h2>
                                <p class="text-sm text-ink-muted">{{ ruta.tramos.length }} tramo{{ ruta.tramos.length
                                    !== 1 ? 's' : '' }}</p>
                            </div>
                        </div>

                        <div class="space-y-0">
                            <div v-for="(tramo, index) in ruta.tramos" :key="index"
                                class="relative flex gap-6 pb-10 last:pb-0">
                                <!-- Timeline connecting line -->
                                <div class="flex flex-col items-center shrink-0">
                                    <div class="size-10 rounded-xl flex items-center justify-center text-sm font-semibold border-2 z-10"
                                        :class="index === 0
                                            ? 'bg-brand text-white border-brand'
                                            : 'bg-white text-ink-muted border-ink/20'">{{ index + 1 }}</div>
                                    <div v-if="index < ruta.tramos.length - 1" class="w-0.5 flex-1 bg-ink/10 mt-1">
                                    </div>
                                </div>

                                <!-- Tramo content -->
                                <div class="flex-1 min-w-0 pt-0.5">
                                    <div class="flex items-center gap-3 mb-2">
                                        <span class="text-base font-medium text-ink truncate">{{ tramo.origin_city
                                        }}</span>
                                        <span class="text-ink-muted/40 shrink-0">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round">
                                                <line x1="5" y1="12" x2="19" y2="12" />
                                                <polyline points="12 5 19 12 12 19" />
                                            </svg>
                                        </span>
                                        <span class="text-base font-medium text-ink truncate">{{ tramo.destination_city
                                        }}</span>
                                    </div>
                                    <div class="flex items-center gap-4 text-sm text-ink-muted">
                                        <span class="inline-flex items-center gap-1.5">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round">
                                                <circle cx="12" cy="12" r="10" />
                                                <polyline points="12 6 12 12 16 14" />
                                            </svg>
                                            {{ tramo.duration_text }}
                                        </span>
                                        <span class="size-1.5 rounded-full bg-ink/15"></span>
                                        <span class="inline-flex items-center gap-1.5">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round">
                                                <polyline points="22 12 18 12 15 21 9 3 6 12 2 12" />
                                            </svg>
                                            {{ tramo.distance_text }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </main>

            <!-- Footer -->
            <footer class="text-center pb-8">
                <p class="text-xs text-ink-muted/50">Datos proporcionados por Google Maps &bull; Rutas intermunicipales
                    de Colombia</p>
            </footer>
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import axios from 'axios';

const origin = ref('');
const destination = ref('');
const waypoints = ref([]);
const ruta = ref(null);
const loading = ref(false);
const error = ref(null);

const mostrandoHistorial = ref(false);
const historial = ref([]);
const historialCargando = ref(false);

function agregarWaypoint() {
    waypoints.value.push('');
}

function quitarWaypoint(index) {
    waypoints.value.splice(index, 1);
}

function formatDate(dateStr) {
    const d = new Date(dateStr);
    return d.toLocaleDateString('es-CO', {
        day: '2-digit',
        month: '2-digit',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });
}

async function toggleHistorial() {
    mostrandoHistorial.value = !mostrandoHistorial.value;
    if (!mostrandoHistorial.value) return;

    historialCargando.value = true;
    try {
        const { data } = await axios.get('/api/historial');
        historial.value = data.data;
    } catch {
        historial.value = [];
    } finally {
        historialCargando.value = false;
    }
}

function cargarDelHistorial(item) {
    ruta.value = item;
    mostrandoHistorial.value = false;
    error.value = null;
}

async function calcularRuta() {
    if (!origin.value || !destination.value) return;

    loading.value = true;
    error.value = null;
    ruta.value = null;

    const payload = {
        origin: origin.value,
        destination: destination.value,
    };

    const filled = waypoints.value.filter(w => w.trim());
    if (filled.length) {
        payload.waypoints = filled;
    }

    try {
        const { data } = await axios.post('/api/calcular-ruta', payload);

        ruta.value = data.data;
    } catch (err) {
        error.value = err.response?.data?.error || 'Ocurrió un error al calcular la ruta. Verifica los nombres de las ciudades e intenta de nuevo.';
    } finally {
        loading.value = false;
    }
}
</script>
