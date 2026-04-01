import { defineComponent, h } from 'vue'
import {
  SelectRoot,
  SelectTrigger as SelectTriggerPrimitive,
  SelectContent as SelectContentPrimitive,
  SelectGroup as SelectGroupPrimitive,
  SelectLabel as SelectLabelPrimitive,
  SelectItem as SelectItemPrimitive,
  SelectItemIndicator,
  SelectItemText,
  SelectSeparator as SelectSeparatorPrimitive,
  SelectScrollUpButton as SelectScrollUpButtonPrimitive,
  SelectScrollDownButton as SelectScrollDownButtonPrimitive,
  SelectValue as SelectValuePrimitive,
  SelectViewport,
  SelectIcon,
  SelectPortal,
} from 'radix-vue'
import { Check, ChevronDown, ChevronUp } from 'lucide-vue-next'

import { cn } from '@/lib/utils'

const Select = defineComponent({
  name: 'Select',
  setup(_, { slots, attrs }) {
    return () => h(SelectRoot, { ...attrs, 'data-slot': 'select' }, slots)
  },
})

const SelectGroup = defineComponent({
  name: 'SelectGroup',
  props: { class: { type: String, default: '' } },
  setup(props, { slots, attrs }) {
    return () =>
      h(
        SelectGroupPrimitive,
        {
          ...attrs,
          'data-slot': 'select-group',
          class: cn('scroll-my-1 p-1', props.class),
        },
        slots
      )
  },
})

const SelectValue = defineComponent({
  name: 'SelectValue',
  setup(_, { slots, attrs }) {
    return () => h(SelectValuePrimitive, { ...attrs, 'data-slot': 'select-value' }, slots)
  },
})

const SelectTrigger = defineComponent({
  name: 'SelectTrigger',
  props: {
    class: { type: String, default: '' },
    size: { type: String, default: 'default' },
  },
  setup(props, { slots, attrs }) {
    return () =>
      h(
        SelectTriggerPrimitive,
        {
          ...attrs,
          'data-slot': 'select-trigger',
          'data-size': props.size,
          class: cn(
            `flex w-fit items-center justify-between gap-1.5 rounded-lg border border-input bg-transparent py-2 pr-2 pl-2.5 text-sm whitespace-nowrap transition-colors outline-none select-none focus-visible:border-ring focus-visible:ring-3 focus-visible:ring-ring/50 disabled:cursor-not-allowed disabled:opacity-50 aria-invalid:border-destructive aria-invalid:ring-3 aria-invalid:ring-destructive/20 data-placeholder:text-muted-foreground data-[size=default]:h-8 data-[size=sm]:h-7 data-[size=sm]:rounded-[min(var(--radius-md),10px)] *:data-[slot=select-value]:line-clamp-1 *:data-[slot=select-value]:flex *:data-[slot=select-value]:items-center *:data-[slot=select-value]:gap-1.5 dark:bg-input/30 dark:hover:bg-input/50 dark:aria-invalid:border-destructive/50 dark:aria-invalid:ring-destructive/40 [&_svg]:pointer-events-none [&_svg]:shrink-0 [&_svg:not([class*='size-'])]:size-4`,
            props.class
          ),
        },
        {
          default: () => [
            slots.default ? slots.default() : undefined,
            h(SelectIcon, { asChild: true }, {
              default: () => h(ChevronDown, { class: 'pointer-events-none size-4 text-muted-foreground' }),
            }),
          ],
        }
      )
  },
})

