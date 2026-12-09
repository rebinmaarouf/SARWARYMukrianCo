<template>
  <div class="space-y-8 animate-fade-in p-2 text-slate-800 dark:text-slate-200 font-sans" dir="rtl">
    <!-- Top Header -->
    <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-6 bg-white dark:bg-slate-900 p-8 md:p-10 rounded-[3rem] border border-slate-200 dark:border-white/10 shadow-sm relative overflow-hidden">
      <div class="absolute top-0 right-0 w-64 h-64 bg-emerald-600/5 rounded-full blur-[100px] -mr-32 -mt-32"></div>
      <div class="relative z-10 text-right">
        <h2 class="text-xs font-black text-emerald-700 dark:text-emerald-400 uppercase tracking-[0.3em] mb-2">Global FX Engine</h2>
        <h1 class="text-3xl md:text-4xl font-black text-slate-900 dark:text-white tracking-tighter mb-2">ناوەندی نرخەکانی ئاڵوگۆڕ (FX Anchor)</h1>
        <p class="text-slate-600 dark:text-slate-400 font-medium text-sm md:text-base">یەکجار نرخی ١٠٠ دۆلار دابنێ — هەموو لقەکان، تێرمیناڵ و ڕاپۆرتەکان خۆکارانە نوێ دەبنەوە</p>
      </div>

      <div class="flex items-center gap-4 relative z-10">
        <div class="px-6 py-4 bg-emerald-50 dark:bg-emerald-500/10 border border-emerald-200 dark:border-emerald-500/20 rounded-[2rem] flex flex-col items-center shadow-xs">
          <span class="text-[10px] font-black text-emerald-700 dark:text-emerald-400 uppercase tracking-[0.3em] mb-1 font-mono">Base Currency</span>
          <div class="flex items-center gap-2">
            <span class="text-3xl font-black text-slate-900 dark:text-white font-mono">IQD</span>
            <span class="text-xs font-black text-emerald-700 dark:text-emerald-400">دیناری عێراقی</span>
          </div>
        </div>
      </div>
    </div>

    <!-- WORLD-CLASS MASTER USD ANCHOR COMMAND PANEL -->
    <div class="bg-gradient-to-br from-slate-900 via-slate-900 to-emerald-950 text-white rounded-[3rem] p-8 md:p-10 border border-emerald-500/30 shadow-2xl relative overflow-hidden">
      <div class="absolute -left-20 -bottom-20 w-72 h-72 bg-emerald-500/10 rounded-full blur-3xl pointer-events-none"></div>

      <div class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
        <div class="lg:col-span-5 space-y-3">
          <div class="inline-flex items-center gap-2 px-3 py-1 bg-emerald-500/20 border border-emerald-400/30 rounded-full">
            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
            <span class="text-[10px] font-black text-emerald-300 uppercase tracking-widest">Master USD Anchor • All Branches</span>
          </div>
          <h2 class="text-2xl md:text-3xl font-black tracking-tight">نرخی ناوەندیی ١٠٠ دۆلار (USD)</h2>
          <p class="text-slate-300 text-xs md:text-sm font-medium leading-relaxed">
            تەنها نرخی بازاڕی <strong>١٠٠ دۆلار بە دینار</strong> بنووسە (بۆ نموونە <span class="font-mono text-emerald-300 font-black">168000</span> یان <span class="font-mono text-emerald-300 font-black">170000</span>). سیستەم خۆی نرخی ١ دۆلار حیساب دەکات و بە یەک کرتە هەموو لقەکان، داشبۆرد، وردبینی، و دراوەکانی پاوەن و یۆرۆ و لیرەش لەسەر بۆرسەی جیهانی نوێ دەکاتەوە.
          </p>
        </div>

        <div class="lg:col-span-7 space-y-5">
          <div class="flex flex-col sm:flex-row gap-4">
            <div class="relative flex-1">
              <span class="absolute right-5 top-2.5 text-[10px] font-black text-emerald-300 uppercase tracking-wider">نرخی ١٠٠ دۆلار بە دینار</span>
              <input
                v-model="anchorUsd100"
                type="number"
                step="50"
                placeholder="168000"
                dir="ltr"
                class="w-full bg-white/10 border-2 border-emerald-400/40 focus:border-emerald-400 text-white font-mono font-black text-3xl rounded-2xl pt-7 pb-3 px-5 outline-none transition-all text-center"
              />
              <span class="absolute left-4 bottom-4 text-xs font-black text-slate-400 font-mono">IQD</span>
            </div>

            <button
              @click="syncMasterUsdAnchor"
              :disabled="syncingAnchor"
              class="px-8 py-5 bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-black text-base rounded-2xl shadow-lg shadow-emerald-500/20 active:scale-95 transition-all disabled:opacity-50 flex items-center justify-center gap-3 whitespace-nowrap"
            >
              <svg v-if="!syncingAnchor" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
              <svg v-else class="animate-spin h-5 w-5" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
              <span>جێگیرکردن بۆ هەموو سیستەم</span>
            </button>
          </div>

          <!-- Auto-sync toggle + Live Global Preview -->
          <div class="bg-white/5 border border-white/10 rounded-2xl p-4 space-y-3">
            <label class="flex items-center justify-between cursor-pointer">
              <div class="flex items-center gap-3">
                <input type="checkbox" v-model="autoSyncGlobal" class="w-5 h-5 rounded text-emerald-500 bg-slate-800 border-white/20 cursor-pointer" />
                <span class="text-xs font-bold text-slate-200">
                  نوێکردنەوەی خۆکاری پاوەن (GBP)، یۆرۆ (EUR) و لیرە (TRY) لەسەر بنەمای بۆرسەی جیهانی
                </span>
              </div>
              <span v-if="liveFxLoaded" class="text-[10px] font-black text-emerald-400 bg-emerald-500/10 px-2.5 py-1 rounded-full border border-emerald-500/20">
                ● Live FX
              </span>
              <span v-else class="text-[10px] font-black text-amber-300 bg-amber-500/10 px-2.5 py-1 rounded-full">
                Offline
              </span>
            </label>

            <!-- Live Preview Strip -->
            <div v-if="anchorUnitPreview > 0" class="grid grid-cols-2 sm:grid-cols-4 gap-2 pt-2 border-t border-white/10 text-center">
              <div class="bg-black/25 rounded-xl p-2">
                <span class="text-[9px] text-slate-400 font-bold block">1 USD</span>
                <span class="text-xs font-mono font-black text-emerald-300">{{ formatNum(anchorUnitPreview) }} IQD</span>
              </div>
              <div v-for="code in ['GBP', 'EUR', 'TRY']" :key="code" class="bg-black/25 rounded-xl p-2">
                <span class="text-[9px] text-slate-400 font-bold block">100 {{ code }} (پێشنیاری جیهانی)</span>
                <span class="text-xs font-mono font-black text-blue-300">
                  {{ getSuggestedBlockRate(code) ? formatNum(Math.round(getSuggestedBlockRate(code))) + ' IQD' : '---' }}
                </span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Currency Management Panel -->
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">
      <!-- Guide Card -->
      <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-white/10 rounded-[3rem] p-8 shadow-sm text-right flex flex-col justify-between">
        <div>
          <div class="w-14 h-14 bg-emerald-50 dark:bg-emerald-500/10 rounded-2xl flex items-center justify-center text-emerald-700 dark:text-emerald-400 mb-5 border border-emerald-200 dark:border-emerald-500/20">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
          </div>
          <h3 class="text-xl font-black text-slate-900 dark:text-white mb-4">ڕێبەری شێوازی بازاڕ (صرافە)</h3>
          <div class="space-y-3 text-xs font-semibold leading-relaxed text-slate-600 dark:text-slate-300">
            <div class="p-4 rounded-2xl bg-slate-50 dark:bg-slate-800/60 border border-slate-100 dark:border-white/5">
              <strong class="text-slate-900 dark:text-white block mb-1">💵 دۆلار، پاوەن، یۆرۆ، لیرە:</strong>
              بە شێوازی بازاڕ <strong>نرخی ١٠٠ یەکە بە دینار</strong> دەنووسرێت (بۆ نموونە: 100$ = 168,000 دینار)، و سیستەم خۆی بە وردیی ١ یەکە لە داتابەیسدا خەزنی دەکات.
            </div>
            <div class="p-4 rounded-2xl bg-amber-50/70 dark:bg-amber-500/10 border border-amber-200/70 dark:border-amber-500/20">
              <strong class="text-amber-900 dark:text-amber-300 block mb-1">🇮🇷 تمەنی ئێرانی (IRR):</strong>
              چونکە نرخی تمەنی بازاڕ لەگەڵ بانکی ئێران جیاوازە، دەتوانیت ڕاستەوخۆ بنووسیت <strong>١٠٠ دۆلار چەند ملیۆن تمەنە</strong> (بۆ نموونە <span class="font-mono">7</span> یان <span class="font-mono">8</span>)، خۆی نرخی ١٠ ملیۆن تمەن بە دینار دەدۆزێتەوە!
            </div>
            <div class="p-4 rounded-2xl bg-emerald-50/70 dark:bg-emerald-500/10 border border-emerald-200/70 dark:border-emerald-500/20">
              <strong class="text-emerald-900 dark:text-emerald-300 block mb-1">🌐 کاریگەری لەسەر هەموو سیستەم:</strong>
              داشبۆرد، هەموو ٤ لقەکە، تێرمیناڵی ئاڵوگۆڕ، ئاگادارکردنەوەی سندوق، پشکنینی زیرەک (Smart Analytics) و ڕاپۆرتی وردبینی هەموویان لەم نرخە ناوەندییە دەخوێننەوە.
            </div>
          </div>
        </div>

        <div class="pt-6 border-t border-slate-100 dark:border-white/5 mt-6 flex items-center justify-between text-slate-500 text-xs font-bold">
          <span>Central FX Engine</span>
          <span class="font-mono">v3.0 Dynamic</span>
        </div>
      </div>

      <!-- Dynamic Currency Rate Cards -->
      <div class="xl:col-span-2 space-y-5">
        <div v-for="c in activeCurrencies" :key="c.id" class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-white/10 rounded-[2.5rem] p-6 md:p-7 hover:border-emerald-400 transition-all duration-300 shadow-sm">
          <div class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-5">
            <!-- Currency Icon & Current Rate Display -->
            <div class="flex items-center gap-4 text-right">
              <div class="w-14 h-14 rounded-2xl flex items-center justify-center text-2xl font-black shadow-xs border border-slate-100 dark:border-white/10 shrink-0"
                   :class="c.code === 'USD' ? 'bg-blue-50 text-blue-700' : c.code === 'GBP' ? 'bg-purple-50 text-purple-700' : c.code === 'EUR' ? 'bg-indigo-50 text-indigo-700' : c.code === 'TRY' ? 'bg-rose-50 text-rose-700' : 'bg-amber-50 text-amber-700'">
                {{ c.symbol }}
              </div>
              <div>
                <div class="flex items-center gap-2 flex-wrap">
                  <h4 class="text-xl font-black text-slate-900 dark:text-white font-mono">{{ c.code }}</h4>
                  <span class="text-xs font-bold text-slate-500">({{ c.name }})</span>
                  <span v-if="c.code !== 'USD' && c.code !== 'IRR' && getSuggestedBlockRate(c.code)" class="text-[10px] font-bold bg-blue-50 dark:bg-blue-500/10 text-blue-700 dark:text-blue-300 px-2 py-0.5 rounded-lg border border-blue-200 dark:border-blue-500/20">
                    جیهانی: {{ formatNum(Math.round(getSuggestedBlockRate(c.code))) }} دینار
                  </span>
                </div>
                <p class="text-slate-600 dark:text-slate-400 text-xs font-semibold mt-1">
                  نرخی فەرمی ئێستا:
                  <span class="text-emerald-700 dark:text-emerald-400 font-mono font-black">{{ formatUnit(c.current_rate) }} دینار</span>
                  <span class="text-slate-300 dark:text-slate-700 font-bold mx-1.5">|</span>
                  بۆ {{ formatNum(getBlockSize(c.code)) }} {{ c.code }}:
                  <span class="text-slate-900 dark:text-white font-mono font-black">{{ formatNum(Math.round(c.current_rate * getBlockSize(c.code))) }} دینار</span>
                </p>
              </div>
            </div>

            <!-- Market Block Input (100 units, or 10M for IRR) -->
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 w-full lg:w-auto font-semibold">
              <!-- Special Toman Helper: 100 USD = X Million Toman -->
              <div v-if="c.code === 'IRR'" class="relative">
                <span class="absolute right-3 top-1.5 text-[9px] font-black text-amber-700 dark:text-amber-400">١٠٠$ = چەند ملیۆن تمەن؟</span>
                <input
                  v-model="tomanPer100Usd"
                  @input="computeTomanFromUsd"
                  type="number"
                  step="any"
                  placeholder="بۆ نموونە: 28"
                  dir="ltr"
                  class="w-full sm:w-44 bg-amber-50/70 dark:bg-amber-500/10 border border-amber-300 dark:border-amber-500/30 text-amber-900 dark:text-amber-200 font-mono font-black text-base rounded-2xl pt-5 pb-2 px-4 outline-none text-center"
                />
              </div>

              <div class="relative flex-1 lg:flex-initial">
                <span class="absolute right-3 top-1.5 text-[9px] font-black text-slate-500">
                  {{ c.code === 'IRR' ? 'نرخی ١٠ ملیۆن تمەن (دینار)' : `نرخی ١٠٠ ${c.code} (دینار)` }}
                </span>
                <input
                  v-model="blockRates[c.code]"
                  type="number"
                  step="any"
                  placeholder="0"
                  dir="ltr"
                  class="w-full lg:w-48 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-white/10 text-emerald-800 dark:text-emerald-300 font-mono font-black text-lg rounded-2xl pt-5 pb-2 px-4 focus:outline-none focus:border-emerald-600 transition-all text-center"
                />
              </div>

              <button
                @click="updateCurrencyRate(c.code)"
                :disabled="updatingId === c.code"
                class="px-5 py-3.5 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-black rounded-2xl shadow-md shadow-emerald-600/10 active:scale-95 flex items-center justify-center gap-2 transition-all whitespace-nowrap"
              >
                <span v-if="updatingId !== c.code">نوێکردنەوە</span>
                <svg v-else class="animate-spin h-4 w-4 text-current" fill="none" viewBox="0 0 24 24">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                </svg>
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue'
import axios from '../../plugins/axios'
import Swal from 'sweetalert2/dist/sweetalert2.esm.all.js'

