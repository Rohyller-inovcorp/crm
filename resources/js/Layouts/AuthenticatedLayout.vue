<script setup>
import { Link, usePage } from '@inertiajs/vue3'

import { Button } from '@/Components/ui/button'
import { ScrollArea } from '@/Components/ui/scroll-area'
import { Separator } from '@/Components/ui/separator'
import { DropdownMenu, DropdownMenuTrigger, DropdownMenuContent, DropdownMenuItem } from '@/Components/ui/dropdown-menu'
import { Sheet, SheetTrigger, SheetContent } from '@/Components/ui/sheet'

const user = usePage().props.auth.user

const navItems = [
  { label: 'Entidades', href: '/entities' },
  { label: 'Pessoas', href: '/people' },
  { label: 'Negocios', href: '/deals' },
  { label: 'Calendario', href: '/calendar' },
]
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
