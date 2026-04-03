<script setup>
import AppLayout from '@/Layouts/AuthenticatedLayout.vue'
import { router } from '@inertiajs/vue3'
import { computed } from 'vue'

const props = defineProps({
  person: Object,
  deals: Array,
  events: Array
})

// Total de valor de negócios
const totalValue = computed(() => {
  return props.deals.reduce((sum, deal) => sum + Number(deal.value || 0), 0)
})

function formatMoney(value) {
  return Number(value).toLocaleString('es-ES', {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2
  })
}

function openDeal(id) {
  router.get(`/deals/${id}/edit`)
}
</script>

<template>
  <AppLayout title="Pessoa">
    <div class="max-w-4xl mx-auto py-8">

      <!-- CABEÇALHO -->
      <div class="mb-6">
        <h1 class="text-2xl font-bold">{{ person.name }}</h1>
        <p class="text-muted-foreground text-sm">
          {{ person.email || 'Sem email' }} — {{ person.phone || 'Sem telefone' }}
        </p>
      </div>

      <!-- INFO + RESUMO -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-10">
        <div class="border rounded-lg p-4">
          <h2 class="font-semibold mb-2">Informações</h2>
          <p><strong>Email:</strong> {{ person.email || '—' }}</p>
          <p><strong>Telefone:</strong> {{ person.phone || '—' }}</p>
          <p><strong>Cargo:</strong> {{ person.position || '—' }}</p>
        </div>

        <div class="border rounded-lg p-4">
          <h2 class="font-semibold mb-2">Resumo</h2>
          <p><strong>Total de negócios:</strong> {{ deals.length }}</p>
          <p><strong>Valor total:</strong> € {{ formatMoney(totalValue) }}</p>
        </div>
      </div>

      <!-- HISTÓRICO DE NEGÓCIOS -->
      <div class="mb-10">
        <h2 class="text-lg font-semibold mb-3">Histórico de negócios</h2>

        <div v-if="deals.length === 0" class="text-sm text-muted-foreground">
          Nenhum negócio associado a esta pessoa.
        </div>

        <div
          v-for="deal in deals"
          :key="deal.id"
          class="border rounded-lg p-4 mb-3 hover:bg-muted cursor-pointer transition"
          @click="openDeal(deal.id)"
        >
          <div class="flex justify-between items-start">
            <div>
              <p class="font-medium text-base">{{ deal.title }}</p>
              <p class="text-xs text-muted-foreground">
                Etapa: <strong>{{ deal.stage }}</strong>
              </p>
              <p class="text-xs text-muted-foreground">
                Entidade: {{ deal.entity?.name || '—' }}
              </p>
            </div>

            <div class="text-right">
              <p class="font-semibold text-sm">
                € {{ formatMoney(deal.value) }}
              </p>
              <p class="text-xs text-muted-foreground">
                {{ deal.created_at?.substring(0, 10) }}
              </p>
            </div>
          </div>
        </div>
      </div>

      <!-- HISTÓRICO DE EVENTOS -->
      <div>
        <h2 class="text-lg font-semibold mb-3">Histórico de interacções</h2>

        <div v-if="events.length === 0" class="text-sm text-muted-foreground">
          Nenhum evento associado a esta pessoa.
        </div>

        <div
          v-for="event in events"
          :key="event.id"
          class="border rounded-lg p-4 mb-3 bg-muted/30"
        >
          <p class="font-medium">{{ event.title }}</p>
          <p class="text-xs text-muted-foreground">
            {{ event.start_at.substring(0, 10) }} — {{ event.type || 'Evento' }}
          </p>
          <p class="text-sm mt-1">{{ event.description }}</p>
        </div>
      </div>

    </div>
  </AppLayout>
</template>
