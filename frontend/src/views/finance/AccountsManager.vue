<template>
  <div class="space-y-8 animate-fade-in text-slate-800">
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-6 bg-white p-8 rounded-[2.5rem] border border-slate-200 shadow-sm">
      <div dir="rtl" class="text-right">
        <h1 class="text-3xl font-black text-slate-900 tracking-tight">بەڕێوەبردنی حیسابات</h1>
        <p class="text-slate-500 font-medium mt-1">لیستی هەموو قاسەکان، وەکیلەکان، و مەسروفاتەکان لە یەک خشتەدا</p>
      </div>
      <button v-if="can('create accounts')" @click="openCreateModal"
        class="px-8 py-4 bg-emerald-600 text-white font-black rounded-2xl shadow-lg shadow-emerald-600/10 hover:bg-emerald-700 active:scale-95 transition-all flex items-center gap-3">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"/></svg>
        زیادکردنی حیسابی نوێ
      </button>
      <div v-else class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl bg-slate-100 border border-slate-200 text-slate-600 text-xs font-black">
        <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
        تەنها بینین و کەشف حساب
      </div>
    </div>

    <!-- Stats Row (Mini) -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
       <div v-for="(count, label) in typeCounts" :key="label" class="bg-white border border-slate-200 p-4 rounded-2xl flex items-center justify-between shadow-xs">
          <span class="text-[10px] font-black text-slate-500 uppercase tracking-widest">{{ label }}</span>
          <span class="text-lg font-black text-slate-900">{{ count }}</span>
       </div>
    </div>

    <!-- Advanced Table Area -->
    <div class="bg-white border border-slate-200 rounded-[2.5rem] overflow-hidden shadow-sm">
      <!-- Table Search & Filters -->
      <div class="p-6 border-b border-slate-200 flex flex-col md:flex-row gap-4 justify-between items-center bg-slate-50/50">
        <div class="relative w-full md:w-96 group">
          <svg class="absolute right-4 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-400 group-focus-within:text-emerald-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
          <input v-model="searchTerm" @input="onSearch" type="text" placeholder="بگەڕێ بۆ حساب..." class="w-full bg-white border border-slate-200 text-slate-900 rounded-xl py-3 pr-12 pl-4 focus:outline-none focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600 transition-all font-bold shadow-xs" dir="rtl">
        </div>
        <div class="flex gap-2">
           <button v-for="t in types" :key="t.key" @click="filterType = t.key" 
             class="px-4 py-2 rounded-xl text-[10px] font-black uppercase tracking-tighter transition-all shadow-xs"
             :class="filterType === t.key ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'">
             {{ t.label }}
           </button>
        </div>
      </div>

      <div class="overflow-x-auto scrollbar-thin">
        <table class="w-full text-right border-collapse min-w-[1000px]" dir="rtl">
          <thead>
            <tr class="bg-slate-50 text-slate-500 uppercase text-[10px] font-black tracking-[0.2em] border-b border-slate-200">
              <th class="px-8 py-5">کۆد</th>
              <th class="px-8 py-5">ناوی حیساب</th>
              <th class="px-8 py-5">جۆری حیساب</th>
              <th class="px-8 py-5">مۆبایل</th>
              <th class="px-8 py-5 text-left">باڵانس (بەکۆی گشتی)</th>
              <th class="px-8 py-5 text-center">کردارەکان</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100 font-semibold">
            <tr v-for="account in filteredAccounts" :key="account.id" class="group hover:bg-slate-50 transition-colors cursor-pointer">
              <td class="px-8 py-5">
                <span class="w-10 h-10 bg-slate-100 rounded-lg flex items-center justify-center font-mono font-black text-emerald-700 border border-slate-200 group-hover:border-emerald-600 transition-all shadow-xs">
                  {{ account.code || '—' }}
                </span>
              </td>
              <td class="px-8 py-5">
                <div class="flex flex-col">
                  <div class="flex items-center gap-3">
                    <span class="text-slate-900 font-black text-lg group-hover:text-emerald-600 transition-colors">{{ account.name }}</span>
                    <span v-if="account.is_global" class="px-2 py-0.5 rounded bg-emerald-50 text-emerald-700 border border-emerald-200 text-[8px] font-black tracking-widest uppercase shadow-xs">
                      گشتی / Global
                    </span>
                  </div>
                  <span class="text-[10px] text-slate-500 font-bold tracking-widest">{{ account.address || 'بێ ناونیشان' }}</span>
                </div>
              </td>
              <td class="px-8 py-5">
                <span class="px-3 py-1 rounded-lg text-[10px] font-black uppercase tracking-widest border shadow-xs"
                  :class="getTypeStyle(account.type)">
                  {{ typeLabels[account.type] }}
                </span>
              </td>
              <td class="px-8 py-5 text-slate-600 font-bold tracking-tighter">
                {{ account.mobile || '—' }}
              </td>
              <td class="px-8 py-5 text-left">
                <div class="flex flex-col items-start gap-1.5">
                  <div v-for="b in account.balances" :key="b.currency_code" 
                       class="flex items-center gap-3 bg-white px-3 py-1.5 rounded-xl border border-slate-200 shadow-xs min-w-[150px] justify-between group-hover:border-emerald-300 transition-all">
                    <span class="text-[10px] font-black text-slate-500 uppercase tracking-widest">{{ b.currency_code }}</span>
                    <span class="font-black text-sm transition-colors font-mono" 
                          :class="b.amount >= 0 ? 'text-emerald-700' : 'text-rose-600'">
                      {{ formatNum(b.amount) }}
                    </span>
                  </div>
                  <span v-if="!account.balances || account.balances.length === 0" class="text-slate-500 font-bold text-xs px-4">0</span>
                </div>
              </td>
              <td class="px-8 py-5">
                <div class="flex items-center justify-center gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                  <router-link :to="{ name: 'admin-account-statement', query: { id: account.id } }" class="p-2.5 bg-emerald-50 text-emerald-700 rounded-xl hover:bg-emerald-600 hover:text-white transition-all border border-emerald-200 shadow-xs">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                  </router-link>
                  
                  <!-- Edit Button -->
                  <button v-if="can('edit accounts')" @click="openEditModal(account)" class="p-2.5 bg-blue-50 text-blue-700 rounded-xl hover:bg-blue-600 hover:text-white transition-all border border-blue-200 shadow-xs" title="دەستکاریکردن">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                  </button>

                  <!-- Delete Button -->
                  <button v-if="can('delete accounts')" @click="deleteAccount(account.id)" class="p-2.5 bg-rose-50 text-rose-700 rounded-xl hover:bg-rose-600 hover:text-white transition-all border border-rose-200 shadow-xs" title="سڕینەوە">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                  </button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Create/Edit Account Modal (Smart IUAS Wizard + Live Guards) -->
    <Teleport to="body">
      <Transition name="modal">
        <div v-if="showCreateModal || editingAccount" class="fixed inset-0 z-[100] flex items-center justify-center p-4 md:p-6">
          <div class="absolute inset-0 bg-slate-950/70 backdrop-blur-md" @click="closeModals"></div>
          
          <div class="relative bg-white dark:bg-[#0B1742] border border-slate-200 dark:border-blue-400/20 rounded-[2.5rem] shadow-2xl w-full max-w-2xl max-h-[92vh] overflow-y-auto p-6 md:p-9 group font-sans">
            <div class="absolute top-0 right-0 w-40 h-40 rounded-full blur-3xl -mr-16 -mt-16 pointer-events-none" :class="editingAccount ? 'bg-blue-600/15' : 'bg-emerald-500/15'"></div>
            
            <div dir="rtl" class="flex items-start justify-between gap-4 mb-6 relative z-10">
              <div class="text-right">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-[10px] font-black mb-2"
                     :class="editingAccount ? 'bg-blue-500/15 text-blue-600 dark:text-sky-300 border border-blue-500/25' : 'bg-emerald-500/15 text-emerald-700 dark:text-emerald-300 border border-emerald-500/25'">
                  <span class="w-1.5 h-1.5 rounded-full animate-pulse" :class="editingAccount ? 'bg-blue-500' : 'bg-emerald-500'"></span>
                  سیستەمی موەحەدی عێراقی (IUAS Smart Guard)
                </div>
                <h2 class="text-2xl font-black text-slate-900 dark:text-white">{{ editingAccount ? 'دەستکاری حیساب' : 'زیادکردنی حیسابی نوێ' }}</h2>
                <p class="text-slate-500 dark:text-slate-400 text-xs md:text-sm font-medium mt-0.5">سیستەم خۆکارانە کۆدی موەحەدت بۆ پێشنیار دەکات و ڕێگری لە دووبارەبوونەوە دەکات</p>
              </div>
              <button type="button" @click="closeModals" class="p-2.5 rounded-2xl bg-slate-100 dark:bg-white/5 hover:bg-rose-500/15 text-slate-500 dark:text-slate-300 hover:text-rose-500 border border-slate-200 dark:border-white/10 transition-all">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
              </button>
            </div>

            <form @submit.prevent="editingAccount ? updateAccount() : submitAccount()" class="space-y-5 relative z-10" dir="rtl">
              <!-- Step 1: Account Type + Plain-Kurdish Helper -->
              <div class="space-y-2">
                <div class="flex items-center justify-between px-1">
                  <label class="text-xs font-black text-slate-600 dark:text-slate-300">١. جۆری حیساب هەڵبژێرە</label>
                  <span v-if="isCoreSystemAccount" class="text-[10px] font-black text-amber-600 dark:text-amber-300 bg-amber-500/10 border border-amber-500/25 px-2.5 py-0.5 rounded-lg">
                    🔒 حیسابی بنەڕەتی سیستەم
                  </span>
                </div>
                <select v-model="activeForm.type" :disabled="isCoreSystemAccount" required
                  class="w-full bg-white dark:bg-[#071133] border border-slate-200 dark:border-blue-400/20 rounded-2xl px-5 py-3.5 text-slate-900 dark:text-white font-bold focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none cursor-pointer shadow-xs disabled:opacity-60 disabled:cursor-not-allowed">
                  <option value="client">کڕیار / وەکیل (Client) — کۆدی 161xxx</option>
                  <option value="vault">قاسە / سندوق (Vault) — کۆدی 181xx</option>
                  <option value="expense">مەسروفات (Expense) — کۆدی 321xx</option>
                  <option value="revenue">داهات (Revenue) — کۆدی 401xx</option>
                  <option value="equity">سەرمایە (Equity) — کۆدی 211xx</option>
                </select>

                <!-- Plain-Kurdish Beginner Guidance Card -->
                <div class="flex items-start gap-3 p-3.5 rounded-2xl border text-xs font-bold leading-relaxed"
                     :class="currentTypeGuide.boxClass">
                  <span class="text-base leading-none mt-0.5">{{ currentTypeGuide.icon }}</span>
                  <div class="space-y-0.5">
                    <div class="font-black">{{ currentTypeGuide.title }}</div>
                    <p class="opacity-85 font-semibold">{{ currentTypeGuide.desc }}</p>
                  </div>
                </div>
              </div>

              <!-- Protected Core Account Notice -->
              <div v-if="isCoreSystemAccount" class="p-3.5 rounded-2xl bg-amber-500/10 border border-amber-500/30 text-amber-800 dark:text-amber-200 text-xs font-bold flex items-start gap-2.5">
                <span class="text-base leading-none">🛡️</span>
                <span>ئەمە حیسابێکی بنەڕەتیی سیستەمی موەحەدە (<span class="font-mono font-black">{{ editingAccount?.code }}</span>). بۆ پاراستنی ژمێریاری کۆمپانیا، تەنها دەتوانیت <b>ناوەکەی</b> بگۆڕیت و جۆرەکەی قفڵکراوە.</span>
              </div>

              <!-- Step 2: Name & Smart IUAS Code -->
              <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="space-y-2">
                  <label class="text-xs font-black text-slate-600 dark:text-slate-300 px-1">٢. ناوی حیساب</label>
                  <input v-model.trim="activeForm.name" required type="text" placeholder="بۆ نموونە: وەکیلی هەولێر - کاک ئازاد"
                    :class="nameConflict ? 'border-rose-500 ring-2 ring-rose-500/20' : 'border-slate-200 dark:border-blue-400/20 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20'"
                    class="w-full bg-white dark:bg-[#071133] border rounded-2xl px-5 py-3.5 text-slate-900 dark:text-white font-bold outline-none transition-all shadow-xs" />
                </div>

                <div class="space-y-2">
                  <div class="flex items-center justify-between px-1">
                    <label class="text-xs font-black text-slate-600 dark:text-slate-300">٣. کۆدی موەحەد (Code)</label>
                    <button v-if="!isCoreSystemAccount" type="button" @click="applySuggestedCode" :disabled="fetchingCode"
                      class="inline-flex items-center gap-1 text-[10px] font-black px-2.5 py-1 rounded-lg bg-blue-600/15 hover:bg-blue-600 text-blue-600 dark:text-sky-300 hover:text-white border border-blue-500/25 transition-all cursor-pointer">
                      <span>✨</span>
                      <span>{{ fetchingCode ? '...' : (suggestedCode ? `پێشنیار: ${suggestedCode}` : 'کۆدی ئۆتۆماتیک') }}</span>
                    </button>
                  </div>
                  <input v-model.trim="activeForm.code" :disabled="isCoreSystemAccount" required type="text" dir="ltr" placeholder="161001"
                    :class="codeConflict ? 'border-rose-500 ring-2 ring-rose-500/20' : (iuasMismatchWarning ? 'border-amber-500 ring-2 ring-amber-500/20' : 'border-slate-200 dark:border-blue-400/20 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20')"
                    class="w-full bg-white dark:bg-[#071133] border rounded-2xl px-5 py-3.5 text-slate-900 dark:text-white font-mono font-black text-left outline-none transition-all shadow-xs disabled:opacity-60" />
                </div>
              </div>

              <!-- Live Guard Alerts Stack (Branded Red / Amber / Emerald) -->
              <div class="space-y-2.5">
                <!-- 🔴 Duplicate Code Error -->
                <div v-if="codeConflict" class="p-4 rounded-2xl bg-rose-500/12 border-2 border-rose-500/40 text-rose-700 dark:text-rose-200 text-xs font-bold flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                  <div class="flex items-start gap-2.5">
                    <span class="text-lg leading-none">⛔</span>
                    <div>
                      <div class="font-black text-rose-600 dark:text-rose-300">کۆدی «{{ activeForm.code }}» دووبارەیە!</div>
                      <p class="mt-0.5 opacity-90">ئەم کۆدە پێشتر بۆ حیسابی «<b>{{ codeConflict.name }}</b>» بەکارهاتووە. ناتوانرێت دوو حیساب هەمان کۆدیان هەبێت.</p>
                    </div>
                  </div>
                  <button v-if="suggestedCode && !isCoreSystemAccount" type="button" @click="applySuggestedCode"
                    class="shrink-0 px-3.5 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-black text-[11px] shadow-md transition-all cursor-pointer">
                    بیکە بە {{ suggestedCode }}
                  </button>
                </div>

                <!-- 🔴 Duplicate Name Error -->
                <div v-if="nameConflict" class="p-4 rounded-2xl bg-rose-500/12 border-2 border-rose-500/40 text-rose-700 dark:text-rose-200 text-xs font-bold flex items-start gap-2.5">
                  <span class="text-lg leading-none">⛔</span>
                  <div>
                    <div class="font-black text-rose-600 dark:text-rose-300">ناوی «{{ activeForm.name }}» پێشتر تۆمارکراوە!</div>
                    <p class="mt-0.5 opacity-90">حیسابێک بەم ناوەوە هەیە (کۆد: <span class="font-mono font-black">{{ nameConflict.code }}</span>). تکایە ناوێکی جیاواز یان نازناوێکی بۆ زیاد بکە تا تێکەڵ نەبن.</p>
                  </div>
                </div>

                <!-- 🟡 IUAS Prefix Mismatch Warning -->
                <div v-else-if="iuasMismatchWarning && !codeConflict" class="p-4 rounded-2xl bg-amber-500/12 border border-amber-500/40 text-amber-800 dark:text-amber-200 text-xs font-bold flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                  <div class="flex items-start gap-2.5">
                    <span class="text-lg leading-none">⚠️</span>
                    <div>
                      <div class="font-black text-amber-700 dark:text-amber-300">ئاگاداری سیستەمی موەحەدی عێراقی!</div>
                      <p class="mt-0.5 opacity-90">{{ iuasMismatchWarning }}</p>
                    </div>
                  </div>
                  <button v-if="suggestedCode" type="button" @click="applySuggestedCode"
                    class="shrink-0 px-3.5 py-2 rounded-xl bg-amber-500 hover:bg-amber-600 text-slate-950 font-black text-[11px] shadow-md transition-all cursor-pointer">
                    چاککردن ({{ suggestedCode }})
                  </button>
                </div>

                <!-- 🟢 All Clear Verification Pill -->
                <div v-else-if="activeForm.name && activeForm.code && !codeConflict && !nameConflict"
                     class="px-4 py-2.5 rounded-2xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-700 dark:text-emerald-300 text-xs font-black flex items-center gap-2">
                  <span>✅</span>
                  <span>کۆد و ناوەکە بێ دووبارەن و لەگەڵ سیستەمی موەحەدی عێراقی دەگونجێن.</span>
                </div>
              </div>

              <!-- Step 3: Global vs Branch Assignment (Global toggle strictly for Super Admin) -->
              <div v-if="auth.isSuperAdmin && ['vault', 'client', 'expense', 'revenue', 'equity'].includes(activeForm.type)" class="flex items-center gap-3 bg-slate-50 dark:bg-white/5 p-4 rounded-2xl border border-slate-200 dark:border-blue-400/15 shadow-xs">
                <input v-model="activeForm.is_global" id="is_global_checkbox" type="checkbox" class="w-5 h-5 text-blue-600 bg-white border-slate-300 rounded focus:ring-blue-600 cursor-pointer" />
                <label for="is_global_checkbox" class="text-xs font-black text-slate-700 dark:text-slate-200 cursor-pointer select-none">
                  ئەم حیسابە وەک گشتی (Global) لە هەموو لقەکاندا دەرکەوێت
                </label>
              </div>

              <div v-if="!activeForm.is_global" class="space-y-2">
                <div class="flex items-center justify-between px-1">
                  <label class="text-xs font-black text-slate-600 dark:text-slate-300">بۆ کام لق (Branch)</label>
                  <span v-if="!auth.isSuperAdmin && branches.length <= 1" class="text-[10px] font-black text-sky-600 dark:text-sky-300 bg-sky-500/10 border border-sky-500/25 px-2.5 py-0.5 rounded-lg">
                    🔒 تایبەت بە لقی خۆت
                  </span>
                </div>
                <select v-model="activeForm.branch_id" :disabled="!auth.isSuperAdmin && branches.length <= 1" :required="!activeForm.is_global" class="w-full bg-white dark:bg-[#071133] border border-slate-200 dark:border-blue-400/20 rounded-2xl px-5 py-3.5 text-slate-900 dark:text-white font-bold focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none cursor-pointer shadow-xs disabled:opacity-75 disabled:cursor-not-allowed">
                  <option v-for="b in branches" :key="b.id" :value="b.id">{{ b.name }} ({{ b.location }})</option>
                </select>
              </div>

              <!-- Optional Contact Info (helpful for Agents/Clients) -->
              <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="space-y-2">
                  <label class="text-xs font-black text-slate-600 dark:text-slate-300 px-1">مۆبایل (ئارەزوومەندانە)</label>
                  <input v-model="activeForm.mobile" type="text" dir="ltr" placeholder="0770 000 0000"
                    class="w-full bg-white dark:bg-[#071133] border border-slate-200 dark:border-blue-400/20 rounded-2xl px-5 py-3 text-slate-900 dark:text-white font-mono font-bold text-left focus:border-blue-500 outline-none transition-all shadow-xs" />
                </div>
                <div class="space-y-2">
                  <label class="text-xs font-black text-slate-600 dark:text-slate-300 px-1">ناونیشان / تێبینی (ئارەزوومەندانە)</label>
                  <input v-model="activeForm.address" type="text" placeholder="بۆ نموونە: بازاڕی دۆلارەکە - سلێمانی"
                    class="w-full bg-white dark:bg-[#071133] border border-slate-200 dark:border-blue-400/20 rounded-2xl px-5 py-3 text-slate-900 dark:text-white font-semibold focus:border-blue-500 outline-none transition-all shadow-xs" />
                </div>
              </div>

              <div class="flex gap-3 pt-3">
                <button type="submit" :disabled="loading || !!codeConflict || !!nameConflict"
                  class="flex-1 py-4 text-white font-black text-base rounded-2xl transition-all shadow-lg active:scale-95 disabled:opacity-45 disabled:cursor-not-allowed"
                  :class="editingAccount ? 'bg-gradient-to-l from-blue-600 to-indigo-600 hover:from-blue-500 hover:to-indigo-500 shadow-blue-600/25' : 'bg-gradient-to-l from-blue-600 to-indigo-600 hover:from-blue-500 hover:to-indigo-500 shadow-blue-600/25'">
                  {{ loading ? 'خەریکی پاشەکەوتکردنە...' : (editingAccount ? 'پاشەکەوتکردنی گۆڕانکاری' : 'تۆمارکردنی حیساب') }}
                </button>
                <button type="button" @click="closeModals" class="px-7 py-4 bg-slate-100 dark:bg-white/5 border border-slate-200 dark:border-white/10 hover:bg-slate-200 dark:hover:bg-white/10 text-slate-700 dark:text-slate-200 font-black rounded-2xl">پاشگەزبوونەوە</button>
              </div>
            </form>
          </div>
        </div>
      </Transition>
    </Teleport>
  </div>
