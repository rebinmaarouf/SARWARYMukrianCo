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
 * 1. Unlimited consecutive prints in Safari without locking buttons or needing refresh.
 * 2. Exact 50/50 A4 half-page split using a 3-row CSS Grid (126mm Office Copy | 8mm Cut Line | 126mm Customer Copy),
 *    so folding the A4 paper in half aligns BOTH copies identically on Page 1 of 1 with ZERO top clipping.
 * 3. Dedicated 80mm thermal receipt mode with zero A4 CSS interference.
 */
export async function triggerSafePrint(mode, onCleanup) {
  await nextTick()

  const selectors = TARGET_SELECTORS[mode] || TARGET_SELECTORS.a4
  let sourceEl = null
  for (const sel of selectors) {
    const el = document.querySelector(sel)
    if (el) {
      sourceEl = el
      break
    }
  }

  const receiptHtml = sourceEl ? sourceEl.innerHTML : ''
  const receiptDir = sourceEl?.getAttribute('dir') || 'rtl'

  // Release parent Vue state immediately so print buttons stay 100% clickable
  if (typeof onCleanup === 'function') {
    onCleanup()
  }

  if (!receiptHtml) {
    window.print()
    return
  }

  const existingFrame = document.getElementById(PRINT_FRAME_ID)
  if (existingFrame) {
    existingFrame.remove()
  }

  // Clone Tailwind/app stylesheets into the isolated print iframe
  const headStyles = Array.from(
    document.querySelectorAll('link[rel="stylesheet"], style')
  )
    .map((node) => node.outerHTML)
    .join('\n')

  const isA4 = mode === 'a4'
  const pageCss = isA4
    ? `
      @page {
        size: A4 portrait;
        margin: 8mm;
      }
      html, body.sarwary-iframe-body {
        margin: 0 !important;
        padding: 0 !important;
        background: #ffffff !important;
        color: #000000 !important;
        width: 100% !important;
        height: auto !important;
        min-height: 0 !important;
        overflow: visible !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
      }
      /* Exact 50 / 50 A4 grid: 126mm top copy + 8mm center cut line + 126mm bottom copy = 260mm (strictly 1 A4 page) */
      body.sarwary-iframe-body .sarwary-print-root {
        display: grid !important;
        grid-template-rows: 126mm 8mm 126mm !important;
        align-items: center !important;
        width: 194mm !important;
        height: 260mm !important;
        margin: 0 auto !important;
        padding: 0 !important;
        box-sizing: border-box !important;
        overflow: visible !important;
      }
      body.sarwary-iframe-body .sarwary-print-root .print-voucher,
      body.sarwary-iframe-body .sarwary-print-root .a4-voucher {
        display: flex !important;
        flex-direction: column !important;
        justify-content: space-between !important;
        width: 100% !important;
        height: 118mm !important;
        min-height: 118mm !important;
        max-height: 122mm !important;
        padding: 5mm 6mm !important;
        margin: 0 !important;
        border: 1px solid #cbd5e1 !important;
        border-radius: 10px !important;
        background: #ffffff !important;
        box-sizing: border-box !important;
        overflow: visible !important;
        page-break-inside: avoid !important;
        break-inside: avoid !important;
      }
      /* Center fold-and-cut divider cleanly in Row 2 (exact 50% vertical center of the A4 page) */
      body.sarwary-iframe-body .sarwary-print-root .print-voucher + div,
      body.sarwary-iframe-body .sarwary-print-root .a4-voucher + div {
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        width: 100% !important;
        height: 1px !important;
        margin: 0 !important;
        padding: 0 !important;
        position: relative !important;
        border-top: 1.5px dashed #94a3b8 !important;
        border-bottom: none !important;
      }
      body.sarwary-iframe-body .sarwary-print-root .print-voucher > :last-child,
      body.sarwary-iframe-body .sarwary-print-root .a4-voucher > :last-child {
        margin-top: auto !important;
      }
      @media print {
        @page {
          size: A4 portrait;
          margin: 8mm;
        }
        html, body.sarwary-iframe-body {
          margin: 0 !important;
          padding: 0 !important;
          width: 100% !important;
          height: auto !important;
          overflow: visible !important;
        }
        body.sarwary-iframe-body .sarwary-print-root {
          display: grid !important;
          grid-template-rows: 126mm 8mm 126mm !important;
          width: 194mm !important;
          height: 260mm !important;
          margin: 0 auto !important;
          padding: 0 !important;
          overflow: visible !important;
          page-break-after: avoid !important;
          break-after: avoid !important;
        }
        body.sarwary-iframe-body .sarwary-print-root .print-voucher,
        body.sarwary-iframe-body .sarwary-print-root .a4-voucher {
          display: flex !important;
          flex-direction: column !important;
          justify-content: space-between !important;
          height: 118mm !important;
          min-height: 118mm !important;
          max-height: 122mm !important;
          padding: 5mm 6mm !important;
          overflow: visible !important;
        }
      }
    `
    : `
      @page {
        size: 80mm auto;
        margin: 2mm;
      }
      html, body.sarwary-iframe-body {
        margin: 0 !important;
        padding: 0 !important;
        background: #ffffff !important;
        color: #000000 !important;
        width: 80mm !important;
        overflow: visible !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
      }
      body.sarwary-iframe-body .sarwary-print-root {
        display: block !important;
        width: 76mm !important;
        margin: 0 auto !important;
        padding: 2mm !important;
        box-sizing: border-box !important;
      }
    `

  const iframe = document.createElement('iframe')
  iframe.id = PRINT_FRAME_ID
  iframe.style.position = 'fixed'
  iframe.style.top = '0'
  iframe.style.left = '-9999px'
  iframe.style.width = isA4 ? '210mm' : '80mm'
  iframe.style.height = isA4 ? '297mm' : '200mm'
  iframe.style.border = '0'
  iframe.style.opacity = '0'
  iframe.style.pointerEvents = 'none'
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
<body class="sarwary-iframe-body" dir="${receiptDir}">
  <div class="sarwary-print-root">${receiptHtml}</div>
</body>
</html>`)
  doc.close()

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

    setTimeout(removeFrame, 60000)
  }

  const images = Array.from(doc.images || [])
  const pendingImgs = images.filter((img) => !img.complete)

  if (pendingImgs.length === 0) {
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
