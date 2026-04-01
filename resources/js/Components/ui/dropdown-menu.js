import { defineComponent, h } from 'vue'
import {
  DropdownMenuRoot,
  DropdownMenuTrigger as DropdownMenuTriggerPrimitive,
  DropdownMenuPortal,
  DropdownMenuContent as DropdownMenuContentPrimitive,
  DropdownMenuItem as DropdownMenuItemPrimitive,
  DropdownMenuGroup as DropdownMenuGroupPrimitive,
  DropdownMenuSeparator as DropdownMenuSeparatorPrimitive,
  DropdownMenuCheckboxItem as DropdownMenuCheckboxItemPrimitive,
  DropdownMenuItemIndicator,
  DropdownMenuLabel as DropdownMenuLabelPrimitive,
  DropdownMenuRadioGroup as DropdownMenuRadioGroupPrimitive,
  DropdownMenuRadioItem as DropdownMenuRadioItemPrimitive,
  DropdownMenuSub as DropdownMenuSubPrimitive,
  DropdownMenuSubContent as DropdownMenuSubContentPrimitive,
  DropdownMenuSubTrigger as DropdownMenuSubTriggerPrimitive,
} from 'radix-vue'
import { Check, ChevronRight } from 'lucide-vue-next'

import { cn } from '@/lib/utils'

const DropdownMenu = defineComponent({
  name: 'DropdownMenu',
  setup(_, { slots, attrs }) {
    return () => h(DropdownMenuRoot, { ...attrs, 'data-slot': 'dropdown-menu' }, slots)
  },
})

const DropdownMenuPortalWrapper = defineComponent({
  name: 'DropdownMenuPortal',
  setup(_, { slots, attrs }) {
    return () => h(DropdownMenuPortal, { ...attrs, 'data-slot': 'dropdown-menu-portal' }, slots)
  },
})

const DropdownMenuTrigger = defineComponent({
  name: 'DropdownMenuTrigger',
  setup(_, { slots, attrs }) {
    return () => h(DropdownMenuTriggerPrimitive, { ...attrs, 'data-slot': 'dropdown-menu-trigger' }, slots)
  },
})

const DropdownMenuContent = defineComponent({
  name: 'DropdownMenuContent',
  props: {
    class: { type: String, default: '' },
    align: { type: String, default: 'start' },
    sideOffset: { type: Number, default: 4 },
  },
  setup(props, { slots, attrs }) {
    return () =>
      h(DropdownMenuPortal, null, {
        default: () =>
          h(
            DropdownMenuContentPrimitive,
            {
              ...attrs,
              align: props.align,
              sideOffset: props.sideOffset,
              'data-slot': 'dropdown-menu-content',
              class: cn(
                'z-50 max-h-(--radix-dropdown-menu-content-available-height) w-(--radix-dropdown-menu-trigger-width) min-w-32 origin-(--radix-dropdown-menu-content-transform-origin) overflow-x-hidden overflow-y-auto rounded-lg bg-popover p-1 text-popover-foreground shadow-md ring-1 ring-foreground/10 duration-100 data-[side=bottom]:slide-in-from-top-2 data-[side=left]:slide-in-from-right-2 data-[side=right]:slide-in-from-left-2 data-[side=top]:slide-in-from-bottom-2 data-[state=closed]:overflow-hidden data-open:animate-in data-open:fade-in-0 data-open:zoom-in-95 data-closed:animate-out data-closed:fade-out-0 data-closed:zoom-out-95',
                props.class
              ),
            },
            slots
          ),
      })
  },
})

const DropdownMenuGroup = defineComponent({
  name: 'DropdownMenuGroup',
  setup(_, { slots, attrs }) {
    return () => h(DropdownMenuGroupPrimitive, { ...attrs, 'data-slot': 'dropdown-menu-group' }, slots)
  },
})