</template>

<script setup>
import { ref, onMounted, computed, watch } from 'vue'
import axios from '../../plugins/axios'
import Swal from 'sweetalert2/dist/sweetalert2.esm.all.js'
import { useAuthStore } from '../../stores/auth'

const PROTECTED_SYSTEM_CODES = ['181', '211', '281', '321', '384', '401', '484', '9999']

const IUAS_GUIDES = {
  client: {
    icon: '🤝',
    prefix: '161',
    title: 'کڕیار / وەکیل — کۆدی موەحەد: 161xxx',
    desc: 'بۆ هەموو وەکیل، مشتەری، و کۆمپانیاکان کە حەواڵە، قەرز، یان مامەڵەیان لەگەڵ دەکەیت (وەک: 161001، 161002...).',
    boxClass: 'bg-blue-500/10 border-blue-500/25 text-blue-800 dark:text-sky-200',
  },
  vault: {
    icon: '🏦',
    prefix: '181',
    title: 'قاسە / سندوق — کۆدی موەحەد: 181xx',
    desc: 'تەنها کاتێک ئەمە هەڵبژێرە کە بەڕاستی قاسەیەکی نەقدی/ئەمانەتی جیاوازت هەبێت و پارەی کاشی بخەیتە ناوی.',
    boxClass: 'bg-emerald-500/10 border-emerald-500/25 text-emerald-800 dark:text-emerald-200',
  },
  expense: {
    icon: '📉',
    prefix: '321',
    title: 'مەسروفات — کۆدی موەحەد: 321xx',
    desc: 'بۆ خەرجییەکانی ڕۆژانەی کۆمپانیا (وەک کرێ، کارەبا، چا، مووچە، ئینتەرنێت).',
    boxClass: 'bg-rose-500/10 border-rose-500/25 text-rose-800 dark:text-rose-200',
  },
  revenue: {
    icon: '📈',
    prefix: '401',
    title: 'داهات — کۆدی موەحەد: 401xx',
    desc: 'بۆ سەرچاوەی قازانج و داهاتی نوێ (تێبینی: کۆدی 401 پێشتر بۆ داهاتی عمولە دانراوە).',
    boxClass: 'bg-indigo-500/10 border-indigo-500/25 text-indigo-800 dark:text-indigo-200',
  },
  equity: {
    icon: '💎',
    prefix: '211',
    title: 'سەرمایە — کۆدی موەحەد: 211xx',
    desc: 'بۆ سەرمایەی خاوەن کار و حیسابی شەریکەکان.',
    boxClass: 'bg-purple-500/10 border-purple-500/25 text-purple-800 dark:text-purple-200',
  },
}

