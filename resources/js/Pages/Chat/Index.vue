<script setup>
import AppLayout from '@/Layouts/AuthenticatedLayout.vue'
import { ref, onMounted } from 'vue'
import { Button } from '@/Components/ui/button'
import { Input } from '@/Components/ui/input'
import { Card, CardHeader, CardTitle, CardContent } from '@/Components/ui/card'

const props = defineProps({
  sessions: Array,
})

const sessions = ref(props.sessions ?? [])
const activeSessionId = ref(sessions.value[0]?.id ?? null)
const messages = ref([])
const messageInput = ref('')
const streamingId = ref('streaming')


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

const suggestions = [
  'Qual o volume de negocios em negociacao?',
  'Quantos negocios estao em proposta?',
  'Qual o telemovel do Antonio Pinheiro?',
  'Lista os negocios em ganho',
  'Mostra as sugestoes do agente',
  'Lista os produtos',
  'Qual o VAT da empresa Acme?',
  'Negocios do responsavel Joao',
  'Top 5 negocios por valor',
  'Qual a proxima atividade do negocio Proposta X?',
]

async function loadSessions() {
  const res = await fetch('/api/chat/sessions', { headers: { 'Accept': 'application/json' } })
  sessions.value = await res.json()
  if (!activeSessionId.value && sessions.value.length) {
    activeSessionId.value = sessions.value[0].id
    await loadMessages()
  }
}

async function createSession() {
  const res = await fetch('/api/chat/sessions', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
    body: JSON.stringify({ title: null }),
  })
  const session = await res.json()
  sessions.value = [session, ...sessions.value]
  activeSessionId.value = session.id
  messages.value = []
}

async function loadMessages() {
  if (!activeSessionId.value) return
  const res = await fetch(`/api/chat/sessions/${activeSessionId.value}`, {
    headers: { 'Accept': 'application/json' },
  })
  const json = await res.json()
  messages.value = json.messages ?? []
}

async function sendMessage(textOverride = null) {
  const base = typeof textOverride === 'string' ? textOverride : messageInput.value
  const text = (base ?? '').trim()
  if (!text) return
  if (!activeSessionId.value) {
    await createSession()
  }

  const sessionId = activeSessionId.value
  const userTemp = { id: `u-${Date.now()}`, role: 'user', content: text }
  messages.value.push(userTemp)
  const assistantTemp = { id: streamingId.value, role: 'assistant', content: '' }
  messages.value.push(assistantTemp)
  messageInput.value = ''

  try {
    const res = await fetch(`/api/chat/sessions/${sessionId}/messages/stream`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'Accept': 'text/event-stream' },
      body: JSON.stringify({ message: text }),
    })
    if (!res.ok || !res.body) throw new Error('stream not available')

    const reader = res.body.getReader()
    const decoder = new TextDecoder('utf-8')
    let buffer = ''

    while (true) {
      const { value, done } = await reader.read()
      if (done) break
      buffer += decoder.decode(value, { stream: true })

      let idx
      while ((idx = buffer.indexOf('\n\n')) !== -1) {
        const chunk = buffer.slice(0, idx)
        buffer = buffer.slice(idx + 2)
        const lines = chunk.split('\n')
        let event = 'message'
        let data = ''
        for (const line of lines) {
          if (line.startsWith('event:')) event = line.replace('event:', '').trim()
          if (line.startsWith('data:')) data += line.replace('data:', '').trim()
        }
        if (!data) continue
        const payload = JSON.parse(data)
        if (event === 'chunk') {
          const msg = messages.value.find(m => m.id === streamingId.value)
          if (msg) msg.content += payload.delta
        }
        if (event === 'done') {
          messages.value = messages.value.filter(m => m.id !== streamingId.value)
          if (payload.user) messages.value = messages.value.filter(m => m.id !== userTemp.id).concat(payload.user)
          if (payload.assistant) messages.value.push(payload.assistant)
        }
        if (event === 'error') {
          throw new Error(payload.message || 'stream error')
        }
      }
    }
  } catch (e) {
    // fallback to non-stream
    messages.value = messages.value.filter(m => m.id !== streamingId.value)
    const res = await fetch(`/api/chat/sessions/${sessionId}/messages`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
      body: JSON.stringify({ message: text }),
    })
    const json = await res.json()
    if (json.user) messages.value = messages.value.filter(m => m.id !== userTemp.id).concat(json.user)
    if (json.assistant) messages.value.push(json.assistant)
  }

  await loadSessions()
}

