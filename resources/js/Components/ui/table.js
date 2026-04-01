import { defineComponent, h } from 'vue'

import { cn } from '@/lib/utils'

const Table = defineComponent({
  name: 'Table',
  props: { class: { type: String, default: '' } },
  setup(props, { slots, attrs }) {
    return () =>
      h('div', { 'data-slot': 'table-container', class: 'relative w-full overflow-x-auto' }, [
        h(
          'table',
          {
            ...attrs,
            'data-slot': 'table',
            class: cn('w-full caption-bottom text-sm', props.class),
          },
          slots.default ? slots.default() : undefined
        ),
      ])
  },
})

const TableHeader = defineComponent({
  name: 'TableHeader',
  props: { class: { type: String, default: '' } },
  setup(props, { slots, attrs }) {
    return () =>
      h(
        'thead',
        {
          ...attrs,
          'data-slot': 'table-header',
          class: cn('[&_tr]:border-b', props.class),
        },
        slots.default ? slots.default() : undefined
      )
  },
})

const TableBody = defineComponent({
  name: 'TableBody',
  props: { class: { type: String, default: '' } },
  setup(props, { slots, attrs }) {
    return () =>
      h(
        'tbody',
        {
          ...attrs,
          'data-slot': 'table-body',
          class: cn('[&_tr:last-child]:border-0', props.class),
        },
        slots.default ? slots.default() : undefined
      )
  },
})

const TableFooter = defineComponent({
  name: 'TableFooter',
  props: { class: { type: String, default: '' } },
  setup(props, { slots, attrs }) {
    return () =>
      h(
        'tfoot',
        {
          ...attrs,
          'data-slot': 'table-footer',
          class: cn('border-t bg-muted/50 font-medium [&>tr]:last:border-b-0', props.class),
        },
        slots.default ? slots.default() : undefined
      )
  },
})

const TableRow = defineComponent({
  name: 'TableRow',
  props: { class: { type: String, default: '' } },
  setup(props, { slots, attrs }) {
    return () =>
      h(
        'tr',
        {
          ...attrs,
          'data-slot': 'table-row',
          class: cn('border-b transition-colors hover:bg-muted/50 data-[state=selected]:bg-muted', props.class),
        },
        slots.default ? slots.default() : undefined
      )
  },
})

const TableHead = defineComponent({
  name: 'TableHead',
  props: { class: { type: String, default: '' } },
  setup(props, { slots, attrs }) {
    return () =>
      h(
        'th',
        {
          ...attrs,
          'data-slot': 'table-head',
          class: cn(
            'h-10 px-2 text-left align-middle font-medium whitespace-nowrap text-foreground [&:has([role=checkbox])]:pr-0',
            props.class
          ),
        },
        slots.default ? slots.default() : undefined
      )
  },
})

const TableCell = defineComponent({
  name: 'TableCell',
  props: { class: { type: String, default: '' } },
  setup(props, { slots, attrs }) {
    return () =>
      h(
        'td',
        {
          ...attrs,
          'data-slot': 'table-cell',
          class: cn('p-2 align-middle whitespace-nowrap [&:has([role=checkbox])]:pr-0', props.class),
        },
        slots.default ? slots.default() : undefined
      )
  },
})

const TableCaption = defineComponent({
  name: 'TableCaption',
  props: { class: { type: String, default: '' } },
  setup(props, { slots, attrs }) {
    return () =>
      h(
        'caption',
        {
          ...attrs,
          'data-slot': 'table-caption',
          class: cn('mt-4 text-sm text-muted-foreground', props.class),
        },
        slots.default ? slots.default() : undefined
      )
  },
})

export {
  Table,
  TableHeader,
  TableBody,
  TableFooter,
  TableHead,
  TableRow,
  TableCell,
  TableCaption,
}
