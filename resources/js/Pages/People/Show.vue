<script setup>
import AppLayout from '@/Layouts/AuthenticatedLayout.vue'
import { ref, onMounted } from 'vue'
import Timeline from '@/Components/TimeLine.vue'

// ShadcnVue
import { Tabs, TabsList, TabsTrigger, TabsContent } from '@/Components/ui/tabs'

const props = defineProps({
  person: Object
})

const logs = ref([])

async function loadLogs() {
  const res = await fetch(`/api/activity/person/${props.person.id}`)
  logs.value = await res.json()
}

onMounted(loadLogs)
</script>

<template>
  <AppLayout>
    <template #title>{{ props.person.name }}</template>

    <Tabs default-value="details" class="w-full">
      <TabsList>
        <TabsTrigger value="details">Detalhes</TabsTrigger>
        <TabsTrigger value="history">Histórico</TabsTrigger>
      </TabsList>

      <TabsContent value="details">
        <!-- Aqui ficam os detalhes da pessoa -->
        <div class="p-4">
          <p><strong>Email:</strong> {{ props.person.email }}</p>
          <p><strong>Telefone:</strong> {{ props.person.phone }}</p>
          <p><strong>Cargo:</strong> {{ props.person.position }}</p>
        </div>
      </TabsContent>

      <TabsContent value="history">
        <div class="p-4">
          <Timeline :logs="logs" />
        </div>
      </TabsContent>
    </Tabs>
  </AppLayout>
</template>
