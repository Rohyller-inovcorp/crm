import { defineComponent, h } from 'vue'
import { Separator as SeparatorPrimitive } from 'radix-vue'

import { cn } from '@/lib/utils'

const Separator = defineComponent({
  name: 'Separator',
  props: {
    orientation: { type: String, default: 'horizontal' },
    decorative: { type: Boolean, default: true },
    class: { type: String, default: '' },
  },
  setup(props, { attrs }) {
    return () =>
      h(SeparatorPrimitive, {
        ...attrs,
        orientation: props.orientation,
        decorative: props.decorative,
        'data-slot': 'separator',
        class: cn(
          'shrink-0 bg-border',
          props.orientation === 'horizontal' ? 'h-px w-full' : 'h-full w-px',
          props.class
        ),
      })
  },
})

export { Separator }
