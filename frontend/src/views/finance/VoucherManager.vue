<template>
  <div>
    <!-- Main UI Section -->
    <div class="space-y-8 animate-fade-in text-slate-800 no-print pb-20">
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-6 bg-white p-8 rounded-[2.5rem] border border-slate-200 shadow-sm relative overflow-hidden">
      <div class="absolute -right-16 -top-16 w-64 h-64 bg-emerald-50 rounded-full blur-3xl opacity-50"></div>
      <div class="absolute -left-16 -bottom-16 w-64 h-64 bg-blue-50 rounded-full blur-3xl opacity-50"></div>
      
      <div dir="rtl" class="text-right relative z-10">
        <h1 class="text-3xl font-black text-slate-900 tracking-tight">پسوڵەکان (قەبز و سەرف)</h1>
        <p class="text-slate-500 font-medium mt-1 text-sm md:text-base">بەڕێوەبردنی وەرگرتن و پێدانی پارەی نەختینەیی ڕۆژانە بە سادەترین شێوە</p>
      </div>
    </div>

    <!-- Main Tabs -->
    <div class="flex gap-4 p-2 bg-slate-100 rounded-[2rem] w-full md:w-max mx-auto shadow-inner" dir="rtl">
      <button @click="activeTab = 'receipt'" 
        class="flex-1 md:w-48 py-4 px-6 rounded-3xl font-black text-lg transition-all flex items-center justify-center gap-3"
        :class="activeTab === 'receipt' ? 'bg-white text-emerald-600 shadow-md transform scale-105' : 'text-slate-500 hover:text-slate-700 hover:bg-slate-200/50'">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path></svg>
        پسوڵەی قەبز
      </button>
      <button @click="activeTab = 'payment'" 
        class="flex-1 md:w-48 py-4 px-6 rounded-3xl font-black text-lg transition-all flex items-center justify-center gap-3"
        :class="activeTab === 'payment' ? 'bg-white text-rose-600 shadow-md transform scale-105' : 'text-slate-500 hover:text-slate-700 hover:bg-slate-200/50'">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 10l7-7m0 0l7 7m-7-7v18"></path></svg>
        پسوڵەی سەرف
      </button>
    </div>

    <!-- Forms Area -->
    <div class="bg-white border border-slate-200 rounded-[2.5rem] p-8 shadow-sm" dir="rtl">
      
      <!-- Explanation Alert -->
      <div class="mb-8 p-6 rounded-2xl border" 
           :class="activeTab === 'receipt' ? 'bg-emerald-50 border-emerald-100 text-emerald-800' : 'bg-rose-50 border-rose-100 text-rose-800'">
        <div class="flex items-start gap-4">
          <div class="p-3 rounded-full bg-white shadow-sm mt-1">
            <span class="text-2xl">{{ activeTab === 'receipt' ? '📥' : '📤' }}</span>
          </div>
          <div>
            <h3 class="font-black text-xl mb-1">{{ activeTab === 'receipt' ? 'کەی ئەمە بەکاردێت؟ (قەبز)' : 'کەی ئەمە بەکاردێت؟ (سەرف)' }}</h3>
            <p class="font-medium text-sm leading-relaxed opacity-90">
              {{ activeTab === 'receipt' 
                ? 'کاتێک کەسێک پارە دەهێنێت بۆ کۆمپانیا و پارەکە دەچێتە ناو قاصەکەتەوە. (بۆ نموونە: کڕیارێک قەرز دەداتەوە، یان کەسێک پارە دەهێنێت بۆت). ئەمە قاصەکەت زیاد دەکات.' 
                : 'کاتێک تۆ پارە دەدەیت بە کەسێک یان خەرجییەک دەکەیت. (بۆ نموونە: پارە دەدەیت بە وەکیلێک، یان کرێی دوکان دەدەیت). ئەمە پارەی ناو قاصەکەت کەم دەکات.' }}
            </p>
          </div>
        </div>
      </div>

      <form @submit.prevent="submitVoucher" class="space-y-8">
        <!-- Amount & Currency -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <div class="space-y-3">
            <label class="text-sm font-black text-slate-700 flex items-center gap-2">
              <span class="w-2 h-2 rounded-full" :class="activeTab === 'receipt' ? 'bg-emerald-500' : 'bg-rose-500'"></span>
              چەند پارە {{ activeTab === 'receipt' ? 'وەردەگریت؟' : 'دەدەیت؟' }}
            </label>
            <div class="relative">
              <input ref="amountInput" v-model="form.amount" type="text" inputmode="decimal" dir="ltr" required placeholder="0"
                @input="formatInputAmount" @blur="validateAmount"
                class="w-full bg-slate-50 border-2 rounded-2xl pr-6 pl-24 py-5 text-2xl text-slate-900 font-mono font-black outline-none transition-all shadow-inner text-right"
                :class="activeCurrencyTheme.ring" />
              <span class="absolute left-3 top-1/2 -translate-y-1/2 px-3 py-1.5 rounded-xl text-xs font-mono font-black border shadow-xs"
                :class="activeCurrencyTheme.badge">
                {{ activeCurrencyCode }}
              </span>
            </div>
          </div>

          <div class="space-y-3">
            <label class="text-sm font-black text-slate-700">جۆری دراو</label>
            <div class="flex gap-2.5 h-[74px]">
              <button v-for="c in currencies" :key="c.id" type="button" @click="form.currency_id = c.id"
                class="flex-1 rounded-2xl font-black text-lg border-2 transition-all"
                :class="form.currency_id === c.id ? getCurrencyTheme(c.code).activeBtn : 'border-slate-200 bg-white text-slate-500 hover:border-slate-300'">
                {{ c.code }}
              </button>
            </div>
          </div>
        </div>

        <!-- Accounts Selection -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 bg-slate-50 p-6 rounded-[2rem] border border-slate-100 relative">
          
          <!-- Direction Arrow -->
          <div class="hidden md:flex absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-12 h-12 bg-white rounded-full shadow-md items-center justify-center text-slate-400 z-10">
            <svg class="w-6 h-6 transform" :class="activeTab === 'receipt' ? 'rotate-180 text-emerald-500' : 'text-rose-500'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
          </div>

          <!-- The Vault -->
          <div class="space-y-3" :class="activeTab === 'receipt' ? 'order-2' : 'order-1'">
            <label class="text-sm font-black flex items-center gap-2" :class="activeTab === 'receipt' ? 'text-emerald-700' : 'text-rose-700'">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
              کام قاصەیە پارەکە {{ activeTab === 'receipt' ? 'وەردەگرێت؟' : 'لێ دەردەچێت؟' }}
            </label>
            <select v-model="form.vault_id" required class="w-full bg-white border border-slate-200 rounded-2xl px-5 py-4 text-slate-900 font-bold focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none appearance-none cursor-pointer shadow-sm">
              <option value="" disabled>قاصە هەڵبژێرە...</option>
              <option v-for="v in vaults" :key="v.id" :value="v.id">{{ v.name }}</option>
            </select>
          </div>

          <!-- The Client/Expense -->
          <div class="space-y-3" :class="activeTab === 'receipt' ? 'order-1' : 'order-2'">
            <label class="text-sm font-black text-slate-700 flex items-center gap-2">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
              بە ناوی کێوە تۆمار بکرێت؟ {{ activeTab === 'receipt' ? '(کێ پارەکەی هێناوە؟)' : '(بۆ کێت خەرج کرد؟)' }}
            </label>
            
            <div class="relative">
               <!-- Simple search dropdown for accounts -->
               <input ref="accountSearchInput" type="text" v-model="accountSearch" @focus="showAccountDropdown = true" placeholder="گەڕان بۆ حساب..." 
                 class="w-full bg-white border border-slate-200 rounded-2xl px-5 py-4 text-slate-900 font-bold focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none shadow-sm transition-all" />
               
               <div v-if="showAccountDropdown && accountSearch" class="absolute z-50 w-full mt-2 bg-white border border-slate-200 rounded-2xl shadow-xl max-h-60 overflow-y-auto">
                 <div v-for="acc in filteredAccounts" :key="acc.id" @click="selectAccount(acc)"
                   class="px-5 py-3 hover:bg-slate-50 cursor-pointer border-b border-slate-100 last:border-0 flex justify-between items-center">
                   <div class="flex items-center gap-2">
                     <span v-if="acc.code" class="text-xs font-mono font-black text-blue-600 bg-blue-50 px-2 py-0.5 rounded">{{ acc.code }}</span>
                     <span class="font-bold text-slate-800">{{ acc.name }}</span>
                   </div>
                   <span class="text-[10px] font-black px-2 py-1 bg-slate-100 rounded text-slate-500 uppercase tracking-widest">{{ acc.type }}</span>
                 </div>
                 <div v-if="filteredAccounts.length === 0" class="p-4 text-center text-slate-500 font-bold">هیچ حیسابێک نەدۆزرایەوە</div>
               </div>
            </div>
            
            <!-- Selected Account Tag + Live Multi-Currency Balance Chips (Click to 1-Click Settle) -->
            <div v-if="form.account_id" class="mt-2 space-y-2">
              <div class="inline-flex items-center gap-2 bg-blue-50 border border-blue-200 text-blue-700 px-4 py-2 rounded-xl text-sm font-black shadow-sm">
                 {{ selectedAccountName }}
                 <button type="button" @click="clearAccount" class="hover:text-rose-600 transition-colors">
                   <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                 </button>
              </div>
              <div v-if="selectedAccountBalances.length > 0" class="flex flex-wrap items-center gap-2">
                <span class="text-[11px] font-black text-slate-500">باڵانسی ئێستا (کلیک بکە بۆ سافکردن):</span>
                <button v-for="b in selectedAccountBalances" :key="b.currency_code" type="button"
                  @click="applyBalanceToForm(b)"
                  title="کلیک بکە تا دراو و بڕی سافکردنەکە خۆکارانە دابنرێت"
                  class="px-3 py-1 rounded-lg text-xs font-mono font-black border transition-all hover:scale-105 cursor-pointer"
                  :class="getCurrencyTheme(b.currency_code).soft" dir="ltr">
                  {{ formatNum(b.amount) }} {{ b.currency_code }}
                </button>
              </div>
            </div>
          </div>
        </div>

        <!-- Date & Notes -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
          <div class="space-y-3">
            <label class="text-sm font-black text-slate-700">بەروار</label>
            <input v-model="form.date" type="date" required
              class="w-full bg-white border border-slate-200 rounded-2xl px-5 py-4 text-slate-900 font-bold focus:border-blue-500 outline-none shadow-sm" />
          </div>
          <div class="space-y-3" :class="activeTab === 'receipt' ? 'lg:col-span-2' : ''">
            <label class="text-sm font-black text-slate-700">بەیان (تێبینی بۆ سەر پسوڵەکە)</label>
            <input ref="notesInput" v-model="form.notes" type="text" required placeholder="بۆ نموونە: دانەوەی قەرزی مانگی پێشوو..."
              class="w-full bg-white border border-slate-200 rounded-2xl px-5 py-4 text-slate-900 font-bold focus:border-blue-500 outline-none shadow-sm" />
          </div>
          <!-- Due Date (Only for Payment/Sarf) -->
          <div v-if="activeTab === 'payment'" class="space-y-3">
            <label class="text-sm font-black text-slate-700 flex items-center gap-1">
               کاتی گەڕاندنەوە 
               <span class="text-[10px] text-slate-400 bg-slate-100 px-2 py-0.5 rounded-full uppercase tracking-widest">ئارەزوومەندانە</span>
            </label>
            <input v-model="form.due_date" type="date"
              class="w-full bg-orange-50 border border-orange-200 rounded-2xl px-5 py-4 text-orange-900 font-bold focus:border-orange-500 outline-none shadow-sm transition-all" />
          </div>
        </div>

        <!-- Submit Button -->
        <div class="pt-4">
          <button type="submit" :disabled="loading || !form.account_id" 
            class="w-full py-6 text-white font-black text-2xl rounded-2xl transition-all shadow-xl active:scale-[0.98] disabled:opacity-50 disabled:active:scale-100 flex items-center justify-center gap-3"
            :class="activeTab === 'receipt' ? 'bg-emerald-600 hover:bg-emerald-700 shadow-emerald-600/20' : 'bg-rose-600 hover:bg-rose-700 shadow-rose-600/20'">
            <svg v-if="loading" class="animate-spin -ml-1 mr-3 h-6 w-6 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
            {{ loading ? 'خەریکی جێبەجێکردنە...' : `تۆمارکردنی پسوڵەی ${activeTab === 'receipt' ? 'قەبز' : 'سەرف'}` }}
          </button>
        </div>
      </form>
    </div>

    <!-- Recent Vouchers Table -->
    <div class="bg-white border border-slate-200 rounded-[2.5rem] overflow-hidden shadow-sm mt-8">
      <div class="p-6 border-b border-slate-200 bg-slate-50 flex flex-col xl:flex-row justify-between items-start xl:items-center gap-4" dir="rtl">
        <h2 class="text-xl font-black text-slate-800 shrink-0">دوایین پسوڵەکان</h2>
        
        <!-- Advanced Filters -->
        <div class="flex flex-col md:flex-row items-center gap-3 w-full xl:w-auto">
          <div class="relative w-full md:w-64 shrink-0">
            <svg class="w-5 h-5 absolute right-4 top-1/2 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            <input v-model="tableSearch" type="text" placeholder="ناوی حیساب، ژمارەی پسوڵە..." class="w-full bg-white border border-slate-200 rounded-xl pl-4 pr-11 py-2.5 text-sm font-bold focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none shadow-sm transition-all" />
          </div>
          
          <div class="flex gap-2 w-full md:w-auto">
             <select v-model="tableFilterType" class="flex-1 md:w-auto bg-white border border-slate-200 rounded-xl px-4 py-2.5 text-sm font-bold focus:border-blue-500 outline-none shadow-sm cursor-pointer appearance-none text-center">
                <option value="all">هەموو جۆرەکان</option>
                <option value="receipt">تەنها قەبز</option>
                <option value="payment">تەنها سەرف</option>
             </select>
             
             <select v-model="tableFilterDate" class="flex-1 md:w-auto bg-white border border-slate-200 rounded-xl px-4 py-2.5 text-sm font-bold focus:border-blue-500 outline-none shadow-sm cursor-pointer appearance-none text-center">
                <option value="all">هەموو کاتێک</option>
                <option value="today">هی ئەمڕۆ</option>
                <option value="yesterday">هی دوێنێ</option>
                <option value="this_month">ئەم مانگە</option>
             </select>
          </div>
        </div>
      </div>
      <div class="overflow-x-auto scrollbar-thin">
        <table class="w-full text-right border-collapse min-w-[900px]" dir="rtl">
          <thead>
            <tr class="bg-white text-slate-500 uppercase text-[10px] font-black tracking-widest border-b border-slate-200">
              <th class="px-6 py-4">ژمارەی پسوڵە</th>
              <th class="px-6 py-4">جۆر</th>
              <th class="px-6 py-4">کەس/حیساب</th>
              <th class="px-6 py-4">بڕی پارە</th>
              <th class="px-6 py-4">ڕێکەوت</th>
              <th class="px-6 py-4 text-center">کردارەکان</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100 font-semibold">
            <tr v-for="v in filteredVouchers" :key="v.id" class="hover:bg-slate-50 transition-colors group" :class="v.reversed_at ? 'bg-amber-50/50 opacity-75' : ''">
              <td class="px-6 py-4 font-mono font-black text-slate-700">
                <div>{{ v.voucher_number }}</div>
                <span v-if="v.reversed_at" class="inline-block mt-1 text-[10px] font-sans font-black px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 border border-amber-300" :title="v.reversal_reason || 'قەیدی پێچەوانە'">پووچەڵکراوە ↺</span>
              </td>
              <td class="px-6 py-4">
                 <span class="px-3 py-1 rounded-lg text-xs font-black shadow-xs"
                   :class="v.type === 'receipt' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-rose-50 text-rose-700 border border-rose-200'">
                   {{ v.type === 'receipt' ? 'قەبز (وەرگرتن)' : 'سەرف (دان)' }}
                 </span>
              </td>
              <td class="px-6 py-4 text-slate-900 font-bold">
                <div>{{ v.account?.name }}</div>
                <div v-if="v.reversed_at && v.reversal_reason" class="text-[10px] text-amber-700 font-bold mt-0.5">{{ v.reversal_reason }}</div>
              </td>
              <td class="px-6 py-4 font-mono font-black text-lg" :class="v.reversed_at ? 'line-through text-slate-400' : (v.type === 'receipt' ? 'text-emerald-600' : 'text-rose-600')">
                {{ formatNum(v.amount) }} <span class="text-xs px-1.5 py-0.5 rounded border" :class="getCurrencyTheme(v.currency?.code).soft">{{ v.currency?.code }}</span>
              </td>
              <td class="px-6 py-4 text-slate-500">{{ formatFullTime(v.created_at) }}</td>
              <td class="px-6 py-4">
                <div class="flex items-center justify-center gap-2">
                  <!-- Print Button (Always visible) -->
                  <button type="button" @click="printInvoice(v)" title="چاپکردنی پسوڵە" class="p-2.5 bg-slate-100 text-slate-700 hover:bg-slate-900 hover:text-white rounded-xl transition-all shadow-xs border border-slate-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                  </button>
                  <!-- IUAS Reversal Button -->
                  <button type="button" v-if="!v.reversed_at" @click="reverseVoucher(v)" title="قەیدی پێچەوانە (IUAS Reversal)" class="p-2.5 bg-amber-50 text-amber-700 hover:bg-amber-600 hover:text-white rounded-xl transition-all shadow-xs border border-amber-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"></path></svg>
                  </button>
                  <!-- Delete Button (Strictly gated by delete_records) -->
                  <button type="button" v-if="can('delete_records')" @click="deleteVoucher(v.id)" title="سڕینەوەی پسوڵە" class="p-2.5 bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white rounded-xl transition-all shadow-xs border border-rose-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                  </button>
                </div>
              </td>
            </tr>
            <tr v-if="filteredVouchers.length === 0">
               <td colspan="6" class="px-6 py-12 text-center">
                  <div class="flex flex-col items-center justify-center space-y-3">
                     <div class="w-16 h-16 bg-slate-100 rounded-full flex items-center justify-center text-slate-400">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                     </div>
                     <p class="text-slate-500 font-bold text-lg">هیچ پسوڵەیەک نەدۆزرایەوە</p>
                  </div>
               </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
    </div> <!-- End Main UI Section -->
    <!-- A4 Print Template (Invisible) -->
    <div v-if="printingTx" id="print-area-a4" class="print-only-container text-black bg-white" dir="rtl">
       <template v-for="i in 2" :key="i">
          <div class="print-voucher flex flex-col" style="padding: 3mm 6mm; box-sizing: border-box;">
             <!-- Header -->
             <div class="flex justify-between items-center border-b-2 border-black pb-2 mb-3">
                <div class="flex items-center gap-3">
                   <img src="/logo.png" class="h-11 w-11 object-contain grayscale" />
                   <div>
                      <h1 class="text-lg font-black text-black leading-none mb-0.5">کۆمپانیای سەروەری موکریان</h1>
                      <p class="text-[9px] font-bold text-black uppercase tracking-widest">SARWARY MUKRIAN / VOUCHER</p>
                      <p class="text-[10px] font-black text-slate-700 mt-0.5">لقی: {{ printingTx.branch?.name || '---' }}</p>
                   </div>
                </div>
                <div class="text-left" dir="ltr">
                   <h2 class="text-base font-black leading-none mb-0.5 text-black">
                     {{ printingTx.type === 'receipt' ? 'CASH RECEIPT' : 'CASH PAYMENT' }}
                   </h2>
                   <p class="text-xs font-mono font-black">REF: {{ printingTx.voucher_number }}</p>
                </div>
             </div>

             <!-- Basic Info Grid -->
             <div class="grid grid-cols-3 gap-2.5 mb-3 text-xs text-black">
                <div class="border border-black px-3 py-1.5 rounded-lg bg-white">
                   <span class="font-black block text-slate-500 text-[9px] uppercase">بەروار / Date</span>
                   <span class="text-xs font-mono font-black">{{ formatFullTime(printingTx.created_at) }}</span>
                </div>
                <div class="border border-black px-3 py-1.5 rounded-lg bg-white">
                   <span class="font-black block text-slate-500 text-[9px] uppercase">کەس/حیساب / Account</span>
                   <span class="text-xs font-black">{{ printingTx.account?.name || 'نەزانراو' }}</span>
                </div>
                <div class="border border-black px-3 py-1.5 rounded-lg text-left bg-white" dir="ltr">
                   <span class="font-black block text-slate-500 text-[9px] uppercase">Operation Status</span>
                   <span class="text-xs font-black text-black">✓ APPROVED</span>
                </div>
             </div>

             <!-- Voucher Details -->
             <div class="border-2 border-black rounded-xl mb-3 flex border-collapse overflow-hidden">
                <div class="w-1/3 bg-slate-100 p-3 flex flex-col justify-center items-center border-l-2 border-black text-center" style="-webkit-print-color-adjust: exact; print-color-adjust: exact;">
                   <span class="text-[9px] font-black text-slate-600 uppercase tracking-widest mb-1">TOTAL AMOUNT</span>
                   <span class="text-2xl font-black font-mono tracking-tighter" dir="ltr">
                     {{ formatNum(printingTx.amount) }} <span class="text-sm">{{ printingTx.currency?.code }}</span>
                   </span>
                </div>
                <div class="w-2/3 px-4 py-2.5 flex flex-col justify-center space-y-2 bg-white text-xs">
                   <div class="flex justify-between items-center border-b border-dashed border-slate-300 pb-1.5">
                     <span class="text-[9px] font-black text-slate-500 uppercase">بڕی پارە / AMOUNT</span>
                     <span class="font-mono font-black text-xs text-left text-black" dir="ltr">
                       * {{ formatNum(printingTx.amount) }} {{ printingTx.currency?.code }} ONLY *
                     </span>
                   </div>
                   <div class="flex justify-between items-center border-b border-dashed border-slate-300 pb-1.5">
                     <span class="text-[9px] font-black text-slate-500 uppercase">سندوق / VAULT</span>
                     <span class="font-black text-xs text-black">{{ printingTx.vault?.name }}</span>
                   </div>
                   <div v-if="printingTx.balance_before !== undefined" class="flex justify-between items-center border-b border-dashed border-slate-300 pb-1.5">
                     <span class="text-[9px] font-black text-slate-500 uppercase">باڵانسی پێشتر / PREV</span>
                     <span class="font-mono font-black text-xs text-black" dir="ltr">{{ formatNum(printingTx.balance_before) }} {{ printingTx.currency?.code }}</span>
                   </div>
                   <div v-if="printingTx.balance_after !== undefined" class="flex justify-between items-center border-b border-dashed border-slate-300 pb-1.5">
                     <span class="text-[9px] font-black text-slate-500 uppercase">باڵانسی نوێ / NEW</span>
                     <span class="font-mono font-black text-xs text-black" dir="ltr">{{ formatNum(printingTx.balance_after) }} {{ printingTx.currency?.code }}</span>
                   </div>
                   <div class="flex justify-between items-center">
                     <span class="text-[9px] font-black text-slate-500 uppercase">بەیان / NOTES</span>
                     <span class="font-black text-xs text-left max-w-[70%] truncate text-black">{{ printingTx.notes || 'بێ تێبینی' }}</span>
                   </div>
                </div>
             </div>

             <!-- Signatures -->
             <div class="grid grid-cols-2 gap-10 text-center mt-3 text-xs font-black text-black">
                <div class="pt-4">
                   <div class="h-px bg-black w-40 mx-auto mb-1"></div>
                   <p class="uppercase text-slate-800 text-[10px]">واژۆی کەسی پەیوەندیدار / Client Signature</p>
                </div>
                <div class="pt-4 relative">
                   <div class="font-mono text-[8px] text-slate-500 mb-0.5">/e-signed/ {{ printingTx.user?.name }}</div>
                   <div class="h-px bg-black w-40 mx-auto mb-1"></div>
                   <p class="uppercase text-slate-800 text-[10px]">واژۆی ڕێگەپێدراو / Authorized Signature</p>
                </div>
             </div>

             <!-- Footer -->
             <div class="mt-2.5 flex justify-between items-end border-t border-black pt-1.5">
                <div class="text-[9px] font-bold text-slate-700 leading-snug">
                   <p>• ئەسڵی وەسڵەکە لای کۆمپانیا دەمێنێتەوە، وێنەیەک دەدرێت بە کڕیار.</p>
                   <p>• لەکاتی بوونی هەر هەڵەیەک ڕاستەوخۆ پەیوەندی بە بەڕێوەبەرایەتی بکەن.</p>
                </div>
                <div class="text-left text-[8px] font-black opacity-60 uppercase tracking-tighter text-black">
                   <p>Sarwary Mukrian Co. | Accounting Audit Trail</p>
                   <p>System Hash: SM-v2-VCH-{{ printingTx.id }} | {{ i === 1 ? 'OFFICE COPY' : 'CUSTOMER COPY' }}</p>
                </div>
             </div>
          </div>

          <!-- Cut Line -->
          <div v-if="i === 1" class="border-b-2 border-dashed border-slate-400 relative flex justify-center items-center" style="margin-top: 3mm; margin-bottom: 3mm;">
             <div class="absolute bg-white px-4 py-1 rounded-full text-[10px] text-slate-500 flex items-center gap-2 uppercase tracking-widest font-black border border-slate-200">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.121 14.121L19 19m-7-7l7-7m-7 7l-2.879 2.879M12 12L9.121 9.121m0 5.758a3 3 0 10-4.243 4.243 3 3 0 004.243-4.243zm0-5.758a3 3 0 10-4.243-4.243 3 3 0 004.243 4.243z"></path></svg>
                بڕین لەم هێڵەوە / FOLD AND CUT HERE
             </div>
          </div>
       </template>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, watch, nextTick } from 'vue'
