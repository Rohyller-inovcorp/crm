import { defineComponent, h } from 'vue'

import { cn } from '@/lib/utils'

const Card = defineComponent({
  name: 'Card',
  props: {
    size: { type: String, default: 'default' },
    class: { type: String, default: '' },
  },
  setup(props, { slots, attrs }) {
    return () =>
      h(
        'div',
        {
          ...attrs,
          'data-slot': 'card',
          'data-size': props.size,
          class: cn(
            'group/card flex flex-col gap-4 overflow-hidden rounded-xl bg-card py-4 text-sm text-card-foreground ring-1 ring-foreground/10 has-data-[slot=card-footer]:pb-0 has-[>img:first-child]:pt-0 data-[size=sm]:gap-3 data-[size=sm]:py-3 data-[size=sm]:has-data-[slot=card-footer]:pb-0 *:[img:first-child]:rounded-t-xl *:[img:last-child]:rounded-b-xl',
            props.class
          ),
        },
        slots.default ? slots.default() : undefined
      )
  },
})

const CardHeader = defineComponent({
  name: 'CardHeader',
  props: { class: { type: String, default: '' } },
  setup(props, { slots, attrs }) {
    return () =>
      h(
        'div',
        {
          ...attrs,
          'data-slot': 'card-header',
          class: cn(
            'group/card-header @container/card-header grid auto-rows-min items-start gap-1 rounded-t-xl px-4 group-data-[size=sm]/card:px-3 has-data-[slot=card-action]:grid-cols-[1fr_auto] has-data-[slot=card-description]:grid-rows-[auto_auto] [.border-b]:pb-4 group-data-[size=sm]/card:[.border-b]:pb-3',
            props.class
          ),
        },
        slots.default ? slots.default() : undefined
      )
  },
})

const CardTitle = defineComponent({
  name: 'CardTitle',
  props: { class: { type: String, default: '' } },
  setup(props, { slots, attrs }) {
    return () =>
      h(
        'div',
        {
          ...attrs,
          'data-slot': 'card-title',
          class: cn(
            'font-heading text-base leading-snug font-medium group-data-[size=sm]/card:text-sm',
            props.class
          ),
        },
        slots.default ? slots.default() : undefined
      )
  },
})

const CardDescription = defineComponent({
  name: 'CardDescription',
  props: { class: { type: String, default: '' } },
  setup(props, { slots, attrs }) {
    return () =>
      h(
        'div',
        {
          ...attrs,
          'data-slot': 'card-description',
          class: cn('text-sm text-muted-foreground', props.class),
        },
        slots.default ? slots.default() : undefined
      )
  },
})

const CardAction = defineComponent({
  name: 'CardAction',
  props: { class: { type: String, default: '' } },
  setup(props, { slots, attrs }) {
    return () =>
      h(
        'div',
        {
          ...attrs,
          'data-slot': 'card-action',
          class: cn('col-start-2 row-span-2 row-start-1 self-start justify-self-end', props.class),
        },
        slots.default ? slots.default() : undefined
      )
  },
})

const CardContent = defineComponent({
  name: 'CardContent',
  props: { class: { type: String, default: '' } },
  setup(props, { slots, attrs }) {
    return () =>
      h(
        'div',
        {
          ...attrs,
          'data-slot': 'card-content',
          class: cn('px-4 group-data-[size=sm]/card:px-3', props.class),
        },
        slots.default ? slots.default() : undefined
      )
  },
})

const CardFooter = defineComponent({
  name: 'CardFooter',
  props: { class: { type: String, default: '' } },
  setup(props, { slots, attrs }) {
    return () =>
      h(
        'div',
        {
          ...attrs,
          'data-slot': 'card-footer',
          class: cn('flex items-center rounded-b-xl border-t bg-muted/50 p-4 group-data-[size=sm]/card:p-3', props.class),
        },
        slots.default ? slots.default() : undefined
      )
  },
})

export {
  Card,
  CardHeader,
  CardFooter,
  CardTitle,
  CardAction,
  CardDescription,
  CardContent,
}
