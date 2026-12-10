<template>
  <div class="min-h-screen bg-transparent text-slate-900 dark:text-slate-100 p-2 md:p-6 font-sans pb-32">
    
    <!-- Professional FX Header -->
    <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-6 mb-10 no-print">
      <div dir="rtl">
        <h1 class="text-3xl md:text-5xl font-black tracking-tighter mb-2 text-slate-900">تێرمیناڵی ئاڵوگۆڕی دراوەکان</h1>
        <p class="text-slate-500 text-sm font-medium uppercase tracking-widest">سیستەمی زیرەکی کڕین و فرۆشتنی دراوە جیاوازەکان</p>
      </div>
      
      <div class="flex items-center gap-4 bg-white p-4 rounded-3xl border border-slate-200 shadow-sm">
         <div class="text-right">
            <span class="text-[9px] font-black text-slate-500 uppercase block">نرخی فەرمی دۆلار (سیستم)</span>
            <span dir="ltr" class="inline-block text-xl font-mono font-black text-emerald-600 tabular-nums">100 USD = {{ formatNum(Math.round(usdRate * 100)) }} <span class="text-xs text-slate-600">IQD</span></span>
         </div>
         <div class="w-px h-10 bg-slate-200"></div>
         <button @click="fetchData" class="p-2 hover:bg-slate-100 rounded-xl transition-all text-slate-600 hover:text-slate-900">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
         </button>
      </div>
    </div>

    <!-- Base Currency Toggle (Cross-Currency) -->
    <div class="flex justify-center mb-8 no-print" dir="rtl">
      <div class="bg-white p-1.5 rounded-2xl border border-slate-200 shadow-sm flex items-center gap-1">
        <button @click="setBaseCurrency('IQD')" :class="['px-6 py-2.5 rounded-xl text-xs font-black uppercase tracking-widest transition-all', baseCurrency === 'IQD' ? 'bg-slate-900 text-white shadow-md' : 'text-slate-600 hover:bg-slate-100']">
          ئاڵوگۆڕ بەرامبەر دینار (IQD)
        </button>
        <button @click="setBaseCurrency('USD')" :class="['px-6 py-2.5 rounded-xl text-xs font-black uppercase tracking-widest transition-all', baseCurrency === 'USD' ? 'bg-blue-600 text-white shadow-md shadow-blue-600/20' : 'text-slate-600 hover:bg-slate-100']">
          ئاڵوگۆڕ بەرامبەر دۆلار (USD)
        </button>
      </div>
    </div>

    <!-- Currency Pair Grid -->
    <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-3 mb-10 no-print">
      <button v-for="p in pairs" :key="p.id" @click="selectPair(p)"
        :class="['relative p-4 rounded-3xl border transition-all duration-500 group overflow-hidden', 
          activePair.id === p.id ? 'bg-blue-600 border-blue-400 shadow-xl shadow-blue-600/20 scale-105 z-10' : 'bg-white border-slate-200 shadow-xs hover:border-slate-300']">
        <div class="relative z-10 text-center">
           <span class="text-[9px] font-black uppercase tracking-widest transition-colors block mb-1" :class="activePair.id === p.id ? 'text-blue-100' : 'text-slate-500'">ئاڵوگۆڕی</span>
           <div class="flex items-center justify-center gap-1">
              <span class="text-lg font-black tracking-tighter" :class="activePair.id === p.id ? 'text-white' : 'text-slate-900'">{{ p.primary }}</span>
              <span class="text-[10px] font-bold" :class="activePair.id === p.id ? 'text-blue-100' : 'text-slate-400'">بەرامبەر</span>
              <span class="text-lg font-black tracking-tighter" :class="activePair.id === p.id ? 'text-white' : 'text-slate-600'">{{ p.secondary }}</span>
           </div>
        </div>
      </button>
    </div>

    <!-- Trading Interface -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-12 no-print">
      
      <!-- BUY/SELL Unified Panel (Color-Coded Enterprise Deal Cards) -->
      <div v-for="tradeType in ['buy', 'sell']" :key="tradeType" 
        :class="['group relative bg-white rounded-[3rem] border-2 p-8 md:p-10 overflow-hidden transition-all duration-300 shadow-sm', 
          tradeType === 'buy' ? 'border-emerald-200/90 hover:border-emerald-500 shadow-emerald-950/5' : 'border-rose-200/90 hover:border-rose-500 shadow-rose-950/5']">
        <!-- Top Color Distinction Bar -->
        <div class="absolute top-0 left-0 right-0 h-2" :class="tradeType === 'buy' ? 'bg-gradient-to-l from-emerald-500 to-emerald-600' : 'bg-gradient-to-l from-rose-500 to-rose-600'"></div>
        
        <div class="flex justify-between items-center mb-8 relative z-10" dir="rtl">
          <div class="flex items-center gap-4">
             <div :class="['w-14 h-14 rounded-2xl flex items-center justify-center border transition-all', 
               tradeType === 'buy' ? 'bg-emerald-50 border-emerald-200 text-emerald-600' : 'bg-rose-50 border-rose-200 text-rose-600']">
                <svg v-if="tradeType === 'buy'" class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"/></svg>
                <svg v-else class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M20 12H4"/></svg>
             </div>
              <div>
                <div class="flex items-center gap-2">
                  <h2 class="text-2xl font-black text-slate-900 tracking-tight">{{ tradeType === 'buy' ? 'وەرگرتنی دراو لە مشتەری' : 'پێدانی دراو بە مشتەری' }}</h2>
                  <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black border" :class="tradeType === 'buy' ? 'bg-emerald-600 text-white border-emerald-700' : 'bg-rose-600 text-white border-rose-700'">
                    {{ tradeType === 'buy' ? 'کڕین • BUY' : 'فرۆشتن • SELL' }}
                  </span>
                </div>
                <span :class="['text-[11px] font-black block mt-1', tradeType === 'buy' ? 'text-emerald-700' : 'text-rose-700']">
                   مشتەری {{ activePair.primary }} {{ tradeType === 'buy' ? 'دەدات بە ئێمە' : 'لێمان وەردەگرێت' }}
                </span>
             </div>
          </div>
          <div class="text-left">
             <span class="text-[9px] font-black text-slate-500 uppercase block">نرخی فەرمی سیستم (لە ڕێکخستنی دراوەکان)</span>
             <span dir="ltr" class="inline-block text-lg font-mono font-black text-slate-800 tabular-nums" :class="getSystemRateDisplay() === 'دیاری نەکراوە' ? 'text-rose-600 text-sm' : ''">{{ getSystemRateDisplay() }}</span>
          </div>
        </div>

        <div class="space-y-4 md:space-y-6 relative z-10" dir="rtl">
          <!-- Input Grid -->
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 md:gap-6">
            <div class="space-y-2">
              <label class="text-[10px] font-black text-slate-500 uppercase tracking-widest px-2">بڕی {{ activePair.primary }}</label>
              <div class="relative">
                <input :ref="el => { amountRefs[tradeType] = el }" v-model="forms[tradeType].primary_text" @input="calculate(tradeType, 'primary')" @blur="validateField(tradeType, 'amount')" type="text" placeholder="0.00"
                  class="w-full bg-slate-50 border border-slate-200 rounded-3xl p-5 text-3xl font-black text-slate-900 focus:border-blue-600 outline-none transition-all shadow-xs" />
                <span class="absolute left-6 top-1/2 -translate-y-1/2 text-slate-400 font-black text-sm uppercase">{{ activePair.primary }}</span>
              </div>
            </div>
            
            <div class="flex flex-col gap-3">
              <div class="space-y-2">
                <div class="flex items-center justify-between px-2 gap-2">
                  <label class="text-[10px] font-black text-slate-500 uppercase tracking-widest">{{ activePair.rateLabel }}</label>
                  <button type="button" @click="resetToOfficialRate(tradeType)" class="text-[10px] font-black text-blue-600 hover:text-blue-800 underline underline-offset-2 whitespace-nowrap">
                    نرخی فەرمی ↺
                  </button>
                </div>
                <div class="relative">
                  <input :ref="el => { rateRefs[tradeType] = el }" v-model="forms[tradeType].rate_text" @input="calculate(tradeType, 'rate')" @blur="validateField(tradeType, 'rate')" type="text" inputmode="decimal" dir="ltr"
                    :class="['w-full bg-slate-50 border-2 rounded-3xl p-5 text-3xl font-mono font-black outline-none transition-all shadow-xs text-right tabular-nums',
                      Math.abs(getRateDeviation(tradeType)) >= 15 ? 'border-rose-500 text-rose-600 bg-rose-50/40' : (Math.abs(getRateDeviation(tradeType)) >= 3 ? 'border-amber-400 text-amber-700 bg-amber-50/40' : 'border-slate-200 text-blue-600 focus:border-blue-600')]" />
                </div>
                <!-- Live Fat-Finger Rate Guard Banner -->
                <div v-if="Math.abs(getRateDeviation(tradeType)) >= 3" class="px-3.5 py-2 rounded-xl text-[11px] font-black flex items-center justify-between gap-2 border"
                  :class="Math.abs(getRateDeviation(tradeType)) >= 15 ? 'bg-rose-50 text-rose-700 border-rose-300' : 'bg-amber-50 text-amber-800 border-amber-300'">
                  <span>⚠️ جیاوازیی نرخ لە بازاڕ: <b class="font-mono" dir="ltr">{{ getRateDeviation(tradeType) > 0 ? '+' : '' }}{{ getRateDeviation(tradeType).toFixed(1) }}%</b></span>
                  <button type="button" @click="resetToOfficialRate(tradeType)" class="underline font-black">چاککردنەوە</button>
                </div>
              </div>
              
              <!-- Smart Cross-Rate Input (Only for IQD base) -->
              <div v-if="baseCurrency === 'IQD' && activePair.primary !== 'USD' && activePair.primary !== 'IQD'" class="bg-blue-50 border border-blue-200 rounded-2xl p-3 flex items-center justify-between">
                <div class="text-right">
                  <span class="text-[8px] font-black text-blue-700 uppercase block">هەر {{ formatNum(1 / activePair.multiplier) }} {{ activePair.primary }} چەند دۆلار دەکات؟</span>
                  <input v-model="forms[tradeType].rate_vs_usd" @input="calculateFromUsd(tradeType)" type="text" placeholder="0.00"
                    class="bg-transparent border-none text-slate-900 font-black text-sm outline-none w-32 p-0 mt-1" />
                </div>
                <div class="text-blue-600">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                </div>
              </div>
            </div>
          </div>

          <!-- Total Result Panel -->
          <div class="bg-slate-50 p-6 md:p-8 rounded-[2rem] md:rounded-[3rem] border border-slate-200 shadow-inner flex flex-col items-center justify-center relative overflow-hidden group/total">
             <label class="text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 z-10">کۆی گشتی بە {{ activePair.secondary }} {{ activePair.secondary === 'USD' ? '(دۆلار)' : '(دینار)' }}</label>
             <div class="flex items-baseline gap-2 md:gap-3 z-10" dir="ltr">
                <span class="text-4xl md:text-6xl font-mono font-black text-slate-900 tracking-tighter tabular-nums">{{ forms[tradeType].secondary_text || '0' }}</span>
                <span class="text-lg md:text-xl font-black text-slate-600">{{ activePair.secondary }}</span>
             </div>

             <!-- Beginner-Friendly Live Explanation Strip -->
             <div class="mt-3 px-4 py-2 rounded-2xl bg-white border border-slate-200 text-xs font-bold text-slate-600 text-center z-10">
                <span v-if="tradeType === 'buy'">
                  📥 تۆ <strong class="text-emerald-700 font-mono" dir="ltr">{{ forms[tradeType].primary_text || '0' }} {{ activePair.primary }}</strong> وەردەگریت ← لە بەرامبەردا <strong class="text-slate-900 font-mono" dir="ltr">{{ forms[tradeType].secondary_text || '0' }} {{ activePair.secondary }}</strong> دەدەیت
                </span>
                <span v-else>
                  📤 تۆ <strong class="text-rose-700 font-mono" dir="ltr">{{ forms[tradeType].primary_text || '0' }} {{ activePair.primary }}</strong> دەدەیت ← لە بەرامبەردا <strong class="text-slate-900 font-mono" dir="ltr">{{ forms[tradeType].secondary_text || '0' }} {{ activePair.secondary }}</strong> وەردەگریت
                </span>
                <div v-if="getFormulaHint(tradeType)" class="text-[10px] text-slate-400 font-mono mt-1" dir="ltr">
                  {{ getFormulaHint(tradeType) }}
                </div>
             </div>

             <!-- Estimated Profit Indicator -->
             <div v-if="forms[tradeType].profit != 0" class="mt-3 px-6 py-2 rounded-full text-[11px] font-black flex items-center gap-2 z-10"
                :class="forms[tradeType].profit > 0 ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-rose-50 text-rose-700 border border-rose-200'">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                جیاوازی لەگەڵ نرخی فەرمی: <span dir="ltr" class="font-mono">{{ forms[tradeType].profit > 0 ? '+' : '' }}{{ formatNum(forms[tradeType].profit) }} {{ activePair.secondary === 'USD' ? '$' : 'IQD' }}</span>
             </div>
          </div>

          <!-- Vault & Client Selection + Live Liquidity Guard -->
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
             <div class="space-y-2">
                <span class="text-[9px] font-black text-slate-500 uppercase px-3 tracking-widest">پارە بدە لە (سەرچاوە)</span>
                <select v-model="forms[tradeType].vault_from_id" class="w-full bg-slate-50 border border-slate-200 rounded-2xl p-4 text-xs font-bold text-slate-900 outline-none focus:border-blue-600 transition-all appearance-none">
                   <option v-for="v in vaults" :key="v.id" :value="v.id">{{ v.name }} ({{ v.code }})</option>
                </select>
                <!-- Live Outgoing Currency Balance Check -->
                <div v-if="forms[tradeType].vault_from_id" class="flex items-center justify-between px-3 py-1.5 rounded-xl text-[11px] font-black border"
                  :class="isVaultInsufficient(tradeType) ? 'bg-rose-50 text-rose-700 border-rose-300' : 'bg-slate-50 text-slate-600 border-slate-200'">
                  <span>باڵانسی بەردەست ({{ getOutgoingCurrency(tradeType) }}):</span>
                  <span class="font-mono" dir="ltr">{{ formatNum(getOutgoingVaultBalance(tradeType)) }} {{ getOutgoingCurrency(tradeType) }}</span>
                </div>
                <div v-if="isVaultInsufficient(tradeType)" class="text-[11px] font-black text-rose-600 px-2">
                  ⚠️ باڵانسی قاصەکە بەشی ئەم بڕە دەرچووە ناکات!
                </div>
             </div>
             <div class="space-y-2">
                <span class="text-[9px] font-black text-slate-500 uppercase px-3 tracking-widest">پارە بخەرە ناو (سندوق)</span>
                <select v-model="forms[tradeType].vault_to_id" class="w-full bg-slate-50 border border-slate-200 rounded-2xl p-4 text-xs font-bold text-slate-900 outline-none focus:border-blue-600 transition-all appearance-none">
                   <option v-for="v in vaults" :key="v.id" :value="v.id">{{ v.name }} ({{ v.code }})</option>
                </select>
                <div v-if="forms[tradeType].vault_to_id" class="flex items-center justify-between px-3 py-1.5 rounded-xl text-[11px] font-black bg-emerald-50/70 text-emerald-800 border border-emerald-200">
                  <span>باڵانسی ئێستا ({{ getIncomingCurrency(tradeType) }}):</span>
                  <span class="font-mono" dir="ltr">{{ formatNum(getIncomingVaultBalance(tradeType)) }} {{ getIncomingCurrency(tradeType) }}</span>
                </div>
             </div>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
             <div class="space-y-2 relative">
                <span class="text-[9px] font-black text-slate-500 uppercase px-3 tracking-widest">حیسابی مشتەری (ئەگەر قەرز بوو)</span>
                <div class="relative">
                  <input v-model="forms[tradeType].account_search" @focus="showResults = tradeType" @input="searchAccounts(tradeType)" type="text" placeholder="بگەڕێ بۆ ناو یان کۆد..."
                    class="w-full bg-slate-50 border border-slate-200 rounded-2xl p-4 text-xs font-bold text-slate-900 outline-none focus:border-blue-600" />
                  <div v-if="showResults === tradeType && filteredAccounts.length" class="absolute bottom-full left-0 right-0 mb-3 bg-white border border-slate-200 rounded-2xl z-50 shadow-2xl p-2 space-y-1 max-h-60 overflow-y-auto">
                    <button v-for="acc in filteredAccounts" :key="acc.id" @click="selectAccount(acc, tradeType)" class="w-full text-right p-3 hover:bg-slate-50 rounded-xl flex justify-between items-center group">
                      <span class="font-bold text-slate-900 text-xs group-hover:text-blue-600">{{ acc.name }}</span>
                      <span class="text-[9px] font-black bg-slate-100 text-slate-600 px-2 py-1 rounded-lg">{{ acc.code }}</span>
                    </button>
                  </div>
                </div>
             </div>
             <div class="space-y-2">
                <span class="text-[9px] font-black text-slate-500 uppercase px-3 tracking-widest">ناوی کڕیار یان تێبینی</span>
                <input v-model="forms[tradeType].client_name" type="text" placeholder="بۆ نموونە: کاک ئاسۆ..." class="w-full bg-slate-50 border border-slate-200 rounded-2xl p-4 text-xs font-bold text-slate-900 outline-none focus:border-blue-600" />
             </div>
          </div>

          <!-- Final Submit Action -->
          <button @click="submitTrade(tradeType)" :disabled="loading || !forms[tradeType].primary_text"
            :class="['w-full py-6 text-xl font-black rounded-3xl shadow-lg transition-all active:scale-[0.98] disabled:opacity-20 uppercase tracking-tighter', 
              tradeType === 'buy' ? 'bg-emerald-600 text-white shadow-emerald-600/20 hover:bg-emerald-700' : 'bg-rose-600 text-white shadow-rose-600/20 hover:bg-rose-700']">
            تۆمارکردنی {{ tradeType === 'buy' ? 'کڕین' : 'فرۆشتن' }}ی {{ activePair.primary }}
          </button>
        </div>
      </div>
    </div>

    <!-- Live Transaction Ledger -->
    <div class="bg-white border border-slate-200 rounded-[4rem] overflow-hidden shadow-sm no-print">
      <div class="p-10 border-b border-slate-100 flex flex-col md:flex-row justify-between items-start md:items-center gap-6" dir="rtl">
        <div>
           <h3 class="text-2xl font-black text-slate-900 tracking-tight">مێژووی ئاڵوگۆڕەکان</h3>
           <p class="text-slate-500 text-xs font-bold mt-1">لیستی دوایین مامەڵە جێبەجێکراوەکان</p>
        </div>
        
        <!-- Advanced Interactive Search -->
        <div class="flex items-center gap-3 bg-slate-50 px-4 py-3 border border-slate-200 rounded-2xl w-full md:max-w-md">
          <span class="text-slate-400 text-sm">🔍</span>
          <input v-model="tableSearch"
                 type="text"
                 placeholder="بگەڕێ بەپێی: ناسنامە # (بۆ نمونە: 44)، مشتەری، بڕ یان نرخ..."
                 class="bg-transparent text-slate-900 border-0 outline-none ring-0 w-full text-xs font-black placeholder:text-slate-400" />
          <button v-if="tableSearch" @click="tableSearch = ''" class="text-slate-400 hover:text-slate-900 font-bold text-xs">✕</button>
        </div>

        <div class="flex gap-2 bg-slate-50 p-2 rounded-2xl border border-slate-200">
           <button v-for="f in ['هەمووی', 'buy', 'sell']" :key="f" @click="tableFilter = (f === 'هەمووی' ? 'all' : f)"
             class="px-8 py-3 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all"
             :class="(tableFilter === f || (f === 'هەمووی' && tableFilter === 'all')) ? 'bg-blue-600 text-white' : 'text-slate-600 hover:text-slate-900'">
             {{ f === 'all' ? 'هەمووی' : f }}
           </button>
        </div>
      </div>
      
      <div class="overflow-x-auto scrollbar-thin">
        <table class="w-full text-right min-w-[1100px]" dir="rtl">
          <thead>
            <tr class="bg-slate-50 text-slate-600 text-[10px] font-black uppercase tracking-[0.2em] border-b border-slate-200 transition-colors">
              <th class="px-8 py-5 text-right">ناسنامە #</th>
              <th class="px-8 py-5 text-right">کات و بەروار</th>
              <th class="px-8 py-5 text-center">جۆری جوڵە</th>
              <th class="px-8 py-5 text-right">ناوی مشتەری</th>
              <th class="px-8 py-5 text-right">بڕی مامەڵە</th>
              <th class="px-8 py-5 text-center">نرخی گۆڕینەوە</th>
              <th class="px-8 py-5 text-left">قازانجی ڕاستەقینە</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100 font-semibold text-slate-700 bg-white">
            <tr v-for="t in filteredTransactions" :key="t.id" class="group hover:bg-slate-50/90 transition-all border-b border-slate-100 last:border-0" :class="t.reversed_at ? 'bg-amber-50/50 opacity-75' : ''">
              <td class="px-8 py-5">
                <div class="flex flex-col items-start gap-1">
                  <span class="px-3 py-1.5 bg-slate-100 border border-slate-200 text-slate-800 rounded-xl text-xs font-mono font-black transition-colors">
                    #{{ t.id }}
                  </span>
                  <span v-if="t.reversed_at" class="text-[10px] font-black px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 border border-amber-300" :title="t.reversal_reason || 'قەیدی پێچەوانە'">پووچەڵکراوە ↺</span>
                </div>
              </td>
              <td class="px-8 py-5 text-slate-600 font-bold text-xs">{{ formatFullTime(t.created_at) }}</td>
              <td class="px-8 py-5 text-center">
                <span class="px-4 py-1.5 rounded-xl text-[11px] font-black uppercase" :class="t.type === 'buy' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-rose-50 text-rose-700 border border-rose-200'">
                  {{ t.type === 'buy' ? 'کڕین' : 'فرۆشتن' }}
                </span>
              </td>
              <td class="px-8 py-5">
                <div class="flex flex-col">
                   <span v-if="t.client_name || t.account?.name" class="text-slate-900 font-bold text-sm">{{ t.client_name || t.account?.name }}</span>
                   <span v-else class="inline-flex items-center w-fit px-2.5 py-0.5 rounded-lg bg-slate-100 text-slate-600 text-xs font-bold">نەقد (قاصە)</span>
                   <span v-if="t.account?.code" class="text-[10px] text-slate-500 font-mono font-black uppercase mt-0.5">{{ t.account?.code }}</span>
                   <span v-if="t.reversed_at && t.reversal_reason" class="text-[10px] text-amber-700 font-bold mt-0.5">{{ t.reversal_reason }}</span>
                </div>
              </td>
              <td class="px-8 py-5">
                <div class="flex flex-col items-end w-fit" dir="ltr">
                   <span class="font-mono font-black text-lg tracking-tight tabular-nums" :class="t.reversed_at ? 'line-through text-slate-400' : 'text-slate-900'">{{ formatNum(t.primary_amount) }} <span class="text-xs font-bold text-blue-600">{{ t.primary_currency }}</span></span>
                   <span class="text-xs text-slate-500 font-mono font-bold tabular-nums" :class="t.reversed_at ? 'line-through' : ''">{{ formatNum(t.secondary_amount) }} {{ t.secondary_currency }}</span>
                </div>
              </td>
              <td class="px-8 py-5 text-center font-black text-slate-800 font-mono text-sm tabular-nums">{{ formatNum(t.rate) }}</td>
              <td class="px-8 py-5 text-left flex items-center justify-end gap-3">
                 <span class="font-black text-lg font-mono tabular-nums" dir="ltr" :class="t.reversed_at ? 'line-through text-slate-400' : (t.profit > 0 ? 'text-emerald-600' : (t.profit < 0 ? 'text-rose-600' : 'text-slate-500'))">
                    {{ t.profit > 0 ? '+' : '' }}{{ formatNum(t.profit) }} <span class="text-xs">{{ t.secondary_currency }}</span>
                 </span>
                 <button type="button" @click="printInvoice(t)" class="p-2 hover:bg-slate-100 rounded-xl text-slate-500 hover:text-slate-900 transition-all" title="چاپکردنی وەسڵ">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                 </button>
                 <button type="button" v-if="!t.reversed_at" @click="reverseTransaction(t)" class="p-2 bg-amber-50 hover:bg-amber-600 rounded-xl text-amber-700 hover:text-white border border-amber-200 transition-all" title="قەیدی پێچەوانە (IUAS Reversal)">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/></svg>
                 </button>
                 <button type="button" v-if="authStore.isSuperAdmin || authStore?.permissions?.includes('delete_records') || authStore?.permissions?.includes('delete journals')" @click="deleteTransaction(t)" class="p-2 hover:bg-rose-50 rounded-xl text-slate-500 hover:text-rose-600 transition-all" title="سڕینەوەی مامەڵە">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                 </button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Print Template (Invisible) -->
    <div v-if="printingTx" id="print-area" class="print-only-container text-black" dir="rtl">
       <div class="pb-6">
          <div class="text-center mb-4">
             <div class="flex items-center justify-center gap-2 mb-1">
                <img src="/logo.png" class="w-10 h-10 grayscale" @error="(e) => e.target.style.display='none'" />
                <h2 class="text-base font-black tracking-tight text-black">کۆمپانیای سەروەری موکریان</h2>
             </div>
             <p class="text-[9px] font-bold text-black opacity-70">نوسینگەی فەرمی ئاڵوگۆڕی دراوەکان</p>
             <p class="text-[9px] font-bold text-slate-700 mt-0.5">لقی: {{ printingTx.branch?.name || '---' }}</p>
             <p class="text-[8px] text-slate-500 font-mono">Ref ID: #TX-{{ printingTx.id }}</p>
          </div>

          <!-- Transaction Type Bar -->
          <div class="bg-black text-white text-center py-1 text-xs font-black rounded mb-3 uppercase tracking-wider">
             {{ printingTx.type === 'buy' ? 'کڕینی دراو (BUY)' : 'فرۆشتنی دراو (SELL)' }}
          </div>

          <!-- Voucher Details -->
          <div class="space-y-1 text-[10px] border-b border-dashed border-slate-300 pb-2 mb-3">
             <div class="flex justify-between">
                <span class="font-bold opacity-60">بەروار و کات:</span>
                <span class="font-bold font-mono">{{ formatFullTime(printingTx.created_at) }}</span>
             </div>
             <div class="flex justify-between">
                <span class="font-bold opacity-60">مشتەری:</span>
                <span class="font-black">{{ printingTx.client_name || printingTx.account?.name || 'مشتەری گشتی' }}</span>
             </div>
             <div class="flex justify-between" v-if="printingTx.user?.name">
                <span class="font-bold opacity-60">ئەنجامدەر:</span>
                <span class="font-bold">{{ printingTx.user?.name }}</span>
              </div>
          </div>

          <!-- Financial Calculation Block -->
          <div class="bg-slate-100 p-2.5 rounded-lg mb-3">
             <div class="flex justify-between items-center mb-1">
                <span class="text-[8px] font-black uppercase opacity-60">بڕی سەرەکی:</span>
                <span class="text-base font-black font-mono text-black">{{ formatNum(printingTx.primary_amount) }} {{ printingTx.primary_currency }}</span>
             </div>
             <div class="flex justify-between items-center mb-1">
                <span class="text-[8px] font-black uppercase opacity-60">نرخی ئاڵوگۆڕ:</span>
                <span class="text-[11px] font-black font-mono text-black">@ {{ formatNum(printingTx.rate) }}</span>
             </div>
             <div class="h-px bg-slate-300 my-1.5"></div>
             <div class="flex justify-between items-center mb-1">
                <span class="text-[9px] font-black uppercase text-black">کۆی گشتی:</span>
                <span class="text-lg font-black font-mono text-black">{{ formatNum(printingTx.secondary_amount) }} {{ printingTx.secondary_currency }}</span>
             </div>
          </div>

          <!-- Signature and Cryptographic Seal -->
          <div class="text-center space-y-2 py-2">
             <div class="text-[8px] font-mono text-slate-500 flex justify-center items-center gap-1">
                <span>🔒 INTEGRITY SEAL:</span>
                <span class="font-bold text-black">SM-v2-TX-{{ printingTx.id }}-{{ Math.abs(printingTx.profit || 0) }}</span>
             </div>
             <p class="text-[8px] font-bold leading-relaxed text-slate-700">
                «سوپاس بۆ هەڵبژاردنتان. تکایە پێش بەجێهێشتنی نوسینگە لە ڕاستی بڕی داراییەکە دڵنیا ببنەوە.»
             </p>
          </div>

          <div class="flex justify-between text-[8px] font-black pt-4 border-t border-dashed border-slate-200">
             <div class="w-24 border-t border-black pt-1 text-center">واژۆی ژمێریار</div>
             <div class="w-24 border-t border-black pt-1 text-center">واژۆی کڕیار</div>
          </div>
       </div>
    </div>

    <!-- A4 Print Template (Invisible) -->
    <div v-if="printingTx" id="print-area-a4" class="print-only-container text-black" dir="rtl">
       <template v-for="i in 2" :key="i">
          <div class="print-voucher">
             <!-- Header -->
             <div class="flex justify-between items-center border-b border-black pb-1 mb-2">
                <div class="flex items-center gap-2">
                   <img src="/logo.png" class="h-10 w-10 object-contain grayscale" />
                   <div>
                      <h1 class="text-base font-black text-black">کۆمپانیای سەروەری موکریان</h1>
                      <p class="text-[10px] font-bold text-black uppercase">SARWARY MUKRIAN / EXCHANGE VOUCHER</p>
                      <p class="text-[10px] font-bold text-slate-700 mt-0.5">لقی: {{ printingTx.branch?.name || '---' }}</p>
                   </div>
                </div>
                <div class="text-left" dir="ltr">
                   <h2 class="text-sm font-black text-black leading-none">EXCHANGE SLIP</h2>
                   <p class="text-[10px] font-black mt-0.5">REF: #TX-{{ printingTx.id }}</p>
                </div>
             </div>

             <!-- Basic Info Grid -->
             <div class="grid grid-cols-3 gap-2 mb-2 text-[10px] text-black">
                <div class="border border-black p-1.5 rounded">
                   <span class="font-black block text-slate-500 text-[8px]">بەروار / Date</span>
                   <span class="text-xs font-black">{{ formatFullTime(printingTx.created_at) }}</span>
                </div>
                <div class="border border-black p-1.5 rounded">
                   <span class="font-black block text-slate-500 text-[8px]">مشتەری / Client</span>
                   <span class="text-xs font-black">{{ printingTx.client_name || printingTx.account?.name || 'مشتەری گشتی' }}</span>
                </div>
                <div class="border border-black p-1.5 rounded text-left" dir="ltr">
                   <span class="font-black block text-slate-500 text-[8px]">Operation Status</span>
                   <span class="text-xs font-black text-emerald-700">✓ PROCESSED & VERIFIED</span>
                </div>
             </div>

             <!-- Transaction Detail Table -->
             <div class="border border-black mb-2">
                <div class="bg-black text-white px-3 py-1 flex justify-between text-[9px] font-black uppercase">
                   <span>ووردەکاری ئاڵوگۆڕ / Transaction Details</span>
                   <span>کۆتایی / Calculation</span>
                </div>
                <div class="flex">
                   <!-- Details -->
                   <div class="flex-1 p-2 border-l border-black flex flex-col gap-1 text-right">
                      <div class="grid grid-cols-2 gap-2">
                         <div>
                            <span class="text-[8px] font-black text-slate-500 uppercase block font-sans">جۆری مامەڵە / Transaction Type</span>
                            <span class="text-xs font-black" :class="printingTx.type === 'buy' ? 'text-emerald-600' : 'text-rose-600'">
                               {{ printingTx.type === 'buy' ? 'کڕینی دراو (BUY)' : 'فرۆشتنی دراو (SELL)' }}
                            </span>
                         </div>
                         <div>
                            <span class="text-[8px] font-black text-slate-500 uppercase block font-sans">ئەنجامدەر / Authorized By</span>
                            <span class="text-xs font-black text-black">{{ printingTx.user?.name || 'Admin' }}</span>
                         </div>
                      </div>
                      <div class="border-t border-slate-200 pt-1">
                         <span class="text-[8px] font-black text-slate-500 uppercase block font-sans">ڕێژەی ئاڵوگۆڕ / Exchange Rate</span>
                         <p class="text-xs font-black font-mono text-black">1 {{ printingTx.primary_currency }} = {{ formatNum(printingTx.rate) }} {{ printingTx.secondary_currency }}</p>
                      </div>
                   </div>
                   <!-- Big Amount -->
                   <div class="w-1/3 p-2 flex flex-col items-center justify-center bg-slate-50">
                      <span class="text-[8px] font-black text-slate-500 uppercase block font-sans">TOTAL AMOUNT</span>
                      <p class="text-lg font-black font-mono tracking-tighter text-black">{{ formatNum(printingTx.primary_amount) }} {{ printingTx.primary_currency }}</p>
                      <p class="text-[9px] font-bold text-slate-500">بۆ دەکاتە</p>
                      <p class="text-base font-black font-mono text-emerald-600">{{ formatNum(printingTx.secondary_amount) }} {{ printingTx.secondary_currency }}</p>
                   </div>
                </div>
             </div>

             <!-- Signatures -->
             <div class="flex justify-between mt-4 px-4 text-black">
                <div class="text-center w-28 border-t border-black pt-1">
                   <p class="text-[9px] font-black uppercase">ژمێریار / Accountant</p>
                </div>
                <div class="text-center w-28 border-t border-black pt-1">
                   <p class="text-[9px] font-black uppercase">کۆمپانیا / Office Stamp</p>
                </div>
                <div class="text-center w-28 border-t border-black pt-1">
                   <p class="text-[9px] font-black uppercase">کڕیار / Client</p>
                </div>
             </div>

             <!-- Legal Disclaimer & Contact -->
             <div class="mt-4 border-t border-slate-100 pt-1 flex justify-between items-end text-black">
                <div class="text-[9px] font-bold text-slate-500 leading-tight">
                   <p>• تکایە پێش دەرچوون لە نوسینگە دڵنیابەرەوە لە بڕی پارەکە.</p>
                   <p>• نوسینگە بەرپرسیار نییە لە هەر هەڵەیەک دوای ڕۆیشتن.</p>
                </div>
                <div class="text-left text-[8px] font-black opacity-35 uppercase tracking-tighter">
                   <p>Sarwary Mukrian Co. | Exchange Audit Trail</p>
                   <p>System Hash: SM-v2-TX-{{ printingTx.id }} | {{ i === 1 ? 'OFFICE COPY' : 'CUSTOMER COPY' }}</p>
                </div>
             </div>
          </div>

          <!-- Cut Line -->
          <div v-if="i === 1" class="w-full border-t border-dashed border-slate-400 relative py-1">
             <span class="absolute left-1/2 -translate-x-1/2 -top-2.5 bg-white px-3 text-[10px] text-slate-400">✂️ ببڕدرێت لێرەوە / CUT HERE (OFFICE / CUSTOMER COPY)</span>
          </div>
       </template>
    </div>

    <!-- Print Options Modal -->
    <div v-if="showPrintOptions" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-[99999] flex items-center justify-center p-4 md:p-8 overflow-y-auto no-print animate-fade-in text-right">
       <div class="bg-white border border-slate-200 w-full max-w-lg rounded-[2.5rem] shadow-2xl overflow-hidden relative">
          <!-- Modal Header -->
          <div class="px-8 py-6 bg-slate-50 border-b border-slate-200 flex items-center justify-between">
             <div class="flex items-center gap-3">
                <span class="w-3 h-3 bg-blue-600 rounded-full animate-pulse"></span>
                <h3 class="text-base font-black text-slate-900">شێوازی چاپکردن هەڵبژێرە</h3>
             </div>
             <button @click="showPrintOptions = false" class="w-10 h-10 bg-white border border-slate-200 hover:bg-slate-100 rounded-xl flex items-center justify-center text-slate-500 hover:text-slate-900 transition-all shadow-xs">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
             </button>
          </div>

          <!-- Selection Options -->
          <div class="p-8 space-y-4">
             <!-- Option 1: Thermal Printer -->
             <button @click="executePrint('80mm')" class="w-full text-right p-6 rounded-3xl bg-slate-50 border border-slate-200 hover:border-emerald-500/50 hover:bg-emerald-50 transition-all group flex items-center gap-6 shadow-xs">
                <div class="w-14 h-14 bg-emerald-50 text-emerald-700 border border-emerald-200 rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform">
                   <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
                <div class="flex-1">
                   <h4 class="text-slate-900 font-black text-lg mb-1 group-hover:text-emerald-700 transition-colors">پسوڵەی حەراری بچووک (80mm)</h4>
                   <p class="text-slate-500 text-xs font-semibold">گونجاوە بۆ پرینتەری حەراری بچووک و مۆبایل و تابلێت.</p>
                </div>
             </button>

             <!-- Option 2: Laser Printer -->
             <button @click="executePrint('a4')" class="w-full text-right p-6 rounded-3xl bg-slate-50 border border-slate-200 hover:border-blue-500/50 hover:bg-blue-50 transition-all group flex items-center gap-6 shadow-xs">
                <div class="w-14 h-14 bg-blue-50 text-blue-700 border border-blue-200 rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform">
                   <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                </div>
                <div class="flex-1">
                   <h4 class="text-slate-900 font-black text-lg mb-1 group-hover:text-blue-700 transition-colors">پسوڵەی فەرمی گەورە (A4 / A5)</h4>
                   <p class="text-slate-500 text-xs font-semibold">گونجاوە بۆ پرینتەری گەورەی نوسینگە و لێزەری.</p>
                </div>
             </button>
          </div>
       </div>
    </div>

  </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted, computed, watch, nextTick } from 'vue'
