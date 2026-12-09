/**
 * Global Enterprise Numeral Normalization Engine (MENA / Kurdish / Arabic / Persian)
 *
 * Converts Eastern Arabic (٠-٩) and Extended Arabic-Indic / Persian / Kurdish (۰-۹)
 * digits into standard ASCII Western digits (0-9) in real time across the entire UI,
 * without touching passwords or Kurdish/Arabic prose punctuation (such as '،').
 */

const EASTERN_ARABIC_OFFSET = 0x0660 // ٠ (U+0660) .. ٩ (U+0669)
const PERSIAN_KURDISH_OFFSET = 0x06f0 // ۰ (U+06F0) .. ۹ (U+06F9)

const NON_LATIN_DIGIT_REGEX = /[\u0660-\u0669\u06F0-\u06F9\u066B\u066C]/
const NON_LATIN_DIGIT_GLOBAL_REGEX = /[\u0660-\u0669\u06F0-\u06F9\u066B\u066C]/g

const SKIPPED_INPUT_TYPES = new Set([
  'password',
  'file',
  'checkbox',
  'radio',
  'hidden',
  'date',
  'datetime-local',
  'month',
  'week',
  'time',
  'color',
  'range',
  'button',
  'submit',
  'reset',
  'image',
])

/**
 * Convert Eastern Arabic / Persian / Kurdish digits and Arabic numeric separators
 * into standard Western ASCII numerals.
 * Note: Leaves Arabic/Kurdish prose comma '،' (U+060C) untouched.
 */
export function normalizeDigits(value) {
  if (typeof value !== 'string' || !NON_LATIN_DIGIT_REGEX.test(value)) {
    return value
  }

  return value.replace(NON_LATIN_DIGIT_GLOBAL_REGEX, (ch) => {
    const code = ch.charCodeAt(0)
    if (code >= 0x0660 && code <= 0x0669) {
      return String(code - EASTERN_ARABIC_OFFSET)
    }
    if (code >= 0x06f0 && code <= 0x06f9) {
      return String(code - PERSIAN_KURDISH_OFFSET)
    }
    if (code === 0x066b) return '.' // Arabic decimal separator ٫
    if (code === 0x066c) return ',' // Arabic thousands separator ٬
    return ch
  })
}

/**
 * Normalize a numeric string for mathematical parsing (converts digits + strips commas/spaces).
 */
export function normalizeNumericString(value) {
  if (value === null || value === undefined) return ''
  return normalizeDigits(String(value)).replace(/[,\s]/g, '')
}

let installed = false
let isSyntheticInsert = false

/**
 * Install document-level capture-phase listeners so EVERY <input> and <textarea>
 * in the application (including <input type="number"> and dynamic modals) converts
 * Kurdish/Arabic/Persian digits to 0-9 BEFORE Vue's v-model or @input runs.
 */
export function installGlobalNumeralNormalizer() {
  if (installed || typeof document === 'undefined') return
  installed = true

  // 1. Intercept <input type="number"> BEFORE browser drops non-ASCII digits
  document.addEventListener(
    'beforeinput',
    (event) => {
      if (isSyntheticInsert) return
      const target = event.target
      if (!(target instanceof HTMLInputElement) || target.type !== 'number') return
      if (typeof event.data !== 'string' || !NON_LATIN_DIGIT_REGEX.test(event.data)) return

      const normalized = normalizeDigits(event.data).replace(/[^0-9.\-]/g, '')
      if (!normalized) return

      event.preventDefault()

      // Use execCommand('insertText') first so selection replacement & native input event work on type="number"
      isSyntheticInsert = true
      let inserted = false
      try {
        inserted = document.execCommand('insertText', false, normalized)
      } catch {
        inserted = false
      } finally {
        isSyntheticInsert = false
      }

      if (!inserted) {
        target.value = `${target.value || ''}${normalized}`
        target.dispatchEvent(new Event('input', { bubbles: true }))
      }
    },
    true // capture phase
  )

  // 2. Normalize all other text-like inputs & textareas BEFORE Vue v-model / @input reads el.value
  document.addEventListener(
    'input',
    (event) => {
      const target = event.target
      const isInput = target instanceof HTMLInputElement
      const isTextarea = target instanceof HTMLTextAreaElement
      if (!isInput && !isTextarea) return

      if (isInput && SKIPPED_INPUT_TYPES.has((target.type || 'text').toLowerCase())) {
        return
      }

      const raw = target.value
      if (typeof raw !== 'string' || !NON_LATIN_DIGIT_REGEX.test(raw)) return

      const converted = normalizeDigits(raw)
      if (converted === raw) return

      // Preserve caret position where supported
      let selStart = null
      let selEnd = null
      try {
        selStart = target.selectionStart
        selEnd = target.selectionEnd
      } catch {
        // Ignore on input types without selection API (e.g. email, number)
      }

      target.value = converted

      if (selStart !== null && selEnd !== null) {
        try {
          target.setSelectionRange(selStart, selEnd)
        } catch {
          // Ignore
        }
      }
    },
    true // capture phase — runs BEFORE Vue's bubble-phase v-model/@input handlers
  )
}