const isDarkTheme = () => document.documentElement.classList.contains('dark')
const swalTheme = () => isDarkTheme()
  ? { background: '#0B1742', color: '#F8FAFC', customClass: { popup: 'rounded-[2rem] border border-blue-400/25 shadow-2xl', title: 'font-black text-xl text-white', htmlContainer: 'font-bold text-slate-200' } }
  : { background: '#ffffff', color: '#0f172a', customClass: { popup: 'rounded-[2rem] border border-slate-200 shadow-2xl', title: 'font-black text-xl text-slate-900', htmlContainer: 'font-bold text-slate-600' } }

const normalizeArabicKurdish = (str) => String(str || '')
  .trim()
  .toLowerCase()
  .replace(/\s+/g, ' ')
  .replace(/[أإآ]/g, 'ا')
  .replace(/ي/g, 'ی')
  .replace(/ك/g, 'ک')
  .replace(/ة/g, 'ە')

const auth = useAuthStore()
const can = (permission) => {
  if (!auth.user) return false
  
  // 0. Master Override (Super Admin)
  if (auth.isSuperAdmin) return true

  // 1. Unified Flattened Spatie Permissions (both direct & role-inherited)
  const target = permission.toLowerCase()
  return auth.permissions.some(p => String(p).toLowerCase() === target)
}