import axios from '../../plugins/axios'
import Swal from 'sweetalert2/dist/sweetalert2.esm.all.js'
import { useAuthStore } from '../../stores/auth'
import { triggerSafePrint } from '../../utils/print'
import { promptIuasReversal } from '../../utils/currencyGuard'

const authStore = useAuthStore()
const rawCurrencies = ref([])
const baseCurrency = ref('IQD')
const pairs = ref([])
const activePair = ref({ id: 0, primary: 'USD', secondary: 'IQD', label: 'دۆلار', multiplier: 1, rateLabel: 'نرخ' })
const usdRate = ref(1500)
const liveRates = ref({})
const loading = ref(false)
const showResults = ref(null)
const tableFilter = ref('all')
const tableSearch = ref('')
const printingTx = ref(null)
const showPrintOptions = ref(false)
const selectedTxToPrint = ref(null)
const printMode = ref('80mm')

const accounts = ref([])
const transactions = ref([])
const vaults = computed(() => accounts.value.filter(a => a.type === 'vault'))

const forms = ref({
  buy: { primary_text: '', rate_text: '', secondary_text: '', rate_vs_usd: '', profit: 0, vault_from_id: null, vault_to_id: null, account_id: null, account_search: '', client_name: '' },
  sell: { primary_text: '', rate_text: '', secondary_text: '', rate_vs_usd: '', profit: 0, vault_from_id: null, vault_to_id: null, account_id: null, account_search: '', client_name: '' }
})

