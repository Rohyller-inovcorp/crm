<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import { ref, onMounted } from 'vue'
import { router } from '@inertiajs/vue3'

// ShadcnVue
import { Card, CardHeader, CardTitle, CardContent } from '@/Components/ui/card'
import { ScrollArea } from '@/Components/ui/scroll-area'
import { Badge } from '@/Components/ui/badge'
import { Button } from '@/Components/ui/button'

const columns = ref([])

async function loadKanban() {
  const res = await fetch('/api/deals-kanban', {
    headers: { 'Accept': 'application/json' }
  })
  columns.value = await res.json()
}

onMounted(loadKanban)

// Drag & Drop
let draggedDeal = null

function dragStart(deal) {
  draggedDeal = deal
}

function drop(stage) {
  if (!draggedDeal) return

  router.put(`/api/deals/${draggedDeal.id}/move`, { stage }, {
    onSuccess: () => loadKanban()
  })

  draggedDeal = null
}
</script>

<template>
  <AppLayout>
    <template #title>Negócios (Kanban)</template>

    <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
      <div
        v-for="col in columns"
        :key="col.stage"
        class="bg-muted rounded-lg p-3 flex flex-col"
        @dragover.prevent
        @drop="drop(col.stage)"
      >
        <h2 class="font-semibold mb-3">{{ col.stage }}</h2>

        <ScrollArea class="flex-1 space-y-3">
          <Card
            v-for="deal in col.deals"
            :key="deal.id"
            class="cursor-move"
            draggable="true"
            @dragstart="dragStart(deal)"
          >
            <CardHeader>
              <CardTitle class="text-base">{{ deal.title }}</CardTitle>
            </CardHeader>

            <CardContent class="space-y-2">
              <div class="text-sm text-muted-foreground">
                {{ deal.entity?.name }}
              </div>

              <Badge variant="secondary">
                € {{ deal.value }}
              </Badge>
            </CardContent>
          </Card>
        </ScrollArea>
      </div>
    </div>
  </AppLayout>
</template>