import axios from '../../plugins/axios'
import Swal from 'sweetalert2/dist/sweetalert2.esm.all.js'
import { useAuthStore } from '../../stores/auth'
import { normalizeDigits } from '../../utils/numerals'
import { triggerSafePrint } from '../../utils/print'
import { getCurrencyTheme, getActiveBalances, confirmFinancialOperation, promptIuasReversal } from '../../utils/currencyGuard'

const auth = useAuthStore()
const can = (permission) => {
  if (auth.isSuperAdmin) return true
  const target = permission.toLowerCase()
  return auth.permissions.some(p => String(p).toLowerCase() === target)
}

const activeTab = ref('receipt')
const loading = ref(false)
const printingTx = ref(null)

const currencies = ref([])
const allAccounts = ref([])
const vaults = ref([])
const vouchers = ref([])

const tableFilterType = ref('all')
const tableFilterDate = ref('all')
const tableSearch = ref('')

const filteredVouchers = computed(() => {
  return vouchers.value.filter(v => {
    // 1. Type Match
    if (tableFilterType.value !== 'all' && v.type !== tableFilterType.value) return false;
    
    // 2. Date Match
    if (tableFilterDate.value !== 'all') {
      const today = new Date().toISOString().split('T')[0]
      const yesterday = new Date(Date.now() - 86400000).toISOString().split('T')[0]
      const thisMonth = today.substring(0, 7)
      
      if (tableFilterDate.value === 'today' && v.date !== today) return false;
      if (tableFilterDate.value === 'yesterday' && v.date !== yesterday) return false;
      if (tableFilterDate.value === 'this_month' && !v.date.startsWith(thisMonth)) return false;
    }
    
    // 3. Search Match
    if (tableSearch.value) {
      const q = tableSearch.value.toLowerCase()
      const match = (
        (v.voucher_number && v.voucher_number.toLowerCase().includes(q)) ||
        (v.account?.name && v.account.name.toLowerCase().includes(q)) ||
        (v.notes && v.notes.toLowerCase().includes(q)) ||
        (v.amount && v.amount.toString().includes(q))
      )
      if (!match) return false;
    }
    
    return true;
  })
})

