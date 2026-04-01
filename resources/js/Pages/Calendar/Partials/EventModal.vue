<script setup>
import { ref, watch } from 'vue'
import { useForm } from '@inertiajs/vue3'

// ShadcnVue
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

const emit = defineEmits(['close', 'saved'])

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

watch(() => props.event, (ev) => {
  if (ev) {
    form.title = ev.title
    form.description = ev.description
    form.start_at = ev.start_at
    form.end_at = ev.end_at
    form.location = ev.location
    form.eventable_type = ev.eventable_type
    form.eventable_id = ev.eventable_id
  } else if (props.date) {
    form.start_at = props.date
    form.end_at = props.date
  }
})

function save() {
  const url = props.event
    ? `/api/calendar-events/${props.event.id}`
    : '/api/calendar-events'

  const method = props.event ? form.put : form.post

  method(url, {
    onSuccess: () => {
      emit('saved')
      emit('close')
    }
  })
}
</script>

<template>
  <Dialog :open="open" @close="emit('close')">
    <DialogContent class="max-w-lg">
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
            <SelectTrigger>
              <SelectValue placeholder="Tipo" />
            </SelectTrigger>
            <SelectContent>
              <SelectItem value="entity">Entidade</SelectItem>
              <SelectItem value="person">Pessoa</SelectItem>
              <SelectItem value="deal">Negócio</SelectItem>
            </SelectContent>
          </Select>
        </div>

        <div>
          <Label>ID Relacionado</Label>
          <Input v-model="form.eventable_id" />
        </div>
      </div>

      <DialogFooter>
        <Button variant="outline" @click="emit('close')">Cancelar</Button>
        <Button @click="save" :disabled="form.processing">Guardar</Button>
      </DialogFooter>
    </DialogContent>
  </Dialog>
</template>
