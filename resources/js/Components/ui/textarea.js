import { defineComponent, h } from 'vue'

import { cn } from '@/lib/utils'

const Textarea = defineComponent({
  name: 'Textarea',
  props: { class: { type: String, default: '' } },
  setup(props, { attrs }) {
    return () =>
      h('textarea', {
        ...attrs,
        class: cn(
          'flex min-h-[80px] w-full rounded-md border border-input bg-transparent px-3 py-2 text-sm shadow-sm placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50',
          props.class
        ),
      })
  },
})

export { Textarea }
