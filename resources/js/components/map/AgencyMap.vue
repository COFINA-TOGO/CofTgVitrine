<script setup lang="ts">
import { ref, watch, onMounted, onUnmounted } from 'vue'
import L from 'leaflet'
import 'leaflet/dist/leaflet.css'

// Carte interactive des agences COFINA Togo : toutes les agences sont visibles,
// avec leur nom affiché en permanence sur la carte.

interface Agence {
  id: number
  name: string
  adress: string
  latitude: number | string
  longitude: number | string
  type?: string
  contact?: string
}

const props = defineProps<{
  agences: Agence[]
  selectedId?: number | null
}>()

const emit = defineEmits<{ (e: 'select', agence: Agence): void }>()

const container = ref<HTMLElement | null>(null)
let map: L.Map | null = null
const markers = new Map<number, L.Marker>()

const markerIcon = (active: boolean) =>
  L.divIcon({
    className: '',
    html: `<span class="agency-pin${active ? ' is-active' : ''}"></span>`,
    iconSize: [28, 36],
    iconAnchor: [14, 36],
    tooltipAnchor: [0, -34],
  })

const coords = (a: Agence): L.LatLngExpression => [Number(a.latitude), Number(a.longitude)]

const renderMarkers = () => {
  if (!map) return
  markers.forEach(m => m.remove())
  markers.clear()

  const valid = props.agences.filter(a => !isNaN(Number(a.latitude)) && !isNaN(Number(a.longitude)))
  valid.forEach(agence => {
    const marker = L.marker(coords(agence), {
      icon: markerIcon(agence.id === props.selectedId),
      title: agence.name,
    })
      .bindTooltip(agence.name, {
        permanent: true,
        direction: 'top',
        className: 'agency-label',
      })
      .on('click', () => emit('select', agence))
      .addTo(map!)
    markers.set(agence.id, marker)
  })

  if (valid.length) {
    map.fitBounds(L.latLngBounds(valid.map(coords)), { padding: [60, 60], maxZoom: 14 })
  }
}

const highlight = (id?: number | null) => {
  markers.forEach((marker, markerId) => {
    marker.setIcon(markerIcon(markerId === id))
    marker.setZIndexOffset(markerId === id ? 1000 : 0)
  })
  const agence = props.agences.find(a => a.id === id)
  if (map && agence) map.flyTo(coords(agence), Math.max(map.getZoom(), 14), { duration: 0.8 })
}

onMounted(() => {
  if (!container.value) return
  map = L.map(container.value, { scrollWheelZoom: false }).setView([6.17, 1.22], 12)
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19,
    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
  }).addTo(map)
  renderMarkers()
})

onUnmounted(() => {
  map?.remove()
  map = null
})

watch(() => props.agences, renderMarkers, { deep: true })
watch(() => props.selectedId, highlight)
</script>

<template>
  <div ref="container" class="w-full h-full min-h-105 z-0" />
</template>

<style>
.agency-pin {
  display: block;
  width: 28px;
  height: 28px;
  border-radius: 50% 50% 50% 0;
  background: var(--color-primary, #db0031);
  border: 3px solid #fff;
  transform: rotate(-45deg);
  box-shadow: 0 4px 10px rgba(0, 0, 0, 0.35);
  transition: transform 0.2s ease;
}

.agency-pin.is-active {
  background: #111827;
  transform: rotate(-45deg) scale(1.2);
}

.leaflet-tooltip.agency-label {
  background: #fff;
  color: #111827;
  border: none;
  border-radius: 9999px;
  padding: 4px 10px;
  font-weight: 700;
  font-size: 12px;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
}

.leaflet-tooltip.agency-label::before {
  display: none;
}
</style>
