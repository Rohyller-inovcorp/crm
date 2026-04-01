import { defineComponent, h } from 'vue'

import { cn } from '@/lib/utils'

const Input = defineComponent({
  name: 'Input',
  props: { class: { type: String, default: '' } },
  setup(props, { attrs }) {
    return () =>
      h('input', {
        ...attrs,
        class: cn(
          'flex h-8 w-full rounded-md border border-input bg-transparent px-3 py-1 text-sm shadow-sm transition-colors file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50',
          props.class
        ),
      })
  },
})

export { Input }