const currencies = ref([])
const updatingId = ref(null)
const syncingAnchor = ref(false)
const blockRates = ref({})
const anchorUsd100 = ref(168000)
const autoSyncGlobal = ref(true)
const liveCrossRates = ref({})
const liveFxLoaded = ref(false)
const tomanPer100Usd = ref('')

const activeCurrencies = computed(() => currencies.value.filter(c => !c.is_base))

const anchorUnitPreview = computed(() => {
  const val = parseFloat(anchorUsd100.value) || 0
  if (val <= 0) return 0
  return val >= 10000 ? val / 100 : val
})

const getBlockSize = (code) => {
  if (code === 'IQD') return 1
  if (code === 'IRR') return 10000000
  return 100
}

const getSuggestedBlockRate = (code) => {
  const usdUnit = anchorUnitPreview.value
  const unitsPerUsd = liveCrossRates.value[code]
  if (!usdUnit || !unitsPerUsd || unitsPerUsd <= 0) return null
  const unitIqd = usdUnit / unitsPerUsd
  return unitIqd * getBlockSize(code)
}

const computeTomanFromUsd = () => {
  const millions = parseFloat(tomanPer100Usd.value) || 0
  const usd100 = anchorUnitPreview.value * 100
  if (millions > 0 && usd100 > 0) {
    // Example: if 100 USD = 7 million Toman, then 10 million Toman = (10 / 7) * 168,000 IQD
    blockRates.value.IRR = Math.round((10 / millions) * usd100)
  }
}

