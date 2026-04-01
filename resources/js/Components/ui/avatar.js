import { defineComponent, h } from 'vue'
import { AvatarRoot, AvatarImage, AvatarFallback } from 'radix-vue'

import { cn } from '@/lib/utils'

const Avatar = defineComponent({
  name: 'Avatar',
  props: { class: { type: String, default: '' } },
  setup(props, { slots, attrs }) {
    return () =>
      h(
        AvatarRoot,
        {
          ...attrs,
          class: cn('relative flex h-10 w-10 shrink-0 overflow-hidden rounded-full', props.class),
        },
        slots
      )
  },
})

const AvatarImageComponent = defineComponent({
  name: 'AvatarImage',
  props: { class: { type: String, default: '' } },
  setup(props, { attrs }) {
    return () =>
      h(AvatarImage, {
        ...attrs,
        class: cn('aspect-square h-full w-full', props.class),
      })
  },
})

const AvatarFallbackComponent = defineComponent({
  name: 'AvatarFallback',
  props: { class: { type: String, default: '' } },
  setup(props, { slots, attrs }) {
    return () =>
      h(
        AvatarFallback,
        {
          ...attrs,
          class: cn('flex h-full w-full items-center justify-center rounded-full bg-muted', props.class),
        },
        slots
      )
  },
})

export { Avatar, AvatarImageComponent as AvatarImage, AvatarFallbackComponent as AvatarFallback }
