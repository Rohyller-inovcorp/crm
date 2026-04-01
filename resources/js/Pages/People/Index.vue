<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import { Link } from '@inertiajs/vue3'

// ShadcnVue
import { Button } from '@/Components/ui/button'
import { Table, TableHeader, TableRow, TableHead, TableBody, TableCell } from '@/Components/ui/table'

defineProps({
  people: Array
})
</script>

<template>
  <AppLayout>
    <template #title>Pessoas</template>

    <div class="flex justify-end mb-4">
      <Link href="/people/create">
        <Button>Criar Pessoa</Button>
      </Link>
    </div>

    <Table>
      <TableHeader>
        <TableRow>
          <TableHead>Nome</TableHead>
          <TableHead>Email</TableHead>
          <TableHead>Telefone</TableHead>
          <TableHead>Entidade</TableHead>
          <TableHead></TableHead>
        </TableRow>
      </TableHeader>

      <TableBody>
        <TableRow v-for="person in people" :key="person.id">
          <TableCell>{{ person.name }}</TableCell>
          <TableCell>{{ person.email }}</TableCell>
          <TableCell>{{ person.phone }}</TableCell>
          <TableCell>{{ person.entity?.name }}</TableCell>

          <TableCell class="text-right">
            <Link :href="`/people/${person.id}/edit`">
              <Button variant="outline" size="sm">Editar</Button>
            </Link>
          </TableCell>
        </TableRow>
      </TableBody>
    </Table>
  </AppLayout>
</template>
