<script setup>
import AppLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Button } from '@/Components/ui/button'

const props = defineProps({
  rules: Array,
})
</script>

<template>
  <AppLayout>
    <template #title>Automatizações</template>

    <div class="p-4 space-y-4">
      <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold">Automatizações</h1>
        <Button asChild>
          <a href="/automations/create">+ Nova Automação</a>
        </Button>
      </div>

      <div class="border rounded-lg divide-y">
        <div class="grid grid-cols-5 gap-2 px-4 py-2 text-sm font-semibold">
          <div>Nome</div>
          <div>Dias sem atividade</div>
          <div>Ativa</div>
          <div>Condições</div>
          <div class="text-right">Ações</div>
        </div>
        <div
          v-for="r in rules"
          :key="r.id"
          class="grid grid-cols-5 gap-2 px-4 py-2 text-sm"
        >
          <div>{{ r.name }}</div>
          <div>{{ r.days_inactive }}</div>
          <div>{{ r.active ? 'Sim' : 'Não' }}</div>
          <div>
            {{ r.stages?.length ? r.stages.join(', ') : 'Todos' }}
          </div>
          <div class="text-right">
            <a :href="`/automations/${r.id}/edit`" class="text-blue-600 underline">Editar</a>
          </div>
        </div>
      </div>
    </div>
  </AppLayout>
</template>
