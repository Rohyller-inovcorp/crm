<script setup>
import { router } from '@inertiajs/vue3'
import { Card, CardHeader, CardTitle, CardContent } from '@/Components/ui/card'
import { Badge } from '@/Components/ui/badge'

let isDragging = false
const emit = defineEmits(['dragstart']) 
const props = defineProps({
  deal: Object,
  onDragStart: Function
})

function openDeal() {
  router.get(`/deals/${props.deal.id}/edit`)
}
function dragStart(event) {
  isDragging = true
  event.dataTransfer.setData('dealId', props.deal.id)
  emit('dragstart', event, props.deal)
  if (props.onDragStart) {
    props.onDragStart(event, props.deal)
  }
}
function dragEnd() {
  isDragging = false
}

</script>

<template>
  <Card
    class="cursor-move border border-border/60"
    draggable="true"
    @click="openDeal"
    @dragstart="dragStart"
    @dragend="dragEnd"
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