const accounts = ref([])
const branches = ref([])
const searchTerm = ref('')
const filterType = ref('all')
const showCreateModal = ref(false)
const loading = ref(false)
const form = ref({
  name: '',
  code: '',
  type: 'client',
  mobile: '',
  address: '',
  branch_id: null,
  is_global: false
})
const suggestedCode = ref('')
const fetchingCode = ref(false)

const typeLabels = {
  vault: 'قاسە/سندوق',
  client: 'کڕیار/وەکیل',
  customer: 'کڕیار/وەکیل',
  expense: 'مەسروفات',
  equity: 'سەرمایە',
  revenue: 'داهات',
  general: 'گشتی',
}

const types = [
  { key: 'all', label: 'هەمووی' },
  { key: 'vault', label: 'قاسەکان' },
  { key: 'client', label: 'وەکیلەکان' },
  { key: 'expense', label: 'مەسروفات' },
]

function onSearch() {
  // Computed property handled automatically, but we can add debounce here if needed
}

const filteredAccounts = computed(() => {
  let filtered = accounts.value.filter(a => {
    const term = searchTerm.value.toLowerCase()
    const matchesSearch = a.name.toLowerCase().includes(term) || (a.code && a.code.toString().includes(term))
    const matchesType = filterType.value === 'all' || a.type === filterType.value
    return matchesSearch && matchesType
  })

  // Advanced Sorting: Pin Vaults and Profit accounts to the top
  return filtered.sort((a, b) => {
    // 1. Vaults (صندوق) always at the very top
    if (a.type === 'vault' && b.type !== 'vault') return -1;
    if (a.type !== 'vault' && b.type === 'vault') return 1;
    
    // 2. Revenue / Profit accounts (داهات) next
    if (a.type === 'revenue' && b.type !== 'revenue') return -1;
    if (a.type !== 'revenue' && b.type === 'revenue') return 1;

    // 3. Sort the rest alphabetically or by ID
    return b.id - a.id; // Newest first for the rest
  });
})

