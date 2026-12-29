<script setup lang="ts">
// Saisie d'un nombre au clavier, avec boutons − et + (remplace les curseurs des simulateurs).
import { computed, ref, useId } from 'vue'
import { Minus, Plus } from 'lucide-vue-next'

const props = defineProps<{
  label: string
  min: number
  max: number
  step: number
  unit: string
  decimal?: boolean
}>()
const model = defineModel<number>({ required: true })

const id = useId()
const draft = ref<string | null>(null)
const format = (v: number) => v.toLocaleString('fr-FR')
const shown = computed(() => draft.value ?? format(model.value))

const onInput = (event: Event) => {
  const input = event.target as HTMLInputElement
  let raw = input.value.replace(props.decimal ? /[^\d,.]/g : /\D/g, '')
  const value = Math.min(Number(raw.replace(',', '.')) || 0, props.max)
  // Regroupement par milliers pendant la frappe (les décimales restent telles quelles)
  if (!props.decimal) raw = raw ? format(value) : ''
  else if (Number(raw.replace(',', '.')) > props.max) raw = format(props.max)
  draft.value = input.value = raw
  if (value >= props.min) model.value = value
}

// Valeur hors bornes ou champ vide : ramenée dans les bornes à la sortie du champ
const commit = () => {
  if (draft.value !== null) {
    const value = Number(draft.value.replace(/\s/g, '').replace(',', '.'))
    model.value = draft.value === '' ? model.value : Math.min(props.max, Math.max(props.min, value || props.min))
  }
  draft.value = null
}

const add = (direction: 1 | -1) => {
  draft.value = null
  const next = Math.round((model.value + direction * props.step) * 100) / 100
  model.value = Math.min(props.max, Math.max(props.min, next))
}
</script>

<template>
  <div class="space-y-2">
    <label :for="id" class="block text-sm font-bold text-gray-700">{{ label }}</label>
    <div class="flex items-stretch rounded-lg border-2 border-gray-200 focus-within:border-primary overflow-hidden bg-white">
      <button type="button" class="px-4 text-gray-700 hover:bg-gray-100 disabled:opacity-30" :disabled="model <= min" :aria-label="`Diminuer : ${label}`" @click="add(-1)">
        <Minus :size="20" />
      </button>
      <input
        :id="id"
        :value="shown"
        :inputmode="decimal ? 'decimal' : 'numeric'"
        autocomplete="off"
        class="flex-1 min-w-0 py-3 text-center text-2xl font-bold text-gray-900 focus:outline-none border-x border-gray-200"
        @focus="($event.target as HTMLInputElement).select()"
        @input="onInput"
        @blur="commit"
        @keydown.enter="commit"
      />
      <span class="self-center px-2 text-sm font-bold text-gray-400">{{ unit }}</span>
      <button type="button" class="px-4 bg-primary text-white hover:bg-secondary disabled:opacity-30" :disabled="model >= max" :aria-label="`Augmenter : ${label}`" @click="add(1)">
        <Plus :size="20" />
      </button>
    </div>
    <p class="text-xs text-gray-500">De {{ format(min) }} à {{ format(max) }} {{ unit }}</p>
  </div>
</template>