const amountRefs = ref({ buy: null, sell: null })
const rateRefs = ref({ buy: null, sell: null })

const errors = ref({ buy: { amount: false, rate: false }, sell: { amount: false, rate: false } })

function validateField(type, field) {
  const f = forms.value[type]
  const valStr = f[field === 'amount' ? 'primary_text' : 'rate_text'] || ''
  if (valStr === '') { errors.value[type][field] = false; return }
  const val = parseFloat(valStr.replace(/,/g, ''))
  errors.value[type][field] = (isNaN(val) || val <= 0)
}

function getSystemRate() {
  const pairObj = pairs.value.find(p => p.id === activePair.value.id)
  const pRate = Number(pairObj?.official_rate || 0)
  if (!pRate || pRate <= 0) return 0
  const multiplier = activePair.value.multiplier || 1
  return pRate * (1 / multiplier)
}

function getSystemRateDisplay() {
  const sysRate = getSystemRate()
  if (!sysRate || sysRate <= 0) return 'دیاری نەکراوە'

  if (activePair.value.primary === 'IQD') {
    return `${formatWithCommas(Math.round(sysRate))} IQD / 100$`
  }
  if (activePair.value.secondary === 'USD') {
    return `${formatWithCommas(sysRate.toFixed(2))} USD`
  }
  return `${formatWithCommas(Math.round(sysRate))} IQD`
}