const typeCounts = computed(() => {
  const counts = { 'قاسە': 0, 'وەکیل': 0, 'مەسروفات': 0, 'گشتی': 0 }
  accounts.value.forEach(a => {
    if (a.type === 'vault') counts['قاسە']++
    if (a.type === 'client') counts['وەکیل']++
    if (a.type === 'expense') counts['مەسروفات']++
    if (a.type === 'general') counts['گشتی']++
  })
  return counts
})

const getTypeStyle = (type) => {
  const styles = {
    vault: 'bg-emerald-50 text-emerald-700 border-emerald-200',
    client: 'bg-blue-50 text-blue-700 border-blue-200',
    expense: 'bg-rose-50 text-rose-700 border-rose-200',
    equity: 'bg-purple-50 text-purple-700 border-purple-200',
    general: 'bg-slate-100 text-slate-600 border-slate-200'
  }
  return styles[type] || styles.general
}

const editingAccount = ref(null)
const editForm = ref({ name: '', type: '', code: '', mobile: '', address: '', branch_id: null, is_global: false })

const activeForm = computed(() => editingAccount.value ? editForm.value : form.value)

const isCoreSystemAccount = computed(() => {
  if (!editingAccount.value) return false
  return PROTECTED_SYSTEM_CODES.includes(String(editingAccount.value.code || '').trim())
})