const SelectContent = defineComponent({
  name: 'SelectContent',
  props: {
    class: { type: String, default: '' },
    position: { type: String, default: 'item-aligned' },
    align: { type: String, default: 'center' },
  },
  setup(props, { slots, attrs }) {
    return () =>
      h(SelectPortal, null, {
        default: () =>
          h(
            SelectContentPrimitive,
            {
              ...attrs,
              position: props.position,
              align: props.align,
              'data-slot': 'select-content',
              'data-align-trigger': props.position === 'item-aligned' ? '' : undefined,
              class: cn(
                'relative z-50 max-h-(--radix-select-content-available-height) min-w-36 origin-(--radix-select-content-transform-origin) overflow-x-hidden overflow-y-auto rounded-lg bg-popover text-popover-foreground shadow-md ring-1 ring-foreground/10 duration-100 data-[align-trigger=true]:animate-none data-[side=bottom]:slide-in-from-top-2 data-[side=left]:slide-in-from-right-2 data-[side=right]:slide-in-from-left-2 data-[side=top]:slide-in-from-bottom-2 data-open:animate-in data-open:fade-in-0 data-open:zoom-in-95 data-closed:animate-out data-closed:fade-out-0 data-closed:zoom-out-95',
                props.position === 'popper'
                  ? 'data-[side=bottom]:translate-y-1 data-[side=left]:-translate-x-1 data-[side=right]:translate-x-1 data-[side=top]:-translate-y-1'
                  : '',
                props.class
              ),
            },
            {
              default: () => [
                h(SelectScrollUpButton),
                h(
                  SelectViewport,
                  {
                    'data-position': props.position,
                    class:
                      'data-[position=popper]:h-(--radix-select-trigger-height) data-[position=popper]:w-full data-[position=popper]:min-w-(--radix-select-trigger-width)',
                  },
                  slots.default ? slots.default() : undefined
                ),
                h(SelectScrollDownButton),
              ],
            }
          ),
      })
  },
})

const SelectLabel = defineComponent({
  name: 'SelectLabel',
  props: { class: { type: String, default: '' } },
  setup(props, { slots, attrs }) {
    return () =>
      h(
        SelectLabelPrimitive,
        {
          ...attrs,
          'data-slot': 'select-label',
          class: cn('px-1.5 py-1 text-xs text-muted-foreground', props.class),
        },
        slots
      )
  },
})

const SelectItem = defineComponent({
  name: 'SelectItem',
  props: { class: { type: String, default: '' } },
  setup(props, { slots, attrs }) {
    return () =>
      h(
        SelectItemPrimitive,
        {
          ...attrs,
          'data-slot': 'select-item',
          class: cn(
            `relative flex w-full cursor-default items-center gap-1.5 rounded-md py-1 pr-8 pl-1.5 text-sm outline-hidden select-none focus:bg-accent focus:text-accent-foreground not-data-[variant=destructive]:focus:**:text-accent-foreground data-disabled:pointer-events-none data-disabled:opacity-50 [&_svg]:pointer-events-none [&_svg]:shrink-0 [&_svg:not([class*='size-'])]:size-4 *:[span]:last:flex *:[span]:last:items-center *:[span]:last:gap-2`,
            props.class
          ),
        },
        {
          default: () => [
            h(
              'span',
              { class: 'pointer-events-none absolute right-2 flex size-4 items-center justify-center' },
              h(SelectItemIndicator, null, {
                default: () => h(Check, { class: 'pointer-events-none size-4' }),
              })
            ),
            h(SelectItemText, null, slots.default ? slots.default() : undefined),
          ],
        }
      )
  },
})

const SelectSeparator = defineComponent({
  name: 'SelectSeparator',
  props: { class: { type: String, default: '' } },
  setup(props, { attrs }) {
    return () =>
      h(SelectSeparatorPrimitive, {
        ...attrs,
        'data-slot': 'select-separator',
        class: cn('pointer-events-none -mx-1 my-1 h-px bg-border', props.class),
      })
  },
})

const SelectScrollUpButton = defineComponent({
  name: 'SelectScrollUpButton',
  props: { class: { type: String, default: '' } },
  setup(props, { slots, attrs }) {
    return () =>
      h(
        SelectScrollUpButtonPrimitive,
        {
          ...attrs,
          'data-slot': 'select-scroll-up-button',
          class: cn(
            `z-10 flex cursor-default items-center justify-center bg-popover py-1 [&_svg:not([class*='size-'])]:size-4`,
            props.class
          ),
        },
        slots.default ? slots.default() : h(ChevronUp)
      )
  },
})

const SelectScrollDownButton = defineComponent({
  name: 'SelectScrollDownButton',
  props: { class: { type: String, default: '' } },
  setup(props, { slots, attrs }) {
    return () =>
      h(
        SelectScrollDownButtonPrimitive,
        {
          ...attrs,
          'data-slot': 'select-scroll-down-button',
          class: cn(
            `z-10 flex cursor-default items-center justify-center bg-popover py-1 [&_svg:not([class*='size-'])]:size-4`,
            props.class
          ),
        },
        slots.default ? slots.default() : h(ChevronDown)
      )
  },
})

export {
  Select,
  SelectContent,
  SelectGroup,
  SelectItem,
  SelectLabel,
  SelectScrollDownButton,
  SelectScrollUpButton,
  SelectSeparator,
  SelectTrigger,
  SelectValue,
}
