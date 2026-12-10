/**
 * Enterprise Multi-Currency Safety Guard & IUAS Confirmation Engine
 * Mirrors global FX / Banking ERP safeguards (SAP / Odoo / Bloomberg FX)
 * aligned with Iraqi Unified Accounting System (سیستەمی موەحەدی عێراقی).
 */

export const CURRENCY_THEMES = {
  USD: {
    code: 'USD',
    label: 'دۆلاری ئەمریکی',
    badge: 'bg-emerald-600 text-white border-emerald-700',
    soft: 'bg-emerald-50 text-emerald-800 border-emerald-300',
    activeBtn: 'bg-emerald-600 text-white border-emerald-700 shadow-md shadow-emerald-600/20',
    ring: 'border-emerald-400 focus:border-emerald-600',
    hex: '#059669',
  },
  IQD: {
    code: 'IQD',
    label: 'دیناری عێراقی',
    badge: 'bg-blue-600 text-white border-blue-700',
    soft: 'bg-blue-50 text-blue-800 border-blue-300',
    activeBtn: 'bg-blue-600 text-white border-blue-700 shadow-md shadow-blue-600/20',
    ring: 'border-blue-400 focus:border-blue-600',
    hex: '#2563eb',
  },
  EUR: {
    code: 'EUR',
    label: 'یۆرۆ',
    badge: 'bg-indigo-600 text-white border-indigo-700',
    soft: 'bg-indigo-50 text-indigo-800 border-indigo-300',
    activeBtn: 'bg-indigo-600 text-white border-indigo-700 shadow-md shadow-indigo-600/20',
    ring: 'border-indigo-400 focus:border-indigo-600',
    hex: '#4f46e5',
  },
  GBP: {
    code: 'GBP',
    label: 'پاوەند',
    badge: 'bg-purple-600 text-white border-purple-700',
    soft: 'bg-purple-50 text-purple-800 border-purple-300',
    activeBtn: 'bg-purple-600 text-white border-purple-700 shadow-md shadow-purple-600/20',
    ring: 'border-purple-400 focus:border-purple-600',
    hex: '#7c3aed',
  },
  TRY: {
    code: 'TRY',
    label: 'لیرەی تورکی',
    badge: 'bg-rose-600 text-white border-rose-700',
    soft: 'bg-rose-50 text-rose-800 border-rose-300',
    activeBtn: 'bg-rose-600 text-white border-rose-700 shadow-md shadow-rose-600/20',
    ring: 'border-rose-400 focus:border-rose-600',
    hex: '#e11d48',
  },
  IRR: {
    code: 'IRR',
    label: 'تمەنی ئێرانی',
    badge: 'bg-amber-600 text-white border-amber-700',
    soft: 'bg-amber-50 text-amber-800 border-amber-300',
    activeBtn: 'bg-amber-600 text-white border-amber-700 shadow-md shadow-amber-600/20',
    ring: 'border-amber-400 focus:border-amber-600',
    hex: '#d97706',
  },
}

export function getCurrencyTheme(code) {
  const upper = String(code || '').toUpperCase()
  return (
    CURRENCY_THEMES[upper] || {
      code: upper || '---',
      label: upper || 'دراو',
      badge: 'bg-slate-800 text-white border-slate-900',
      soft: 'bg-slate-100 text-slate-800 border-slate-300',
      activeBtn: 'bg-slate-800 text-white border-slate-900 shadow-md',
      ring: 'border-slate-400 focus:border-slate-600',
      hex: '#334155',
    }
  )
}

function fmt(val) {
  return new Intl.NumberFormat('en-US', { maximumFractionDigits: 2 }).format(Number(val) || 0)
}

/**
 * Format an account's non-zero balances cleanly for live UI chips.
 */
export function getActiveBalances(account) {
  if (!account || !Array.isArray(account.balances)) return []
  return account.balances.filter((b) => Math.abs(Number(b.amount) || 0) >= 0.005)
}

/**
 * Smart Anomaly & Currency-Mismatch Detector.
 * Returns an array of Kurdish warning strings when an entry looks suspicious.
 */
