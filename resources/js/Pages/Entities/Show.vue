<script setup>
import AppLayout from '@/Layouts/AuthenticatedLayout.vue'
import { router } from '@inertiajs/vue3'
import { computed } from 'vue'

const props = defineProps({
  entity: Object,
  deals: Array
})

// Total de valor de todos los negocios de la entidad
const totalValue = computed(() => {
  return props.deals.reduce((sum, deal) => sum + Number(deal.value || 0), 0)
})

// Formateo de moneda
function formatMoney(value) {
  return Number(value).toLocaleString('es-ES', {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2
  })
}

// Navegar al negocio
function openDeal(id) {
  router.get(`/deals/${id}/edit`)
}
</script>

<template>
  <AppLayout title="Entidad">
    <div class="max-w-4xl mx-auto py-8">

      <!-- ENCABEZADO -->
      <div class="mb-6">
        <h1 class="text-2xl font-bold">{{ entity.name }}</h1>
        <p class="text-muted-foreground text-sm">
          CIF / NIF: {{ entity.tax_id || 'No informado' }}
        </p>
      </div>

      <!-- INFORMACIÓN GENERAL -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-10">
        <div class="border rounded-lg p-4">
          <h2 class="font-semibold mb-2">Información</h2>
          <p><strong>Email:</strong> {{ entity.email || '—' }}</p>
          <p><strong>Teléfono:</strong> {{ entity.phone || '—' }}</p>
          <p><strong>Dirección:</strong> {{ entity.address || '—' }}</p>
        </div>

        <div class="border rounded-lg p-4">
          <h2 class="font-semibold mb-2">Resumo</h2>
          <p><strong>Total de negócios:</strong> {{ deals.length }}</p>
          <p><strong>Valor total:</strong> € {{ formatMoney(totalValue) }}</p>
        </div>
      </div>

      <!-- HISTÓRICO DE NEGÓCIOS -->
      <div>
        <h2 class="text-lg font-semibold mb-3">Histórico de negócios</h2>

        <div v-if="deals.length === 0" class="text-sm text-muted-foreground">
          Nenhum negócio associado a esta entidade.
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
                Responsável: {{ deal.owner?.name || '—' }}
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

    </div>
  </AppLayout>
</template>
