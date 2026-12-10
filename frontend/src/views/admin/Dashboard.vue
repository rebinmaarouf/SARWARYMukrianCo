<template>
  <div class="p-2 md:p-8 lg:p-10 space-y-4 md:space-y-8 max-w-[1900px] mx-auto pb-40 text-slate-900 font-sans" dir="rtl">
    
    <!-- PREMIUM SYSTEM HEADER (The Global Terminal) -->
    <header class="bg-white p-5 md:p-8 rounded-[2rem] md:rounded-[2.5rem] border border-slate-200 border-t-4 border-t-blue-600 dark:border-t-sky-400/70 shadow-sm relative overflow-hidden flex flex-col xl:flex-row justify-between items-start xl:items-center gap-6">
      <div class="hidden dark:block absolute -left-16 -top-16 w-64 h-64 bg-sky-500/15 rounded-full blur-3xl pointer-events-none"></div>
      <div class="absolute inset-0 bg-gradient-to-l from-blue-500/[0.04] to-transparent pointer-events-none"></div>
      
      <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4 sm:gap-6 relative z-10 w-full">
        <!-- Branded Logo Box -->
        <div class="sarwary-logo-box w-16 h-16 sm:w-20 sm:h-20 bg-white rounded-[1.4rem] border-2 border-emerald-200 dark:border-emerald-500/30 flex items-center justify-center p-2.5 shadow-md shadow-emerald-600/10 relative shrink-0">
           <img src="/logo.png" class="max-w-full max-h-full object-contain" alt="Logo" />
           
           <!-- Red Bell Indicator -->
           <div v-if="hasRedDebts" class="absolute -top-2 -right-2 w-8 h-8 bg-rose-500 rounded-full border-4 border-white shadow-lg flex items-center justify-center animate-bounce z-20">
              <span class="text-white text-[10px] font-black">{{ redDebtsCount }}</span>
           </div>
        </div>
        <div>
           <div class="flex items-center gap-2.5 mb-2">
              <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-emerald-50 border border-emerald-200 text-emerald-800 text-[10px] font-extrabold rounded-full">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-600 animate-pulse"></span>
                Global Terminal Active
              </span>
           </div>
           <h1 class="text-2xl sm:text-3xl md:text-4xl font-black text-slate-900 dark:text-white leading-tight">بەخێربێیتەوە، {{ user?.name?.split(' ')[0] || 'بەڕێز' }}</h1>
        </div>
      </div>

      <!-- Real-time Clock & System Status -->
      <div class="flex flex-col sm:flex-row gap-4 relative z-10 w-full xl:w-auto">
         <div class="bg-slate-50 dark:bg-slate-800/80 p-4 sm:p-5 rounded-[1.5rem] border border-slate-200 dark:border-white/10 flex flex-col sm:flex-row items-start sm:items-center gap-4 sm:gap-8 shadow-xs w-full">
            <div class="text-left sm:px-4 border-b sm:border-b-0 sm:border-l border-slate-200 dark:border-white/10 w-full sm:w-auto pb-2 sm:pb-0">
               <span class="text-[10px] font-extrabold text-slate-500 dark:text-slate-400 uppercase block mb-1">System Time</span>
               <p class="text-xl sm:text-2xl font-black text-slate-900 dark:text-white font-mono">{{ currentTime }}</p>
            </div>
            <div class="text-left sm:px-4 w-full sm:w-auto">
               <span class="text-[10px] font-extrabold text-slate-500 dark:text-slate-400 uppercase block mb-1">Market Date</span>
               <p class="text-xs font-extrabold text-slate-700 dark:text-slate-300 uppercase">{{ currentDate }}</p>
            </div>
         </div>
      </div>
    </header>

    <!-- ================================================================== -->
    <!-- EXECUTIVE / ADMIN VIEW (Users with `view_reports` permission)       -->
    <!-- ================================================================== -->
    <template v-if="can('view_reports')">
    <!-- KEY PERFORMANCE INDICATORS (IUAS P&L) -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 animate-fade-in">
       <!-- Revenue -->
       <div class="bg-white p-6 md:p-8 rounded-[2rem] border border-slate-200 shadow-sm relative overflow-hidden group">
          <div class="hidden dark:block absolute -left-10 -top-10 w-36 h-36 bg-emerald-500/20 rounded-full blur-3xl pointer-events-none"></div>
          <div class="flex items-center justify-between mb-3 relative z-10">
            <span class="text-xs font-extrabold text-slate-600">کۆی داهاتەکان</span>
            <span class="w-10 h-10 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-700 flex items-center justify-center shadow-sm">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
            </span>
          </div>
          <h3 class="text-2xl md:text-3xl font-black text-emerald-700 dark:text-emerald-400 font-mono break-all relative z-10">{{ formatNum(stats.summary?.revenue_iqd) }} <span class="text-xs text-slate-500">IQD</span></h3>
          <div class="mt-4 flex items-center gap-2 relative z-10">
             <div class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></div>
             <span class="text-[11px] text-slate-500 font-bold">نوێبوونەوەی ڕاستەوخۆ</span>
          </div>
       </div>

       <!-- Expenses -->
       <div class="bg-white p-6 md:p-8 rounded-[2rem] border border-slate-200 shadow-sm relative overflow-hidden">
          <div class="hidden dark:block absolute -left-10 -top-10 w-36 h-36 bg-rose-500/20 rounded-full blur-3xl pointer-events-none"></div>
          <div class="flex items-center justify-between mb-3 relative z-10">
            <span class="text-xs font-extrabold text-slate-600">کۆی خەرجییەکان</span>
            <span class="w-10 h-10 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 flex items-center justify-center shadow-sm">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"/></svg>
            </span>
          </div>
          <h3 class="text-2xl md:text-3xl font-black text-rose-600 dark:text-rose-400 font-mono break-all relative z-10">{{ formatNum(stats.summary?.expense_iqd) }} <span class="text-xs text-slate-500">IQD</span></h3>
          <p class="text-[11px] text-slate-500 font-bold mt-4 relative z-10">تێچووی کارکردن و بەڕێوەبردن</p>
       </div>

       <!-- Net Profit (USD) — Luxury DoLab Royal-Sapphire Glass Card -->
       <div class="bg-gradient-to-br from-[#0F1E54] via-[#132668] to-[#09143B] p-6 md:p-8 rounded-[2rem] shadow-xl shadow-blue-950/30 text-white flex flex-col justify-between border border-blue-400/25 relative overflow-hidden">
          <div class="absolute -left-10 -top-10 w-40 h-40 bg-cyan-400/25 rounded-full blur-3xl pointer-events-none"></div>
          <div class="absolute -right-10 -bottom-10 w-36 h-36 bg-emerald-400/15 rounded-full blur-3xl pointer-events-none"></div>
          <div class="relative z-10">
            <div class="flex items-center justify-between mb-3">
              <span class="text-xs font-extrabold text-sky-200/90">قازانجی گشتیی خەمڵێنراو</span>
              <span class="w-10 h-10 rounded-full bg-cyan-400/15 border-2 border-cyan-300/40 text-cyan-300 flex items-center justify-center shadow-[0_0_20px_rgba(56,189,248,0.28)]">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 10l7-7m0 0l7 7m-7-7v18"/></svg>
              </span>
            </div>
            <div class="flex items-baseline gap-1.5" dir="ltr">
               <span class="text-2xl font-black text-emerald-400">$</span>
               <h3 class="text-4xl md:text-5xl font-black font-mono text-white break-all">{{ formatNum(stats.summary?.net_profit_usd) }}</h3>
            </div>
          </div>
          <p class="text-[11px] font-bold mt-4 text-sky-200/75 relative z-10">بەپێی بەهای گشتیی دراوەکان</p>
       </div>

       <!-- Period Toggles (Quick Select) -->
       <div class="bg-white p-4 rounded-[2rem] border border-slate-200 shadow-sm flex flex-col gap-2">
          <h4 class="text-[11px] font-extrabold text-slate-600 mb-1 text-center">ماوەی کاتیی داتاکان</h4>
          <button v-for="p in ['7d', '30d', '1y']" :key="p" @click="changePeriod(p)"
            class="w-full py-3 rounded-xl text-xs font-extrabold transition-all"
            :class="filters.period === p ? 'bg-gradient-to-l from-blue-600 to-indigo-600 text-white border border-blue-400/30 shadow-lg shadow-blue-600/25' : 'bg-slate-50 text-slate-700 hover:bg-slate-100 border border-slate-200/80'">
            {{ p === '7d' ? '٧ ڕۆژی ڕابردوو' : p === '30d' ? '٣٠ ڕۆژی ڕابردوو' : '١ ساڵی ڕابردوو' }}
          </button>
       </div>
    </div>

    <!-- SMART AGING DEBTS (چاودێری قەرزەکان) -->
    <div v-if="agingDebts.length > 0" class="bg-white rounded-[3.5rem] border border-slate-200/80 p-8 shadow-sm animate-fade-in">
      <div class="flex items-center justify-between mb-8">
         <div class="flex items-center gap-4">
            <div class="w-12 h-12 bg-rose-50 rounded-2xl flex items-center justify-center border border-rose-200">
               <svg class="w-6 h-6 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <div>
               <h3 class="text-xl font-black text-slate-900 tracking-tight">چاودێری قەرزەکان (Smart Aging Debts)</h3>
               <p class="text-xs text-slate-500 font-medium mt-1">ئەو کەسانەی کە قەرزداری کۆمپانیان و کاتی دانەوەیان نزیکە یان بەسەرچووە</p>
            </div>
         </div>
      </div>
      
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
         <div v-for="debt in agingDebts" :key="debt.account_id" 
              class="relative overflow-hidden rounded-[2rem] border p-6 flex flex-col transition-all"
              :class="{
                 'bg-rose-50 border-rose-200 shadow-[0_4px_20px_-4px_rgba(225,29,72,0.15)]': debt.status === 'red',
                 'bg-amber-50 border-amber-200': debt.status === 'yellow',
                 'bg-slate-50 border-slate-200': debt.status === 'green'
              }">
              
            <!-- Indicator Line -->
            <div class="absolute right-0 top-0 bottom-0 w-1.5"
                 :class="{
                    'bg-rose-500': debt.status === 'red',
                    'bg-amber-500': debt.status === 'yellow',
                    'bg-emerald-500': debt.status === 'green'
                 }"></div>
                 
            <div class="flex justify-between items-start mb-4">
               <div>
                  <h4 class="text-lg font-black text-slate-900">{{ debt.account_name }}</h4>
                  <span class="text-[10px] font-black text-slate-500 uppercase font-mono tracking-widest mt-1 block">{{ debt.account_code || 'NO-CODE' }}</span>
               </div>
               <span v-if="debt.status === 'red'" class="px-3 py-1 bg-rose-600 text-white text-[9px] font-black uppercase tracking-widest rounded-full animate-pulse shadow-md shadow-rose-600/30">بەسەرچوو</span>
               <span v-else-if="debt.status === 'yellow'" class="px-3 py-1 bg-amber-500 text-white text-[9px] font-black uppercase tracking-widest rounded-full">نزیکە</span>
               <span v-else class="px-3 py-1 bg-emerald-500 text-white text-[9px] font-black uppercase tracking-widest rounded-full">ئاسایی</span>
            </div>
            
            <div class="space-y-2 mt-auto">
               <div v-for="bal in debt.balances" :key="bal.currency" class="flex justify-between items-center bg-white/60 p-3 rounded-xl border border-white">
                  <span class="text-xl font-black font-mono tracking-tighter" :class="{'text-rose-600': debt.status === 'red', 'text-slate-900': debt.status !== 'red'}">{{ formatNum(bal.balance) }}</span>
                  <span class="text-[10px] font-black px-2 py-1 bg-white rounded shadow-xs text-slate-600 border border-slate-100">{{ bal.currency }}</span>
               </div>
            </div>
            
            <div class="mt-4 pt-4 border-t border-slate-200/50 flex justify-between items-center text-[11px] font-bold">
               <span class="text-slate-500">کاتی گەڕاندنەوە:</span>
               <span v-if="debt.due_date" :class="{'text-rose-600 font-black': debt.status === 'red', 'text-slate-700': debt.status !== 'red'}">{{ formatDate(debt.due_date) }}</span>
               <span v-else class="text-slate-400">دیاری نەکراوە</span>
            </div>
         </div>
      </div>
    </div>

    <!-- MAIN ANALYTICS CHART & VAULTS MONITOR -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
       <!-- SVG Advanced Multi-Stream Analytics Chart -->
       <div class="lg:col-span-2 bg-white rounded-[3.5rem] border border-slate-200/80 p-10 relative overflow-hidden shadow-sm">
          <div class="flex items-center justify-between mb-12 relative z-10">
             <div>
                <h3 class="text-xl font-black text-slate-900">شیکاری دارایی (Financial Analytics)</h3>
                <p class="text-xs text-slate-500 font-medium mt-1">پوختەی مەعامەلات و قازانجەکان بەپێی نیزامی موەحەد</p>
             </div>
             <div class="flex gap-6">
                <div class="flex items-center gap-2">
                   <div class="w-2.5 h-2.5 rounded-full bg-emerald-500"></div>
                   <span class="text-[9px] font-black text-slate-600 uppercase">Revenue</span>
                </div>
                <div class="flex items-center gap-2">
                   <div class="w-2.5 h-2.5 rounded-full bg-rose-500"></div>
                   <span class="text-[9px] font-black text-slate-600 uppercase">Expense</span>
                </div>
             </div>
          </div>

          <!-- Chart Area -->
          <div class="h-80 w-full relative z-10">
             <!-- Premium Glassmorphic Empty State Overlay -->
             <div v-if="isChartEmpty" class="absolute inset-0 bg-white/90 dark:bg-[#081236]/90 backdrop-blur-md flex flex-col items-center justify-center rounded-[2rem] border border-slate-200 dark:border-blue-400/20 z-20 animate-fade-in text-center p-6">
                <div class="w-16 h-16 bg-emerald-50 rounded-2xl flex items-center justify-center border border-emerald-200 shadow-[0_0_28px_rgba(16,185,129,0.22)] mb-4">
                   <svg class="w-8 h-8 text-emerald-600 dark:text-emerald-400 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                   </svg>
                </div>
                <h4 class="text-base font-black text-slate-900 dark:text-white tracking-tight">ئامارەکان لە چاوەڕوانی جووڵەی دارایی دان</h4>
                <p class="text-slate-600 dark:text-slate-300 text-xs font-semibold max-w-sm mt-1.5 leading-relaxed">
                   هێشتا هیچ کڕین و فرۆشتن، مەسروفات یان گواستنەوەیەک بۆ ئەم لقی کارایە تۆمار نەکراوە.
                </p>
             </div>

             <svg class="w-full h-full overflow-visible" preserveAspectRatio="none" viewBox="0 0 1000 400">
                <defs>
                   <linearGradient id="revGrad" x1="0" y1="0" x2="0" y2="1">
                      <stop offset="0%" stop-color="#10b981" stop-opacity="0.2" />
                      <stop offset="100%" stop-color="transparent" />
                   </linearGradient>
                   <linearGradient id="expGrad" x1="0" y1="0" x2="0" y2="1">
                      <stop offset="0%" stop-color="#f43f5e" stop-opacity="0.1" />
                      <stop offset="100%" stop-color="transparent" />
                   </linearGradient>
                </defs>
                
                <!-- Grid Lines -->
                <line v-for="i in 5" :key="i" x1="0" :y1="i*80" x2="1000" :y2="i*80" stroke="rgba(0,0,0,0.05)" stroke-width="1" />
                
                <!-- Paths -->
                <path :d="revenuePath" fill="url(#revGrad)" />
                <path :d="revenuePathLine" fill="none" stroke="#10b981" stroke-width="4" stroke-linecap="round" />
                
                <path :d="expensePath" fill="url(#expGrad)" />
                <path :d="expensePathLine" fill="none" stroke="#f43f5e" stroke-width="4" stroke-dasharray="10 6" />
             </svg>
             
             <!-- X-Axis Labels -->
             <div class="absolute bottom-[-30px] inset-x-0 flex justify-between px-4">
                <span v-for="d in stats.chart_data" :key="d.label" class="text-[9px] font-black text-slate-500 uppercase">{{ d.label }}</span>
             </div>
          </div>
       </div>

       <!-- Real-time Vault Balances Strip - Hidden from Auditor -->
       <div v-if="can('manage_vaults')" class="bg-white rounded-[3.5rem] border border-slate-200/80 p-8 flex flex-col shadow-sm">
          <div class="flex items-center justify-between mb-8">
             <h3 class="text-lg font-black tracking-tight text-slate-900">باڵانسی سندوقەکان</h3>
             <router-link to="/admin/accounts" class="w-10 h-10 bg-slate-100 rounded-xl flex items-center justify-center text-slate-600 hover:text-slate-900 transition-all">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
             </router-link>
          </div>
          
          <div class="flex-1 space-y-4 overflow-y-auto custom-scrollbar pr-2">
             <div v-for="v in stats.vault_balances" :key="v.account_name + v.currency_code" 
                  class="bg-slate-50 p-6 rounded-[2rem] border border-slate-200 hover:border-emerald-500/30 transition-all group">
                <div class="flex justify-between items-center mb-2">
                   <span class="text-[9px] font-black text-slate-500 uppercase">{{ v.account_name }}</span>
                   <span class="px-3 py-1 bg-white border border-slate-200 rounded-lg text-[9px] font-black text-emerald-600">{{ v.currency_code }}</span>
                </div>
                <h4 class="text-2xl font-black font-mono tracking-tighter" :class="v.balance >= 0 ? 'text-slate-900' : 'text-rose-600'">
                   {{ formatNum(v.balance) }}
                </h4>
             </div>
          </div>
       </div>
    </div>

    <!-- LIVE JOURNAL FEED & QUICK ACTIONS -->
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
       <!-- Fast Command Center -->
       <div class="bg-white rounded-[3rem] p-8 border border-slate-200/80 shadow-sm space-y-4">
          <h4 class="text-[10px] font-black text-slate-500 uppercase tracking-widest mb-6 px-2">کردارە خێراکان</h4>
          <router-link to="/admin/registry" class="flex items-center justify-between p-6 bg-gradient-to-l from-blue-600 to-indigo-600 hover:from-blue-500 hover:to-indigo-500 border border-blue-400/30 rounded-3xl text-white font-black shadow-lg shadow-blue-600/25 hover:scale-[1.02] active:scale-[0.98] transition-all">
             <span>تۆمارکردنی مامەڵە</span>
             <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
          </router-link>
          <router-link to="/admin/transfers" class="flex items-center justify-between p-6 bg-slate-50 rounded-3xl border border-slate-200 font-black hover:bg-slate-100 transition-all text-slate-900">
             <span>گواستنەوەی پارە</span>
             <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
          </router-link>
          <router-link to="/admin/account-statement" class="flex items-center justify-between p-6 bg-slate-50 rounded-3xl border border-slate-200 font-black hover:bg-slate-100 transition-all text-slate-900">
             <span>وردبینی حسابەکان</span>
             <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 17v-2m3 2v-4m3 2v-6m0 10v4a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012-2H7a2 2 0 012-2"/></svg>
          </router-link>
       </div>

       <!-- Real-time Event Feed -->
       <div class="lg:col-span-3 bg-white rounded-[3rem] border border-slate-200/80 overflow-hidden shadow-sm">
          <div class="p-8 bg-slate-50 border-b border-slate-200 flex items-center justify-between">
             <h3 class="text-lg font-black tracking-tight text-slate-900">جوڵەی ڕۆژنامەی گشتی (Live Journal)</h3>
             <div class="flex items-center gap-2">
                <span class="w-2 h-2 bg-emerald-500 rounded-full animate-ping"></span>
                <span class="text-[9px] font-black text-slate-500 uppercase tracking-widest">Real-time Feed</span>
             </div>
          </div>
          <div class="overflow-x-auto">
             <table class="w-full text-right border-collapse">
                <thead>
                   <tr class="text-[9px] font-black text-slate-600 uppercase tracking-widest border-b border-slate-200 bg-slate-100/50">
                      <th class="px-8 py-6">وەسفی مامەڵە و حیساب</th>
                      <th class="px-8 py-6 text-center">بۆ (Debit)</th>
                      <th class="px-8 py-6 text-center">لە (Credit)</th>
                      <th class="px-8 py-6 text-center">دراو</th>
                      <th class="px-8 py-6">کاتی تۆمار</th>
                   </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                   <tr v-for="j in journals" :key="j.id" class="hover:bg-slate-50 transition-colors group">
                      <td class="px-8 py-5">
                         <div class="flex flex-col gap-1">
                            <span class="text-sm font-black text-slate-900 group-hover:text-emerald-600 transition-colors">{{ j.description }}</span>
                            <div class="flex items-center gap-2">
                               <span class="px-2 py-0.5 bg-slate-100 border border-slate-200 rounded text-[8px] font-black text-slate-600 uppercase">{{ j.account?.type }}</span>
                               <span class="text-[9px] text-slate-600 font-bold">{{ j.account?.name }}</span>
                            </div>
                         </div>
                      </td>
                      <!-- Debit Column -->
                      <td class="px-8 py-5 text-center font-mono text-base font-black">
                         <span v-if="parseFloat(j.debit) > 0" class="text-emerald-600">
                            {{ formatNum(j.debit) }}
                         </span>
                         <span v-else class="text-slate-400">-</span>
                      </td>
                      <!-- Credit Column -->
                      <td class="px-8 py-5 text-center font-mono text-base font-black">
                         <span v-if="parseFloat(j.credit) > 0" class="text-rose-600">
                            {{ formatNum(j.credit) }}
                         </span>
                         <span v-else class="text-slate-400">-</span>
                      </td>
                      <td class="px-8 py-5 text-center">
                         <span class="px-3 py-1 bg-white rounded-lg text-[9px] font-black text-slate-700 border border-slate-200">{{ j.currency?.code }}</span>
                      </td>
                      <td class="px-8 py-5">
                         <span class="text-[10px] font-black text-slate-500 font-mono">{{ formatDate(j.date) }}</span>
                      </td>
                   </tr>
                </tbody>
             </table>
          </div>
       </div>
    </div>
    </template>

    <!-- ================================================================== -->
    <!-- STAFF / TELLER OPERATIONS WORKSPACE (No `view_reports` — 0% P&L)   -->
    <!-- ================================================================== -->
    <template v-else>
      <!-- 1. LIVE OFFICIAL FX BOARD (READ-ONLY) -->
      <section class="bg-white rounded-[2.5rem] border border-slate-200/80 p-6 md:p-8 shadow-sm animate-fade-in">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
          <div class="flex items-center gap-3">
            <div class="w-11 h-11 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-600 flex items-center justify-center shrink-0">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
              </svg>
            </div>
            <div>
              <h3 class="text-lg font-black text-slate-900 tracking-tight">تابلۆی نرخە فەرمییەکانی ئەمڕۆ</h3>
              <p class="text-xs text-slate-500 font-semibold">نرخە جێگیرکراوەکانی سیستەم بۆ هەموو لقەکان (تەنها بۆ بینین)</p>
            </div>
          </div>
          <div class="flex items-center gap-3">
            <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-slate-100 border border-slate-200 text-[10px] font-black text-slate-600">
              <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
              تەنها بینین (Read-Only)
            </span>
            <span v-if="stats.meta?.branch_name" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-emerald-50 border border-emerald-200 text-[10px] font-black text-emerald-700">
              <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
              {{ stats.meta.branch_name }}
            </span>
          </div>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
          <div
            v-for="c in fxBoardCurrencies"
            :key="c.code"
            class="bg-slate-50 hover:bg-emerald-50/40 border border-slate-200 hover:border-emerald-300 rounded-[1.8rem] p-5 transition-all"
          >
            <div class="flex items-center justify-between mb-3">
              <span class="px-2.5 py-1 rounded-xl bg-white border border-slate-200 text-xs font-mono font-black text-slate-800">{{ c.code }}</span>
              <span class="text-[10px] font-bold text-slate-500">{{ c.unitLabel }}</span>
            </div>
            <div dir="ltr" class="text-left">
              <span class="text-2xl font-mono font-black text-slate-900 tabular-nums tracking-tight">{{ formatNum(c.blockRate) }}</span>
              <span class="text-[10px] font-black text-emerald-700 ml-1">IQD</span>
            </div>
            <p class="text-[10px] text-slate-500 font-semibold mt-1.5 truncate">{{ c.name }}</p>
          </div>
        </div>
      </section>

      <!-- 2. BALANCED VAULTS MONITOR + PERMISSION-AWARE QUICK ACTIONS -->
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 md:gap-8 animate-fade-in">
        <!-- Vaults Monitor (2/3 width) -->
        <section
          v-if="can('manage_vaults')"
          class="lg:col-span-2 bg-white rounded-[2.5rem] md:rounded-[3rem] border border-slate-200/80 p-6 md:p-8 shadow-sm flex flex-col justify-between"
        >
          <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
            <div>
              <h3 class="text-xl font-black text-slate-900 tracking-tight">باڵانسی سندوقەکانی لقی کارا</h3>
              <p class="text-xs text-slate-500 font-semibold mt-1">پارەی کاشی بەردەست لە ناو قاصەکاندا — نوێبوونەوەی ڕاستەوخۆ</p>
            </div>
            <div class="flex items-center gap-3">
              <div class="px-4 py-2 rounded-2xl bg-blue-50 border border-blue-200 text-blue-700 text-xs font-black">
                جوڵەکانی ئەمڕۆ: <span class="font-mono text-sm">{{ stats.meta?.today_ops ?? 0 }}</span>
              </div>
              <router-link
                v-if="can('manage_accounts')"
                to="/admin/accounts"
                class="px-4 py-2 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-black transition-all"
              >
                هەموو حسابەکان ←
              </router-link>
            </div>
          </div>

          <div v-if="stats.vault_balances && stats.vault_balances.length > 0" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div
              v-for="v in stats.vault_balances"
              :key="v.account_name + v.currency_code"
              class="bg-slate-50 p-6 rounded-[2rem] border border-slate-200 hover:border-emerald-400/60 transition-all flex flex-col justify-between"
            >
              <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-black text-slate-600">{{ v.account_name }}</span>
                <span class="px-3 py-1 bg-white border border-slate-200 rounded-xl text-[11px] font-mono font-black text-emerald-700">{{ v.currency_code }}</span>
              </div>
              <h4 dir="ltr" class="text-3xl font-mono font-black tracking-tight tabular-nums text-right" :class="v.balance >= 0 ? 'text-slate-900' : 'text-rose-600'">
                {{ formatNum(v.balance) }}
              </h4>
            </div>
          </div>
          <div v-else class="py-12 text-center bg-slate-50 rounded-[2rem] border border-dashed border-slate-200 text-slate-500 text-sm font-bold">
            هێشتا هیچ باڵانسێک لە سندوقەکانی ئەم لقەدا تۆمار نەکراوە.
          </div>
        </section>

        <!-- Permission-Aware Fast Command Center (1/3 width, or full-width if no vault perm) -->
        <section
          :class="can('manage_vaults') ? 'lg:col-span-1' : 'lg:col-span-3'"
          class="bg-white rounded-[2.5rem] md:rounded-[3rem] border border-slate-200/80 p-6 md:p-8 shadow-sm flex flex-col justify-between"
        >
          <div>
            <h3 class="text-lg font-black text-slate-900 tracking-tight mb-1">کردارە خێراکان</h3>
            <p class="text-xs text-slate-500 font-semibold mb-6">بەشە بەردەستەکان بەپێی دەسەڵاتی ئەکاونتەکەت</p>

            <div class="space-y-3">
              <router-link
                v-if="can('manage_exchange')"
                to="/admin/exchange"
                class="flex items-center justify-between p-4 bg-emerald-600 hover:bg-emerald-700 rounded-2xl text-white font-black shadow-lg shadow-emerald-600/20 transition-all"
              >
                <span>تێرمیناڵی ئاڵوگۆڕی دراو</span>
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
              </router-link>

              <router-link
                v-if="can('manage_vouchers')"
                to="/admin/vouchers"
                class="flex items-center justify-between p-4 bg-blue-600 hover:bg-blue-700 rounded-2xl text-white font-black shadow-md shadow-blue-600/15 transition-all"
              >
                <span>وەسڵی قبض و صرف</span>
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
              </router-link>

              <router-link
                v-if="can('manage_vaults')"
                to="/admin/transfers"
                class="flex items-center justify-between p-4 bg-slate-50 hover:bg-slate-100 rounded-2xl border border-slate-200 text-slate-900 font-black transition-all"
              >
                <span>گواستنەوەی پارە (حەواڵە)</span>
                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
              </router-link>

              <router-link
                to="/admin/registry"
                class="flex items-center justify-between p-4 bg-slate-50 hover:bg-slate-100 rounded-2xl border border-slate-200 text-slate-900 font-black transition-all"
              >
                <span>تۆماری گشتی (حەواڵەی هەوایی)</span>
                <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
              </router-link>

              <router-link
                to="/admin/audit"
                class="flex items-center justify-between p-4 bg-slate-50 hover:bg-slate-100 rounded-2xl border border-slate-200 text-slate-900 font-black transition-all"
              >
                <span>ناوەندی وردبینی</span>
                <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
              </router-link>
            </div>
          </div>
        </section>
      </div>

      <!-- 3. RECENT OPERATIONS FEED (NO PROFIT / NO P&L SHOWN!) -->
      <section class="bg-white rounded-[2.5rem] md:rounded-[3rem] border border-slate-200/80 overflow-hidden shadow-sm animate-fade-in">
        <div class="p-6 md:p-8 bg-slate-50 border-b border-slate-200 flex flex-wrap items-center justify-between gap-4">
          <div>
            <h3 class="text-lg font-black text-slate-900 tracking-tight">دوایین مامەڵە تۆمارکراوەکان</h3>
            <p class="text-xs text-slate-500 font-semibold mt-0.5">پوختەی خێرای دوایین وەسڵ و ئاڵوگۆڕەکانی لقی کارا (بەبێ داتای قازانج)</p>
          </div>
          <span class="px-3.5 py-1.5 rounded-full bg-white border border-slate-200 text-[10px] font-black text-slate-600">
            {{ recentStaffOps.length }} دوایین مامەڵە
          </span>
        </div>

        <div v-if="recentStaffOps.length === 0" class="p-12 text-center text-slate-500 text-sm font-bold">
          هێشتا هیچ مامەڵەیەک تۆمار نەکراوە — لە «کردارە خێراکان» دەست پێ بکە.
        </div>

        <div v-else class="overflow-x-auto">
          <table class="w-full text-right border-collapse min-w-[700px]">
            <thead>
              <tr class="text-[10px] font-black text-slate-500 uppercase tracking-wider border-b border-slate-200 bg-slate-50/70">
                <th class="px-6 py-4">جۆر</th>
                <th class="px-6 py-4">ژمارە / ناسنامە</th>
                <th class="px-6 py-4">حساب / کڕیار</th>
                <th class="px-6 py-4 text-left">بڕی مامەڵە</th>
                <th class="px-6 py-4 text-left">بەروار</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
              <tr v-for="op in recentStaffOps" :key="op.key" class="hover:bg-slate-50 transition-colors">
                <td class="px-6 py-4">
                  <span class="px-3 py-1 rounded-xl text-xs font-black border" :class="op.badgeClass">
                    {{ op.label }}
                  </span>
                </td>
                <td class="px-6 py-4 font-mono font-black text-slate-700 text-xs">{{ op.ref }}</td>
                <td class="px-6 py-4 font-bold text-slate-900">{{ op.party }}</td>
                <td class="px-6 py-4 text-left font-mono font-black text-slate-900 tabular-nums" dir="ltr">
                  {{ op.amountText }}
                </td>
                <td class="px-6 py-4 text-left font-mono text-xs font-bold text-slate-500">{{ op.dateText }}</td>
              </tr>
            </tbody>
          </table>
        </div>
      </section>
    </template>

  </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted, reactive, computed } from 'vue'