const fetchLiveGlobalCrossRates = async () => {
  try {
    const res = await fetch('https://api.exchangerate-api.com/v4/latest/USD')
    if (res.ok) {
      const json = await res.json()
      if (json?.rates) {
        liveCrossRates.value = json.rates
        liveFxLoaded.value = true
      }
    }
  } catch (e) {
    console.warn('Live global FX unavailable, manual mode active:', e)
  }
}

const fetchCurrencies = async () => {
  try {
    const { data } = await axios.get('/currencies')
    currencies.value = data.data || data || []

    currencies.value.forEach(c => {
      if (!c.is_base) {
        const blockVal = Math.round((c.current_rate || 0) * getBlockSize(c.code))
        blockRates.value[c.code] = blockVal
        if (c.code === 'USD' && c.current_rate > 1) {
          anchorUsd100.value = Math.round(c.current_rate * 100)
        }
      }
    })
  } catch (err) {
    console.error('Error fetching currencies:', err)
  }
}

const syncMasterUsdAnchor = async () => {
  const val = parseFloat(anchorUsd100.value)
  if (!val || val <= 0) {
    Swal.fire({ icon: 'warning', title: 'ئاگاداری', text: 'تکایە نرخی ١٠٠ دۆلار بە دروستی بنووسە (بۆ نموونە 168000)' })
    return
  }

  syncingAnchor.value = true
  try {
    const crossPayload = {}
    if (autoSyncGlobal.value && liveFxLoaded.value) {
      // Auto-sync GBP, EUR, TRY from global FX (leave IRR to local street rate)
      for (const code of ['GBP', 'EUR', 'TRY']) {
        if (liveCrossRates.value[code]) {
          crossPayload[code] = liveCrossRates.value[code]
        }
      }
    }

    const { data } = await axios.post('/currencies/sync-anchor', {
      usd_rate: val,
      cross_rates: crossPayload,
    })

    await fetchCurrencies()
    window.dispatchEvent(new CustomEvent('fx-rates-updated', { detail: { usdRate: data.usd_unit_rate } }))

    Swal.fire({
      icon: 'success',
      title: 'نرخی ناوەندی نوێکرایەوە!',
      text: `نرخی ١٠٠ دۆلار جێگیرکرا لەسەر ${formatNum(data.usd_100_rate)} دینار و هەموو لقەکان و ڕاپۆرتەکان نوێکرانەوە.`,
      confirmButtonColor: '#10b981',
    })
  } catch (err) {
    console.error(err)
    Swal.fire({ icon: 'error', title: 'هەڵە', text: 'نەتوانرا نرخە ناوەندییەکان نوێ بکرێنەوە' })
  } finally {
    syncingAnchor.value = false
  }
}

