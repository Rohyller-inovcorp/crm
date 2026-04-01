import { defineComponent, h } from 'vue'
import {
  TabsRoot,
  TabsList as TabsListPrimitive,
  TabsTrigger as TabsTriggerPrimitive,
  TabsContent as TabsContentPrimitive,
} from 'radix-vue'

import { cn } from '@/lib/utils'

const Tabs = defineComponent({
  name: 'Tabs',
  setup(_, { slots, attrs }) {
    return () => h(TabsRoot, { ...attrs }, slots)
  },
})

const TabsList = defineComponent({
  name: 'TabsList',
  props: { class: { type: String, default: '' } },
  setup(props, { slots, attrs }) {
    return () =>
      h(
        TabsListPrimitive,
        {
          ...attrs,
          class: cn(
            'inline-flex h-9 items-center justify-center rounded-lg bg-muted p-1 text-muted-foreground',
            props.class
          ),
        },
        slots
      )
  },
})

const TabsTrigger = defineComponent({
  name: 'TabsTrigger',
  props: { class: { type: String, default: '' } },
  setup(props, { slots, attrs }) {
    return () =>
      h(
        TabsTriggerPrimitive,
        {
          ...attrs,
          class: cn(
            'inline-flex items-center justify-center whitespace-nowrap rounded-md px-3 py-1.5 text-sm font-medium transition-all focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 data-[state=active]:bg-background data-[state=active]:text-foreground data-[state=active]:shadow',
            props.class
          ),
        },
        slots
      )
  },
})

const TabsContent = defineComponent({
  name: 'TabsContent',
  props: { class: { type: String, default: '' } },
  setup(props, { slots, attrs }) {
    return () =>
      h(
        TabsContentPrimitive,
        {
          ...attrs,
          class: cn(
            'mt-2 ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2',
            props.class
          ),
        },
        slots
      )
  },
})

export { Tabs, TabsList, TabsTrigger, TabsContent }