function getFormulaHint(type) {
  const f = forms.value[type]
  const p = parseFloat((f.primary_text || '').replace(/,/g, '')) || 0
  const r = parseFloat((f.rate_text || '').replace(/,/g, '')) || 0
  if (r <= 0) return ''
  const blockSize = Math.round(1 / (activePair.value.multiplier || 1))
  if (activePair.value.primary === 'IQD') {
    if (p <= 0) return `100 USD = ${formatWithCommas(Math.round(r))} IQD`
    return `${formatWithCommas(p)} IQD ÷ (${formatWithCommas(r)} ÷ 100) = ${f.secondary_text || '0'} USD`
  }
  if (p <= 0) {
    return `${formatWithCommas(blockSize)} ${activePair.value.primary} = ${formatWithCommas(activePair.value.secondary === 'USD' ? r.toFixed(2) : Math.round(r))} ${activePair.value.secondary}`
  }
  return `(${formatWithCommas(p)} ÷ ${formatWithCommas(blockSize)}) × ${formatWithCommas(r)} = ${f.secondary_text || '0'} ${activePair.value.secondary}`
}

function resetToOfficialRate(type) {
  const sysRate = getSystemRate()
  if (!sysRate || sysRate <= 0) return
  if (activePair.value.primary === 'IQD') {
    forms.value[type].rate_text = formatWithCommas(Math.round(sysRate))
  } else if (activePair.value.secondary === 'USD') {
    forms.value[type].rate_text = formatWithCommas(sysRate.toFixed(2))
  } else {
    forms.value[type].rate_text = formatWithCommas(Math.round(sysRate))
    if (activePair.value.primary !== 'USD' && usdRate.value > 0) {
      forms.value[type].rate_vs_usd = (sysRate / usdRate.value).toFixed(2)
    }
  }
  calculate(type, 'rate')
}

