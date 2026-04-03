<script setup>
import AppLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Link, useForm } from '@inertiajs/vue3'
import { router } from '@inertiajs/vue3'

// ShadcnVue
import { Button } from '@/Components/ui/button'
import { Input } from '@/Components/ui/input'
import { Select, SelectTrigger, SelectValue, SelectContent, SelectItem } from '@/Components/ui/select'
import { Table, TableHeader, TableRow, TableHead, TableBody, TableCell } from '@/Components/ui/table'

const props = defineProps({
  people: Object,
  filters: Object,
})

const filterForm = useForm({
  search: props.filters?.search || '',
  entity: props.filters?.entity || null,
})

function applyFilters() {
  filterForm.get(route('people.index'), {
    preserveState: true,
    preserveScroll: true,
  })
}

function clearFilters() {
  filterForm.search = ''
  filterForm.entity = null
  applyFilters()
}
</script>

<template>
  <AppLayout>
    <template #title>Pessoas</template>

    <div class="flex justify-between items-center mb-4 gap-4">
      <div class="flex gap-2">
        <Input
          :value="filterForm.search"
          @input="filterForm.search = $event.target.value"
          placeholder="Buscar"
        />

        <Button variant="outline" @click="applyFilters">Filtrar</Button>
        <Button variant="ghost" @click="clearFilters">Limpar</Button>
      </div>

      <div>
        <Link href="/people/create">
          <Button>Criar Pessoa</Button>
        </Link>
        <Link href="/people/duplicates">
  <Button variant="secondary">Duplicados</Button>
</Link>

      </div>
    </div>

    <Table>
      <TableHeader>
        <TableRow>
          <TableHead>Nome</TableHead>
          <TableHead>Email</TableHead>
          <TableHead>Telefone</TableHead>
          <TableHead>Cargo</TableHead>
          <TableHead>Entidade</TableHead>
          <TableHead></TableHead>
        </TableRow>
      </TableHeader>

      <TableBody>
        <TableRow v-for="person in people.data" :key="person.id" class="cursor-pointer hover:bg-muted/50 transition"
  @click="router.get(`/people/${person.id}`)">
          <TableCell>{{ person.name }}</TableCell>
          <TableCell>{{ person.email }}</TableCell>
          <TableCell>{{ person.phone }}</TableCell>
          <TableCell>{{ person.position }}</TableCell>
          <TableCell>{{ person.entity?.name }}</TableCell>

          <TableCell class="text-right">
            <Link :href="`/people/${person.id}/edit`" @click.stop>
              <Button variant="outline" size="sm">Editar</Button>
            </Link>
          </TableCell>
        </TableRow>

        <TableRow v-if="!people.data?.length">
          <TableCell colspan="6" class="text-center text-sm text-muted-foreground">
            Nenhuma pessoa encontrada.
          </TableCell>
        </TableRow>
      </TableBody>
    </Table>
  </AppLayout>
</template>