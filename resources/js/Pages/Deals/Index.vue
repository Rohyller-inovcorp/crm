<script setup>
import AppLayout from '@/Layouts/AuthenticatedLayout.vue'
import { ref, computed } from 'vue'
import { router } from '@inertiajs/vue3'
import DealCard from '@/Components/Deals/DealCard.vue'
import { Button } from '@/Components/ui/button'
import { Input } from '@/Components/ui/input'
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/Components/ui/select'
import { ScrollArea } from '@/Components/ui/scroll-area'
import { Badge } from '@/Components/ui/badge'

const props = defineProps({
  deals: Object,   // { lead: [...], proposta: [...], ... }
  stages: Array,
  users: Array,
  filters: Object,
})

const columns = computed(() => props.deals)

// Inicializar con los filtros que vengan del server (para persistencia)
const filters = ref({
  owner_id:  props.filters?.owner_id  ?? 'all',
  min_value: props.filters?.min_value ?? '',
  max_value: props.filters?.max_value ?? '',
  date_from: props.filters?.date_from ?? '',
  date_to:   props.filters?.date_to   ?? '',
})

function applyFilters() {
  const params = { ...filters.value }
  if (params.owner_id === 'all') delete params.owner_id

  router.get(route('deals.index'), params, {
    preserveScroll: true,
    preserveState: true,
  })
}

function clearFilters() {
  filters.value = { owner_id: '', min_value: '', max_value: '', date_from: '', date_to: '' }
  applyFilters()
}

// Drag & drop
async function drop(stage, event) {
  event.preventDefault()
  const dealId = event.dataTransfer.getData('dealId')
  if (!dealId) return

  await fetch(`/api/deals/${dealId}/move`, {
    method: 'PUT',
    headers: {
      'Content-Type': 'application/json',
      'Accept': 'application/json',
      'X-Requested-With': 'XMLHttpRequest',
      'X-XSRF-TOKEN': decodeURIComponent(document.cookie.match(/XSRF-TOKEN=([^;]+)/)?.[1] ?? '')
    },
    credentials: 'include',
    body: JSON.stringify({ stage })
  })

  router.reload({ only: ['deals'], preserveScroll: true })
}

function stageLabel(stage) {
  return stage.replace('_', ' ').replace(/\b\w/g, l => l.toUpperCase())
}

function totalValue(deals) {
  return deals.reduce((sum, d) => sum + (Number(d.value) || 0), 0)
}
</script>

<template>
  <AppLayout>
    <template #title>Negócios (Kanban)</template>

    <div class="p-4 space-y-4">
      <!-- Header -->
      <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold">Pipeline de Negócios</h1>
        <Button asChild>
          <a href="/deals/create">+ Nuevo Negocio</a>
        </Button>
      </div>

      <!-- Barra de filtros -->
      <div class="flex flex-wrap items-end gap-3 bg-muted/50 border rounded-lg p-3">

        <div class="flex flex-col gap-1 min-w-[160px]">
          <label class="text-xs text-muted-foreground font-medium">Responsável</label>
          <Select v-model="filters.owner_id">
            <SelectTrigger class="h-8 text-sm">
              <SelectValue placeholder="Todos" />
            </SelectTrigger>
            <SelectContent>
              <SelectItem value="all">Todos</SelectItem>
              <SelectItem v-for="user in users" :key="user.id" :value="String(user.id)">
                {{ user.name }}
              </SelectItem>
            </SelectContent>
          </Select>
        </div>

        <div class="flex flex-col gap-1 min-w-[110px]">
          <label class="text-xs text-muted-foreground font-medium">Valor mín. (€)</label>
          <Input v-model="filters.min_value" type="number" placeholder="0" class="h-8 text-sm" />
        </div>

        <div class="flex flex-col gap-1 min-w-[110px]">
          <label class="text-xs text-muted-foreground font-medium">Valor máx. (€)</label>
          <Input v-model="filters.max_value" type="number" placeholder="∞" class="h-8 text-sm" />
        </div>

        <div class="flex flex-col gap-1 min-w-[140px]">
          <label class="text-xs text-muted-foreground font-medium">Data prevista (de)</label>
          <Input v-model="filters.date_from" type="date" class="h-8 text-sm" />
        </div>

        <div class="flex flex-col gap-1 min-w-[140px]">
          <label class="text-xs text-muted-foreground font-medium">Data prevista (até)</label>
          <Input v-model="filters.date_to" type="date" class="h-8 text-sm" />
        </div>

        <div class="flex gap-2 ml-auto">
          <Button variant="outline" size="sm" class="h-8" @click="clearFilters">Limpar</Button>
          <Button size="sm" class="h-8" @click="applyFilters">Filtrar</Button>
        </div>
      </div>

      <!-- Kanban -->
      <div class="grid grid-cols-1 md:grid-cols-6 gap-4">
        <div
          v-for="(deals, stage) in columns"
          :key="stage"
          class="bg-muted rounded-lg p-3 flex flex-col h-[75vh]"
          @dragover.prevent
          @drop="drop(stage, $event)"
        >
          <div class="flex items-center justify-between mb-1">
            <h2 class="font-semibold text-sm uppercase tracking-wide">
              {{ stageLabel(stage) }}
            </h2>
            <Badge variant="secondary">{{ deals.length }}</Badge>
          </div>

          <p class="text-xs text-muted-foreground mb-3">
            € {{ totalValue(deals).toLocaleString('pt-PT', { minimumFractionDigits: 2 }) }}
          </p>

          <ScrollArea class="flex-1 pr-2">
            <div class="space-y-3">
              <DealCard v-for="deal in deals" :key="deal.id" :deal="deal" />
            </div>
          </ScrollArea>
        </div>
      </div>

    </div>
  </AppLayout>
</template>
