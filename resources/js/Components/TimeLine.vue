<script setup>
import { computed } from 'vue'

// ShadcnVue
import { Card, CardHeader, CardTitle, CardContent } from '@/Components/ui/card'
import { Separator } from '@/Components/ui/separator'
import { Badge } from '@/Components/ui/badge'
import { Avatar, AvatarFallback } from '@/Components/ui/avatar'

const props = defineProps({
  logs: {
    type: Array,
    required: true
  }
})

// Agrupar por data
const grouped = computed(() => {
  const groups = {}
  props.logs.forEach(log => {
    const date = log.created_at_date // vamos enviar isso do backend
    if (!groups[date]) groups[date] = []
    groups[date].push(log)
  })
  return groups
})

// Ícones por tipo de ação
function iconFor(action) {
  switch (action) {
    case 'created': return '🟢'
    case 'updated': return '🟡'
    case 'stage_changed': return '🔄'
    case 'event_created': return '📅'
    case 'event_updated': return '✏️'
    case 'proposal_sent': return '📧'
    case 'proposal_uploaded': return '📎'
    case 'follow_up_sent': return '⏱️'
    default: return '📝'
  }
}
</script>

<template>
  <div class="space-y-8">
    <div v-for="(items, date) in grouped" :key="date">
      <h3 class="font-semibold text-lg mb-3">{{ date }}</h3>

      <div class="space-y-4">
        <Card v-for="log in items" :key="log.id" class="relative">
          <CardHeader class="flex flex-row items-center gap-3">
            <div class="text-2xl">{{ iconFor(log.action) }}</div>

            <div class="flex-1">
              <CardTitle class="text-base">
                {{ log.description }}
              </CardTitle>
              <p class="text-sm text-muted-foreground">
                {{ log.user }} — {{ log.created_at }}
              </p>
            </div>

            <Badge variant="outline">{{ log.action }}</Badge>
          </CardHeader>

          <CardContent v-if="log.changes" class="text-sm text-muted-foreground">
            <Separator class="my-2" />
            <div v-for="(value, field) in log.changes" :key="field">
              <strong>{{ field }}:</strong> {{ value }}
            </div>
          </CardContent>
        </Card>
      </div>
    </div>
  </div>
</template>
