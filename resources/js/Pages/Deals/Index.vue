<script setup>
import AppLayout from '@/Layouts/AuthenticatedLayout.vue'
import { ref, onMounted } from 'vue'
import { router } from '@inertiajs/vue3'
import DealCard from '@/Components/Deals/DealCard.vue'

import { Card, CardHeader, CardTitle, CardContent } from '@/Components/ui/card'
import { ScrollArea } from '@/Components/ui/scroll-area'
import { Badge } from '@/Components/ui/badge'

const columns = ref({})

async function loadKanban() {
  const res = await fetch('/api/deals-kanban', {
    headers: { Accept: 'application/json' },
  })
  columns.value = await res.json()
}

onMounted(loadKanban)

let draggedDeal = null

function dragStart(deal) {
  draggedDeal = deal
}

function drop(stage) {
  if (!draggedDeal) return

  router.put(
    `/api/deals/${draggedDeal.id}/move`,
    { stage },
    {
      onSuccess: () => loadKanban(),
    },
  )

  draggedDeal = null
}

// Helper para label bonito
function stageLabel(stage) {
  return stage
    .replace('_', ' ')
    .replace(/\b\w/g, (l) => l.toUpperCase())
}
</script>

<template>
  <AppLayout>
    <template #title>Negócios (Kanban)</template>

    <div class="p-4">
      <div class="mb-4 flex items-center justify-between">
        <h1 class="text-2xl font-bold">Pipeline de Negócios</h1>
        <Button asChild>
          <a href="/deals/create">+ Nuevo Negocio</a>
        </Button>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-6 gap-4">
        <div v-for="(deals, stage) in columns" :key="stage" class="bg-muted rounded-lg p-3 flex flex-col h-[80vh]"
          @dragover.prevent @drop="drop(stage)">
          <div class="flex items-center justify-between mb-3">
            <h2 class="font-semibold text-sm uppercase tracking-wide">
              {{ stageLabel(stage) }}
            </h2>

            <Badge variant="secondary">
              {{ deals.length }}
            </Badge>
          </div>
          
          <ScrollArea class="flex-1 space-y-3 pr-2">
            <DealCard v-for="deal in deals" :key="deal.id" :deal="deal" :onDragStart="dragStart" />
          </ScrollArea>
        </div>
      </div>
    </div>
  </AppLayout>
</template>