const form = ref({
  amount: '',
  currency_id: '',
  vault_id: '',
  account_id: '',
  date: new Date().toISOString().split('T')[0],
  due_date: '',
  notes: ''
})

const accountSearch = ref('')
const showAccountDropdown = ref(false)
const selectedAccountName = ref('')
const selectedAccountObj = computed(() => allAccounts.value.find(a => a.id === form.value.account_id) || null)
const selectedAccountBalances = computed(() => getActiveBalances(selectedAccountObj.value))
const activeCurrencyCode = computed(() => currencies.value.find(c => c.id === form.value.currency_id)?.code || 'IQD')
const activeCurrencyTheme = computed(() => getCurrencyTheme(activeCurrencyCode.value))

function applyBalanceToForm(bal) {
  const matchCurr = currencies.value.find(c => c.code === bal.currency_code)
  if (matchCurr) form.value.currency_id = matchCurr.id
  form.value.amount = new Intl.NumberFormat('en-US', { maximumFractionDigits: 2 }).format(Math.abs(Number(bal.amount) || 0))
}

const amountInput = ref(null)
const accountSearchInput = ref(null)
const notesInput = ref(null)

const filteredAccounts = computed(() => {
  const nonVaults = allAccounts.value.filter(a => a.type !== 'vault')
  if (!accountSearch.value) return nonVaults.slice(0, 10) // Show top 10 immediately when clicked
  
  const q = accountSearch.value.toLowerCase()
  return nonVaults.filter(a => 
    (a.name && a.name.toLowerCase().includes(q)) || 
    (a.code && a.code.toString().includes(q))
  ).slice(0, 10)
})