function calculate(type, source) {
  const f = forms.value[type]
  const m = activePair.value.multiplier
  const p = parseFloat((f.primary_text || '').replace(/,/g, '')) || 0
  const r = parseFloat((f.rate_text || '').replace(/,/g, '')) || 0
  const sysR = getSystemRate()

  if (activePair.value.primary === 'IQD') {
    // Special IQD/USD Pair calculation
    if (source === 'primary' || source === 'rate') {
      const calculatedSecondary = r > 0 ? (p / (r * 0.01)) : 0
      f.secondary_text = formatWithCommas(calculatedSecondary.toFixed(2))
    }

    const sysUnitRate = pairs.value.find(pair => pair.primary === 'USD')?.official_rate || usdRate.value
    const systemValueInSecondary = sysUnitRate > 0 ? (p / sysUnitRate) : 0
    const transactionValueInSecondary = r > 0 ? (p / (r * 0.01)) : 0

    const diff = type === 'buy'
      ? (systemValueInSecondary - transactionValueInSecondary)
      : (transactionValueInSecondary - systemValueInSecondary)
    f.profit = Number(diff.toFixed(2))
  } else {
    const isSecondaryUsd = activePair.value.secondary === 'USD'
    if (source === 'primary' || source === 'rate') {
      const rawTotal = p * m * r
      f.secondary_text = isSecondaryUsd
        ? formatWithCommas(rawTotal.toFixed(2))
        : formatWithCommas(Math.round(rawTotal))
      if (!isSecondaryUsd && activePair.value.primary !== 'USD' && r > 0 && usdRate.value > 0) {
        f.rate_vs_usd = (r / usdRate.value).toFixed(2)
      }
    }

    if (sysR > 0 && p > 0) {
      const systemValue = p * m * sysR
      const transactionValue = p * m * r
      const diff = type === 'buy'
        ? (systemValue - transactionValue)
        : (transactionValue - systemValue)
      f.profit = isSecondaryUsd ? Number(diff.toFixed(2)) : Math.round(diff)
    } else {
      f.profit = 0
    }
  }
}