export function detectCurrencyAnomalies({ amount, currencyCode, accounts = [] }) {
  const warnings = []
  const code = String(currencyCode || '').toUpperCase()
  const num = Number(amount) || 0

  // 1. Classic IQD vs USD mistake (typing 1,000 or 2,500 on the IQD tab)
  if (code === 'IQD' && num > 0 && num < 10000) {
    warnings.push(
      `ئاگاداری بڕی زۆر کەم بە دینار (${fmt(num)} IQD)! ئایا بە هەڵە لەسەر تابی دیناریت و مەبەستت ${fmt(num)} دۆلار (USD) بوو؟`
    )
  }

  // 2. Classic USD/EUR/GBP vs IQD mistake (typing 500,000+ on USD tab)
  if (['USD', 'EUR', 'GBP'].includes(code) && num >= 250000) {
    warnings.push(
      `ئاگاداری بڕی زۆر گەورە بە ${code} (${fmt(num)} ${code})! تکایە دڵنیابەرەوە کە ئەم بڕە بە ${code}ـە نەک دینار (IQD).`
    )
  }

  // 3. Suspiciously low IRR (forgetting zeros or wrong tab)
  if (code === 'IRR' && num > 0 && num < 50000) {
    warnings.push(
      `ئاگاداری بڕی زۆر کەم بە تمەن (${fmt(num)} IRR)! تکایە دڵنیابەرەوە سفرەکان یان دراوەکە بە هەڵە دانەنراون.`
    )
  }

  // 4. Account Open-Balance Currency Mismatch (e.g. client owes USD, cashier settles in IQD)
  for (const acc of accounts) {
    if (!acc || acc.type === 'vault' || acc.type === 'expense' || acc.type === 'revenue' || acc.type === 'equity') {
      continue
    }
    const active = getActiveBalances(acc)
    if (active.length === 0) continue

    const hasChosenCurrency = active.some((b) => String(b.currency_code).toUpperCase() === code)
    if (!hasChosenCurrency) {
      const otherList = active
        .map((b) => `${fmt(b.amount)} ${b.currency_code}`)
        .join(' ، ')
      warnings.push(
        `جیاوازی دراو بۆ حیسابی «${acc.name}»: ڕەسیدی کراوەی ئێستای (${otherList})ـە، بەڵام تۆ دراوی (${code})ـت هەڵبژاردووە!`
      )
    }
  }

  return warnings
}

/**
 * Pre-Submit Confirmation Modal with Color-Coded Currency Banner + Smart Anomaly Alerts.
 * Returns true if confirmed, false if user cancels to edit.
 */
