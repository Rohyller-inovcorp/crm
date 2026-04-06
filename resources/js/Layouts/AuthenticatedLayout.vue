<script setup>
import { Link, usePage } from '@inertiajs/vue3'
import {ref, onMounted } from 'vue'
import { Button } from '@/Components/ui/button'
import { ScrollArea } from '@/Components/ui/scroll-area'
import { Separator } from '@/Components/ui/separator'
import { DropdownMenu, DropdownMenuTrigger, DropdownMenuContent, DropdownMenuItem } from '@/Components/ui/dropdown-menu'
import { Sheet, SheetTrigger, SheetContent } from '@/Components/ui/sheet'

const user = usePage().props.auth.user

const navItems = [
  { label: 'Entidades', href: '/entities' },
  { label: 'Pessoas', href: '/people' },
  { label: 'Produtos', href: '/products' },
  { label: 'Stats Produtos', href: '/product-stats' },
  { label: 'Automatizações', href: '/automations' },
  { label: 'Formularios', href: '/lead-forms' },
  { label: 'Chat', href: '/chat' },
  { label: 'Negocios', href: '/deals' },
  { label: 'Calendario', href: '/calendar' },
]
// ⭐ Função para ativar push notifications
async function subscribeToPush() {
  try {
    const registration = await navigator.serviceWorker.ready

    const subscription = await registration.pushManager.subscribe({
      userVisibleOnly: true,
      applicationServerKey: urlBase64ToUint8Array(import.meta.env.VITE_VAPID_PUBLIC_KEY),
    })

    await axios.post('/push/subscribe', subscription)

    pushEnabled.value = true
    // Revalida para garantir que o estado do SW ficou consistente
    void syncPushState()
    alert('Notificações push ativadas com sucesso!')
  } catch (error) {
    console.error('Erro ao ativar push:', error)
    alert('Não foi possível ativar notificações push.')
  }
}

function urlBase64ToUint8Array(base64String) {
  const padding = '='.repeat((4 - (base64String.length % 4)) % 4)
  const base64 = (base64String + padding)
    .replace(/-/g, '+')
    .replace(/_/g, '/')

  const rawData = window.atob(base64)
  const outputArray = new Uint8Array(rawData.length)

  for (let i = 0; i < rawData.length; ++i) {
    outputArray[i] = rawData.charCodeAt(i)
  }
  return outputArray
}

const pushEnabled = ref(false)
const pushSupported = ref(false)

async function syncPushState() {
  pushSupported.value =
    'serviceWorker' in navigator && 'PushManager' in window && 'Notification' in window

  if (!pushSupported.value) {
    pushEnabled.value = false
    return
  }

  if (Notification.permission !== 'granted') {
    pushEnabled.value = false
    return
  }

  try {
    const registration = await navigator.serviceWorker.ready
    const subscription = await registration.pushManager.getSubscription()
    pushEnabled.value = !!subscription
  } catch (error) {
    console.error('Erro ao validar push:', error)
    pushEnabled.value = false
  }
}

onMounted(async () => {
  await syncPushState()
})

</script>

<template>
  <div class="flex h-screen bg-muted">
    <!-- Sidebar desktop -->
    <aside class="hidden md:flex w-64 border-r bg-background flex-col">
      <div class="h-14 flex items-center px-4 font-semibold text-lg">
        CRM
      </div>
      <Separator />
      <ScrollArea class="flex-1 px-2 py-3">
        <nav class="space-y-1">
          <Link
            v-for="item in navItems"
            :key="item.href"
            :href="item.href"
            class="flex items-center px-3 py-2 rounded-md text-sm hover:bg-accent hover:text-accent-foreground"
          >
            {{ item.label }}
          </Link>
        </nav>
      </ScrollArea>
    </aside>

    <!-- Main -->
    <main class="flex-1 flex flex-col">
      <!-- Topbar -->
      <header class="h-14 border-b bg-background flex items-center justify-between px-4">
        <!-- Mobile menu -->
        <Sheet>
          <SheetTrigger as-child class="md:hidden">
            <Button variant="ghost" size="sm">
              Menu
            </Button>
          </SheetTrigger>
          <SheetContent side="left" class="p-0 w-64">
            <div class="h-14 flex items-center px-4 font-semibold text-lg">
              CRM
            </div>
            <Separator />
            <ScrollArea class="flex-1 px-2 py-3">
              <nav class="space-y-1">
                <Link
                  v-for="item in navItems"
                  :key="item.href"
                  :href="item.href"
                  class="flex items-center px-3 py-2 rounded-md text-sm hover:bg-accent hover:text-accent-foreground"
                >
                  {{ item.label }}
                </Link>
              </nav>
            </ScrollArea>
          </SheetContent>
        </Sheet>

        <div class="font-semibold text-lg truncate">
          <slot name="title" />
        </div>
        
        <!-- Mostrar botão apenas se NÃO estiver ativado -->
  <Button
    v-if="pushSupported && !pushEnabled"
    @click="subscribeToPush"
    class="bg-emerald-600 text-white"
  >
    Ativar notificações push
  </Button>

  <!-- Mostrar estado ativado -->
  <span
    v-else-if="pushSupported && pushEnabled"
    class="text-emerald-600 font-medium flex items-center gap-1"
  >
    ✔ Notificações ativadas
  </span>
        <DropdownMenu>
          <DropdownMenuTrigger as-child>
            <Button variant="outline" size="sm">
              {{ user?.name ?? 'Utilizador' }}
            </Button>
          </DropdownMenuTrigger>
          <DropdownMenuContent align="end">
            <DropdownMenuItem as-child>
              <Link href="/profile">Perfil</Link>
            </DropdownMenuItem>
            <DropdownMenuItem as-child>
              <Link href="/logout" method="post" as="button">
                Sair
              </Link>
            </DropdownMenuItem>
          </DropdownMenuContent>
        </DropdownMenu>
      </header>

      <!-- Content -->
      <div class="flex-1 overflow-y-auto p-6">
        <slot />
      </div>
    </main>
  </div>
</template>