async function addNote(action) {
  if (!action?.deal_id) return
  const note = prompt('Adicionar nota:')
  if (!note) return
  await fetch(`/deals/${action.deal_id}/notes`, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
    body: JSON.stringify({ note }),
  })
  alert('Nota adicionada')
}

async function createActivity(action) {
  if (!action?.deal_id) return
  const title = action.title ?? 'Atividade criada via chat'
  const start = new Date()
  const end = new Date(start.getTime() + 30 * 60000)

  await fetch('/api/calendar-events', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
    body: JSON.stringify({
      title,
      start_at: start.toISOString(),
      end_at: end.toISOString(),
      eventable_type: 'deal',
      eventable_id: action.deal_id,
      priority: 'normal',
    }),
  })
  alert('Atividade criada')
}

function handleAction(action) {
  if (!action) return
  if (action.type === 'open' && action.url) {
    window.location.href = action.url
  }
  if (action.type === 'accept_suggestion') {
    updateSuggestion(action.suggestion_id, 'accept', action.deal_id)
  }
  if (action.type === 'snooze_suggestion') {
    updateSuggestion(action.suggestion_id, 'snooze')
  }
  if (action.type === 'archive_suggestion') {
    updateSuggestion(action.suggestion_id, 'archive')
  }
  if (action.type === 'add_note') {
    addNote(action)
  }
  if (action.type === 'create_activity') {
    createActivity(action)
  }
}

async function updateSuggestion(id, action, dealId = null) {
  if (!id) return
  await fetch(`/api/ai-suggestions/${id}/action`, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
    body: JSON.stringify({ action }),
  })
  if (action === 'accept' && dealId) {
    await createActivity({ deal_id: dealId, title: 'Follow up (aceite pelo agente)' })
  }
  await loadSessions()
}

onMounted(async () => {
  await loadSessions()
  await loadMessages()
})
</script>

<template>
  <AppLayout>
    <template #title>Chat Inteligente</template>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-4">
      <div class="lg:col-span-1 space-y-3">
        <Button class="w-full" @click="createSession">Nova conversa</Button>
        <div class="space-y-2">
          <div
            v-for="s in sessions"
            :key="s.id"
            class="border rounded p-2 text-sm cursor-pointer"
            :class="s.id === activeSessionId ? 'bg-muted' : ''"
            @click="activeSessionId = s.id; loadMessages()"
          >
            <div class="font-medium">{{ s.title || 'Nova conversa' }}</div>
            <div class="text-xs text-muted-foreground">{{ formatDateTime(s.last_activity_at) }}</div>
          </div>
        </div>
      </div>

      <div class="lg:col-span-3 space-y-4">
        <Card>
          <CardHeader>
            <CardTitle class="text-base">Sugestoes rapidas</CardTitle>
          </CardHeader>
          <CardContent class="flex flex-wrap gap-2">
            <Button v-for="q in suggestions" :key="q" size="sm" variant="outline" @click="sendMessage(q)">
              {{ q }}
            </Button>
          </CardContent>
        </Card>

        <div class="border rounded-lg p-4 h-[480px] overflow-y-auto space-y-4 bg-background">
          <div v-for="m in messages" :key="m.id" class="space-y-2">
            <div class="text-sm font-medium" :class="m.role === 'user' ? 'text-blue-700' : 'text-emerald-700'">
              {{ m.role === 'user' ? 'Tu' : 'Assistente' }}
            </div>
            <div class="text-sm text-foreground">
              {{ m.content }}
            </div>
            <div v-if="m.data?.items?.length" class="space-y-1">
              <div v-for="(item, idx) in m.data.items" :key="idx" class="text-sm">
                <a v-if="item.url" :href="item.url" class="text-blue-600 underline">{{ item.label }}</a>
                <span v-else>{{ item.label }}</span>
                <span class="text-muted-foreground"> — {{ item.value }}</span>
              </div>
            </div>
            <div v-if="m.data?.actions?.length" class="flex flex-wrap gap-2">
              <Button
                v-for="(action, idx) in m.data.actions"
                :key="idx"
                size="sm"
                variant="outline"
                @click="handleAction(action)"
              >
                {{ action.label || action.type }}
              </Button>
            </div>
          </div>
        </div>

        <div class="flex gap-2">
          <Input v-model="messageInput" placeholder="Escreve a tua pergunta..." @keyup.enter="sendMessage()" />
          <Button @click="sendMessage">Enviar</Button>
        </div>
      </div>
    </div>
  </AppLayout>
</template>