function selectAccount(acc) {
  form.value.account_id = acc.id
  selectedAccountName.value = acc.name
  accountSearch.value = ''
  showAccountDropdown.value = false
  nextTick(() => {
    notesInput.value?.focus()
  })
}

function clearAccount() {
  form.value.account_id = ''
  selectedAccountName.value = ''
  form.value.date = new Date().toISOString().split('T')[0]
  form.value.due_date = ''
  form.value.notes = ''
}

// Close dropdown when clicking outside
document.addEventListener('click', (e) => {
  if (!e.target.closest('.relative')) {
    showAccountDropdown.value = false
  }
})

function formatInputAmount() {
  // Normalize Kurdish/Arabic/Persian numerals and keep only digits and a single decimal point
  let cleaned = normalizeDigits(String(form.value.amount || '')).replace(/[^0-9.]/g, '')
  const parts = cleaned.split('.')
  if (parts.length > 2) {
    cleaned = parts[0] + '.' + parts.slice(1).join('')
  }
  if (cleaned === '') {
    form.value.amount = ''
    return
  }
  const [intPart, decPart] = cleaned.split('.')
  const formattedInt = intPart ? new Intl.NumberFormat('en-US').format(Number(intPart)) : '0'
  form.value.amount = decPart !== undefined ? `${formattedInt}.${decPart}` : formattedInt
}

