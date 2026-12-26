<template>
  <DefaultField
    :field="field"
    :errors="errors"
    :show-help-text="showHelpText"
    :full-width-content="fullWidthContent"
  >
    <template #field>
      <input
        :id="field.attribute"
        v-model="value"
        type="text"
        inputmode="numeric"
        maxlength="10"
        autocomplete="off"
        class="w-full form-control form-input form-control-bordered"
        :class="inputClasses"
        :placeholder="field.name"
        :disabled="isReadonly"
        @blur="checkId"
        @input="invalidId = false"
      />

      <p v-if="invalidId && !hasError" class="my-2 text-red-500">
        Invalid Saudi ID / Iqama number.
      </p>
    </template>
  </DefaultField>
</template>

<script>
import { FormField, HandlesValidationErrors } from 'laravel-nova'
import { isValidSaudiId } from '../saudiId'

export default {
  mixins: [FormField, HandlesValidationErrors],

  props: ['resourceName', 'resourceId', 'field'],

  data() {
    return {
      // Browser-side feedback only; the server always validates the number as well.
      invalidId: false,
    }
  },

  computed: {
    inputClasses() {
      return this.invalidId && !this.hasError ? [this.errorClass] : this.errorClasses
    },
  },

  methods: {
    checkId() {
      const id = String(this.value ?? '').trim()

      this.invalidId = id !== '' && !isValidSaudiId(id)
    },

    /*
     * Set the initial, internal value for the field.
     */
    setInitialValue() {
      this.value = this.field.value || ''
    },

    /**
     * Fill the given FormData object with the field's internal value.
     */
    fill(formData) {
      this.fillIfVisible(formData, this.fieldAttribute, this.value || '')
    },
  },
}
</script>
