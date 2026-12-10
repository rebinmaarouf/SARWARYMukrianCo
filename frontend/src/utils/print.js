import { nextTick } from 'vue'

const PRINT_FRAME_ID = 'sarwary-print-frame'

const TARGET_SELECTORS = {
  a4: ['#print-area-a4', '#receipt-print-area-a4', '#print-area-registry-a4'],
  '80mm': ['#print-area', '#receipt-print-area', '#print-area-registry-thermal'],
}

/**
 * Isolated Hidden-Iframe Receipt Print Engine (Safari / Chrome / Edge / Firefox).
 *
 * Guarantees:
 * 1. Never locks or freezes the parent Vue page — print buttons stay 100% clickable
 *    for unlimited consecutive prints without ever needing a page refresh.
 * 2. Strict single-page A4 layout (both Office + Customer copies fit on Page 1 of 1)
 *    and exact 80mm thermal layout without interfering with report styles.
 */
export async function triggerSafePrint(mode, onCleanup) {
  await nextTick()

  // Find the mounted receipt element for the requested mode
  const selectors = TARGET_SELECTORS[mode] || TARGET_SELECTORS.a4
  let sourceEl = null
  for (const sel of selectors) {
    const el = document.querySelector(sel)
    if (el) {
      sourceEl = el
      break
    }
  }

  // Always release parent Vue state immediately so buttons remain 100% interactive
  const receiptHtml = sourceEl ? sourceEl.innerHTML : ''
  const receiptDir = sourceEl?.getAttribute('dir') || 'rtl'
  if (typeof onCleanup === 'function') {
    onCleanup()
  }

  if (!receiptHtml) {
    window.print()
    return
  }

  // Remove any previous print iframe cleanly
  const existingFrame = document.getElementById(PRINT_FRAME_ID)
  if (existingFrame) {
    existingFrame.remove()
  }

  // Collect all active stylesheets & inline <style> blocks from the app
  const headStyles = Array.from(
    document.querySelectorAll('link[rel="stylesheet"], style')
  )
    .map((node) => node.outerHTML)
    .join('\n')

  const isA4 = mode === 'a4'
  const pageCss = isA4
    ? `
      @page { size: A4 portrait; margin: 5mm; }
      html, body {
        margin: 0 !important;
        padding: 0 !important;
        background: #ffffff !important;
        color: #000000 !important;
        width: 100% !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
      }
      .sarwary-print-root {
        display: flex !important;
        flex-direction: column !important;
        justify-content: flex-start !important;
        width: 100% !important;
        max-width: 196mm !important;
        max-height: 268mm !important;
        margin: 0 auto !important;
        padding: 2mm 4mm !important;
        box-sizing: border-box !important;
        overflow: hidden !important;
        page-break-after: avoid !important;
        break-after: avoid !important;
      }
      .print-voucher, .a4-voucher {
        height: auto !important;
        max-height: 124mm !important;
        overflow: hidden !important;
        page-break-inside: avoid !important;
        break-inside: avoid !important;
      }
      .print-voucher + div, .a4-voucher + div {
        margin-top: 3mm !important;
        margin-bottom: 3mm !important;
      }
    `
    : `
      @page { size: 80mm auto; margin: 2mm; }
      html, body {
        margin: 0 !important;
        padding: 0 !important;
        background: #ffffff !important;
        color: #000000 !important;
        width: 80mm !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
      }
      .sarwary-print-root {
        width: 76mm !important;
        margin: 0 auto !important;
        padding: 2mm !important;
        box-sizing: border-box !important;
      }
    `

  const iframe = document.createElement('iframe')
  iframe.id = PRINT_FRAME_ID
  iframe.style.position = 'fixed'
  iframe.style.right = '0'
  iframe.style.bottom = '0'
  iframe.style.width = '0'
  iframe.style.height = '0'
  iframe.style.border = '0'
  iframe.style.visibility = 'hidden'
  iframe.setAttribute('aria-hidden', 'true')
  document.body.appendChild(iframe)

  const doc = iframe.contentWindow?.document
  if (!doc) {
    iframe.remove()
    return
  }

  doc.open()
  doc.write(`<!DOCTYPE html>
<html dir="${receiptDir}" lang="ckb">
<head>
  <meta charset="UTF-8" />
  <base href="${window.location.origin}/" />
  ${headStyles}
  <style>${pageCss}</style>
</head>
<body dir="${receiptDir}">
  <div class="sarwary-print-root">${receiptHtml}</div>
</body>
</html>`)
  doc.close()

  // Wait for stylesheets and logo image inside iframe before opening native print sheet
  const runPrint = () => {
    const win = iframe.contentWindow
    if (!win) return

    const removeFrame = () => {
      if (iframe.parentNode) {
        iframe.remove()
      }
    }

    win.addEventListener('afterprint', removeFrame, { once: true })
    win.focus()
    win.print()

    // Fallback cleanup if browser doesn't emit afterprint
    setTimeout(removeFrame, 60000)
  }

  const images = Array.from(doc.images || [])
  const pendingImgs = images.filter((img) => !img.complete)

  if (pendingImgs.length === 0) {
    // Allow CSS styles to apply for 1 frame
    requestAnimationFrame(() => setTimeout(runPrint, 80))
  } else {
    let done = false
    const triggerOnce = () => {
      if (done) return
      done = true
      requestAnimationFrame(() => setTimeout(runPrint, 80))
    }
    Promise.all(
      pendingImgs.map(
        (img) =>
          new Promise((resolve) => {
            img.onload = resolve
            img.onerror = resolve
          })
      )
    ).then(triggerOnce)
    setTimeout(triggerOnce, 600)
  }
}