const amountError = ref(false)

function validateAmount() {
  if (form.value.amount === '') { amountError.value = false; return }
  const val = parseFloat(normalizeDigits(String(form.value.amount)).replace(/,/g, ''))
  amountError.value = (isNaN(val) || val <= 0)
}

function formatNum(val) {
  return new Intl.NumberFormat().format(val || 0)
}

async function fetchData() {
  try {
    const [currRes, accRes, vouchRes] = await Promise.all([
      axios.get('/currencies'),
      axios.get('/accounts'),
      axios.get('/vouchers')
    ])
    
    currencies.value = currRes.data.data || currRes.data
    allAccounts.value = accRes.data.data || accRes.data
    vaults.value = allAccounts.value.filter(a => a.type === 'vault')
    vouchers.value = vouchRes.data.data
    
    // Auto-select first currency and vault
    if (currencies.value.length > 0) form.value.currency_id = currencies.value.find(c => c.code === 'IQD')?.id || currencies.value[0].id
    if (vaults.value.length > 0) form.value.vault_id = vaults.value[0].id
    
  } catch (e) {
    console.error('Failed to load initial data', e)
  }
}

async function submitVoucher() {
  const amount = parseFloat(normalizeDigits(String(form.value.amount || '')).replace(/,/g, ''))
  if (isNaN(amount) || amount <= 0) {
    Swal.fire({ icon: 'error', title: 'هەڵە', text: 'بڕی پارە دەبێت گەورەتر بێت لە سفر!', background: '#ffffff', color: '#0f172a', confirmButtonColor: '#dc2626' })
    return
  }

  const vaultName = vaults.value.find(v => v.id === form.value.vault_id)?.name || '---'
  const confirmed = await confirmFinancialOperation(Swal, {
    title: activeTab.value === 'receipt' ? 'پشتڕاستکردنەوەی پسوڵەی قەبز (وەرگرتن)' : 'پشتڕاستکردنەوەی پسوڵەی سەرف (دان)',
    currencyCode: activeCurrencyCode.value,
    amount,
    accounts: [selectedAccountObj.value],
    lines: [
      { label: 'جۆری پسوڵە', value: activeTab.value === 'receipt' ? 'قەبز (وەرگرتن لە کڕیار)' : 'سەرف (دان بە کڕیار/خەرجی)' },
      { label: 'کەس / حیساب', value: selectedAccountName.value },
      { label: 'قاصە / سندوق', value: vaultName },
      { label: 'بەیان / تێبینی', value: form.value.notes },
    ],
  })
  if (!confirmed) return

  loading.value = true
  try {
    const payload = {
      type: activeTab.value,
      amount: amount,
      currency_id: form.value.currency_id,
      vault_id: form.value.vault_id,
      account_id: form.value.account_id,
      date: form.value.date,
      due_date: form.value.due_date || null,
      notes: form.value.notes
    }

    const res = await axios.post('/vouchers', payload)
    
    const createdVoucher = {
      ...res.data.voucher,
      balance_before: res.data.balance_before,
      balance_after: res.data.balance_after
    }

    Swal.fire({
      icon: 'success',
      title: 'سەرکەوتوو بوو',
      text: 'پسوڵەکە بە سەرکەوتوویی تۆمارکرا لە دەفتەری ڕۆژنامە',
      background: '#ffffff',
      color: '#0f172a',
      showConfirmButton: false,
      timer: 2000,
      customClass: { popup: 'rounded-[2.5rem] border border-slate-200 shadow-2xl', title: 'font-black text-2xl' }
    })

    // Reset Form
    form.value.amount = ''
    form.value.notes = ''
    clearAccount()
    
    // Add to list (preserving balances for print!) and refresh live account balances
    vouchers.value.unshift(createdVoucher)
    if (vouchers.value.length > 50) vouchers.value.pop()
    axios.get('/accounts?per_page=500').then(r => {
      allAccounts.value = r.data.data || r.data
      vaults.value = allAccounts.value.filter(a => a.type === 'vault')
    }).catch(() => {})

  } catch (e) {
    let errorHtml = 'نەتوانرا پسوڵەکە تۆمار بکرێت'
    if (e.response?.data?.errors) {
      const errors = Object.values(e.response.data.errors).flat()
      errorHtml = `<ul class="text-right list-disc list-inside space-y-2 mt-2">${errors.map(err => `<li class="text-rose-600 font-bold">${err}</li>`).join('')}</ul>`
    } else if (e.response?.data?.message) {
      errorHtml = `<p class="text-rose-600 font-bold">${e.response.data.message}</p>`
    }

    Swal.fire({
      icon: 'error',
      title: 'شکستهێنان لە تۆمارکردن',
      html: errorHtml,
      background: '#ffffff',
      color: '#0f172a',
      confirmButtonColor: '#dc2626',
      confirmButtonText: 'تێگەیشتم',
      customClass: { popup: 'rounded-[2.5rem] border border-slate-200 shadow-2xl' }
    })
  } finally {
    loading.value = false
  }
}