import axios from '../../plugins/axios'
import { useAuthStore } from '../../stores/auth'

const auth = useAuthStore()
function can(permission) {
  return auth.isSuperAdmin || auth.permissions.includes(permission)
}

const user = ref(null)
const stats = ref({ summary: {}, vault_balances: [], chart_data: [], meta: {} })
const journals = ref([])
const agingDebts = ref([])
const rawCurrencies = ref([])
const recentExchanges = ref([])
const recentVouchers = ref([])
const filters = reactive({ period: '7d' })
let clockTimer = null

const fxBoardCurrencies = computed(() => {
  return rawCurrencies.value
    .filter(c => c.code !== 'IQD')
    .map(c => {
      const isIrr = c.code === 'IRR'
      const blockSize = isIrr ? 10000000 : 100
      const unitRate = Number(c.current_rate || c.exchange_rate_to_base || 0)
      return {
        code: c.code,
        name: c.name,
        unitLabel: isIrr ? '١٠ ملیۆن تمەن' : `١٠٠ ${c.code}`,
        blockRate: Math.round(unitRate * blockSize)
      }
    })
})

const recentStaffOps = computed(() => {
  const ops = []
  for (const ex of recentExchanges.value.slice(0, 6)) {
    ops.push({
      key: `ex-${ex.id}`,
      ts: new Date(ex.created_at || Date.now()).getTime(),
      label: ex.type === 'buy' ? 'کڕینی دراو' : 'فرۆشتنی دراو',
      badgeClass: ex.type === 'buy'
        ? 'bg-emerald-50 text-emerald-700 border-emerald-200'
        : 'bg-rose-50 text-rose-700 border-rose-200',
      ref: `#${ex.id}`,
      party: ex.client_name || ex.account?.name || 'نەقد (قاصە)',
      amountText: `${formatNum(ex.primary_amount)} ${ex.primary_currency} → ${formatNum(ex.secondary_amount)} ${ex.secondary_currency}`,
      dateText: formatDate(ex.created_at)
    })
  }
  for (const v of recentVouchers.value.slice(0, 6)) {
    ops.push({
      key: `vc-${v.id}`,
      ts: new Date(v.created_at || v.date || Date.now()).getTime(),
      label: v.type === 'receipt' ? 'پسوڵەی قبض' : 'پسوڵەی صرف',
      badgeClass: v.type === 'receipt'
        ? 'bg-blue-50 text-blue-700 border-blue-200'
        : 'bg-amber-50 text-amber-700 border-amber-200',
      ref: v.voucher_number || `#${v.id}`,
      party: v.account?.name || 'حساب',
      amountText: `${formatNum(v.amount)} ${v.currency?.code || ''}`,
      dateText: formatDate(v.date || v.created_at)
    })
  }
  return ops.sort((a, b) => b.ts - a.ts).slice(0, 8)
})

