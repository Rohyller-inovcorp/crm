<script setup>
import { router } from '@inertiajs/vue3'
import { Card, CardHeader, CardTitle, CardContent } from '@/Components/ui/card'
import { Badge } from '@/Components/ui/badge'

const props = defineProps({
  deal: Object,
  onDragStart: Function
})

function openDeal() {
  router.get(`/deals/${props.deal.id}/edit`)
}
function dragStart(event) {
  event.stopPropagation()
  event.dataTransfer.setData('dealId', props.deal.id)
}
</script>

<template>
  <Card
    class="cursor-move border border-border/60"
    draggable="true"
    @click="openDeal"
    @dragstart="onDragStart(deal)"
  >
    <CardHeader class="pb-2">
      <CardTitle class="text-sm font-semibold leading-snug">
        {{ deal.title }}
      </CardTitle>
    </CardHeader>

    <CardContent class="space-y-2 text-xs">
      <div class="text-muted-foreground">
        {{ deal.entity?.name || 'Sem entidade' }}
      </div>

      <div class="flex items-center justify-between">
        <Badge variant="secondary">
          € {{ deal.value }}
        </Badge>

        <span class="text-[11px] text-muted-foreground">
          {{ deal.probability }}%
        </span>
      </div>
    </CardContent>
  </Card>
</template>