const currentTypeGuide = computed(() => IUAS_GUIDES[activeForm.value.type] || IUAS_GUIDES.client)

// Live Duplicate Code Guard (same branch or global)
const codeConflict = computed(() => {
  const raw = String(activeForm.value.code || '').trim()
  if (!raw) return null
  const ignoreId = editingAccount.value?.id
  const targetIsGlobal = !!activeForm.value.is_global
  const targetBranch = activeForm.value.branch_id

  return accounts.value.find(a => {
    if (a.id === ignoreId) return false
    if (String(a.code || '').trim() !== raw) return false
    if (targetIsGlobal || a.is_global) return true
    if (!targetBranch || !a.branch_id) return true
    return Number(a.branch_id) === Number(targetBranch)
  }) || null
})

// Live Duplicate Name Guard (normalized Kurdish/Arabic spelling)
const nameConflict = computed(() => {
  const norm = normalizeArabicKurdish(activeForm.value.name)
  if (!norm || norm.length < 2) return null
  const ignoreId = editingAccount.value?.id
  return accounts.value.find(a => a.id !== ignoreId && normalizeArabicKurdish(a.name) === norm) || null
})

// Live IUAS Prefix Mismatch Guard
const iuasMismatchWarning = computed(() => {
  if (isCoreSystemAccount.value) return ''
  const code = String(activeForm.value.code || '').trim()
  const type = activeForm.value.type
  if (!code || !type) return ''
  const guide = IUAS_GUIDES[type]
  if (!guide) return ''

  if (code.startsWith('181') && type !== 'vault') {
    return `کۆدی «${code}» تایبەتە بە قاسە و سندوق (181)! بۆ ${typeLabels[type]} باشترە کۆد بە «${guide.prefix}» دەست پێبکات تا تێکەڵی قاسە نەبێت.`
  }
  if (code.startsWith('401') && type !== 'revenue') {
    return `کۆدی «${code}» تایبەتە بە داهات و عمولە (401)! بۆ ${typeLabels[type]} دەبێت بە «${guide.prefix}» دەست پێبکات.`
  }
  if (code.startsWith('321') && type !== 'expense') {
    return `کۆدی «${code}» تایبەتە بە مەسروفات (321)! بۆ ${typeLabels[type]} دەبێت بە «${guide.prefix}» دەست پێبکات.`
  }
  if (code.startsWith('211') && type !== 'equity') {
    return `کۆدی «${code}» تایبەتە بە سەرمایە (211)! بۆ ${typeLabels[type]} دەبێت بە «${guide.prefix}» دەست پێبکات.`
  }
  if (!code.startsWith(guide.prefix) && !editingAccount.value) {
    return `بەپێی سیستەمی موەحەدی عێراقی، کۆدی «${typeLabels[type]}» باشترە بە «${guide.prefix}» دەست پێبکات (بۆ نموونە: ${suggestedCode.value || guide.prefix + '001'}) تا حیساباتت ڕێک بێت.`
  }
  return ''
})

