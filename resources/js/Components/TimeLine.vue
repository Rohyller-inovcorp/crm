<script setup>
import { computed, ref } from 'vue'

// ShadcnVue
import { Card, CardHeader, CardTitle, CardContent } from '@/Components/ui/card'
import { Separator } from '@/Components/ui/separator'
import { Badge } from '@/Components/ui/badge'
import { Button } from '@/Components/ui/button'

const props = defineProps({
  items: {
    type: Array,
    required: true
  }
})

const selectedTypes = ref(new Set(['all']))

const typeOptions = [
  { key: 'all', label: 'Todos' },
  { key: 'email', label: 'Emails' },
  { key: 'activity', label: 'Atividades' },
  { key: 'note', label: 'Notas' },
  { key: 'change', label: 'Alteracoes' },
]

function toggleType(key) {
  if (key === 'all') {
    selectedTypes.value = new Set(['all'])
    return
  }

  // single-select behavior
  selectedTypes.value = new Set([key])
}

const filteredItems = computed(() => {
  if (selectedTypes.value.has('all')) return props.items
  return props.items.filter(item => selectedTypes.value.has(item.type))
})

const grouped = computed(() => {
  const groups = {}
  filteredItems.value.forEach(item => {
    const date = formatDate(item.occurred_at)
    if (!groups[date]) groups[date] = []
    groups[date].push(item)
  })
  return groups
})

function formatDate(value) {
  if (!value) return 'Sem data'
  const d = new Date(value)
  if (Number.isNaN(d.getTime())) return value
  return d.toLocaleDateString('pt-PT')
}

function formatDateTime(value) {
  if (!value) return ''
  const d = new Date(value)
  if (Number.isNaN(d.getTime())) return value
  return d.toLocaleString('pt-PT', {
    year: 'numeric',
    month: '2-digit',
    day: '2-digit',
    hour: '2-digit',
    minute: '2-digit'
  })
}

function iconFor(type) {
  switch (type) {
    case 'email': return 'EMAIL'
    case 'activity': return 'CAL'
    case 'note': return 'NOTE'
    case 'change': return 'EDIT'
    default: return 'LOG'
  }
}

function labelFor(type) {
  switch (type) {
    case 'email': return 'Email'
    case 'activity': return 'Atividade'
    case 'note': return 'Nota'
    case 'change': return 'Alteracao'
    default: return 'Registo'
  }
}
</script>

<template>
  <div class="space-y-6">
    <div class="flex flex-wrap gap-2">
      <Button
        v-for="opt in typeOptions"
        :key="opt.key"
        size="sm"
        variant="outline"
        :class="selectedTypes.has(opt.key) ? 'border-foreground text-foreground' : ''"
        @click="toggleType(opt.key)"
      >
        {{ opt.label }}
      </Button>
    </div>

    <div v-if="filteredItems.length === 0" class="text-sm text-muted-foreground">
      Sem registos para os filtros atuais.
    </div>

    <div v-for="(items, date) in grouped" :key="date" class="space-y-4">
      <h3 class="font-semibold text-lg">{{ date }}</h3>

      <div class="space-y-4">
        <Card v-for="item in items" :key="item.id" class="relative">
          <CardHeader class="flex flex-row items-center gap-3">
            <div class="text-xs font-semibold tracking-wide rounded border px-2 py-1">
              {{ iconFor(item.type) }}
            </div>

            <div class="flex-1">
              <CardTitle class="text-base">
                {{ item.title }}
              </CardTitle>
              <p class="text-sm text-muted-foreground">
                {{ item.user || 'Sistema' }} -> {{ item.occurred_at_human || formatDateTime(item.occurred_at) }}
              </p>
            </div>

            <Badge variant="outline">{{ labelFor(item.type) }}</Badge>
          </CardHeader>

          <CardContent class="text-sm text-muted-foreground space-y-3">
            <div v-if="item.type === 'activity'" class="space-y-1">
              <div v-if="item.meta?.start_at"><strong>Inicio:</strong> {{ formatDateTime(item.meta.start_at) }}</div>
              <div v-if="item.meta?.end_at"><strong>Fim:</strong> {{ formatDateTime(item.meta.end_at) }}</div>
              <div v-if="item.meta?.priority"><strong>Prioridade:</strong> {{ item.meta.priority }}</div>
            </div>

            <div v-if="item.meta?.subject || item.meta?.to" class="space-y-1">
              <div v-if="item.meta?.to"><strong>Para:</strong> {{ item.meta.to }}</div>
              <div v-if="item.meta?.subject"><strong>Assunto:</strong> {{ item.meta.subject }}</div>
            </div>

            <details v-if="item.body || (item.attachments && item.attachments.length) || (item.changes && item.changes.length)" class="text-sm">
              <summary class="cursor-pointer text-foreground">Ver detalhes</summary>
              <Separator class="my-2" />

              <div v-if="item.body" class="whitespace-pre-wrap bg-muted/40 rounded p-3">
                {{ item.body }}
              </div>

              <div v-if="item.attachments && item.attachments.length" class="space-y-1">
                <div class="font-medium text-foreground">Anexos</div>
                <ul class="list-disc ps-5">
                  <li v-for="(att, idx) in item.attachments" :key="idx">
                    <a v-if="att.download_url" :href="att.download_url" class="text-blue-600 underline">
                      {{ att.name || 'Anexo' }}
                    </a>
                    <span v-else>{{ att.name || 'Anexo' }}</span>
                  </li>
                </ul>
              </div>

              <div v-if="item.changes && item.changes.length" class="space-y-1">
                <div class="font-medium text-foreground">Alteracoes</div>
                <div v-for="(change, idx) in item.changes" :key="idx">
                  <strong>{{ change.field }}:</strong>
                  <span v-if="change.from !== null"> {{ change.from }} -> </span>
                  <span>{{ change.to }}</span>
                </div>
              </div>
            </details>
          </CardContent>
        </Card>
      </div>
    </div>
  </div>
</template>
