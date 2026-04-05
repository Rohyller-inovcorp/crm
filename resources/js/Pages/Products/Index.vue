<script setup>
import AppLayout from '@/Layouts/AuthenticatedLayout.vue'
import { router } from '@inertiajs/vue3'
import { ref } from 'vue'
import { Button } from '@/Components/ui/button'
import { Input } from '@/Components/ui/input'

const props = defineProps({
  products: Object,
  filters: Object,
})

const search = ref(props.filters?.search ?? '')

function applyFilters() {
  router.get('/products', { search: search.value }, { preserveState: true })
}
</script>

<template>
  <AppLayout>
    <template #title>Produtos</template>

    <div class="p-4 space-y-4">
      <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold">Produtos</h1>
        <Button asChild>
          <a href="/products/create">+ Novo Produto</a>
        </Button>
      </div>

      <div class="flex gap-2">
        <Input v-model="search" placeholder="Pesquisar produto..." class="max-w-sm" />
        <Button variant="outline" @click="applyFilters">Filtrar</Button>
      </div>

      <div class="border rounded-lg divide-y">
        <div class="grid grid-cols-4 gap-2 px-4 py-2 text-sm font-semibold">
          <div>Nome</div>
          <div>SKU</div>
          <div>Preço</div>
          <div class="text-right">Ações</div>
        </div>
        <div
          v-for="p in products.data"
          :key="p.id"
          class="grid grid-cols-4 gap-2 px-4 py-2 text-sm"
        >
          <div>{{ p.name }}</div>
          <div>{{ p.sku ?? '-' }}</div>
          <div>€ {{ Number(p.price).toFixed(2) }}</div>
          <div class="text-right">
            <a :href="`/products/${p.id}`" class="text-blue-600 underline mr-3">Ver</a>
            <a :href="`/products/${p.id}/edit`" class="text-blue-600 underline">Editar</a>
          </div>
        </div>
      </div>
    </div>
  </AppLayout>
</template>