async function fetchNextCode(type, autoFill = false) {
  fetchingCode.value = true
  try {
    const { data } = await axios.get('/accounts/next-code', { params: { type: type || 'client' } })
    suggestedCode.value = data.suggested_code || ''
    if (autoFill && !editingAccount.value && suggestedCode.value) {
      form.value.code = suggestedCode.value
    }
  } catch (e) {
    console.error(e)
  } finally {
    fetchingCode.value = false
  }
}

function applySuggestedCode() {
  if (suggestedCode.value) {
    activeForm.value.code = suggestedCode.value
  } else {
    fetchNextCode(activeForm.value.type, true)
  }
}

async function openCreateModal() {
  editingAccount.value = null
  form.value = {
    name: '',
    code: '',
    type: 'client',
    mobile: '',
    address: '',
    branch_id: auth.user?.branch_id || branches.value[0]?.id || null,
    is_global: false
  }
  showCreateModal.value = true
  await fetchNextCode('client', true)
}

watch(() => form.value.type, (newType) => {
  if (showCreateModal.value && !editingAccount.value) {
    fetchNextCode(newType, true)
  }
})

function openEditModal(acc) {
  showCreateModal.value = false
  editingAccount.value = acc
  editForm.value = { ...acc, is_global: !!acc.is_global }
  fetchNextCode(acc.type, false)
}

function extractKurdishError(e, fallback) {
  const errors = e.response?.data?.errors
  if (errors && typeof errors === 'object') {
    return Object.values(errors).flat().map(line => `<div class="py-1">• ${line}</div>`).join('')
  }
  return e.response?.data?.message || e.response?.data?.error || fallback
}

