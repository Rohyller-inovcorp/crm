import { defineComponent, h } from 'vue'
import {
  ScrollAreaRoot,
  ScrollAreaViewport,
  ScrollAreaScrollbar,
  ScrollAreaThumb,
  ScrollAreaCorner,
} from 'radix-vue'

import { cn } from '@/lib/utils'

const ScrollBar = defineComponent({
  name: 'ScrollBar',
  props: {
    orientation: { type: String, default: 'vertical' },
    class: { type: String, default: '' },
  },
  setup(props, { attrs }) {
    return () =>
      h(
        ScrollAreaScrollbar,
        {
          ...attrs,
          orientation: props.orientation,
          'data-slot': 'scroll-area-scrollbar',
          'data-orientation': props.orientation,
          class: cn(
            'flex touch-none p-px transition-colors select-none data-horizontal:h-2.5 data-horizontal:flex-col data-horizontal:border-t data-horizontal:border-t-transparent data-vertical:h-full data-vertical:w-2.5 data-vertical:border-l data-vertical:border-l-transparent',
            props.class
          ),
        },
        {
          default: () =>
            h(ScrollAreaThumb, {
              'data-slot': 'scroll-area-thumb',
              class: 'relative flex-1 rounded-full bg-border',
            }),
        }
      )
  },
})

const ScrollArea = defineComponent({
  name: 'ScrollArea',
  props: { class: { type: String, default: '' } },
  setup(props, { slots, attrs }) {
    return () =>
      h(
        ScrollAreaRoot,
        {
          ...attrs,
          'data-slot': 'scroll-area',
          class: cn('relative', props.class),
        },
        {
          default: () => [
            h(
              ScrollAreaViewport,
              {
                'data-slot': 'scroll-area-viewport',
                class:
                  'size-full rounded-[inherit] transition-[color,box-shadow] outline-none focus-visible:ring-[3px] focus-visible:ring-ring/50 focus-visible:outline-1',
              },
              slots.default ? slots.default() : undefined
            ),
            h(ScrollBar),
            h(ScrollAreaCorner),
          ],
        }
      )
  },
})

export { ScrollArea, ScrollBar }
