<script setup>
import AppLayout from '@/Layouts/AuthenticatedLayout.vue'
import { useForm, router } from '@inertiajs/vue3'
import { ref, onMounted } from 'vue'
import { usePage } from '@inertiajs/vue3'
const page = usePage()


// ShadcnVue
import { Input } from '@/Components/ui/input'
import { Label } from '@/Components/ui/label'
import { Button } from '@/Components/ui/button'
import { Select, SelectTrigger, SelectValue, SelectContent, SelectItem } from '@/Components/ui/select'
import { Textarea } from '@/Components/ui/textarea'

const entities = ref([])
const people = ref([])

const form = useForm({
  title: '',
  entity_id: '',
  person_id: '',
  value: '',
  stage: 'lead',
  priority: 'normal',
  owner_id: page.props.auth.user.id,
  notes: '',
})

async function loadData() {
  entities.value = await (await fetch('/api/entities')).json()
  people.value = await (await fetch('/api/people')).json()
}

onMounted(loadData)

function submit() {
  form.post('/deals')
}
</script>

<template>
  <AppLayout>
    <template #title>Crear Negocio</template>

    <div class="max-w-2xl mx-auto p-6 space-y-6">
      <h1 class="text-2xl font-bold mb-4">Nuevo Negocio</h1>

      <!-- Título -->
      <div class="space-y-2">
        <Label>Título</Label>
        <Input v-model="form.title" placeholder="Ej: Propuesta para ACME" />
        <div v-if="form.errors.title" class="text-red-500 text-sm">{{ form.errors.title }}</div>
      </div>

      <!-- Entidad -->
      <div class="space-y-2">
        <Label>Entidad</Label>
        <Select v-model="form.entity_id">
          <SelectTrigger>
            <SelectValue placeholder="Selecciona una entidad" />
          </SelectTrigger>
          <SelectContent>
            <SelectItem v-for="e in entities" :key="e.id" :value="e.id">
              {{ e.name }}
            </SelectItem>
          </SelectContent>
        </Select>
        <div v-if="form.errors.entity_id" class="text-red-500 text-sm">{{ form.errors.entity_id }}</div>
      </div>

      <!-- Persona -->
      <div class="space-y-2">
        <Label>Persona</Label>
        <Select v-model="form.person_id">
          <SelectTrigger>
            <SelectValue placeholder="Selecciona una persona" />
          </SelectTrigger>
          <SelectContent>
            <SelectItem v-for="p in people" :key="p.id" :value="p.id">
              {{ p.name }}
            </SelectItem>
          </SelectContent>
        </Select>
      </div>

      <!-- Valor -->
      <div class="space-y-2">
        <Label>Valor (€)</Label>
        <Input type="number" v-model="form.value" />
      </div>

      <!-- Etapa -->
      <div class="space-y-2">
        <Label>Etapa</Label>
        <Select v-model="form.stage">
          <SelectTrigger>
            <SelectValue />
          </SelectTrigger>
          <SelectContent>
            <SelectItem value="lead">Lead</SelectItem>
            <SelectItem value="proposta">Propuesta</SelectItem>
            <SelectItem value="negociacao">Negociación</SelectItem>
            <SelectItem value="follow_up">Follow Up</SelectItem>
            <SelectItem value="ganho">Ganado</SelectItem>
            <SelectItem value="perdido">Perdido</SelectItem>
          </SelectContent>
        </Select>
      </div>

      <!-- Prioridade -->
      <div class="space-y-2">
        <Label>Prioridade</Label>
        <Select v-model="form.priority">
          <SelectTrigger>
            <SelectValue />
          </SelectTrigger>
          <SelectContent>
            <SelectItem value="low">Baixa</SelectItem>
            <SelectItem value="normal">Normal</SelectItem>
            <SelectItem value="high">Alta</SelectItem>
          </SelectContent>
        </Select>
      </div>

      <!-- Notas -->
      <div class="space-y-2">
        <Label>Notas</Label>
        <Textarea v-model="form.notes" rows="4" />
      </div>

      <Button @click="submit" :disabled="form.processing">
        Crear Negocio
      </Button>
    </div>
  </AppLayout>
</template>