// Smart Cross-Rate Logic: Calculate IQD Rate from USD Rate
function calculateFromUsd(type) {
  const f = forms.value[type]
  const vsUsd = parseFloat((f.rate_vs_usd || '').toString().replace(/,/g, '')) || 0
  if (vsUsd > 0 && usdRate.value > 0) {
    const finalRate = vsUsd * usdRate.value
    f.rate_text = formatWithCommas(Math.round(finalRate))
    calculate(type, 'rate')
  }
}

function formatWithCommas(n) {
  if (n === null || n === undefined || n === '') return ''
  const str = String(n)
  const [intPart, decPart] = str.split('.')
  const formattedInt = intPart.replace(/\B(?=(\d{3})+(?!\d))/g, ',')
  return decPart !== undefined ? `${formattedInt}.${decPart}` : formattedInt
}

async function fetchData() {
  loading.value = true
  try {
    const [curRes, accRes, transRes] = await Promise.all([
      axios.get('/currencies'),
      axios.get('/accounts?per_page=1000'),
      axios.get('/exchanges')
    ])
    
    // Fetch live global rates
    try {
      const liveRes = await fetch('https://api.exchangerate-api.com/v4/latest/USD')
      const liveData = await liveRes.json()
      liveRates.value = liveData.rates
    } catch (e) {
      console.warn('Failed to fetch live FX rates', e)
    }

    rawCurrencies.value = curRes.data.data || curRes.data
    usdRate.value = rawCurrencies.value.find(c => c.code === 'USD')?.current_rate || 1500
    
    updatePairs()
    
    accounts.value = accRes.data.data || accRes.data
    transactions.value = transRes.data.data || transRes.data
    
    const vList = accounts.value.filter(a => a.type === 'vault')
    if (vList.length > 0) {
      forms.value.buy.vault_from_id = vList[0].id; forms.value.buy.vault_to_id = vList[0].id
      forms.value.sell.vault_from_id = vList[0].id; forms.value.sell.vault_to_id = vList[0].id
    }
  } catch (e) { console.error(e) }
  finally { loading.value = false }
}

function searchAccounts(type) { 
  showResults.value = type;
  let q = forms.value[type].account_search?.toLowerCase() || '';
  if (q.length >= 2) {
    const exactMatch = accounts.value.find(a => a.code.toString() === q);
    if (exactMatch) selectAccount(exactMatch, type);
  }
}

function setBaseCurrency(currency) {
  baseCurrency.value = currency;
  updatePairs();
}

function updatePairs() {
  if (baseCurrency.value === 'IQD') {
    pairs.value = rawCurrencies.value.filter(c => c.code !== 'IQD').map(c => {
      let multiplier = 0.01 
      if (c.code === 'IRR') multiplier = 0.0000001 
      const blockSize = Math.round(1 / multiplier)
      return {
        id: c.id, 
        primary: c.code, 
        secondary: 'IQD', 
        label: c.code,
        official_rate: Number(c.current_rate || 0),
        multiplier: multiplier,
        rateLabel: `نرخی هەر ${formatWithCommas(blockSize)} ${c.code} بە دینار`
      }
    })

    pairs.value.push({
      id: -1,
      primary: 'IQD',
      secondary: 'USD',
      label: 'IQD',
      official_rate: usdRate.value,
      multiplier: 0.01,
      rateLabel: 'نرخی ١٠٠ دۆلار بە دینار (ڕێژە)'
    })
  } else if (baseCurrency.value === 'USD') {
    pairs.value = rawCurrencies.value.filter(c => c.code !== 'IQD' && c.code !== 'USD').map(c => {
      let multiplier = 0.01 
      if (c.code === 'IRR') multiplier = 0.0000001 
      const blockSize = Math.round(1 / multiplier)
      let officialRateInUsd = usdRate.value > 0 ? (Number(c.current_rate || 0) / usdRate.value) : 0

      return {
        id: c.id, 
        primary: c.code, 
        secondary: 'USD', 
        label: c.code,
        official_rate: officialRateInUsd,
        multiplier: multiplier,
        rateLabel: `نرخی هەر ${formatWithCommas(blockSize)} ${c.code} بە دۆلار`
      }
    })
  }
  
  if (pairs.value.length > 0) {
    selectPair(pairs.value[0])
  }
}

