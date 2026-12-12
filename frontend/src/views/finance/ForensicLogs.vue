<template>
  <div class="space-y-6 animate-fade-in max-w-[1750px] mx-auto pb-20 text-slate-800 dark:text-slate-100 font-sans">

    <!-- Header Section -->
    <div class="flex flex-col xl:flex-row items-start xl:items-center justify-between gap-6 bg-white dark:bg-[#0B1742] p-6 md:p-8 rounded-[2rem] border border-slate-200 dark:border-blue-400/20 relative overflow-hidden shadow-sm">
      <div class="absolute inset-0 bg-gradient-to-l from-rose-500/8 via-transparent to-blue-600/8 pointer-events-none"></div>
      <div class="relative z-10 flex-1" dir="rtl">
        <div class="flex items-center gap-3 mb-2">
          <span class="w-10 h-1 bg-gradient-to-r from-rose-500 to-blue-500 rounded-full"></span>
          <h2 class="text-[10px] font-black text-rose-600 dark:text-rose-400 uppercase tracking-[0.35em]">Forensic Audit &amp; Security Center</h2>
        </div>
        <h1 class="text-2xl md:text-4xl font-black text-slate-900 dark:text-white tracking-tight">ناوەندی بەدواداچوونی ورد (Forensic)</h1>
        <p class="text-slate-600 dark:text-slate-300 text-xs md:text-sm font-medium mt-2 max-w-3xl leading-relaxed">
          چاودێریی تەواوی هەموو جوڵەکانی سیستەم (حیسابەکان، وەسڵەکان، ئاڵوگۆڕ، گواستنەوە، نرخی دراو، و بەکارهێنەران) — دەستبەجێ بزانە کێ، کەی، لە کوێ، و چی گۆڕیوە.
        </p>
      </div>
      <div class="relative z-10 flex flex-wrap items-center gap-3">
        <button @click="toggleSensitiveOnly"
          class="px-5 py-3 rounded-2xl text-xs font-black transition-all flex items-center gap-2 border cursor-pointer"
          :class="filters.severity === 'high'
            ? 'bg-rose-600 text-white border-rose-500 shadow-lg shadow-rose-600/30'
            : 'bg-rose-500/10 text-rose-600 dark:text-rose-300 border-rose-500/30 hover:bg-rose-600 hover:text-white'">
          <span>🛡️</span>
          <span>تەنها کردارە هەستیار و مەترسیدارەکان</span>
          <span v-if="stats.sensitive > 0" class="px-2 py-0.5 rounded-full text-[10px] font-mono bg-black/20">{{ stats.sensitive }}</span>
        </button>
        <button @click="fetchLogs(1)" class="px-5 py-3 rounded-2xl text-xs font-black bg-gradient-to-l from-blue-600 to-indigo-600 hover:from-blue-500 hover:to-indigo-500 text-white shadow-lg shadow-blue-600/20 transition-all cursor-pointer flex items-center gap-2">
          <svg class="w-4 h-4" :class="{ 'animate-spin': loading }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
          نوێکردنەوە
        </button>
      </div>
    </div>

    <!-- Executive KPI Quick-Filter Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4" dir="rtl">
      <button @click="resetFilters" class="text-right bg-white dark:bg-[#0B1742] border border-slate-200 dark:border-blue-400/20 hover:border-blue-500/50 p-5 rounded-3xl transition-all shadow-xs cursor-pointer">
        <div class="text-[11px] font-black text-slate-500 dark:text-slate-400">کۆی تۆمارەکان</div>
        <div class="text-2xl md:text-3xl font-black font-mono text-slate-900 dark:text-white mt-1">{{ formatNum(stats.total) }}</div>
        <div class="text-[10px] font-bold text-blue-600 dark:text-sky-400 mt-1">پیشاندانی هەمووی</div>
      </button>

      <button @click="filterToday" class="text-right bg-white dark:bg-[#0B1742] border border-slate-200 dark:border-blue-400/20 hover:border-emerald-500/50 p-5 rounded-3xl transition-all shadow-xs cursor-pointer">
        <div class="text-[11px] font-black text-slate-500 dark:text-slate-400">جوڵەکانی ئەمڕۆ</div>
        <div class="text-2xl md:text-3xl font-black font-mono text-emerald-600 dark:text-emerald-400 mt-1">{{ formatNum(stats.today) }}</div>
        <div class="text-[10px] font-bold text-emerald-600/80 dark:text-emerald-300/80 mt-1">چالاکیی ئەمڕۆ</div>
      </button>

      <button @click="quickActionFilter('updated')" class="text-right bg-white dark:bg-[#0B1742] border border-slate-200 dark:border-blue-400/20 hover:border-indigo-500/50 p-5 rounded-3xl transition-all shadow-xs cursor-pointer">
        <div class="text-[11px] font-black text-slate-500 dark:text-slate-400">گۆڕانکارییەکان (Edits)</div>
        <div class="text-2xl md:text-3xl font-black font-mono text-indigo-600 dark:text-sky-300 mt-1">{{ formatNum(stats.updated) }}</div>
        <div class="text-[10px] font-bold text-indigo-600/80 dark:text-sky-400/80 mt-1">پێش و پاش ببینە</div>
      </button>

      <button @click="toggleSensitiveOnly" class="text-right bg-white dark:bg-[#0B1742] border p-5 rounded-3xl transition-all shadow-xs cursor-pointer"
        :class="filters.severity === 'high' ? 'border-rose-500 ring-2 ring-rose-500/25' : 'border-slate-200 dark:border-rose-500/30 hover:border-rose-500'">
        <div class="flex items-center justify-between">
          <span class="text-[11px] font-black text-rose-600 dark:text-rose-400">هەستیار و مەترسیدار</span>
          <span class="w-2.5 h-2.5 rounded-full bg-rose-500 animate-pulse"></span>
        </div>
        <div class="text-2xl md:text-3xl font-black font-mono text-rose-600 dark:text-rose-400 mt-1">{{ formatNum(stats.sensitive) }}</div>
        <div class="text-[10px] font-bold text-rose-600/80 dark:text-rose-300/80 mt-1">سڕینەوە، گۆڕینی حیساب/نرخ، پێچەوانەکردنەوە</div>
      </button>
    </div>

    <!-- Advanced Filters Section -->
    <div class="bg-white dark:bg-[#0B1742] border border-slate-200 dark:border-blue-400/20 rounded-[2rem] p-6 shadow-sm" dir="rtl">
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-6 gap-4">
        <div class="lg:col-span-2 space-y-1.5">
          <label class="text-[10px] font-black text-slate-500 dark:text-slate-400 px-1">گەڕانی خێرا</label>
          <input v-model="filters.search" @keyup.enter="fetchLogs(1)" type="text"
            placeholder="ناوی یوسەر، حیساب، کۆد، IP، یان ڕوونکردنەوە..."
            class="w-full bg-white dark:bg-[#071133] border border-slate-200 dark:border-blue-400/20 rounded-xl px-4 py-2.5 text-sm text-slate-900 dark:text-white font-semibold focus:border-blue-500 outline-none" />
        </div>

        <div class="space-y-1.5">
          <label class="text-[10px] font-black text-slate-500 dark:text-slate-400 px-1">بەکارهێنەر</label>
          <select v-model="filters.user_id" @change="fetchLogs(1)" class="w-full bg-white dark:bg-[#071133] border border-slate-200 dark:border-blue-400/20 rounded-xl px-3.5 py-2.5 text-sm text-slate-900 dark:text-white font-bold outline-none">
            <option :value="null">هەموو یوزەرەکان</option>
            <option v-for="u in users" :key="u.id" :value="u.id">{{ u.name }}</option>
          </select>
        </div>

        <div class="space-y-1.5">
          <label class="text-[10px] font-black text-slate-500 dark:text-slate-400 px-1">بەش (Module)</label>
          <select v-model="filters.model_type" @change="fetchLogs(1)" class="w-full bg-white dark:bg-[#071133] border border-slate-200 dark:border-blue-400/20 rounded-xl px-3.5 py-2.5 text-sm text-slate-900 dark:text-white font-bold outline-none">
            <option :value="null">هەموو بەشەکان</option>
            <option value="Account">حیسابەکان (Accounts)</option>
            <option value="Voucher">وەسڵی قبض و صرف</option>
            <option value="Transaction">ئاڵوگۆڕی دراو</option>
            <option value="Transfer">گواستنەوەی پارە</option>
            <option value="RegistryEntry">تۆماری گشتی</option>
            <option value="Currency">نرخی دراوەکان</option>
            <option value="JournalEntry">قەیدەکان (Journal)</option>
            <option value="User">بەکارهێنەران (Users)</option>
          </select>
        </div>

        <div class="space-y-1.5">
          <label class="text-[10px] font-black text-slate-500 dark:text-slate-400 px-1">جۆری کردار</label>
          <select v-model="filters.action" @change="fetchLogs(1)" class="w-full bg-white dark:bg-[#071133] border border-slate-200 dark:border-blue-400/20 rounded-xl px-3.5 py-2.5 text-sm text-slate-900 dark:text-white font-bold outline-none">
            <option :value="null">هەموو کردارەکان</option>
            <option value="created">دروستکردن</option>
            <option value="updated">گۆڕانکاری (Update)</option>
            <option value="deleted">سڕینەوە (Delete)</option>
            <option value="iuas_reversal">پێچەوانەکردنەوەی موەحەد (Reversal)</option>
            <option value="rate_update">گۆڕینی نرخی دراو</option>
            <option value="restored">گەڕاندنەوە (Restore)</option>
          </select>
        </div>

        <div class="flex items-end gap-2">
          <button @click="fetchLogs(1)" class="flex-1 py-2.5 bg-gradient-to-l from-blue-600 to-indigo-600 hover:from-blue-500 hover:to-indigo-500 text-white font-black text-sm rounded-xl transition-all shadow-md cursor-pointer">گەڕان</button>
          <button @click="resetFilters" class="px-3.5 py-2.5 bg-slate-100 dark:bg-white/5 hover:bg-slate-200 dark:hover:bg-white/10 text-slate-600 dark:text-slate-300 font-black text-xs rounded-xl border border-slate-200 dark:border-white/10 cursor-pointer" title="پاککردنەوەی فلتەر">↺</button>
        </div>
      </div>

      <!-- Date Range Row -->
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mt-4 pt-4 border-t border-slate-100 dark:border-white/10">
        <div class="space-y-1">
          <label class="text-[10px] font-black text-slate-500 dark:text-slate-400 px-1">لە بەرواری</label>
          <input v-model="filters.date_from" @change="fetchLogs(1)" type="date" class="w-full bg-white dark:bg-[#071133] border border-slate-200 dark:border-blue-400/20 rounded-xl px-3.5 py-2 text-xs text-slate-900 dark:text-white font-mono font-bold outline-none" />
        </div>
        <div class="space-y-1">
          <label class="text-[10px] font-black text-slate-500 dark:text-slate-400 px-1">تا بەرواری</label>
          <input v-model="filters.date_to" @change="fetchLogs(1)" type="date" class="w-full bg-white dark:bg-[#071133] border border-slate-200 dark:border-blue-400/20 rounded-xl px-3.5 py-2 text-xs text-slate-900 dark:text-white font-mono font-bold outline-none" />
        </div>
      </div>
    </div>

    <!-- Logs Table -->
    <div class="bg-white dark:bg-[#0B1742] border border-slate-200 dark:border-blue-400/20 rounded-[2rem] overflow-hidden shadow-sm">
      <div class="overflow-x-auto">
        <table class="w-full text-right min-w-[960px]" dir="rtl">
          <thead>
            <tr class="bg-slate-50 dark:bg-[#081236] text-[10px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-wider border-b border-slate-200 dark:border-blue-400/15">
              <th class="px-6 py-4">ئاست و کات</th>
              <th class="px-6 py-4">بەکارهێنەر و IP</th>
              <th class="px-6 py-4">کردار</th>
              <th class="px-6 py-4">بەش</th>
              <th class="px-6 py-4">پوختەی ڕووداو (بە ڕوونی)</th>
              <th class="px-6 py-4 text-center">وردەکاری</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100 dark:divide-white/5 font-semibold">
            <tr v-if="!loading && logs.length === 0">
              <td colspan="6" class="px-8 py-16 text-center text-slate-500 dark:text-slate-400 font-bold">
                هیچ تۆمارێک بەپێی ئەم فلتەرانە نەدۆزرایەوە.
              </td>
            </tr>
            <tr v-for="log in logs" :key="log.id"
              @click="showLogDetail(log)"
              class="hover:bg-slate-50 dark:hover:bg-blue-500/10 transition-colors cursor-pointer group">
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="flex items-center gap-2.5">
                  <span class="w-2.5 h-2.5 rounded-full shrink-0" :class="severityDot(log.severity)" :title="severityLabel(log.severity)"></span>
                  <span class="text-xs font-mono text-slate-600 dark:text-slate-300">{{ formatTime(log.created_at) }}</span>
                </div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="flex items-center gap-3">
                  <div class="w-8 h-8 rounded-full bg-blue-500/15 text-blue-700 dark:text-sky-300 flex items-center justify-center text-xs font-black border border-blue-500/25 shrink-0">
                    {{ (log.user?.name || 'S').charAt(0) }}
                  </div>
                  <div class="flex flex-col">
                    <span class="text-sm font-black text-slate-900 dark:text-white">{{ log.user?.name || 'System' }}</span>
                    <span class="text-[10px] font-mono text-slate-400">{{ log.ip_address || '—' }}</span>
                  </div>
                </div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <span :class="getActionClass(log.action)" class="px-3 py-1 rounded-lg text-[11px] font-black shadow-xs inline-block">
                  {{ translateAction(log.action) }}
                </span>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <span class="px-2.5 py-1 rounded-lg bg-slate-100 dark:bg-white/5 border border-slate-200 dark:border-white/10 text-slate-700 dark:text-slate-200 text-[11px] font-black">
                  {{ formatModelName(log.model_type) }} <span class="font-mono opacity-60">#{{ log.model_id }}</span>
                </span>
              </td>
              <td class="px-6 py-4 max-w-md">
                <p class="text-xs md:text-sm font-bold text-slate-800 dark:text-slate-100 leading-relaxed line-clamp-2">
                  {{ log.summary }}
                </p>
              </td>
              <td class="px-6 py-4 text-center">
                <button @click.stop="showLogDetail(log)" class="px-3 py-1.5 bg-blue-500/10 hover:bg-blue-600 text-blue-600 dark:text-sky-300 hover:text-white rounded-xl transition-all border border-blue-500/25 text-xs font-black cursor-pointer">
                  پشکنین
                </button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Pagination Footer -->
      <div v-if="pagination.last_page > 1" class="px-6 py-4 border-t border-slate-200 dark:border-white/10 flex flex-wrap items-center justify-between gap-4 bg-slate-50/70 dark:bg-[#081236]" dir="rtl">
        <div class="text-xs font-bold text-slate-500 dark:text-slate-400">
          لاپەڕە <span class="font-mono font-black text-slate-900 dark:text-white">{{ pagination.current_page }}</span> لە <span class="font-mono font-black text-slate-900 dark:text-white">{{ pagination.last_page }}</span> (کۆی ئەنجام: <span class="font-mono font-black">{{ pagination.total }}</span>)
        </div>
        <div class="flex items-center gap-2">
          <button :disabled="pagination.current_page <= 1" @click="fetchLogs(pagination.current_page - 1)"
            class="px-4 py-2 rounded-xl text-xs font-black bg-white dark:bg-white/5 border border-slate-200 dark:border-white/10 text-slate-700 dark:text-slate-200 disabled:opacity-40 hover:bg-blue-600 hover:text-white transition-all cursor-pointer">
            پێشوو
          </button>
          <button :disabled="pagination.current_page >= pagination.last_page" @click="fetchLogs(pagination.current_page + 1)"
            class="px-4 py-2 rounded-xl text-xs font-black bg-white dark:bg-white/5 border border-slate-200 dark:border-white/10 text-slate-700 dark:text-slate-200 disabled:opacity-40 hover:bg-blue-600 hover:text-white transition-all cursor-pointer">
            دواتر
          </button>
        </div>
      </div>
    </div>

    <!-- Forensic Detail & Diff Modal -->
    <Teleport to="body">
      <div v-if="selectedLog" class="fixed inset-0 z-[100] flex items-center justify-center p-4 md:p-8 backdrop-blur-md bg-slate-950/70" @click.self="selectedLog = null">
        <div class="bg-white dark:bg-[#0B1742] border border-slate-200 dark:border-blue-400/25 rounded-[2.5rem] w-full max-w-4xl max-h-[90vh] overflow-hidden flex flex-col shadow-2xl animate-fade-in font-sans">
          <div class="p-6 md:p-7 border-b border-slate-200 dark:border-white/10 flex items-start justify-between gap-4 bg-slate-50 dark:bg-[#081236]" dir="rtl">
            <div>
              <div class="flex flex-wrap items-center gap-2 mb-1.5">
                <span :class="getActionClass(selectedLog.action)" class="px-3 py-1 rounded-lg text-[11px] font-black">{{ translateAction(selectedLog.action) }}</span>
                <span class="px-2.5 py-1 rounded-lg bg-slate-200/70 dark:bg-white/10 text-slate-700 dark:text-slate-200 text-[11px] font-black">{{ formatModelName(selectedLog.model_type) }} #{{ selectedLog.model_id }}</span>
                <span class="text-xs font-mono text-slate-500 dark:text-slate-400">{{ formatTime(selectedLog.created_at) }}</span>
              </div>
              <h2 class="text-lg md:text-xl font-black text-slate-900 dark:text-white">{{ selectedLog.summary }}</h2>
            </div>
            <button @click="selectedLog = null" class="p-2.5 bg-white dark:bg-white/5 hover:bg-rose-500/15 hover:text-rose-500 text-slate-500 dark:text-slate-300 rounded-2xl transition-all border border-slate-200 dark:border-white/10 cursor-pointer shrink-0">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
          </div>

          <div class="flex-1 overflow-y-auto p-6 md:p-8 space-y-6" dir="rtl">
            <!-- Structured Diff Table when Both Before & After Exist -->
            <div v-if="hasDiffComparison" class="space-y-3">
              <h3 class="text-xs font-black text-blue-600 dark:text-sky-300 px-1">بەراوردی ورد (پێش گۆڕانکاری ← پاش گۆڕانکاری)</h3>
              <div class="overflow-hidden rounded-2xl border border-slate-200 dark:border-blue-400/20">
                <table class="w-full text-right text-xs">
                  <thead>
                    <tr class="bg-slate-100 dark:bg-[#081236] text-slate-600 dark:text-slate-300 font-black">
                      <th class="px-4 py-3">خانە (Field)</th>
                      <th class="px-4 py-3 text-rose-600 dark:text-rose-400">پێشتر (Before)</th>
                      <th class="px-4 py-3 text-emerald-600 dark:text-emerald-400">ئێستا (After)</th>
                    </tr>
                  </thead>
                  <tbody class="divide-y divide-slate-200 dark:divide-white/10">
                    <tr v-for="row in diffRows" :key="row.key" class="bg-white dark:bg-[#0B1742]">
                      <td class="px-4 py-3 font-black text-slate-700 dark:text-slate-200">{{ translateKey(row.key) }}</td>
                      <td class="px-4 py-3 font-mono font-bold text-rose-600 dark:text-rose-300 bg-rose-500/5 break-all">{{ formatFieldValue(row.key, row.before, selectedLog) }}</td>
                      <td class="px-4 py-3 font-mono font-bold text-emerald-700 dark:text-emerald-300 bg-emerald-500/5 break-all">{{ formatFieldValue(row.key, row.after, selectedLog) }}</td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>

            <!-- Single Snapshot View for Created / Deleted / Reversal -->
            <div v-else class="space-y-3">
              <h3 class="text-xs font-black text-blue-600 dark:text-sky-300 px-1">زانیاریی تەواوی تۆمارەکە</h3>
              <div class="bg-slate-50 dark:bg-[#071133] p-5 rounded-3xl border border-slate-200 dark:border-blue-400/15 text-xs grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div v-for="(val, key) in (selectedLog.after || selectedLog.before || {})" :key="key" class="flex flex-col bg-white dark:bg-[#0B1742] p-3.5 rounded-2xl border border-slate-200/80 dark:border-white/10">
                  <span class="text-slate-500 dark:text-slate-400 text-[10px] font-black mb-1">{{ translateKey(key) }}</span>
                  <span class="text-slate-900 dark:text-white font-mono font-bold break-all">{{ formatFieldValue(key, val, selectedLog) }}</span>
                </div>
              </div>
            </div>

            <!-- Actor & Technical Metadata -->
            <div class="bg-slate-50 dark:bg-[#071133] p-5 rounded-3xl border border-slate-200 dark:border-blue-400/15 grid grid-cols-1 md:grid-cols-3 gap-4">
              <div>
                <span class="text-[10px] font-black text-slate-500 dark:text-slate-400 block mb-1">بەکارهێنەری ئەنجامدەر</span>
                <p class="text-xs text-slate-900 dark:text-white font-black">{{ selectedLog.user?.name || 'System' }}</p>
                <p class="text-[11px] text-slate-500 font-mono">{{ selectedLog.user?.email || '' }}</p>
              </div>
              <div>
                <span class="text-[10px] font-black text-slate-500 dark:text-slate-400 block mb-1">ناونیشانی IP</span>
                <p class="text-xs text-rose-600 dark:text-rose-400 font-mono font-black">{{ selectedLog.ip_address || '—' }}</p>
              </div>
              <div>
                <span class="text-[10px] font-black text-slate-500 dark:text-slate-400 block mb-1">ئامێر و براوزەر</span>
                <p class="text-[11px] text-slate-600 dark:text-slate-300 font-medium break-all">{{ selectedLog.user_agent || '—' }}</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </Teleport>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import axios from '../../plugins/axios'

const logs = ref([])
const users = ref([])
const selectedLog = ref(null)
const loading = ref(false)
const stats = ref({ total: 0, today: 0, created: 0, updated: 0, sensitive: 0 })
const pagination = ref({ current_page: 1, last_page: 1, total: 0 })
const filters = ref({
  search: '',
  user_id: null,
  model_type: null,
  action: null,
  severity: null,
  date_from: null,
  date_to: null,
})

const hasDiffComparison = computed(() => {
  if (!selectedLog.value) return false
  const b = selectedLog.value.before
  const a = selectedLog.value.after
  return b && a && typeof b === 'object' && typeof a === 'object' && (Object.keys(b).length > 0 && Object.keys(a).length > 0)
})

const diffRows = computed(() => {
  if (!hasDiffComparison.value) return []
  const b = selectedLog.value.before || {}
  const a = selectedLog.value.after || {}
  const keys = Array.from(new Set([...Object.keys(b), ...Object.keys(a)]))
  return keys.map(key => ({ key, before: b[key], after: a[key] }))
})

function translateKey(key) {
  const translations = {
    id: 'ناسنامە (ID)',
    code: 'کۆدی حیساب',
    name: 'ناو',
    type: 'جۆر',
    mobile: 'مۆبایل',
    address: 'ناونیشان',
    balance: 'باڵانس',
    is_global: 'گشتی (Global)',
    account_id: 'حیساب',
    vault_id: 'سندوق / قاسە',
    from_account_id: 'لە حیسابی',
    to_account_id: 'بۆ حیسابی',
    vault_from_id: 'لە قاسەی',
    vault_to_id: 'بۆ قاسەی',
    currency_id: 'دراو',
    amount: 'بڕی پارە',
    commission: 'عمولە',
    debit: 'قەرزدار (Debit)',
    credit: 'قەرز (Credit)',
    rate: 'نرخ',
    rate_at_time: 'نرخی کاتی مامەڵە',
    base_amount: 'بڕ بە دراوی سەرەکی',
    pair: 'جووتە دراو',
    primary_currency: 'دراوی سەرەکی',
    primary_amount: 'بڕی سەرەکی',
    secondary_currency: 'دراوی بەرامبەر',
    secondary_amount: 'بڕی بەرامبەر',
    profit: 'قازانج',
    client_name: 'ناوی مشتەری',
    voucher_number: 'ژمارەی وەسڵ',
    due_date: 'کاتی گەڕانەوە',
    entryable_type: 'سەرچاوە (Model)',
    entryable_id: 'ژمارەی سەرچاوە',
    branch_id: 'لق (Branch)',
    user_id: 'بەکارهێنەر',
    description: 'ڕوونکردنەوە',
    notes: 'تێبینی',
    note: 'تێبینی',
    reason: 'هۆکار',
    reversal_reason: 'هۆکاری پێچەوانەکردنەوە',
    reversed_at: 'کاتی پێچەوانەکردنەوە',
    date: 'بەروار',
    email: 'ئیمەیڵ',
    is_locked: 'دۆخی قفڵبوون',
    hash: 'هاشی ئەمنی',
    previous_hash: 'هاشی پێشوو',
    created_at: 'کاتی دروستکردن',
    updated_at: 'کاتی دەستکاریکردن',
  }
  return translations[key] || key
}

function formatFieldValue(key, val, log) {
  if (val === null || val === undefined || val === '') return '—'
  if (typeof val === 'boolean') return val ? 'بەڵێ' : 'نەخێر'
  if (key === 'is_global') return val ? 'بەڵێ (هەموو لقەکان)' : 'نەخێر (تایبەت بە لق)'
  const refLabel = log?.resolved_refs?.[key]
  if (refLabel) return `${refLabel}  [#${val}]`
  if (typeof val === 'object') return JSON.stringify(val)
  return String(val)
}

function formatModelName(model) {
  const short = String(model || '').split('\\').pop()
  const map = {
    Account: 'حیساب',
    Voucher: 'وەسڵی قبض/صرف',
    Transaction: 'ئاڵوگۆڕی دراو',
    Transfer: 'گواستنەوە',
    RegistryEntry: 'تۆماری گشتی',
    JournalEntry: 'قەیدی ڕۆژنامە',
    Currency: 'دراوەکان',
    User: 'بەکارهێنەر',
  }
  return map[short] || short
}

function translateAction(action) {
  const map = {
    created: 'دروستکردن',
    updated: 'گۆڕانکاری',
    deleted: 'سڕینەوە',
    permanently_deleted: 'سڕینەوەی یەکجاری',
    restored: 'گەڕاندنەوە',
    iuas_reversal: 'پێچەوانەکردنەوەی موەحەد',
    voided: 'پوچەڵکردنەوە',
    rate_update: 'گۆڕینی نرخی دراو',
    sync_anchor: 'هاوتاکردنی نرخ',
  }
  return map[action] || action
}

function getActionClass(action) {
  switch (action) {
    case 'created': return 'bg-emerald-500/15 text-emerald-700 dark:text-emerald-300 border border-emerald-500/30'
    case 'updated': return 'bg-blue-500/15 text-blue-700 dark:text-sky-300 border border-blue-500/30'
    case 'deleted':
    case 'permanently_deleted': return 'bg-rose-500/15 text-rose-700 dark:text-rose-300 border border-rose-500/35'
    case 'iuas_reversal':
    case 'voided': return 'bg-purple-500/15 text-purple-700 dark:text-purple-300 border border-purple-500/35'
    case 'rate_update':
    case 'sync_anchor': return 'bg-amber-500/15 text-amber-700 dark:text-amber-300 border border-amber-500/35'
    default: return 'bg-slate-500/15 text-slate-600 dark:text-slate-300 border border-slate-500/25'
  }
}

function severityDot(severity) {
  if (severity === 'critical') return 'bg-rose-500 shadow-[0_0_8px_rgba(244,63,94,0.8)] animate-pulse'
  if (severity === 'high') return 'bg-amber-400 shadow-[0_0_8px_rgba(251,191,36,0.7)]'
  if (severity === 'medium') return 'bg-sky-400'
  return 'bg-emerald-400'
}

function severityLabel(severity) {
  if (severity === 'critical') return 'مەترسیدار / زۆر هەستیار'
  if (severity === 'high') return 'هەستیار'
  if (severity === 'medium') return 'مامناوەند'
  return 'ئاسایی'
}

function toggleSensitiveOnly() {
  filters.value.severity = filters.value.severity === 'high' ? null : 'high'
  fetchLogs(1)
}

function filterToday() {
  const today = new Date().toISOString().slice(0, 10)
  filters.value.date_from = today
  filters.value.date_to = today
  filters.value.severity = null
  fetchLogs(1)
}

function quickActionFilter(act) {
  filters.value.action = filters.value.action === act ? null : act
  fetchLogs(1)
}

function resetFilters() {
  filters.value = { search: '', user_id: null, model_type: null, action: null, severity: null, date_from: null, date_to: null }
  fetchLogs(1)
}

async function fetchLogs(page = 1) {
  loading.value = true
  try {
    const params = { ...filters.value, page, per_page: 30 }
    const { data } = await axios.get('/audit-logs', { params })
    logs.value = data.data || []
    pagination.value = {
      current_page: data.current_page || 1,
      last_page: data.last_page || 1,
      total: data.total || 0,
    }
    if (data.stats) stats.value = data.stats
  } catch (e) {
    console.error(e)
  } finally {
    loading.value = false
  }
}

async function fetchUsers() {
  try {
    const { data } = await axios.get('/admin/users')
    users.value = data.data || data
  } catch (e) { console.error(e) }
}

function showLogDetail(log) {
  selectedLog.value = log
}

function formatTime(dateStr) {
  return new Date(dateStr).toLocaleString('en-GB', {
    hour: '2-digit',
    minute: '2-digit',
    second: '2-digit',
    day: '2-digit',
    month: '2-digit',
    year: 'numeric',
  })
}

function formatNum(v) {
  return new Intl.NumberFormat().format(v || 0)
}

onMounted(() => {
  fetchLogs(1)
  fetchUsers()
})
</script>

<style scoped>
.animate-fade-in { animation: fadeIn 0.5s cubic-bezier(0.4, 0, 0.2, 1); }
@keyframes fadeIn { from { opacity: 0; transform: translateY(12px); } to { opacity: 1; transform: translateY(0); } }
</style>
