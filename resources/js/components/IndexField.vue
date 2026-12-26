<template>
  <span v-if="fieldValue">{{ fieldValue }}</span>
  <span v-else>&mdash;</span>
</template>

<script>
import { FieldValue } from 'laravel-nova'

export default {
  mixins: [FieldValue],

  props: ['resourceName', 'field'],
}
</script>
