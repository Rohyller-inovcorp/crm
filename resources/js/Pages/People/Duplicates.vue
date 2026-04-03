<script setup>
import AppLayout from '@/Layouts/AuthenticatedLayout.vue'
import { router } from '@inertiajs/vue3'
import { Button } from '@/Components/ui/button'

const props = defineProps({
  groups: Object
})

function merge(primary, duplicate) {
  router.post(`/people/${primary}/merge/${duplicate}`)
}
</script>

<template>
  <AppLayout title="Duplicados">
    <div class="max-w-4xl mx-auto py-8">

      <h1 class="text-2xl font-bold mb-6">Possíveis duplicados</h1>

      <div v-if="Object.keys(groups).length === 0" class="text-muted-foreground">
        Nenhum duplicado encontrado.
      </div>

      <div v-for="(group, key) in groups" :key="key" class="border rounded-lg p-4 mb-6">
        <h2 class="font-semibold mb-3">Grupo: {{ key }}</h2>

        <table class="w-full text-sm">
          <thead>
            <tr class="text-left border-b">
              <th class="py-2">Nome</th>
              <th>Email</th>
              <th>Telefone</th>
              <th></th>
            </tr>
          </thead>

          <tbody>
            <tr v-for="person in group" :key="person.id" class="border-b">
              <td class="py-2">{{ person.name }}</td>
              <td>{{ person.email }}</td>
              <td>{{ person.phone }}</td>
              <td class="text-right">
                <Button
                  variant="outline"
                  size="sm"
                  @click="merge(group[0].id, person.id)"
                  v-if="person.id !== group[0].id"
                >
                  Merge com {{ group[0].name }}
                </Button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

    </div>
  </AppLayout>
</template>
