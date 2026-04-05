<script setup>
import AppLayout from '@/Layouts/AuthenticatedLayout.vue'
import { ref, shallowRef } from 'vue'
import FullCalendar from '@fullcalendar/vue3'
import dayGridPlugin from '@fullcalendar/daygrid'
import timeGridPlugin from '@fullcalendar/timegrid'
import ptLocale from '@fullcalendar/core/locales/pt'
import interactionPlugin from '@fullcalendar/interaction'
import axios from 'axios'
import EventModal from './Partials/EventModal.vue'
import { Dialog, DialogContent, DialogHeader, DialogTitle } from '@/Components/ui/dialog'
import { Button } from '@/Components/ui/button'
import { Link, usePage } from '@inertiajs/vue3'
const calendarRef = ref(null)
const modalOpen = ref(false)
const selectedEvent = ref(null)
const selectedDate = ref(null)
const googleConnected = usePage().props?.google?.connected ?? false

async function loadEvents(info, successCallback, failureCallback) {
  try {
    const params = new URLSearchParams({
      start: info.startStr,
      end: info.endStr
    });

    const res = await fetch(`/api/calendar-events-range?${params}`, {
      headers: {
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest'
      }
    });

    const json = await res.json();

    if (res.ok) {
      successCallback(json.data || json);
    } else {
      console.error("Error de validación:", json.message);
      failureCallback(new Error(json.message));
    }
  } catch (e) {
    failureCallback(e);
  }
}

function handleSelectClick(info) {
  selectedEvent.value = null
  selectedDate.value = info.startStr
  modalOpen.value = true
}

function handleEventClick(info) {
  selectedEvent.value = info.event.extendedProps.fullData
  selectedDate.value = null
  modalOpen.value = true
}

function onSaved() {
  calendarRef.value?.getApi().refetchEvents()
}

const calendarOptions = shallowRef({
  plugins: [dayGridPlugin, timeGridPlugin, interactionPlugin],
  initialView: 'dayGridMonth',
  locale: ptLocale,
  height: 'calc(100vh - 140px)',
  headerToolbar: {
    left: 'prev,next today',
    center: 'title',
    right: 'dayGridMonth,timeGridWeek,timeGridDay',
  },
  events: loadEvents,
  eventClick: handleEventClick,
  select: handleSelectClick,
  selectable: true,
  eventTimeFormat: {
    hour: '2-digit',
    minute: '2-digit',
    meridiem: false,
  },
})

</script>

<template>
  <AppLayout>
    <template #title>Calendário</template>
   <a href="/google/redirect" v-if="!googleConnected">
  <Button class="bg-blue-600 text-white">Conectar Google Calendar</Button>
</a>
<span v-else class="text-emerald-600 font-medium">✔ Google Calendar conectado</span>

    <div class="p-4">
      <FullCalendar ref="calendarRef" :options="calendarOptions" />
    </div>
   

  </AppLayout>

  <Dialog :open="modalOpen" @update:open="modalOpen = $event">
    <DialogContent>
      <DialogHeader>
        <DialogTitle>TEST</DialogTitle>
      </DialogHeader>
      <Button @click="modalOpen = false">Cerrar</Button>
    </DialogContent>
  </Dialog>

  <EventModal :open="modalOpen" :event="selectedEvent" :date="selectedDate" @update:open="modalOpen = $event"
    @saved="onSaved" />


</template>
