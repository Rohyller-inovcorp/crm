<script setup>
import AppLayout from '@/Layouts/AuthenticatedLayout.vue'
import { ref, onMounted, computed } from 'vue'
import Timeline from '@/Components/TimeLine.vue'
import { Tabs, TabsList, TabsTrigger, TabsContent } from '@/Components/ui/tabs'
import { useForm } from '@inertiajs/vue3'

// ShadcnVue
import { Button } from '@/Components/ui/button'
import { Input } from '@/Components/ui/input'
import { Label } from '@/Components/ui/label'
import SendProposalModal from './Partials/SendProposalModal.vue'

const props = defineProps({
  deal: Object
})

const logs = ref([])
const sendModalOpen = ref(false)
const dealData = computed(() => props.deal?.data ?? props.deal ?? {})

async function loadLogs() {
  const res = await fetch(`/activity/deal/${dealData.value.id}`, {
    headers: {
      'Accept': 'application/json',
      'X-Requested-With': 'XMLHttpRequest'
    }
  })
  const json = await res.json()
  logs.value = Array.isArray(json) ? json : (json.data ?? [])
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
  proposalForm.post(route('deals.proposal.upload', { deal: dealData.value.id }), {
    onSuccess: () => {
      alert('Proposta carregada com sucesso.')
    }
  })
}
</script>

<template>
  <AppLayout>
    <template #title>
      <div class="flex items-center justify-between w-full">
        <span class="truncate pe-4">{{ dealData.title }}</span>
        <a :href="`/deals/${dealData.id}/edit`">
          <Button variant="outline" size="sm">Editar</Button>
        </a>
      </div>
    </template>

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
            <div v-if="dealData.proposal_path" class="mt-3 space-y-2">
              <p class="text-sm text-muted-foreground mb-1">
                Proposta atual:
              </p>
              <a
                :href="`/deals/${dealData.id}/proposal/download`"
                class="text-blue-600 underline text-sm"
              >
                Ver proposta
              </a>

              <div>
                <Button class="bg-emerald-600 text-white" @click="sendModalOpen = true">
                  Enviar proposta ao cliente
                </Button>
              </div>
            </div>
          </div>
        </div>
      </TabsContent>

      <TabsContent value="history">
        <Timeline :logs="logs" />
      </TabsContent>
    </Tabs>
  </AppLayout>

  <SendProposalModal
    :open="sendModalOpen"
    :deal="dealData"
    @sent="loadLogs"
    @close="sendModalOpen = false"
  />
</template>