async function updateAccount() {
  if (codeConflict.value || nameConflict.value) return
  loading.value = true
  try {
    const payload = { ...editForm.value }
    if (payload.is_global) {
      payload.branch_id = null
    }
    const { data } = await axios.put(`/accounts/${editingAccount.value.id}`, payload)
    const index = accounts.value.findIndex(a => a.id === data.id)
    if (index !== -1) {
      accounts.value[index] = { ...accounts.value[index], ...data }
    }
    editingAccount.value = null
    
    Swal.fire({
      ...swalTheme(),
      icon: 'success',
      title: 'سەرکەوتوو بوو',
      text: 'گۆڕانکارییەکان بە سەرکەوتوویی پاشەکەوت کران',
      showConfirmButton: false,
      timer: 2000
    })
  } catch (e) {
    Swal.fire({
      ...swalTheme(),
      icon: 'error',
      title: 'نەتوانرا گۆڕانکارییەکە پاشەکەوت بکرێت',
      html: `<div dir="rtl" class="text-right text-sm leading-relaxed">${extractKurdishError(e, 'تکایە زانیارییەکان بپشکنەوە و دووبارە هەوڵ بدەرەوە')}</div>`,
      confirmButtonText: 'تێگەیشتم',
      confirmButtonColor: '#2563eb'
    })
  } finally {
    loading.value = false
  }
}

async function deleteAccount(id) {
  const result = await Swal.fire({
    ...swalTheme(),
    title: 'دڵنیایت لە سڕینەوە؟',
    text: "ئەم کارە تۆمار دەکرێت لە بەدواداچوونی ورد (Forensic Audit).",
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'بەڵێ، بیسڕەوە',
    cancelButtonText: 'پەشیمانم',
    confirmButtonColor: '#dc2626',
    cancelButtonColor: '#64748b'
  })

  if (result.isConfirmed) {
    try {
      await axios.delete(`/accounts/${id}`)
      accounts.value = accounts.value.filter(a => a.id !== id)
      Swal.fire({
        icon: 'success',
        title: 'حیسابەکە سڕایەوە',
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000,
        background: '#10b981',
        color: '#fff'
      })
    } catch (e) {
      Swal.fire({
        ...swalTheme(),
        icon: 'error',
        title: 'ناتوانیت ئەم حیسابە بسڕیتەوە',
        html: `<div dir="rtl" class="text-right text-sm leading-relaxed">${extractKurdishError(e, 'ئەم حیسابە مێژووی مامەڵەی هەیە یان حیسابی بنەڕەتی سیستەمە.')}</div>`,
        confirmButtonText: 'باشە',
        confirmButtonColor: '#dc2626'
      })
    }
  }
}

async function fetchAccounts() {
  try {
    const { data } = await axios.get('/accounts', { params: { per_page: 500 } })
    accounts.value = data.data || data
    
    // Also fetch branches if not loaded
    if (branches.value.length === 0) {
      const bRes = await axios.get('/branches')
      branches.value = bRes.data
    }
  } catch (e) { console.error(e) }
}

async function submitAccount() {
  if (codeConflict.value || nameConflict.value) return
  loading.value = true
  try {
    const payload = { ...form.value }
    if (payload.is_global) {
      payload.branch_id = null
    }
    await axios.post('/accounts', payload)
    await fetchAccounts()
    showCreateModal.value = false
    form.value = { name: '', code: '', type: 'client', mobile: '', address: '', branch_id: auth.user?.branch_id, is_global: false }
    
    Swal.fire({
      ...swalTheme(),
      icon: 'success',
      title: 'حیسابەکە دروستکرا ✅',
      text: 'بە سەرکەوتوویی و بەپێی سیستەمی موەحەد تۆمارکرا',
      confirmButtonText: 'باشە',
      confirmButtonColor: '#10b981',
      timer: 2200
    })
  } catch (e) {
    Swal.fire({
      ...swalTheme(),
      icon: 'error',
      title: 'نەتوانرا حیسابەکە دروست بکرێت',
      html: `<div dir="rtl" class="text-right text-sm leading-relaxed">${extractKurdishError(e, 'تکایە کۆد و ناوەکە بپشکنەوە')}</div>`,
      confirmButtonText: 'تێگەیشتم و چاکی دەکەم',
      confirmButtonColor: '#dc2626'
    })
  } finally {
    loading.value = false
  }
}

function closeModals() {
  showCreateModal.value = false
  editingAccount.value = null
  suggestedCode.value = ''
  form.value = { name: '', type: 'client', code: '', mobile: '', address: '', branch_id: auth.user?.branch_id, is_global: false }
}

function formatNum(val) {
  return new Intl.NumberFormat().format(val || 0)
}

onMounted(() => {
  fetchAccounts()
})
</script>

<style scoped>
.animate-fade-in { animation: fadeIn 0.5s ease-out; }
@keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
</style>