async function reverseVoucher(v) {
  const { confirmed, reason } = await promptIuasReversal(Swal, {
    reference: `پسوڵەی ${v.voucher_number}`,
    summary: `${v.type === 'receipt' ? 'قەبز' : 'سەرف'} | ${formatNum(v.amount)} ${v.currency?.code || ''} | ${v.account?.name || '---'}`,
  })
  if (!confirmed) return
  try {
    const { data } = await axios.post(`/vouchers/${v.id}/reverse`, { reason })
    const idx = vouchers.value.findIndex(item => item.id === v.id)
    if (idx !== -1 && data.voucher) vouchers.value[idx] = data.voucher
    axios.get('/accounts?per_page=500').then(r => {
      allAccounts.value = r.data.data || r.data
      vaults.value = allAccounts.value.filter(a => a.type === 'vault')
    }).catch(() => {})
    Swal.fire({ icon: 'success', title: 'قەیدی پێچەوانە تۆمارکرا', text: data.message, toast: true, position: 'top-end', timer: 3000, showConfirmButton: false })
  } catch (e) {
    const msg = e.response?.data?.message || Object.values(e.response?.data?.errors || {}).flat().join(' ') || 'نەتوانرا پێچەوانە بکرێتەوە'
    Swal.fire({ icon: 'error', title: 'هەڵە', text: msg })
  }
}