const hasRedDebts = computed(() => agingDebts.value.some(d => d.status === 'red'))
const redDebtsCount = computed(() => agingDebts.value.filter(d => d.status === 'red').length)

const currentTime = ref('')
const currentDate = ref('')

const isChartEmpty = computed(() => {
  if (!stats.value.chart_data || stats.value.chart_data.length === 0) return true;
  return stats.value.chart_data.every(d => Number(d.revenue || 0) === 0 && Number(d.expense || 0) === 0);
});

const revenuePath = computed(() => generatePath(stats.value.chart_data, 'revenue', true))
const revenuePathLine = computed(() => generatePath(stats.value.chart_data, 'revenue', false))
const expensePath = computed(() => generatePath(stats.value.chart_data, 'expense', true))
const expensePathLine = computed(() => generatePath(stats.value.chart_data, 'expense', false))

function generatePath(data, key, close) {
  if (!data?.length) return ''
  const max = Math.max(...data.map(d => Math.max(d.revenue, d.expense))) || 100
  const points = data.map((d, i) => {
    const x = (i / (data.length - 1)) * 1000
    const y = 400 - (d[key] / max) * 350
    return `${x},${y}`
  })
  let path = `M ${points[0]}`
  for (let i = 1; i < points.length; i++) { path += ` L ${points[i]}` }
  if (close) { path += ` L 1000,400 L 0,400 Z` }
  return path
}

