<script setup>
import AppLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Link, router, useForm } from '@inertiajs/vue3'

// ShadcnVue
import { Button } from '@/Components/ui/button'
import { Input } from '@/Components/ui/input'
import { Select, SelectTrigger, SelectValue, SelectContent, SelectItem } from '@/Components/ui/select'
import { Table, TableHeader, TableRow, TableHead, TableBody, TableCell } from '@/Components/ui/table'

const props = defineProps({
  entities: Array,
  filters: Object,
})
// form de filtros
const filterForm = useForm({
  search: props.filters.search || '',
  vat: props.filters.vat || '',
  status: props.filters.status || null,
})

function applyFilters() {
  filterForm.get(route('entities.index'), {
    preserveState: true,
    preserveScroll: true,
  })
}

function clearFilters() {
  filterForm.search = ''
  filterForm.vat = ''
  filterForm.status = null
  applyFilters()
}
</script>

<template>
  <AppLayout>
    <template #title>Entidades</template>

    <div class="flex justify-between items-center mb-4 gap-4">
      <div class="flex gap-2">
        <Input :value="filterForm.search" @input="filterForm.search = $event.target.value" placeholder="Buscar" />
        <Input :value="filterForm.vat" @input="filterForm.vat = $event.target.value" placeholder="VAT" />
        <template v-if="!filterForm.processing">
          <Select :modelValue="filterForm.status"
            @update:modelValue="val => filterForm.status = val === 'all' ? '' : val">
            <SelectTrigger>
              <SelectValue placeholder="Todos os status" />
            </SelectTrigger>
            <SelectContent>
              <SelectItem value="all">Todos</SelectItem>
              <SelectItem value="ativo">Ativo</SelectItem>
              <SelectItem value="inativo">Inativo</SelectItem>
            </SelectContent>
          </Select>
        </template>

        <Button variant="outline" @click="applyFilters">
          Filtrar
        </Button>
        <Button variant="ghost" @click="clearFilters">
          Limpar
        </Button>
      </div>

      <div>
        <Link href="/entities/create">
          <Button>Criar Entidade</Button>
        </Link>
      </div>
    </div>

    <Table>
      <TableHeader>
        <TableRow>
          <TableHead>Nome</TableHead>
          <TableHead>Email</TableHead>
          <TableHead>Telefone</TableHead>
          <TableHead>VAT</TableHead>
          <TableHead>Endereço</TableHead>
          <TableHead>Status</TableHead>
          <TableHead>Criado em</TableHead>
          <TableHead></TableHead>
        </TableRow>

      </TableHeader>

      <TableBody>
        <TableRow v-for="entity in entities.data" :key="entity.id" class="cursor-pointer hover:bg-muted/50 transition" @click="router.get(router.get(`/entities/${entity.id}`))">
          <TableCell>{{ entity.name }}</TableCell>
          <TableCell>{{ entity.email }}</TableCell>
          <TableCell>{{ entity.phone }}</TableCell>
          <TableCell>{{ entity.vat }}</TableCell>
          <TableCell>{{ entity.address }}</TableCell>
          <TableCell>{{ entity.status }}</TableCell>
          <TableCell>{{
            new Date(entity.created_at).toLocaleDateString('pt-PT', {
              day: '2-digit',
              month: '2-digit',
              year: 'numeric'
            })
          }}</TableCell>
          <TableCell class="text-right">
            <Link :href="`/entities/${entity.id}/edit`">
              <Button variant="outline" size="sm">Editar</Button>
            </Link>
          </TableCell>
        </TableRow>
        <TableRow v-if="!entities.data.length">
          <TableCell colspan="5" class="text-center text-sm text-muted-foreground">
            Nenhuma entidade encontrada.
          </TableCell>
        </TableRow>
      </TableBody>
    </Table>
  </AppLayout>
</template>
