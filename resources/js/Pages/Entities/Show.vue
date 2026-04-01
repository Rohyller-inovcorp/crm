<script setup>
import AppLayout from '@/Layouts/AuthenticatedLayout.vue'
import { ref, onMounted } from 'vue'
import Timeline from '@/Components/TimeLine.vue'
import { Tabs, TabsList, TabsTrigger, TabsContent } from '@/Components/ui/tabs'

const props = defineProps({
  entity: Object
})

const logs = ref([])

async function loadLogs() {
  const res = await fetch(`/api/activity/entity/${props.entity.id}`)
  logs.value = await res.json()
}

onMounted(loadLogs)
</script>

<template>
  <AppLayout>
    <template #title>{{ props.entity.name }}</template>

    <Tabs default-value="details">
      <TabsList>
        <TabsTrigger value="details">Detalhes</TabsTrigger>
        <TabsTrigger value="history">Histórico</TabsTrigger>
      </TabsList>

      <TabsContent value="details">
        <!-- Detalhes da entidade -->
      </TabsContent>

      <TabsContent value="history">
        <Timeline :logs="logs" />
      </TabsContent>
    </Tabs>
  </AppLayout>
</template>