async function fetchData() {
  try {
    const requests = [
      axios.get('/user'),
      axios.get('/dashboard/stats', { params: filters }),
      axios.get('/currencies')
    ]

    const wantsReports = can('view_reports')
    if (wantsReports) {
      requests.push(axios.get('/journals', { params: { per_page: 8 } }))
      requests.push(axios.get('/dashboard/aging-debts'))
    } else {
      if (can('manage_exchange')) requests.push(axios.get('/exchanges'))
      if (can('manage_vouchers')) requests.push(axios.get('/vouchers'))
    }

    const results = await Promise.allSettled(requests)
    if (results[0]?.status === 'fulfilled') user.value = results[0].value.data
    if (results[1]?.status === 'fulfilled') stats.value = results[1].value.data
    if (results[2]?.status === 'fulfilled') {
      rawCurrencies.value = results[2].value.data?.data || results[2].value.data || []
    }

    let idx = 3
    if (wantsReports) {
      if (results[idx]?.status === 'fulfilled') journals.value = results[idx].value.data?.data || []
      idx++
      if (results[idx]?.status === 'fulfilled') agingDebts.value = results[idx].value.data || []
    } else {
      if (can('manage_exchange')) {
        if (results[idx]?.status === 'fulfilled') {
          recentExchanges.value = results[idx].value.data?.data || results[idx].value.data || []
        }
        idx++
      }
      if (can('manage_vouchers')) {
        if (results[idx]?.status === 'fulfilled') {
          recentVouchers.value = results[idx].value.data?.data || results[idx].value.data || []
        }
      }
    }
  } catch (e) { console.error(e) }
}