export async function confirmFinancialOperation(Swal, { title, currencyCode, amount, lines = [], accounts = [] }) {
  const theme = getCurrencyTheme(currencyCode)
  const warnings = detectCurrencyAnomalies({ amount, currencyCode, accounts })
  const hasWarnings = warnings.length > 0

  const rowsHtml = lines
    .filter((l) => l && l.value !== undefined && l.value !== null && l.value !== '')
    .map(
      (l) => `
        <div style="display:flex;justify-content:space-between;align-items:center;padding:8px 12px;border-bottom:1px dashed #e2e8f0;gap:12px;">
          <span style="font-size:12px;font-weight:700;color:#64748b;">${l.label}</span>
          <span style="font-size:13px;font-weight:900;color:#0f172a;text-align:left;">${l.value}</span>
        </div>`
    )
    .join('')

  const warningsHtml = hasWarnings
    ? `
      <div style="margin-top:14px;padding:12px 14px;border-radius:16px;background:#fef2f2;border:2px solid #ef4444;text-align:right;">
        <div style="font-size:12px;font-weight:900;color:#b91c1c;margin-bottom:6px;">⚠️ ئاگادارکردنەوەی زیرەکی دراو:</div>
        <ul style="margin:0;padding-right:16px;font-size:12px;font-weight:800;color:#991b1b;line-height:1.7;">
          ${warnings.map((w) => `<li>${w}</li>`).join('')}
        </ul>
      </div>`
    : ''

  const result = await Swal.fire({
    title: hasWarnings ? '⚠️ تکایە پێش تۆمارکردن دڵنیابەرەوە!' : title || 'پشتڕاستکردنەوەی مامەڵە',
    html: `
      <div dir="rtl" style="text-align:right;font-family:inherit;">
        <div style="background:${theme.hex};color:#ffffff;border-radius:18px;padding:16px;text-align:center;margin-bottom:14px;box-shadow:0 8px 20px rgba(0,0,0,0.12);">
          <div style="font-size:11px;font-weight:800;opacity:0.9;margin-bottom:4px;">دراوی هەڵبژێردراو: ${theme.label} (${theme.code})</div>
          <div dir="ltr" style="font-size:28px;font-weight:900;font-family:ui-monospace,monospace;letter-spacing:-0.5px;">${fmt(amount)} ${theme.code}</div>
        </div>
        <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:16px;overflow:hidden;">
          ${rowsHtml}
        </div>
        ${warningsHtml}
      </div>
    `,
    icon: hasWarnings ? 'warning' : 'question',
    showCancelButton: true,
    confirmButtonText: hasWarnings ? 'بەڵێ دڵنیام، هەر تۆماری بکە' : 'بەڵێ، تۆماری بکە ✓',
    cancelButtonText: 'پاشگەزبوونەوە و گۆڕین',
    confirmButtonColor: hasWarnings ? '#dc2626' : theme.hex,
    cancelButtonColor: '#64748b',
    background: '#ffffff',
    color: '#0f172a',
    focusCancel: hasWarnings,
    customClass: {
      popup: 'rounded-[2rem] border border-slate-200 shadow-2xl',
      title: 'font-black text-xl',
    },
  })

  return Boolean(result.isConfirmed)
}

/**
 * IUAS Reversal Entry Prompt (قەیدی پێچەوانە بەپێی سیستەمی موەحەدی عێراقی).
 * Returns { confirmed: true, reason } or { confirmed: false }.
 */
export async function promptIuasReversal(Swal, { reference, summary }) {
  const result = await Swal.fire({
    title: 'قەیدی پێچەوانە (IUAS Reversal)',
    html: `
      <div dir="rtl" style="text-align:right;font-size:13px;line-height:1.7;">
        <div style="background:#fffbeb;border:1.5px solid #f59e0b;border-radius:14px;padding:12px 14px;margin-bottom:12px;color:#92400e;font-weight:700;">
          بەپێی <b>سیستەمی موەحەدی عێراقی</b>، قەیدی بنەڕەتی ناسڕێتەوە؛ بەڵکو قەیدێکی پێچەوانەی ڕێک هاوتای (مەدین ↔ داین) تۆمار دەکرێت تا باڵانس ببێتە <b>سفر</b> و مێژووی وردبینی پارێزراو بێت.
        </div>
        <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:12px;padding:10px 12px;margin-bottom:10px;font-weight:800;color:#0f172a;">
          <div>سەرچاوە: <span style="font-family:monospace;">${reference}</span></div>
          ${summary ? `<div style="margin-top:4px;color:#475569;font-size:12px;">${summary}</div>` : ''}
        </div>
        <label style="display:block;font-size:12px;font-weight:800;color:#334155;margin-bottom:6px;">هۆکاری پێچەوانەکردنەوە (تۆمار دەبێت لە وردبینیدا):</label>
      </div>
    `,
    input: 'text',
    inputPlaceholder: 'بۆ نموونە: هەڵەی هەڵبژاردنی دراو (IQD لەجیاتی USD)...',
    inputValue: 'هەڵەی تۆمارکردن / هەڵبژاردنی دراو',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'تۆمارکردنی قەیدی پێچەوانە ↺',
    cancelButtonText: 'پاشگەزبوونەوە',
    confirmButtonColor: '#d97706',
    cancelButtonColor: '#64748b',
    background: '#ffffff',
    color: '#0f172a',
    customClass: {
      popup: 'rounded-[2rem] border border-slate-200 shadow-2xl',
      title: 'font-black text-xl',
    },
  })

  if (!result.isConfirmed) {
    return { confirmed: false, reason: '' }
  }
  return { confirmed: true, reason: (result.value || '').trim() || 'هەڵەی تۆمارکردن' }
}