function selectPair(p) { 
  activePair.value = p 
  
  // Reset amounts & profits
  forms.value.buy.primary_text = ''
  forms.value.sell.primary_text = ''
  forms.value.buy.secondary_text = ''
  forms.value.sell.secondary_text = ''
  forms.value.buy.profit = 0
  forms.value.sell.profit = 0

  // Authoritative Single Source of Truth: ALWAYS pull exact live rate from ڕێکخستنی دراوەکان (DB)
  const sysRate = getSystemRate()

  if (p.primary === 'IQD') {
    const standardRate = usdRate.value * 100
    forms.value.buy.rate_text = formatWithCommas(Math.round(standardRate))
    forms.value.sell.rate_text = formatWithCommas(Math.round(standardRate))
    forms.value.buy.rate_vs_usd = ''; forms.value.sell.rate_vs_usd = ''
  } else if (p.secondary === 'USD') {
    if (sysRate > 0) {
      const formatted = formatWithCommas(sysRate.toFixed(2))
      forms.value.buy.rate_text = formatted
      forms.value.sell.rate_text = formatted
    } else {
      forms.value.buy.rate_text = ''
      forms.value.sell.rate_text = ''
    }
    forms.value.buy.rate_vs_usd = ''; forms.value.sell.rate_vs_usd = ''
  } else {
    // Base IQD pairs (USD/IQD, GBP/IQD, EUR/IQD, TRY/IQD, IRR/IQD)
    if (sysRate > 0) {
      const formatted = formatWithCommas(Math.round(sysRate))
      forms.value.buy.rate_text = formatted
      forms.value.sell.rate_text = formatted
      if (p.primary !== 'USD' && usdRate.value > 0) {
        const vsUsd = (sysRate / usdRate.value).toFixed(2)
        forms.value.buy.rate_vs_usd = vsUsd
        forms.value.sell.rate_vs_usd = vsUsd
      } else {
        forms.value.buy.rate_vs_usd = ''
        forms.value.sell.rate_vs_usd = ''
      }
    } else {
      forms.value.buy.rate_text = ''
      forms.value.sell.rate_text = ''
      forms.value.buy.rate_vs_usd = ''; forms.value.sell.rate_vs_usd = ''
    }
  }
}

const filteredAccounts = computed(() => {
  const q = forms.value[showResults.value]?.account_search?.toLowerCase()
  if (!q) return []
  return accounts.value.filter(a => a.type !== 'vault' && (a.name.toLowerCase().includes(q) || a.code.toString().includes(q))).slice(0, 8)
})

const filteredTransactions = computed(() => {
  let list = transactions.value
  if (tableFilter.value !== 'all') {
    list = list.filter(t => t.type === tableFilter.value)
  }
  const q = tableSearch.value.trim().toLowerCase()
  if (!q) return list

  return list.filter(t => {
    const matchId = t.id.toString() === q || t.id.toString() === q.replace('#', '')
    const clientName = (t.client_name || '').toLowerCase()
    const accountName = (t.account?.name || '').toLowerCase()
    const accountCode = (t.account?.code || '').toString().toLowerCase()
    const matchName = clientName.includes(q) || accountName.includes(q) || accountCode.includes(q)
    const matchAmount = t.primary_amount.toString().includes(q) || t.secondary_amount.toString().includes(q)
    const matchRate = t.rate.toString().includes(q)
    return matchId || matchName || matchAmount || matchRate
  })
})

function selectAccount(acc, type) {
  forms.value[type].account_id = acc.id
  forms.value[type].account_search = acc.name
  showResults.value = null
}

function getRateDeviation(type) {
  const sysRate = activePair.value.primary === 'IQD' ? (usdRate.value * 100) : getSystemRate()
  const typedRate = parseFloat(String(forms.value[type]?.rate_text || '').replace(/,/g, ''))
  if (!sysRate || sysRate <= 0 || isNaN(typedRate) || typedRate <= 0) return 0
  return ((typedRate - sysRate) / sysRate) * 100
}

function getOutgoingCurrency(type) {
  return type === 'buy' ? activePair.value.secondary : activePair.value.primary
}

function getIncomingCurrency(type) {
  return type === 'buy' ? activePair.value.primary : activePair.value.secondary
}

function getVaultCurrencyBalance(vaultId, currencyCode) {
  const v = vaults.value.find(a => a.id === vaultId)
  if (!v || !Array.isArray(v.balances)) return 0
  const b = v.balances.find(x => String(x.currency_code).toUpperCase() === String(currencyCode).toUpperCase())
  return b ? Number(b.amount) || 0 : 0
}

function getOutgoingVaultBalance(type) {
  return getVaultCurrencyBalance(forms.value[type].vault_from_id, getOutgoingCurrency(type))
}

function getIncomingVaultBalance(type) {
  return getVaultCurrencyBalance(forms.value[type].vault_to_id, getIncomingCurrency(type))
}

function isVaultInsufficient(type) {
  const f = forms.value[type]
  const outAmount = type === 'buy'
    ? (parseFloat(String(f.secondary_text || '').replace(/,/g, '')) || 0)
    : (parseFloat(String(f.primary_text || '').replace(/,/g, '')) || 0)
  if (outAmount <= 0) return false
  return outAmount > getOutgoingVaultBalance(type) + 0.0001
}