async function deleteVoucher(id) {
  const result = await Swal.fire({
    title: 'دڵنیایت لە سڕینەوە؟',
    text: "ئەم کارە ناگەڕێتەوە و هەموو تۆمارەکانی ناو دەفتەری ڕۆژنامەش دەسڕێتەوە",
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'بەڵێ، بیسرەوە',
    cancelButtonText: 'پەشیمانم',
    confirmButtonColor: '#dc2626',
    cancelButtonColor: '#64748b',
  })

  if (result.isConfirmed) {
    try {
      await axios.delete(`/vouchers/${id}`)
      vouchers.value = vouchers.value.filter(v => v.id !== id)
      Swal.fire({ icon: 'success', title: 'سڕایەوە', toast: true, position: 'top-end', timer: 2000, showConfirmButton: false })
    } catch (e) {
      Swal.fire({ icon: 'error', title: 'هەڵە', text: 'نەتوانرا بسڕێتەوە' })
    }
  }
}

async function printInvoice(tx) {
  printingTx.value = tx
  await triggerSafePrint('a4', () => {
    printingTx.value = null
  })
}

const formatFullTime = (d) => new Date(d).toLocaleString('en-GB', { hour: '2-digit', minute: '2-digit', day: '2-digit', month: 'short' })

// Keep search clear when switching tabs to avoid confusion
watch(activeTab, () => {
  clearAccount()
  form.value.amount = ''
  form.value.notes = ''
})

onMounted(() => {
  fetchData()
})
</script>
