import { defineComponent, h } from 'vue'
import { Label as LabelPrimitive } from 'radix-vue'

import { cn } from '@/lib/utils'

const Label = defineComponent({
  name: 'Label',
  props: { class: { type: String, default: '' } },
  setup(props, { slots, attrs }) {
    return () =>
      h(
        LabelPrimitive,
        {
          ...attrs,
          class: cn(
            'text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70',
            props.class
          ),
        },
        slots
      )
  },
})

export { Label }
