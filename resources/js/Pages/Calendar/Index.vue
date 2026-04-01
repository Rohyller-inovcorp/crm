<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import { ref } from 'vue'
import FullCalendar from '@fullcalendar/vue3'
import dayGridPlugin from '@fullcalendar/daygrid'
import timeGridPlugin from '@fullcalendar/timegrid'
import interactionPlugin from '@fullcalendar/interaction'

// Modal
import EventModal from './Partials/EventModal.vue'

const events = ref([])
const modalOpen = ref(false)
const selectedEvent = ref(null)
const selectedDate = ref(null)

async function loadEvents(info) {
  const url = `/api/calendar-events-range?start=${info.startStr}&end=${info.endStr}`
  const res = await fetch(url)
  events.value = await res.json()
}

function handleDateClick(info) {
  selectedEvent.value = null
  selectedDate.value = info.dateStr
  modalOpen.value = true
}

function handleEventClick(info) {
  selectedEvent.value = info.event.extendedProps.fullData
  selectedDate.value = null
  modalOpen.value = true
}
</script>

<template>
  <AppLayout>
    <template #title>Calendário</template>

    <FullCalendar
      :plugins="[dayGridPlugin, timeGridPlugin, interactionPlugin]"
      initial-view="dayGridMonth"
      :events="events"
      :eventClick="handleEventClick"
      :dateClick="handleDateClick"
      :datesSet="loadEvents"
      height="auto"
    />

    <EventModal
      v-if="modalOpen"
      :open="modalOpen"
      :event="selectedEvent"
      :date="selectedDate"
      @close="modalOpen = false"
      @saved="loadEvents"
    />
  </AppLayout>
</template>
