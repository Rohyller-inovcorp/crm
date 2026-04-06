<script setup>
import AppLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Link } from '@inertiajs/vue3'
import { Button } from '@/Components/ui/button'
import { Card, CardHeader, CardTitle, CardContent } from '@/Components/ui/card'

const props = defineProps({
  forms: Array,
})
</script>

<template>
  <AppLayout>
    <template #title>Formularios Publicos</template>

    <div class="flex justify-end mb-4">
      <Link href="/lead-forms/create">
        <Button>Novo formulario</Button>
      </Link>
    </div>

    <div class="grid gap-4">
      <Card v-for="form in forms" :key="form.id">
        <CardHeader class="flex flex-row items-center justify-between">
          <div>
            <CardTitle class="text-base">{{ form.name }}</CardTitle>
            <p class="text-sm text-muted-foreground">Token: {{ form.token }}</p>
          </div>
          <div class="text-sm">
            <span v-if="form.active" class="text-emerald-600">Ativo</span>
            <span v-else class="text-red-600">Inativo</span>
          </div>
        </CardHeader>
        <CardContent class="flex items-center justify-between">
          <div class="text-sm text-muted-foreground">
            Submissoes: {{ form.submissions_count ?? 0 }}
          </div>
          <Link :href="`/lead-forms/${form.id}`">
            <Button variant="outline" size="sm">Abrir</Button>
          </Link>
        </CardContent>
      </Card>
    </div>
  </AppLayout>
</template>
