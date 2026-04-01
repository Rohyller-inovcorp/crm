import { defineComponent, h } from 'vue'
import {
  DialogRoot,
  DialogTrigger,
  DialogPortal,
  DialogOverlay,
  DialogContent as DialogContentPrimitive,
  DialogClose,
  DialogTitle as DialogTitlePrimitive,
  DialogDescription as DialogDescriptionPrimitive,
} from 'radix-vue'
import { X } from 'lucide-vue-next'

import { cn } from '@/lib/utils'
import { Button } from '@/Components/ui/button'

const Sheet = defineComponent({
  name: 'Sheet',
  setup(_, { slots, attrs }) {
    return () => h(DialogRoot, { ...attrs, 'data-slot': 'sheet' }, slots)
  },
})

const SheetTrigger = defineComponent({
  name: 'SheetTrigger',
  setup(_, { slots, attrs }) {
    return () => h(DialogTrigger, { ...attrs, 'data-slot': 'sheet-trigger' }, slots)
  },
})

const SheetClose = defineComponent({
  name: 'SheetClose',
  setup(_, { slots, attrs }) {
    return () => h(DialogClose, { ...attrs, 'data-slot': 'sheet-close' }, slots)
  },
})

const SheetPortal = defineComponent({
  name: 'SheetPortal',
  setup(_, { slots, attrs }) {
    return () => h(DialogPortal, { ...attrs, 'data-slot': 'sheet-portal' }, slots)
  },
})

const SheetOverlay = defineComponent({
  name: 'SheetOverlay',
  props: { class: { type: String, default: '' } },
  setup(props, { attrs }) {
    return () =>
      h(DialogOverlay, {
        ...attrs,
        'data-slot': 'sheet-overlay',
        class: cn(
          'fixed inset-0 z-50 bg-black/10 duration-100 supports-backdrop-filter:backdrop-blur-xs data-open:animate-in data-open:fade-in-0 data-closed:animate-out data-closed:fade-out-0',
          props.class
        ),
      })
  },
})

const SheetContent = defineComponent({
  name: 'SheetContent',
  props: {
    class: { type: String, default: '' },
    side: { type: String, default: 'right' },
    showCloseButton: { type: Boolean, default: true },
  },
  setup(props, { slots, attrs }) {
    return () =>
      h(SheetPortal, null, {
        default: () => [
          h(SheetOverlay),
          h(
            DialogContentPrimitive,
            {
              ...attrs,
              'data-slot': 'sheet-content',
              'data-side': props.side,
              class: cn(
                'fixed z-50 flex flex-col gap-4 bg-popover bg-clip-padding text-sm text-popover-foreground shadow-lg transition duration-200 ease-in-out data-[side=bottom]:inset-x-0 data-[side=bottom]:bottom-0 data-[side=bottom]:h-auto data-[side=bottom]:border-t data-[side=left]:inset-y-0 data-[side=left]:left-0 data-[side=left]:h-full data-[side=left]:w-3/4 data-[side=left]:border-r data-[side=right]:inset-y-0 data-[side=right]:right-0 data-[side=right]:h-full data-[side=right]:w-3/4 data-[side=right]:border-l data-[side=top]:inset-x-0 data-[side=top]:top-0 data-[side=top]:h-auto data-[side=top]:border-b data-[side=left]:sm:max-w-sm data-[side=right]:sm:max-w-sm data-open:animate-in data-open:fade-in-0 data-[side=bottom]:data-open:slide-in-from-bottom-10 data-[side=left]:data-open:slide-in-from-left-10 data-[side=right]:data-open:slide-in-from-right-10 data-[side=top]:data-open:slide-in-from-top-10 data-closed:animate-out data-closed:fade-out-0 data-[side=bottom]:data-closed:slide-out-to-bottom-10 data-[side=left]:data-closed:slide-out-to-left-10 data-[side=right]:data-closed:slide-out-to-right-10 data-[side=top]:data-closed:slide-out-to-top-10',
                props.class
              ),
            },
            {
              default: () => [
                slots.default ? slots.default() : undefined,
                props.showCloseButton
                  ? h(
                      DialogClose,
                      { 'data-slot': 'sheet-close', asChild: true },
                      {
                        default: () =>
                          h(
                            Button,
                            { variant: 'ghost', class: 'absolute top-3 right-3', size: 'icon-sm' },
                            {
                              default: () => [
                                h(X, { class: 'size-4' }),
                                h('span', { class: 'sr-only' }, 'Close'),
                              ],
                            }
                          ),
                      }
                    )
                  : undefined,
              ],
            }
          ),
        ],
      })
  },
})

const SheetHeader = defineComponent({
  name: 'SheetHeader',
  props: { class: { type: String, default: '' } },
  setup(props, { slots, attrs }) {
    return () =>
      h(
        'div',
        {
          ...attrs,
          'data-slot': 'sheet-header',
          class: cn('flex flex-col gap-0.5 p-4', props.class),
        },
        slots.default ? slots.default() : undefined
      )
  },
})

const SheetFooter = defineComponent({
  name: 'SheetFooter',
  props: { class: { type: String, default: '' } },
  setup(props, { slots, attrs }) {
    return () =>
      h(
        'div',
        {
          ...attrs,
          'data-slot': 'sheet-footer',
          class: cn('mt-auto flex flex-col gap-2 p-4', props.class),
        },
        slots.default ? slots.default() : undefined
      )
  },
})

const SheetTitle = defineComponent({
  name: 'SheetTitle',
  props: { class: { type: String, default: '' } },
  setup(props, { slots, attrs }) {
    return () =>
      h(
        DialogTitlePrimitive,
        {
          ...attrs,
          'data-slot': 'sheet-title',
          class: cn('font-heading text-base font-medium text-foreground', props.class),
        },
        slots
      )
  },
})

const SheetDescription = defineComponent({
  name: 'SheetDescription',
  props: { class: { type: String, default: '' } },
  setup(props, { slots, attrs }) {
    return () =>
      h(
        DialogDescriptionPrimitive,
        {
          ...attrs,
          'data-slot': 'sheet-description',
          class: cn('text-sm text-muted-foreground', props.class),
        },
        slots
      )
  },
})

export {
  Sheet,
  SheetTrigger,
  SheetClose,
  SheetContent,
  SheetHeader,
  SheetFooter,
  SheetTitle,
  SheetDescription,
}