const updateCurrencyRate = async (code) => {
  const rawBlock = parseFloat(blockRates.value[code])
  if (!rawBlock || rawBlock <= 0) {
    Swal.fire({ icon: 'warning', title: 'ئاگاداری', text: 'تکایە نرخێکی دروست بنووسە' })
    return
  }

  // Convert market block (e.g. 168000 for 100 USD, or 240000 for 10M IRR) to exact unit IQD rate
  const blockSize = getBlockSize(code)
  const unitRate = (code === 'USD' && rawBlock < 10000) ? rawBlock : (rawBlock / blockSize)

  updatingId.value = code
  try {
    await axios.post('/currencies/update-rate', {
      to: code,
      rate: unitRate,
    })

    await fetchCurrencies()
    if (code === 'USD') {
      window.dispatchEvent(new CustomEvent('fx-rates-updated', { detail: { usdRate: unitRate } }))
    }

    Swal.fire({
      icon: 'success',
      title: 'نرخ جێگیرکرا',
      text: `نرخی فەرمی ${code} (${formatNum(Math.round(unitRate * blockSize))} دینار بۆ ${formatNum(blockSize)} ${code}) جێگیرکرا`,
      confirmButtonColor: '#10b981',
    })
  } catch (err) {
    console.error(err)
    Swal.fire({ icon: 'error', title: 'هەڵە', text: 'نەتوانرا نرخەکە جێگیر بکرێت' })
  } finally {
    updatingId.value = null
  }
}

function formatNum(val) {
  return new Intl.NumberFormat().format(val || 0)
}

function formatUnit(val) {
  if (!val) return '0'
  return new Intl.NumberFormat(undefined, { maximumFractionDigits: 6 }).format(val)
}

onMounted(async () => {
  await Promise.all([fetchCurrencies(), fetchLiveGlobalCrossRates()])
})
</script>

<style scoped>
.animate-fade-in { animation: fadeIn 0.6s ease-out; }
@keyframes fadeIn { from { opacity: 0; transform: translateY(14px); } to { opacity: 1; transform: translateY(0); } }
</style>