const DropdownMenuItem = defineComponent({
  name: 'DropdownMenuItem',
  props: {
    class: { type: String, default: '' },
    inset: { type: Boolean, default: false },
    variant: { type: String, default: 'default' },
  },
  setup(props, { slots, attrs }) {
    return () =>
      h(
        DropdownMenuItemPrimitive,
        {
          ...attrs,
          'data-slot': 'dropdown-menu-item',
          'data-inset': props.inset ? '' : undefined,
          'data-variant': props.variant,
          class: cn(
            `group/dropdown-menu-item relative flex cursor-default items-center gap-1.5 rounded-md px-1.5 py-1 text-sm outline-hidden select-none focus:bg-accent focus:text-accent-foreground not-data-[variant=destructive]:focus:**:text-accent-foreground data-inset:pl-7 data-[variant=destructive]:text-destructive data-[variant=destructive]:focus:bg-destructive/10 data-[variant=destructive]:focus:text-destructive dark:data-[variant=destructive]:focus:bg-destructive/20 data-disabled:pointer-events-none data-disabled:opacity-50 [&_svg]:pointer-events-none [&_svg]:shrink-0 [&_svg:not([class*='size-'])]:size-4 data-[variant=destructive]:*:[svg]:text-destructive`,
            props.class
          ),
        },
        slots
      )
  },
})

const DropdownMenuCheckboxItem = defineComponent({
  name: 'DropdownMenuCheckboxItem',
  props: {
    class: { type: String, default: '' },
    inset: { type: Boolean, default: false },
    checked: { type: Boolean, default: false },
  },
  setup(props, { slots, attrs }) {
    return () =>
      h(
        DropdownMenuCheckboxItemPrimitive,
        {
          ...attrs,
          checked: props.checked,
          'data-slot': 'dropdown-menu-checkbox-item',
          'data-inset': props.inset ? '' : undefined,
          class: cn(
            `relative flex cursor-default items-center gap-1.5 rounded-md py-1 pr-8 pl-1.5 text-sm outline-hidden select-none focus:bg-accent focus:text-accent-foreground focus:**:text-accent-foreground data-inset:pl-7 data-disabled:pointer-events-none data-disabled:opacity-50 [&_svg]:pointer-events-none [&_svg]:shrink-0 [&_svg:not([class*='size-'])]:size-4`,
            props.class
          ),
        },
        {
          default: () => [
            h(
              'span',
              {
                class: 'pointer-events-none absolute right-2 flex items-center justify-center',
                'data-slot': 'dropdown-menu-checkbox-item-indicator',
              },
              h(DropdownMenuItemIndicator, null, {
                default: () => h(Check, { class: 'size-4' }),
              })
            ),
            slots.default ? slots.default() : undefined,
          ],
        }
      )
  },
})

const DropdownMenuRadioGroup = defineComponent({
  name: 'DropdownMenuRadioGroup',
  setup(_, { slots, attrs }) {
    return () => h(DropdownMenuRadioGroupPrimitive, { ...attrs, 'data-slot': 'dropdown-menu-radio-group' }, slots)
  },
})

const DropdownMenuRadioItem = defineComponent({
  name: 'DropdownMenuRadioItem',
  props: {
    class: { type: String, default: '' },
    inset: { type: Boolean, default: false },
  },
  setup(props, { slots, attrs }) {
    return () =>
      h(
        DropdownMenuRadioItemPrimitive,
        {
          ...attrs,
          'data-slot': 'dropdown-menu-radio-item',
          'data-inset': props.inset ? '' : undefined,
          class: cn(
            `relative flex cursor-default items-center gap-1.5 rounded-md py-1 pr-8 pl-1.5 text-sm outline-hidden select-none focus:bg-accent focus:text-accent-foreground focus:**:text-accent-foreground data-inset:pl-7 data-disabled:pointer-events-none data-disabled:opacity-50 [&_svg]:pointer-events-none [&_svg]:shrink-0 [&_svg:not([class*='size-'])]:size-4`,
            props.class
          ),
        },
        {
          default: () => [
            h(
              'span',
              {
                class: 'pointer-events-none absolute right-2 flex items-center justify-center',
                'data-slot': 'dropdown-menu-radio-item-indicator',
              },
              h(DropdownMenuItemIndicator, null, {
                default: () => h(Check, { class: 'size-4' }),
              })
            ),
            slots.default ? slots.default() : undefined,
          ],
        }
      )
  },
})

