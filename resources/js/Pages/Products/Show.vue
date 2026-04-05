<script setup>
import AppLayout from '@/Layouts/AuthenticatedLayout.vue'
import { router } from '@inertiajs/vue3'
import { ref } from 'vue'
import { Button } from '@/Components/ui/button'
import { Input } from '@/Components/ui/input'
import { Select, SelectTrigger, SelectContent, SelectItem, SelectValue } from '@/Components/ui/select'

const props = defineProps({
  product: Object,
  deals: Array,
  filters: Object,
  users: Array,
  stages: Array,
})

const filters = ref({
  date_from: props.filters?.date_from ?? '',
  date_to: props.filters?.date_to ?? '',
  stage: props.filters?.stage ?? 'all',
  owner_id: props.filters?.owner_id ?? 'all',
})

function applyFilters() {
  router.get(`/products/${props.product.id}`, filters.value, { preserveState: true })
}
</script>

<template>
  <AppLayout>
    <template #title>{{ product.name }}</template>

    <div class="p-4 space-y-4">
      <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold">Negócios com {{ product.name }}</h1>
        <a href="/product-stats">
          <Button variant="outline">Voltar às estatísticas</Button>
        </a>
      </div>

      <div class="flex flex-wrap gap-3 items-end">
        <div>
          <label class="text-xs text-muted-foreground">Data de</label>
          <Input v-model="filters.date_from" type="date" class="h-8" />
        </div>
        <div>
          <label class="text-xs text-muted-foreground">Data até</label>
          <Input v-model="filters.date_to" type="date" class="h-8" />
        </div>
        <div class="min-w-[160px]">
          <label class="text-xs text-muted-foreground">Estado</label>
          <Select v-model="filters.stage">
            <SelectTrigger class="h-8">
              <SelectValue placeholder="Todos" />
            </SelectTrigger>
            <SelectContent>
              <SelectItem value="all">Todos</SelectItem>
              <SelectItem v-for="s in stages" :key="s" :value="s">{{ s }}</SelectItem>
            </SelectContent>
          </Select>
        </div>
        <div class="min-w-[160px]">
          <label class="text-xs text-muted-foreground">Responsável</label>
          <Select v-model="filters.owner_id">
            <SelectTrigger class="h-8">
              <SelectValue placeholder="Todos" />
            </SelectTrigger>
            <SelectContent>
              <SelectItem value="all">Todos</SelectItem>
              <SelectItem v-for="u in users" :key="u.id" :value="String(u.id)">{{ u.name }}</SelectItem>
            </SelectContent>
          </Select>
        </div>
        <Button variant="outline" size="sm" class="h-8" @click="applyFilters">Filtrar</Button>
      </div>

      <div class="border rounded-lg divide-y">
        <div class="grid grid-cols-5 gap-2 px-4 py-2 text-sm font-semibold">
          <div>Negócio</div>
          <div>Estado</div>
          <div>Quantidade</div>
          <div>Valor</div>
          <div class="text-right">Detalhe</div>
        </div>
        <div
          v-for="row in deals"
          :key="row.id"
          class="grid grid-cols-5 gap-2 px-4 py-2 text-sm"
        >
          <div>{{ row.title }}</div>
          <div>{{ row.stage }}</div>
          <div>{{ row.quantity }}</div>
          <div>€ {{ Number(row.total_value).toFixed(2) }}</div>
          <div class="text-right">
            <a :href="`/deals/${row.id}`" class="text-blue-600 underline">Ver</a>
          </div>
        </div>
      </div>
    </div>
  </AppLayout>
</template>
