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

const Dialog = defineComponent({
  name: 'Dialog',
  setup(_, { slots, attrs }) {
    return () => h(DialogRoot, { ...attrs }, slots)
  },
})

const DialogTriggerComponent = defineComponent({
  name: 'DialogTrigger',
  setup(_, { slots, attrs }) {
    return () => h(DialogTrigger, { ...attrs }, slots)
  },
})

const DialogContent = defineComponent({
  name: 'DialogContent',
  props: { class: { type: String, default: '' }, showCloseButton: { type: Boolean, default: true } },
  setup(props, { slots, attrs }) {
    return () =>
      h(DialogPortal, null, {
        default: () => [
          h(DialogOverlay, {
            class:
              'fixed inset-0 z-50 bg-black/20 backdrop-blur-sm data-open:animate-in data-open:fade-in-0 data-closed:animate-out data-closed:fade-out-0',
          }),
          h(
            DialogContentPrimitive,
            {
              ...attrs,
              class: cn(
                'fixed left-[50%] top-[50%] z-50 w-full max-w-lg translate-x-[-50%] translate-y-[-50%] gap-4 rounded-lg border border-border bg-background p-6 shadow-lg duration-200 data-open:animate-in data-open:fade-in-0 data-open:zoom-in-95 data-open:slide-in-from-left-1/2 data-open:slide-in-from-top-[48%] data-closed:animate-out data-closed:fade-out-0 data-closed:zoom-out-95 data-closed:slide-out-to-left-1/2 data-closed:slide-out-to-top-[48%]',
                props.class
              ),
            },
            {
              default: () => [
                slots.default ? slots.default() : undefined,
                props.showCloseButton
                  ? h(
                      DialogClose,
                      { asChild: true },
                      {
                        default: () =>
                          h(
                            Button,
                            { variant: 'ghost', size: 'icon-sm', class: 'absolute right-4 top-4' },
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

const DialogHeader = defineComponent({
  name: 'DialogHeader',
  props: { class: { type: String, default: '' } },
  setup(props, { slots, attrs }) {
    return () =>
      h('div', { ...attrs, class: cn('flex flex-col space-y-1.5 text-center sm:text-left', props.class) }, slots.default ? slots.default() : undefined)
  },
})

const DialogFooter = defineComponent({
  name: 'DialogFooter',
  props: { class: { type: String, default: '' } },
  setup(props, { slots, attrs }) {
    return () =>
      h(
        'div',
        {
          ...attrs,
          class: cn('flex flex-col-reverse sm:flex-row sm:justify-end sm:space-x-2', props.class),
        },
        slots.default ? slots.default() : undefined
      )
  },
})

const DialogTitle = defineComponent({
  name: 'DialogTitle',
  props: { class: { type: String, default: '' } },
  setup(props, { slots, attrs }) {
    return () => h(DialogTitlePrimitive, { ...attrs, class: cn('text-lg font-semibold leading-none tracking-tight', props.class) }, slots)
  },
})

const DialogDescription = defineComponent({
  name: 'DialogDescription',
  props: { class: { type: String, default: '' } },
  setup(props, { slots, attrs }) {
    return () => h(DialogDescriptionPrimitive, { ...attrs, class: cn('text-sm text-muted-foreground', props.class) }, slots)
  },
})

export {
  Dialog,
  DialogTriggerComponent as DialogTrigger,
  DialogContent,
  DialogHeader,
  DialogTitle,
  DialogDescription,
  DialogFooter,
}