const DropdownMenuLabel = defineComponent({
  name: 'DropdownMenuLabel',
  props: { class: { type: String, default: '' }, inset: { type: Boolean, default: false } },
  setup(props, { slots, attrs }) {
    return () =>
      h(
        DropdownMenuLabelPrimitive,
        {
          ...attrs,
          'data-slot': 'dropdown-menu-label',
          'data-inset': props.inset ? '' : undefined,
          class: cn('px-1.5 py-1 text-xs font-medium text-muted-foreground data-inset:pl-7', props.class),
        },
        slots
      )
  },
})

const DropdownMenuSeparator = defineComponent({
  name: 'DropdownMenuSeparator',
  props: { class: { type: String, default: '' } },
  setup(props, { attrs }) {
    return () =>
      h(DropdownMenuSeparatorPrimitive, {
        ...attrs,
        'data-slot': 'dropdown-menu-separator',
        class: cn('-mx-1 my-1 h-px bg-border', props.class),
      })
  },
})

const DropdownMenuSub = defineComponent({
  name: 'DropdownMenuSub',
  setup(_, { slots, attrs }) {
    return () => h(DropdownMenuSubPrimitive, { ...attrs, 'data-slot': 'dropdown-menu-sub' }, slots)
  },
})

const DropdownMenuSubTrigger = defineComponent({
  name: 'DropdownMenuSubTrigger',
  props: {
    class: { type: String, default: '' },
    inset: { type: Boolean, default: false },
  },
  setup(props, { slots, attrs }) {
    return () =>
      h(
        DropdownMenuSubTriggerPrimitive,
        {
          ...attrs,
          'data-slot': 'dropdown-menu-sub-trigger',
          'data-inset': props.inset ? '' : undefined,
          class: cn(
            `flex cursor-default items-center gap-1.5 rounded-md px-1.5 py-1 text-sm outline-hidden select-none focus:bg-accent focus:text-accent-foreground not-data-[variant=destructive]:focus:**:text-accent-foreground data-inset:pl-7 data-open:bg-accent data-open:text-accent-foreground [&_svg]:pointer-events-none [&_svg]:shrink-0 [&_svg:not([class*='size-'])]:size-4`,
            props.class
          ),
        },
        {
          default: () => [
            slots.default ? slots.default() : undefined,
            h(ChevronRight, { class: 'ml-auto size-4' }),
          ],
        }
      )
  },
})

const DropdownMenuSubContent = defineComponent({
  name: 'DropdownMenuSubContent',
  props: { class: { type: String, default: '' } },
  setup(props, { slots, attrs }) {
    return () =>
      h(
        DropdownMenuSubContentPrimitive,
        {
          ...attrs,
          'data-slot': 'dropdown-menu-sub-content',
          class: cn(
            `z-50 min-w-[96px] origin-(--radix-dropdown-menu-content-transform-origin) overflow-hidden rounded-lg bg-popover p-1 text-popover-foreground shadow-lg ring-1 ring-foreground/10 duration-100 data-[side=bottom]:slide-in-from-top-2 data-[side=left]:slide-in-from-right-2 data-[side=right]:slide-in-from-left-2 data-[side=top]:slide-in-from-bottom-2 data-open:animate-in data-open:fade-in-0 data-open:zoom-in-95 data-closed:animate-out data-closed:fade-out-0 data-closed:zoom-out-95`,
            props.class
          ),
        },
        slots
      )
  },
})

const DropdownMenuShortcut = defineComponent({
  name: 'DropdownMenuShortcut',
  props: { class: { type: String, default: '' } },
  setup(props, { slots, attrs }) {
    return () =>
      h(
        'span',
        {
          ...attrs,
          'data-slot': 'dropdown-menu-shortcut',
          class: cn(
            'ml-auto text-xs tracking-widest text-muted-foreground group-focus/dropdown-menu-item:text-accent-foreground',
            props.class
          ),
        },
        slots.default ? slots.default() : undefined
      )
  },
})

export {
  DropdownMenu,
  DropdownMenuPortalWrapper as DropdownMenuPortal,
  DropdownMenuTrigger,
  DropdownMenuContent,
  DropdownMenuGroup,
  DropdownMenuLabel,
  DropdownMenuItem,
  DropdownMenuCheckboxItem,
  DropdownMenuRadioGroup,
  DropdownMenuRadioItem,
  DropdownMenuSeparator,
  DropdownMenuShortcut,
  DropdownMenuSub,
  DropdownMenuSubTrigger,
  DropdownMenuSubContent,
}
