<script setup>
import { ref, watch } from 'vue'
import { useForm } from '@inertiajs/vue3'

import { Dialog, DialogContent, DialogHeader, DialogTitle, DialogFooter } from '@/Components/ui/dialog'
import { Button } from '@/Components/ui/button'
import { Input } from '@/Components/ui/input'
import { Label } from '@/Components/ui/label'
import { Select, SelectTrigger, SelectContent, SelectItem, SelectValue } from '@/Components/ui/select'

const props = defineProps({
  open: Boolean,
  event: Object,
  date: String
})

const emit = defineEmits(['update:open', 'saved'])

const form = useForm({
  title: '',
  description: '',
  start_at: '',
  end_at: '',
  location: '',
  eventable_type: 'entity',
  eventable_id: '',
  attendees: []
})

const relatedOptions = ref([])

async function loadRelated(type) {
  relatedOptions.value = []
  form.eventable_id = ''
  const map = { entity: '/api/entities', person: '/api/people', deal: '/api/deals' }
  if (!map[type]) return
  const res = await fetch(map[type], {
    headers: {
      'Accept': 'application/json',
      'X-Requested-With': 'XMLHttpRequest',
      'X-XSRF-TOKEN': decodeURIComponent(document.cookie.match(/XSRF-TOKEN=([^;]+)/)?.[1] ?? '')
    },
    credentials: 'include'
  })
  const json = await res.json()
  relatedOptions.value = json.data ?? json
}

watch(() => form.eventable_type, (type) => {
  loadRelated(type)
})

watch(() => props.open, (isOpen) => {
  if (isOpen) {
    if (props.event) {
      form.title = props.event.title ?? ''
      form.description = props.event.description ?? ''
      form.start_at = formatForInput(props.event.start_at)
      form.end_at = formatForInput(props.event.end_at)
      form.location = props.event.location ?? ''
      form.eventable_type = props.event.eventable_type ?? 'entity'
      form.eventable_id = String(props.event.eventable_id ?? '')
    } else {
      form.title = ''
      form.description = ''
      form.start_at = ''
      form.end_at = ''
      form.location = ''
      form.eventable_type = 'entity'
      form.eventable_id = ''
      form.attendees = []
      if (props.date) {
        form.start_at = formatForInput(props.date)
        form.end_at = formatForInput(props.date)
      }
    }
    loadRelated(form.eventable_type)
  }
})

function close() {
  emit('update:open', false)
}

async function save() {
  // .data.
  const url = props.event
    ? `/api/calendar-events/${props.event.id}`
    : '/api/calendar-events'

  const method = props.event ? 'PUT' : 'POST'

  if (form.start_at && form.end_at && form.end_at < form.start_at) {
    alert('La fecha de fin debe ser igual o posterior a la fecha de inicio.')
    return
  }

  const res = await fetch(url, {
    method,
    headers: {
      'Content-Type': 'application/json',
      'Accept': 'application/json',
      'X-Requested-With': 'XMLHttpRequest',
      'X-XSRF-TOKEN': decodeURIComponent(document.cookie.match(/XSRF-TOKEN=([^;]+)/)?.[1] ?? '')
    },
    credentials: 'include',
    body: JSON.stringify({
      title: form.title,
      description: form.description,
      start_at: form.start_at,
      end_at: form.end_at,
      location: form.location,
      eventable_type: form.eventable_type,
      eventable_id: form.eventable_id,
      attendees: form.attendees,
      reminders: selectedReminders.value
    })
  })

  if (res.ok) {
    emit('saved')
    close()
  } else {
    const json = await res.json()
    console.error('Error:', json)
    if (res.status === 422) {
      const firstField = Object.keys(json.errors || {})[0]
      const firstMsg = firstField ? json.errors[firstField]?.[0] : null
      alert(firstMsg || json.message || 'Validación fallida.')
      return
    }
    alert(json.message || 'Error al guardar el evento.')
  }
}
function formatForInput(dateStr) {
  return dateStr?.slice(0, 16).replace(' ', 'T')
}


// lembretes
const reminderOptions = ref([
  { label: '24h antes (email)', minutes: 1440, type: 'email' },
  { label: '1h antes (push)', minutes: 60, type: 'push' },
  { label: '10 min antes (notificação interna)', minutes: 10, type: 'internal' },
])

const selectedReminders = ref([]) // array de objetos
</script>

<template>
  <Dialog :open="open" @update:open="emit('update:open', $event)">
    <DialogContent class="max-w-lg bg-white p-4 border rounded">
      <DialogHeader>
        <DialogTitle>{{ props.event ? 'Editar Evento' : 'Novo Evento' }}</DialogTitle>
      </DialogHeader>

      <div class="space-y-4">
        <div>
          <Label>Título</Label>
          <Input v-model="form.title" />
        </div>

        <div>
          <Label>Data Início</Label>
          <Input type="datetime-local" v-model="form.start_at" />
        </div>

        <div>
          <Label>Data Fim</Label>
          <Input type="datetime-local" v-model="form.end_at" />
        </div>

        <div>
          <Label>Local</Label>
          <Input v-model="form.location" />
        </div>

        <div>
          <Label>Relacionado a</Label>
          <Select v-model="form.eventable_type">
            <SelectTrigger class="w-full">
              <SelectValue placeholder="Tipo" />
            </SelectTrigger>
            <SelectContent>
              <SelectItem value="entity">Entidade</SelectItem>
              <SelectItem value="person">Pessoa</SelectItem>
              <SelectItem value="deal">Negócio</SelectItem>
            </SelectContent>
          </Select>
        </div>

        <div v-if="relatedOptions.length > 0">
          <Label>{{ form.eventable_type === 'entity' ? 'Entidade' : form.eventable_type === 'person' ? 'Pessoa' :
            'Negócio' }}</Label>
          <Select v-model="form.eventable_id">
            <SelectTrigger class="w-full">
              <SelectValue placeholder="Selecionar..." />
            </SelectTrigger>
            <SelectContent>
              <SelectItem v-for="item in relatedOptions" :key="item.id" :value="String(item.id)">
                {{ item.name }}
              </SelectItem>
            </SelectContent>
          </Select>
        </div>

        <div v-else-if="form.eventable_type">
          <Label>Relacionado</Label>
          <p class="text-sm text-muted-foreground">A carregar...</p>
        </div>
      </div>

      <div class="space-y-2 mt-4">
        <Label class="font-semibold">Lembretes</Label>

        <div class="space-y-1">
          <div v-for="option in reminderOptions" :key="option.minutes" class="flex items-center gap-2">
            <input type="checkbox" class="rounded border-gray-300" :value="option" v-model="selectedReminders" />
            <label>{{ option.label }}</label>
          </div>
        </div>
      </div>
      <DialogFooter>
        <Button variant="outline" @click="close">Cancelar</Button>
        <Button @click="save" :disabled="form.processing">Guardar</Button>
      </DialogFooter>
    </DialogContent>

  </Dialog>
</template>