async function submitTrade(type) {
  const f = forms.value[type]
  const primaryAmount = parseFloat(f.primary_text.replace(/,/g, ''))
  const secondaryAmount = parseFloat(f.secondary_text.replace(/,/g, ''))
  const rate = parseFloat(f.rate_text.replace(/,/g, ''))
  
  if (isNaN(primaryAmount) || primaryAmount <= 0) {
    Swal.fire({ icon: 'error', title: 'هەڵە', text: 'بڕی دراو دەبێت گەورەتر بێت لە سفر!', background: '#0f172a', color: '#fff' })
    return
  }
  if (isNaN(rate) || rate <= 0) {
    Swal.fire({ icon: 'error', title: 'هەڵە', text: 'نرخی گۆڕینەوە دەبێت گەورەتر بێت لە سفر!', background: '#0f172a', color: '#fff' })
    return
  }

  // Enterprise Deal-Ticket Confirmation + Fat-Finger Rate / Loss / Vault Guard
  const devPct = getRateDeviation(type)
  const absDev = Math.abs(devPct)
  const warnings = []
  if (absDev >= 15) {
    warnings.push(`⚠️ هۆشداریی توند (Fat-Finger): نرخەکەت ${absDev.toFixed(1)}% دوورە لە نرخی فەرمیی سیستم! تکایە دڵنیابە سفرێکت بە هەڵە زیاد یان کەم نەکردووە.`)
  } else if (absDev >= 3) {
    warnings.push(`ئاگاداری نرخ: نرخی داخڵکراو ${devPct > 0 ? '+' : ''}${devPct.toFixed(1)}% جیاوازە لە نرخی فەرمیی ڕۆژ.`)
  }
  if (f.profit < 0) {
    warnings.push(`ئاگاداری زەرەر: ئەم مامەڵەیە بە جیاوازی (${formatNum(f.profit)} ${activePair.value.secondary}) بە زەرەر تۆمار دەبێت!`)
  }
  if (isVaultInsufficient(type)) {
    warnings.push(`کەمیی باڵانسی قاصە: باڵانسی ${getOutgoingCurrency(type)} لە سندوقەکەدا (${formatNum(getOutgoingVaultBalance(type))}) لە بڕی دەرچوو کەمترە!`)
  }

  const inAmount = type === 'buy' ? primaryAmount : secondaryAmount
  const inCurr = getIncomingCurrency(type)
  const outAmount = type === 'buy' ? secondaryAmount : primaryAmount
  const outCurr = getOutgoingCurrency(type)
  const hasWarn = warnings.length > 0
  const accent = type === 'buy' ? '#059669' : '#e11d48'

  const ticketConfirm = await Swal.fire({
    title: hasWarn ? '⚠️ تکایە پێش جێبەجێکردن دڵنیابەرەوە!' : (type === 'buy' ? 'پشتڕاستکردنەوەی کڕینی دراو (BUY)' : 'پشتڕاستکردنەوەی فرۆشتنی دراو (SELL)'),
    html: `
      <div dir="rtl" style="text-align:right;font-family:inherit;">
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:12px;">
          <div style="background:#ecfdf5;border:1.5px solid #10b981;border-radius:16px;padding:12px;text-align:center;">
            <div style="font-size:11px;font-weight:800;color:#047857;">📥 دەچێتە ناو قاصە (+)</div>
            <div dir="ltr" style="font-size:20px;font-weight:900;color:#065f46;font-family:monospace;margin-top:4px;">+${formatNum(inAmount)} ${inCurr}</div>
          </div>
          <div style="background:#fff1f2;border:1.5px solid #f43f5e;border-radius:16px;padding:12px;text-align:center;">
            <div style="font-size:11px;font-weight:800;color:#be123c;">📤 دەردەچێت لە قاصە (-)</div>
            <div dir="ltr" style="font-size:20px;font-weight:900;color:#9f1239;font-family:monospace;margin-top:4px;">-${formatNum(outAmount)} ${outCurr}</div>
          </div>
        </div>
        <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:14px;padding:10px 14px;font-size:12px;font-weight:800;color:#0f172a;display:flex;justify-content:space-between;">
          <span style="color:#64748b;">نرخی گۆڕینەوە:</span>
          <span dir="ltr" style="font-family:monospace;">${formatNum(rate)}</span>
        </div>
        ${hasWarn ? `
          <div style="margin-top:12px;padding:12px;border-radius:14px;background:#fef2f2;border:2px solid #ef4444;color:#991b1b;font-size:12px;font-weight:800;line-height:1.7;">
            ${warnings.map(w => `<div>• ${w}</div>`).join('')}
          </div>` : ''}
      </div>
    `,
    icon: hasWarn ? 'warning' : 'question',
    showCancelButton: true,
    confirmButtonText: hasWarn ? 'بەڵێ دڵنیام، جێبەجێی بکە' : 'بەڵێ، تۆماری بکە ✓',
    cancelButtonText: 'پاشگەزبوونەوە و گۆڕین',
    confirmButtonColor: hasWarn ? '#dc2626' : accent,
    cancelButtonColor: '#64748b',
    focusCancel: hasWarn,
    background: '#ffffff',
    color: '#0f172a',
    customClass: { popup: 'rounded-[2rem] border border-slate-200 shadow-2xl', title: 'font-black text-xl' },
  })
  if (!ticketConfirm.isConfirmed) return
  
  loading.value = true
  try {
    const payload = {
      account_id: f.account_id,
      type,
      pair: `${activePair.value.primary}/${activePair.value.secondary}`,
      primary_currency: activePair.value.primary,
      secondary_currency: activePair.value.secondary,
      primary_amount: primaryAmount,
      rate: rate,
      secondary_amount: secondaryAmount,
      vault_from_id: f.vault_from_id,
      vault_to_id: f.vault_to_id,
      client_name: f.client_name
    }
    const { data } = await axios.post('/exchanges', payload)
    transactions.value.unshift(data)
    f.primary_text = ''; f.secondary_text = ''; f.profit = 0; f.rate_vs_usd = ''
    axios.get('/accounts?per_page=1000').then(r => { accounts.value = r.data.data || r.data }).catch(() => {})
    Swal.fire({ icon: 'success', title: 'تۆمارکرا', toast: true, position: 'top-end', timer: 2000, showConfirmButton: false, background: '#10b981', color: '#fff' })
  } catch (e) {
    let errorHtml = 'تۆمار نەکرا'
    if (e.response?.data?.errors) {
      const errors = Object.values(e.response.data.errors).flat()
      errorHtml = `<ul class="text-right list-disc list-inside space-y-2 mt-2">${errors.map(err => `<li class="text-rose-400 font-bold">${err}</li>`).join('')}</ul>`
    } else if (e.response?.data?.error) {
      errorHtml = `<p class="text-rose-400 font-bold">${e.response.data.error}</p>`
    }

    Swal.fire({ 
      icon: 'error', 
      title: 'شکستهێنان لە تۆمارکردن', 
      html: errorHtml, 
      background: '#0f172a', 
      color: '#fff',
      confirmButtonColor: '#ef4444',
      confirmButtonText: 'تێگەیشتم',
      customClass: {
        popup: 'rounded-[2.5rem] border border-slate-700 shadow-2xl'
      }
    })
  } finally { loading.value = false }
}

async function reverseTransaction(tx) {
  const { confirmed, reason } = await promptIuasReversal(Swal, {
    reference: `ئاڵوگۆڕی #TX-${tx.id}`,
    summary: `${tx.type === 'buy' ? 'کڕین' : 'فرۆشتن'} | ${formatNum(tx.primary_amount)} ${tx.primary_currency} ↔ ${formatNum(tx.secondary_amount)} ${tx.secondary_currency}`,
  })
  if (!confirmed) return
  try {
    const { data } = await axios.post(`/exchanges/${tx.id}/reverse`, { reason })
    const idx = transactions.value.findIndex(item => item.id === tx.id)
    if (idx !== -1 && data.transaction) transactions.value[idx] = data.transaction
    axios.get('/accounts?per_page=1000').then(r => { accounts.value = r.data.data || r.data }).catch(() => {})
    Swal.fire({ icon: 'success', title: 'قەیدی پێچەوانە تۆمارکرا', text: data.message, toast: true, position: 'top-end', timer: 3000, showConfirmButton: false })
  } catch (e) {
    const msg = e.response?.data?.message || Object.values(e.response?.data?.errors || {}).flat().join(' ') || 'نەتوانرا پێچەوانە بکرێتەوە'
    Swal.fire({ icon: 'error', title: 'هەڵە', text: msg })
  }
}

async function deleteTransaction(tx) {
  const result = await Swal.fire({
    title: 'سڕینەوەی مامەڵەی ئاڵوگۆڕ',
    html: `ئایا دڵنیایت لە سڕینەوەی ئەم مامەڵەیە؟ <br><span class="text-xs text-rose-500">ئەم کارە تەواوی پارەکە دەگێڕێتەوە بۆ سندوقەکان بەشێوەیەکی یەکجاری!</span>`,
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#ef4444',
    cancelButtonColor: '#1e293b',
    confirmButtonText: 'بەڵێ، بیسڕەوە',
    cancelButtonText: 'پەشیمان بوونەوە',
    background: '#0f172a',
    color: '#fff'
  })

  if (result.isConfirmed) {
    try {
      await axios.delete(`/exchanges/${tx.id}`)
      
      Swal.fire({
        title: 'سڕایەوە!',
        text: 'مامەڵەکە بە سەرکەوتوویی سڕایەوە و حیسابات گەڕایەوە باری پێشوو.',
        icon: 'success',
        background: '#0f172a',
        color: '#fff',
        confirmButtonColor: '#3b82f6',
        confirmButtonText: 'باشە، داخستن'
      })
      
      fetchData()
    } catch (e) {
      console.error('Error deleting transaction:', e)
      Swal.fire({
        title: 'هەڵە!',
        text: e.response?.data?.message || 'کێشەیەک ڕوویدا لە کاتی سڕینەوە',
        icon: 'error',
        background: '#0f172a',
        color: '#fff',
        confirmButtonColor: '#3b82f6',
        confirmButtonText: 'داخستن'
      })
    }
  }
}

function printInvoice(tx) {
  selectedTxToPrint.value = tx
  showPrintOptions.value = true
}

async function executePrint(mode) {
  printMode.value = mode
  printingTx.value = selectedTxToPrint.value
  showPrintOptions.value = false

  await triggerSafePrint(mode, () => {
    printingTx.value = null
  })
}

const formatNum = (n) => new Intl.NumberFormat().format(n || 0)
const formatFullTime = (d) => new Date(d).toLocaleString('en-GB', { hour: '2-digit', minute: '2-digit', day: '2-digit', month: 'short' })

const handleGlobalFxUpdate = () => { fetchData() }

onMounted(() => {
  fetchData()
  window.addEventListener('fx-rates-updated', handleGlobalFxUpdate)
})

onUnmounted(() => {
  window.removeEventListener('fx-rates-updated', handleGlobalFxUpdate)
})
</script>

<style scoped>
.no-scrollbar::-webkit-scrollbar { display: none; }
</style>
