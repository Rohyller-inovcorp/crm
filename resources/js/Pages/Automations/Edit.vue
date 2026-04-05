<script setup>
import AppLayout from '@/Layouts/AuthenticatedLayout.vue'
import { useForm } from '@inertiajs/vue3'
import { Button } from '@/Components/ui/button'
import { Input } from '@/Components/ui/input'
import { Label } from '@/Components/ui/label'
import { Select, SelectTrigger, SelectContent, SelectItem, SelectValue } from '@/Components/ui/select'

const props = defineProps({
  rule: Object,
  stages: Array,
  users: Array,
})

const form = useForm({
  name: props.rule.name ?? '',
  days_inactive: props.rule.days_inactive ?? 7,
  stages: props.rule.stages?.[0] ?? 'all',
  owners: props.rule.owners?.[0] ?? 'all',
  create_calendar_event: props.rule.create_calendar_event ?? true,
  notify_internal: props.rule.notify_internal ?? true,
  event_title_template: props.rule.event_title_template ?? 'Follow up: {deal}',
  active: props.rule.active ?? true,
})

function submit() {
  form.put(`/automations/${props.rule.id}`, {
    onSuccess: () => {
      alert('Automação atualizada com sucesso.')
    },
    onError: () => {
      alert('Erro ao guardar: ' + JSON.stringify(form.errors))
    }
  })
}
</script>

<template>
  <AppLayout>
    <template #title>Editar Automação</template>

    <div class="p-4 max-w-2xl space-y-4">
      <div>
        <Label>Nome</Label>
        <Input v-model="form.name" />
      </div>
      <div>
        <Label>Dias sem atividade</Label>
        <Input v-model="form.days_inactive" type="number" min="1" />
      </div>
      <div>
        <Label>Estado do negócio</Label>
        <Select v-model="form.stages">
          <SelectTrigger>
            <SelectValue placeholder="Todos" />
          </SelectTrigger>
          <SelectContent>
            <SelectItem value="all">Todos</SelectItem>
            <SelectItem v-for="s in stages" :key="s" :value="s">{{ s }}</SelectItem>
          </SelectContent>
        </Select>
      </div>
      <div>
        <Label>Responsável</Label>
        <Select v-model="form.owners">
          <SelectTrigger>
            <SelectValue placeholder="Todos" />
          </SelectTrigger>
          <SelectContent>
            <SelectItem value="all">Todos</SelectItem>
            <SelectItem v-for="u in users" :key="u.id" :value="String(u.id)">{{ u.name }}</SelectItem>
          </SelectContent>
        </Select>
      </div>
      <div>
        <Label>Título da atividade</Label>
        <Input v-model="form.event_title_template" />
      </div>
      <div class="flex items-center gap-2">
        <input type="checkbox" v-model="form.notify_internal" />
        <Label>Notificação interna</Label>
      </div>
      <div class="flex items-center gap-2">
        <input type="checkbox" v-model="form.active" />
        <Label>Ativa</Label>
      </div>
      <Button @click="submit" :disabled="form.processing">Guardar</Button>
    </div>
  </AppLayout>
</template>