function updateTime() {
  const now = new Date()
  currentTime.value = now.toLocaleTimeString('en-US', { hour12: false, hour: '2-digit', minute: '2-digit' })
  currentDate.value = now.toLocaleDateString('en-US', { weekday: 'short', month: 'short', day: 'numeric', year: 'numeric' })
}

function changePeriod(p) { filters.period = p; fetchData(); }
function formatNum(val) { return new Intl.NumberFormat().format(parseFloat(val || 0)) }
function formatDate(d) {
  if (!d) return '—'
  const dt = new Date(d)
  if (isNaN(dt.getTime())) return String(d)
  const y = dt.getFullYear()
  const m = String(dt.getMonth() + 1).padStart(2, '0')
  const day = String(dt.getDate()).padStart(2, '0')
  return `${y}/${m}/${day}`
}

const handleFxRefresh = () => { fetchData() }

onMounted(() => {
  fetchData()
  updateTime()
  clockTimer = setInterval(updateTime, 1000)
  window.addEventListener('fx-rates-updated', handleFxRefresh)
})

onUnmounted(() => {
  if (clockTimer) clearInterval(clockTimer)
  window.removeEventListener('fx-rates-updated', handleFxRefresh)
})
</script>

<style scoped>
.shadow-3xl { box-shadow: 0 40px 100px -20px rgba(0,0,0,0.5); }
.custom-scrollbar::-webkit-scrollbar { width: 4px; }
.custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(255, 255, 255, 0.1); border-radius: 10px; }
.animate-fade-in { animation: fadeIn 0.4s ease-out; }
@keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
</style>
