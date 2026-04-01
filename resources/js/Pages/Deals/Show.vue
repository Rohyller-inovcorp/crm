<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import { ref, onMounted } from 'vue'
import Timeline from '@/Components/TimeLine.vue'
import { Tabs, TabsList, TabsTrigger, TabsContent } from '@/Components/ui/tabs'
import { useForm } from '@inertiajs/vue3'

// ShadcnVue
import { Button } from '@/Components/ui/button'
import { Input } from '@/Components/ui/input'
import { Label } from '@/Components/ui/label'

const props = defineProps({
  deal: Object
})

const logs = ref([])

async function loadLogs() {
  const res = await fetch(`/api/activity/deal/${props.deal.id}`)
  logs.value = await res.json()
}

onMounted(loadLogs)

// 🔹 Form para upload da proposta
const proposalForm = useForm({
  proposal: null
})

function handleFileChange(event) {
  proposalForm.proposal = event.target.files[0]
}

function uploadProposal() {
  proposalForm.post(route('deals.proposal.upload', props.deal.id))
}
</script>

<template>
  <AppLayout>
    <template #title>{{ props.deal.title }}</template>

    <Tabs default-value="details">
      <TabsList>
        <TabsTrigger value="details">Detalhes</TabsTrigger>
        <TabsTrigger value="history">Histórico</TabsTrigger>
      </TabsList>

      <TabsContent value="details">
        <div class="p-4 space-y-6">
          <!-- Aquí irían otros detalles del negocio -->

          <!-- 🔹 Bloque: Upload de Proposta -->
          <div class="border rounded-lg p-4 space-y-3">
            <h2 class="font-semibold text-lg">Proposta</h2>

            <form @submit.prevent="uploadProposal" class="space-y-3">
              <div>
                <Label for="proposal">Carregar ficheiro</Label>
                <Input
                  id="proposal"
                  type="file"
                  @change="handleFileChange"
                />
              </div>

              <Button :disabled="proposalForm.processing">
                Enviar ficheiro
              </Button>
            </form>

            <!-- Mostrar link se já existir proposta -->
            <div v-if="props.deal.proposal_path" class="mt-3">
              <p class="text-sm text-muted-foreground mb-1">
                Proposta atual:
              </p>
              <a
                :href="`/storage/${props.deal.proposal_path}`"
                target="_blank"
                class="text-blue-600 underline text-sm"
              >
                Ver proposta
              </a>
            </div>
          </div>
        </div>
      </TabsContent>

      <TabsContent value="history">
        <Timeline :logs="logs" />
      </TabsContent>
    </Tabs>
  </AppLayout>
</template>
