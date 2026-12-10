import { nextTick } from 'vue'

/**
 * Cross-browser (Safari, Chrome, Edge, Firefox) Enterprise Receipt Print Engine.
 *
 * Why this exists:
 * - Safari drops `window.print()` if called inside a delayed `setTimeout(350)` because
 *   user-gesture activation expires, AND Safari renders print previews asynchronously so
 *   clearing reactive print state immediately after `window.print()` wipes out the page.
 * - Waiting strictly for Vue's `nextTick()` (microtask) keeps user activation alive,
 *   and cleaning up on `afterprint` guarantees the receipt stays intact until printing finishes.
 */
export async function triggerSafePrint(mode, onCleanup) {
  const bodyClass = `print-${mode}`
  document.body.classList.remove('print-80mm', 'print-a4')
  document.body.classList.add(bodyClass)

  await nextTick()

  let cleaned = false
  const cleanup = () => {
    if (cleaned) return
    cleaned = true
    document.body.classList.remove(bodyClass)
    window.removeEventListener('afterprint', cleanup)
    if (typeof onCleanup === 'function') {
      onCleanup()
    }
  }

  window.addEventListener('afterprint', cleanup, { once: true })

  // Fallback for browsers that return synchronously without firing afterprint
  const mediaQuery = window.matchMedia ? window.matchMedia('print') : null
  const onMediaChange = (mql) => {
    if (!mql.matches) {
      mediaQuery?.removeEventListener?.('change', onMediaChange)
      cleanup()
    }
  }
  if (mediaQuery?.addEventListener) {
    mediaQuery.addEventListener('change', onMediaChange)
  }

  // Trigger native print dialog directly inside user-activation microtask
  window.print()

  // Safety cleanup if user dismisses dialog on a browser that emits neither event
  setTimeout(() => {
    mediaQuery?.removeEventListener?.('change', onMediaChange)
    cleanup()
  }, 15000)
}
