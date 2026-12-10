<template>
  <div class="flex h-screen bg-[#EEF2F6] dark:bg-slate-950 text-slate-900 dark:text-slate-100 font-sans overflow-hidden rtl transition-colors duration-300" dir="rtl">
    
    <!-- Mobile Backdrop (Visible when sidebar open on mobile) -->
    <div v-if="isMobileMenuOpen" @click="isMobileMenuOpen = false" class="fixed inset-0 bg-black/60 backdrop-blur-md z-[60] lg:hidden animate-fade-in"></div>

    <!-- Main Sidebar -->
    <aside :class="[
      'bg-white dark:bg-slate-900 border-l border-slate-200 dark:border-white/5 flex flex-col transition-all duration-300 z-[70] shadow-[0_0_32px_-8px_rgba(15,23,42,0.10)] dark:shadow-none',
      isCollapsed ? 'md:w-24' : 'md:w-80',
      isMobileMenuOpen ? 'fixed inset-y-0 right-0 w-[80vw] sm:w-80 translate-x-0 opacity-100 pointer-events-auto' : 'fixed inset-y-0 right-0 w-[80vw] sm:w-80 translate-x-full opacity-0 pointer-events-none lg:opacity-100 lg:pointer-events-auto lg:translate-x-0 lg:relative'
    ]">
      <!-- Sidebar Header / Logo Area -->
      <div class="p-4 md:p-6 mb-2 flex items-center" :class="isCollapsed ? 'justify-center' : 'justify-between'">
        <div class="w-12 h-12 relative group cursor-pointer shrink-0">
            <div class="absolute inset-0 bg-white rounded-xl shadow-2xl shadow-emerald-500/20 group-hover:scale-110 transition-transform duration-500"></div>
            <img :src="logoUrl" alt="Logo" class="w-full h-full object-contain relative z-10 p-1.5 rounded-xl" @error="logoError = true" v-if="!logoError" />
            <div v-else class="w-full h-full bg-slate-800 rounded-xl flex items-center justify-center relative z-10 border border-white/10">
               <svg class="w-6 h-6 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </div>
        <button v-if="!isCollapsed" @click="isCollapsed = true" class="hidden lg:flex w-9 h-9 items-center justify-center rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 hover:text-slate-900 dark:bg-white/5 dark:hover:bg-white/10 dark:text-slate-300 dark:hover:text-white border border-slate-200/80 dark:border-white/10 transition-all">
           <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7m8 14l-7-7 7-7"/></svg>
        </button>
      </div>

      <!-- Navigation Menu -->
      <nav class="flex-1 px-4 space-y-1.5 overflow-y-auto custom-scrollbar">
        <!-- Dashboard -->
        <router-link to="/admin" class="nav-link" :class="{ 'active': $route.path === '/admin', 'collapsed': isCollapsed }" data-tip="Dashboard">
          <svg class="w-6 h-6 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
          <span v-if="!isCollapsed" class="font-bold whitespace-nowrap">داشبۆرد</span>
        </router-link>

        <div v-if="!isCollapsed" class="pt-4 pb-1 px-4 md:px-6 text-[10px] font-black text-slate-600 uppercase tracking-widest">Financial Ledger</div>
        <div v-else class="h-px bg-white/5 my-4 mx-4"></div>

        <!-- Links with tooltips when collapsed -->
        <router-link to="/admin/registry" class="nav-link" :class="{ 'active': $route.path === '/admin/registry', 'collapsed': isCollapsed }" data-tip="Registry">
          <svg class="w-6 h-6 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
          <span v-if="!isCollapsed" class="font-bold whitespace-nowrap">تۆماری گشتی</span>
        </router-link>

        <router-link to="/admin/audit" class="nav-link" :class="{ 'active': $route.path === '/admin/audit', 'collapsed': isCollapsed }" data-tip="Audit Center">
          <svg class="w-6 h-6 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
          <span v-if="!isCollapsed" class="font-bold whitespace-nowrap">ناوەندی وردبینی</span>
        </router-link>

        <router-link v-if="auth.permissions.includes('view_advanced_reports') || auth.isSuperAdmin" to="/admin/audit-advanced" class="nav-link" :class="{ 'active': $route.path === '/admin/audit-advanced', 'collapsed': isCollapsed }" data-tip="Advanced Audit">
          <svg class="w-6 h-6 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
          <span v-if="!isCollapsed" class="font-bold whitespace-nowrap">ڕاپۆرتی پێشکەوتوو</span>
        </router-link>

        <router-link v-if="auth.permissions.includes('view_forensics') || auth.isSuperAdmin" to="/admin/forensics" class="nav-link" :class="{ 'active': $route.path === '/admin/forensics', 'collapsed': isCollapsed }" data-tip="Forensics">
          <svg class="w-6 h-6 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
          <span v-if="!isCollapsed" class="font-bold whitespace-nowrap">بەدواداچوونی ورد</span>
        </router-link>

        <div v-if="!isCollapsed" class="pt-6 pb-1.5 px-6 text-[10px] font-black text-slate-600 uppercase tracking-widest">Core Modules</div>
        <div v-else class="h-px bg-white/5 my-4 mx-4"></div>

        <router-link v-if="auth.permissions.includes('manage_exchange') || auth.isSuperAdmin" to="/admin/exchange" class="nav-link" :class="{ 'active': $route.path === '/admin/exchange', 'collapsed': isCollapsed }" data-tip="Exchange">
          <svg class="w-6 h-6 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
          <span v-if="!isCollapsed" class="font-bold whitespace-nowrap">تێرمیناڵی ئاڵوگۆڕ</span>
        </router-link>

        <router-link v-if="auth.permissions.includes('manage_vouchers') || auth.isSuperAdmin" to="/admin/vouchers" class="nav-link" :class="{ 'active': $route.path === '/admin/vouchers', 'collapsed': isCollapsed }" data-tip="Vouchers">
          <svg class="w-6 h-6 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
          <span v-if="!isCollapsed" class="font-bold whitespace-nowrap">وەسڵی قبض و صرف</span>
        </router-link>

        <router-link v-if="auth.permissions.includes('manage_vaults') || auth.isSuperAdmin" to="/admin/transfers" class="nav-link" :class="{ 'active': $route.path === '/admin/transfers', 'collapsed': isCollapsed }" data-tip="Transfers">
          <svg class="w-6 h-6 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
          <span v-if="!isCollapsed" class="font-bold whitespace-nowrap">گواستنەوەی پارە</span>
        </router-link>

        <router-link v-if="auth.permissions.includes('manage_accounts') || auth.isSuperAdmin" to="/admin/accounts" class="nav-link" :class="{ 'active': $route.path === '/admin/accounts', 'collapsed': isCollapsed }" data-tip="Accounts">
          <svg class="w-6 h-6 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
          <span v-if="!isCollapsed" class="font-bold whitespace-nowrap">حسابەکان</span>
        </router-link>

        <router-link v-if="auth.permissions.includes('view_closing_account') || auth.isSuperAdmin" to="/admin/closing-account" class="nav-link" :class="{ 'active': $route.path === '/admin/closing-account', 'collapsed': isCollapsed }" data-tip="Closing Account">
          <svg class="w-6 h-6 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"/></svg>
          <span v-if="!isCollapsed" class="font-bold whitespace-nowrap">حساب خیتامی</span>
        </router-link>

        <!-- Administration Category (Conditional) -->
        <template v-if="auth.isSuperAdmin || auth.permissions.includes('view_users') || auth.permissions.includes('view_roles')">
          <div v-if="!isCollapsed" class="pt-6 pb-1.5 px-6 text-[10px] font-black text-slate-600 uppercase tracking-widest">Administration</div>
          <div v-else class="h-px bg-white/5 my-4 mx-4"></div>

          <router-link v-if="auth.permissions.includes('view_users') || auth.isSuperAdmin" to="/admin/users" class="nav-link" :class="{ 'active': $route.path === '/admin/users', 'collapsed': isCollapsed }" data-tip="Users">
            <svg class="w-6 h-6 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
            <span v-if="!isCollapsed" class="font-bold whitespace-nowrap">بەرێوەبەری یوسەرەکان</span>
          </router-link>

          <router-link v-if="auth.permissions.includes('view_roles') || auth.isSuperAdmin" to="/admin/roles" class="nav-link" :class="{ 'active': $route.path === '/admin/roles', 'collapsed': isCollapsed }" data-tip="Roles">
            <svg class="w-6 h-6 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
            <span v-if="!isCollapsed" class="font-bold whitespace-nowrap">رۆڵ و پێرمیشنەکان</span>
          </router-link>
        </template>

        <template v-if="canManageCurrencies">
          <div v-if="!isCollapsed" class="pt-6 pb-1.5 px-6 text-[10px] font-black text-slate-600 uppercase tracking-widest">Configuration</div>
          <div v-else class="h-px bg-white/5 my-4 mx-4"></div>

          <router-link to="/admin/currencies" class="nav-link" :class="{ 'active': $route.path === '/admin/currencies', 'collapsed': isCollapsed }" data-tip="Currencies">
            <svg class="w-6 h-6 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span v-if="!isCollapsed" class="font-bold whitespace-nowrap">ڕێکخستنی دراوەکان</span>
          </router-link>
        </template>
      </nav>

      <!-- Logout / User Section -->
      <div class="p-4 border-t border-slate-200 dark:border-white/5 bg-slate-50/70 dark:bg-rose-950/20 mt-auto">
        <button @click="logout" class="logout-btn w-full rounded-xl transition-all" :class="{ 'collapsed': isCollapsed }" data-tip="Logout">
          <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
          <span v-if="!isCollapsed" class="font-bold text-right flex-1 whitespace-nowrap">چوونە دەرەوە</span>
        </button>
      </div>
    </aside>

    <!-- Main Content Area -->
    <main class="flex-1 flex flex-col relative bg-[#EEF2F6] dark:bg-slate-950 overflow-hidden transition-colors duration-300">
       <!-- Header -->
       <header class="h-16 md:h-20 flex items-center justify-between px-4 md:px-10 border-b border-slate-200 dark:border-white/5 bg-white/95 dark:bg-slate-900/90 backdrop-blur-xl relative z-40 shadow-[0_1px_10px_rgba(15,23,42,0.04)] dark:shadow-none transition-colors duration-300">
          <div class="flex items-center gap-4">
             <!-- Mobile Toggle -->
             <button @click="isMobileMenuOpen = true" class="lg:hidden w-10 h-10 flex items-center justify-center rounded-xl bg-slate-100 text-slate-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"/></svg>
             </button>
             <!-- Desktop Expand -->
             <button v-if="isCollapsed" @click="isCollapsed = false" class="hidden lg:flex w-10 h-10 items-center justify-center rounded-xl bg-slate-100 text-slate-600 hover:text-slate-900 transition-all">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5l7 7-7 7M5 5l7 7-7 7"/></svg>
             </button>
             <div class="hidden sm:flex items-center gap-4">
                <span class="px-3 py-1 bg-emerald-50 text-emerald-700 text-[10px] font-black rounded-full uppercase tracking-widest border border-emerald-200">Enterprise ERP v2.4</span>
                
                <div class="h-6 w-px bg-slate-200 mx-1"></div>

                 <!-- Global Master USD Anchor Live Pill (Editable for authorized FX managers, Read-Only Live Ticker for others) -->
                 <button v-if="canManageCurrencies" @click="openQuickRateModal" class="hidden md:flex items-center gap-2 px-3.5 py-2 bg-emerald-50 dark:bg-emerald-500/10 hover:bg-emerald-100 dark:hover:bg-emerald-500/20 border border-emerald-200 dark:border-emerald-500/20 rounded-xl transition-all group shadow-xs" title="گۆڕینی نرخی ناوەندیی ١٠٠ دۆلار بۆ هەموو سیستەم">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span class="flex flex-col items-start text-right">
                       <span class="text-[8px] font-black text-emerald-700 dark:text-emerald-400 uppercase leading-none mb-0.5">نرخی ١٠٠ دۆلار</span>
                       <span class="text-xs font-mono font-black text-slate-900 dark:text-white">{{ formatHeaderNum(Math.round(usdAnchorRate * 100)) }} <span class="text-[9px] text-emerald-700 dark:text-emerald-400">IQD</span></span>
                    </span>
                    <svg class="w-3.5 h-3.5 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                 </button>
                 <div v-else class="hidden md:flex items-center gap-2 px-3.5 py-2 bg-slate-100 dark:bg-slate-800/80 border border-slate-200 dark:border-white/10 rounded-xl select-none" title="نرخی فەرمی دیاریکراو لەلایەن بەڕێوەبەری گشتی">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                    <span class="flex flex-col items-start text-right">
                       <span class="text-[8px] font-black text-slate-500 dark:text-slate-400 uppercase leading-none mb-0.5">نرخی فەرمی ١٠٠$</span>
                       <span class="text-xs font-mono font-black text-slate-900 dark:text-white">{{ formatHeaderNum(Math.round(usdAnchorRate * 100)) }} <span class="text-[9px] text-emerald-600 dark:text-emerald-400">IQD</span></span>
                    </span>
                    <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                 </div>

                 <!-- Global Branch Switcher (Dynamic based on authorized branches) -->
                <div v-if="branches && branches.length > 1" class="relative group/branch hidden lg:block">
                   <button class="flex items-center gap-2 px-4 py-2 bg-white dark:bg-slate-800 hover:bg-slate-100 dark:hover:bg-slate-700 border border-slate-200 dark:border-white/10 shadow-sm rounded-xl transition-all group">
                      <span class="inline-block w-2 h-2 rounded-full bg-blue-600 dark:bg-blue-400 animate-pulse shadow-[0_0_8px_#3b82f6]"></span>
                      <span class="flex flex-col items-start text-right">
                         <span class="text-[8px] font-black text-slate-500 dark:text-slate-400 uppercase leading-none mb-0.5">Active Branch</span>
                         <span class="text-[11px] font-bold text-slate-900 dark:text-white">{{ currentBranch?.name || 'Loading...' }}</span>
                      </span>
                      <svg class="w-4 h-4 text-slate-600 dark:text-slate-400 group-hover:text-slate-900 dark:group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                   </button>

                   <!-- Dropdown Content -->
                   <div class="absolute top-full right-0 mt-2 w-56 bg-white dark:bg-slate-900 border border-slate-200 dark:border-white/10 rounded-2xl shadow-2xl opacity-0 invisible group-hover/branch:opacity-100 group-hover/branch:visible transition-all z-[100] p-2 backdrop-blur-3xl">
                      <div class="px-3 py-2 border-b border-slate-100 dark:border-white/5 mb-2">
                         <span class="text-[9px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-widest">Select Location</span>
                      </div>
                      <button v-for="b in branches" :key="b.id" @click="handleBranchSwitch(b.id)"
                        class="w-full text-right p-3 rounded-xl hover:bg-blue-50 dark:hover:bg-blue-900/30 flex items-center justify-between group/item transition-all mb-1 border border-transparent hover:border-blue-100 dark:hover:border-blue-500/30">
                        <span class="flex flex-col">
                           <span class="text-xs font-black text-slate-900 dark:text-white group-hover/item:text-blue-600 dark:group-hover/item:text-blue-400">{{ b.name }}</span>
                           <span class="text-[9px] font-bold text-slate-500 dark:text-slate-400">{{ b.location }}</span>
                        </span>
                        <span v-if="currentBranch?.id === b.id" class="inline-block w-2 h-2 rounded-full bg-blue-600 dark:bg-blue-400"></span>
                      </button>

                      <div class="h-px bg-slate-100 dark:bg-white/5 my-1"></div>
                      
                      <!-- Global Consolidation Option -->
                      <button @click="handleBranchSwitch(null)"
                        class="w-full text-right p-3 rounded-xl hover:bg-emerald-50 dark:hover:bg-emerald-900/30 flex items-center justify-between group/item transition-all border border-transparent hover:border-emerald-100 dark:hover:border-emerald-500/30">
                        <span class="flex flex-col">
                           <span class="text-xs font-black text-emerald-700 dark:text-emerald-400">هەموو لقەکان (Consolidated)</span>
                           <span class="text-[9px] font-bold text-slate-500 dark:text-slate-400">بینینی کۆی گشتی داتاکان</span>
                        </span>
                        <span v-if="!currentBranch" class="inline-block w-2 h-2 rounded-full bg-emerald-600 dark:bg-emerald-400"></span>
                      </button>
                   </div>
                </div>
              </div>
          </div>

          <div class="flex items-center gap-4">
             <!-- Theme Switcher -->
             <button @click="toggleTheme" class="w-10 h-10 flex items-center justify-center rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:text-emerald-600 dark:hover:text-amber-400 hover:bg-slate-200 dark:hover:bg-slate-700 transition-all overflow-hidden relative group">
                <div class="absolute inset-0 flex items-center justify-center transition-transform duration-500" :class="isDarkMode ? 'translate-y-0 opacity-100' : '-translate-y-full opacity-0'">
                   <svg class="w-5 h-5 drop-shadow-[0_0_8px_rgba(251,191,36,0.6)]" fill="currentColor" viewBox="0 0 20 20"><path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"></path></svg>
                </div>
                <div class="absolute inset-0 flex items-center justify-center transition-transform duration-500" :class="!isDarkMode ? 'translate-y-0 opacity-100' : 'translate-y-full opacity-0'">
                   <svg class="w-5 h-5 drop-shadow-[0_0_8px_rgba(16,185,129,0.4)]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                </div>
             </button>

             <!-- Notification Bell Dropdown -->
             <div class="relative animate-fade-in" v-if="auth.isSuperAdmin || auth.permissions.includes('manage_notifications')">
                <button @click="toggleNotificationDropdown" class="w-10 h-10 flex items-center justify-center rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white hover:bg-slate-200 dark:hover:bg-slate-700 transition-all relative">
                   <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                   <span v-if="unreadCount" class="absolute top-2.5 right-2.5 w-2 h-2 bg-rose-500 rounded-full ring-2 ring-white dark:ring-slate-900 animate-pulse"></span>
                </button>

                <!-- Dropdown Overlay -->
                <div v-if="isNotificationDropdownOpen" @click.stop class="absolute top-full left-0 mt-3 w-80 bg-white dark:bg-slate-900 border border-slate-200 dark:border-white/10 rounded-2xl shadow-2xl p-4 backdrop-blur-3xl z-[100]" dir="rtl">
                   <div class="flex justify-between items-center pb-3 border-b border-slate-100 dark:border-white/5 mb-3">
                      <span class="text-xs font-black text-slate-900 dark:text-white">ئاگادارکردنەوە ڕاستەوخۆکان</span>
                      <button v-if="notifications.length" @click="clearNotifications" class="text-[10px] font-bold text-slate-500 dark:text-slate-400 hover:text-rose-600 dark:hover:text-rose-400 transition-colors">سڕینەوەی هەمووی</button>
                   </div>
                   
                   <div class="space-y-2.5 max-h-[300px] overflow-y-auto custom-scrollbar">
                      <div v-if="notifications.length === 0" class="py-10 text-center text-xs font-bold text-slate-500 dark:text-slate-400">
                         هیچ ئاگادارکردنەوەیەکی نوێ نییە
                      </div>
                      <div v-for="n in notifications" :key="n.id" class="p-3 bg-slate-50 dark:bg-slate-800 border border-slate-100 dark:border-white/5 rounded-xl hover:bg-slate-100 dark:hover:bg-slate-700 transition-all flex flex-col gap-1 text-right">
                         <div class="flex justify-between items-center">
                            <span class="text-[10px] font-black text-emerald-700 dark:text-emerald-400" :class="{ 'text-rose-600 dark:text-rose-400': n.type === 'anomaly' }">{{ n.title }}</span>
                            <span class="text-[8px] font-bold text-slate-400 dark:text-slate-500">{{ n.time }}</span>
                         </div>
                         <p class="text-xs text-slate-700 dark:text-slate-300 font-bold leading-relaxed">{{ n.message }}</p>
                      </div>
                   </div>
                </div>
             </div>

             <div class="text-right hidden lg:block">
                <p class="text-[10px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-widest leading-none mb-1">{{ currentBranch?.name }} / Auth</p>
                <p class="text-sm font-bold text-slate-900 dark:text-white transition-colors duration-300">{{ auth.user?.name }}</p>
             </div>
             <div class="w-10 h-10 bg-slate-900 dark:bg-black rounded-xl flex items-center justify-center font-black text-emerald-400 shadow-sm transition-colors duration-300">
                {{ auth.user?.name?.charAt(0) }}
              </div>
          </div>
       </header>

       <!-- Dynamic View Content -->
       <div class="flex-1 overflow-y-auto overflow-x-hidden p-2 md:p-10 custom-scrollbar relative z-30">
          <router-view v-slot="{ Component }">
             <component :is="Component" :key="$route.fullPath" />
          </router-view>
       </div>

       <!-- Subtle Background Bloom -->
       <div class="fixed bottom-0 right-0 w-[50vw] h-[50vh] bg-emerald-500/5 blur-[120px] rounded-full pointer-events-none -z-10"></div>

       <!-- Quick Master USD Anchor Modal -->
       <div v-if="canManageCurrencies && showQuickRateModal" @click.self="showQuickRateModal = false" class="fixed inset-0 z-[200] bg-slate-950/70 backdrop-blur-md flex items-center justify-center p-4" dir="rtl">
          <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-white/10 rounded-[2.5rem] w-full max-w-md p-8 shadow-2xl space-y-6">
             <div class="flex items-center justify-between">
                <div>
                   <span class="text-[10px] font-black text-emerald-600 uppercase tracking-widest">Global FX Anchor</span>
                   <h3 class="text-xl font-black text-slate-900 dark:text-white">نوێکردنەوەی نرخی ١٠٠ دۆلار</h3>
                </div>
                <button @click="showQuickRateModal = false" class="w-9 h-9 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-500 hover:text-slate-900 dark:hover:text-white flex items-center justify-center">✕</button>
             </div>

             <div class="space-y-4">
                <div class="relative">
                   <span class="absolute right-4 top-2 text-[10px] font-black text-slate-500">نرخی ١٠٠ دۆلار بە دینار (بۆ نموونە: 168000)</span>
                   <input v-model="quickUsd100Input" type="number" step="50" dir="ltr" class="w-full bg-slate-50 dark:bg-slate-800 border-2 border-emerald-500/40 focus:border-emerald-500 rounded-2xl pt-7 pb-3 px-4 text-center font-mono font-black text-3xl text-slate-900 dark:text-white outline-none" />
                </div>

                <label class="flex items-center gap-3 p-3.5 rounded-2xl bg-slate-50 dark:bg-slate-800/70 border border-slate-200 dark:border-white/5 cursor-pointer">
                   <input type="checkbox" v-model="quickAutoSyncOthers" class="w-5 h-5 rounded text-emerald-600 cursor-pointer" />
                   <span class="text-xs font-bold text-slate-700 dark:text-slate-300">نوێکردنەوەی خۆکاری GBP، EUR، TRY بە بۆرسەی جیهانی</span>
                </label>

                <button @click="saveQuickUsdAnchor" :disabled="savingQuickRate" class="w-full py-4 bg-emerald-600 hover:bg-emerald-700 text-white font-black rounded-2xl shadow-lg shadow-emerald-600/20 active:scale-95 transition-all disabled:opacity-50">
                   {{ savingQuickRate ? 'خەریکی نوێکردنەوەیە...' : 'جێگیرکردن بۆ هەموو لقەکان' }}
                </button>
             </div>
          </div>
       </div>
    </main>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onBeforeUnmount, watch } from 'vue'
import { useAuthStore } from '../stores/auth'
import { useRouter, useRoute } from 'vue-router'
import axios from '../plugins/axios'
import Pusher from 'pusher-js'

const auth = useAuthStore()
const canManageCurrencies = computed(() => auth.isSuperAdmin || auth.permissions.includes('manage_currencies'))
const router = useRouter()
const route = useRoute()
const isCollapsed = ref(false)
const isMobileMenuOpen = ref(false)
const logoError = ref(false)
const logoUrl = '/logo.png'

// Theme Setup
const isDarkMode = ref(false)

const toggleTheme = () => {
  isDarkMode.value = !isDarkMode.value
  if (isDarkMode.value) {
    document.documentElement.classList.add('dark')
    localStorage.setItem('theme', 'dark')
  } else {
    document.documentElement.classList.remove('dark')
    localStorage.setItem('theme', 'light')
  }
}

const initializeTheme = () => {
  if (localStorage.getItem('theme') === 'dark') {
    isDarkMode.value = true
    document.documentElement.classList.add('dark')
  } else {
    isDarkMode.value = false
    document.documentElement.classList.remove('dark')
  }
}

const branches = ref([])
const currentBranch = ref(null)

// Global Master USD Anchor State
const usdAnchorRate = ref(1500)
const showQuickRateModal = ref(false)
const quickUsd100Input = ref(168000)
const quickAutoSyncOthers = ref(true)
const savingQuickRate = ref(false)

const formatHeaderNum = (val) => new Intl.NumberFormat().format(val || 0)

const openQuickRateModal = () => {
  if (!canManageCurrencies.value) return
  quickUsd100Input.value = Math.round((usdAnchorRate.value || 1500) * 100)
  showQuickRateModal.value = true
}

const handleExternalFxUpdate = (event) => {
  if (event?.detail?.usdRate) {
    usdAnchorRate.value = event.detail.usdRate
  }
}

const saveQuickUsdAnchor = async () => {
  const val = parseFloat(quickUsd100Input.value)
  if (!val || val <= 0) return
  savingQuickRate.value = true
  try {
    const crossPayload = {}
    if (quickAutoSyncOthers.value) {
      try {
        const res = await fetch('https://api.exchangerate-api.com/v4/latest/USD')
        if (res.ok) {
          const json = await res.json()
          for (const code of ['GBP', 'EUR', 'TRY']) {
            if (json?.rates?.[code]) crossPayload[code] = json.rates[code]
          }
        }
      } catch (e) { /* continue with USD only */ }
    }
    const { data } = await axios.post('/currencies/sync-anchor', {
      usd_rate: val,
      cross_rates: crossPayload,
    })
    usdAnchorRate.value = data.usd_unit_rate
    showQuickRateModal.value = false
    window.location.reload()
  } catch (e) {
    console.error('Quick USD update failed:', e)
  } finally {
    savingQuickRate.value = false
  }
}

// Pusher & Notification States
const notifications = ref([])
const unreadCount = ref(0)
const isNotificationDropdownOpen = ref(false)
let pusherInstance = null

const clearNotifications = () => {
  notifications.value = []
  unreadCount.value = 0
}

const toggleNotificationDropdown = (event) => {
  event.stopPropagation()
  isNotificationDropdownOpen.value = !isNotificationDropdownOpen.value
}

const closeNotificationDropdown = () => {
  isNotificationDropdownOpen.value = false
}

const fetchBranches = async () => {
  try {
    const res = await axios.get('/branches')
    branches.value = res.data
    currentBranch.value = branches.value.find(b => b.id === auth.user?.branch_id)
  } catch (e) { console.error(e) }
}

const handleBranchSwitch = async (branchId) => {
  try {
    await axios.post('/branches/switch', { branch_id: branchId })
    // Hard refresh to reset all global scopes and state
    window.location.reload()
  } catch (e) {
    console.error(e)
  }
}

// Close mobile menu on route change
watch(() => route.path, () => {
  isMobileMenuOpen.value = false
})

const logout = async () => {
  if (pusherInstance) {
    pusherInstance.disconnect()
  }
  await auth.logout()
  router.push('/login')
}

onMounted(async () => {
  initializeTheme()
  window.addEventListener('click', closeNotificationDropdown)
  window.addEventListener('fx-rates-updated', handleExternalFxUpdate)
  try { 
    await auth.fetchProfile()
    await fetchBranches()
    const curRes = await axios.get('/currencies')
    const curList = curRes.data?.data || curRes.data || []
    const usdItem = curList.find(c => c.code === 'USD')
    if (usdItem?.current_rate) {
      usdAnchorRate.value = usdItem.current_rate
    }

    // Initialize Pusher Real-Time listeners cleanly (Safari-safe lifecycle)
    const pusherKey = import.meta.env.VITE_PUSHER_APP_KEY
    const pusherCluster = import.meta.env.VITE_PUSHER_APP_CLUSTER || 'eu'

    if (pusherKey) {
      Pusher.logToConsole = false
      pusherInstance = new Pusher(pusherKey, {
        cluster: pusherCluster,
        forceTLS: true,
        enabledTransports: ['ws', 'wss'],
        disableStats: true,
        activityTimeout: 120000
      })

      const channel = pusherInstance.subscribe('currency-exchange')
      channel.bind('transaction-created', (data) => {
        notifications.value.unshift({
          id: Date.now() + Math.random(),
          title: data.title || 'ئاگادارکردنەوەی نوێ',
          message: data.message,
          type: data.type || 'info',
          time: data.time || new Date().toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit', hour12: false })
        })
        unreadCount.value++

        try {
          const audioCtx = new (window.AudioContext || window.webkitAudioContext)()
          const oscillator = audioCtx.createOscillator()
          const gainNode = audioCtx.createGain()
          oscillator.connect(gainNode)
          gainNode.connect(audioCtx.destination)
          oscillator.type = 'sine'
          oscillator.frequency.setValueAtTime(587.33, audioCtx.currentTime)
          gainNode.gain.setValueAtTime(0.08, audioCtx.currentTime)
          oscillator.start()
          oscillator.stop(audioCtx.currentTime + 0.15)
        } catch (err) {
          console.warn('Audio feedback failed:', err)
        }
      })

      // Prevent Safari "WebSocket closed due to suspension" console errors on tab hide/reload
      window.addEventListener('pagehide', handlePusherSuspend)
      document.addEventListener('visibilitychange', handleVisibilityChange)
    }
  } catch (e) {
    console.error(e)
  }
})

const handlePusherSuspend = () => {
  if (pusherInstance) {
    try { pusherInstance.disconnect() } catch {}
  }
}

const handleVisibilityChange = () => {
  if (!pusherInstance) return
  if (document.hidden) {
    try { pusherInstance.disconnect() } catch {}
  } else if (pusherInstance.connection?.state === 'disconnected') {
    try { pusherInstance.connect() } catch {}
  }
}

onBeforeUnmount(() => {
  window.removeEventListener('click', closeNotificationDropdown)
  window.removeEventListener('fx-rates-updated', handleExternalFxUpdate)
  window.removeEventListener('pagehide', handlePusherSuspend)
  document.removeEventListener('visibilitychange', handleVisibilityChange)
  if (pusherInstance) {
    pusherInstance.disconnect()
  }
})
</script>

<style scoped>
.nav-link {
  display: flex;
  align-items: center;
  gap: 0.9rem;
  padding: 0.78rem 1rem;
  border-radius: 1rem;
  font-size: 0.95rem;
  line-height: 1.5;
  transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
  color: #334155;
  border: 1px solid transparent;
}
.nav-link:hover {
  background-color: #f1f5f9;
  color: #0f172a;
  transform: translateX(-3px);
}
.nav-link.active {
  background-color: #ecfdf5;
  color: #047857;
  border: 1px solid #a7f3d0;
  box-shadow: 0 4px 14px -4px rgba(5, 150, 105, 0.2);
}
:global(.dark) .nav-link {
  color: #cbd5e1;
}
:global(.dark) .nav-link:hover {
  background-color: rgba(255, 255, 255, 0.06);
  color: #ffffff;
}
:global(.dark) .nav-link.active {
  background-color: rgba(16, 185, 129, 0.12);
  color: #34d399;
  border: 1px solid rgba(16, 185, 129, 0.28);
  box-shadow: 0 10px 20px -5px rgba(16, 185, 129, 0.15);
}
.logout-btn {
  display: flex;
  align-items: center;
  gap: 0.85rem;
  padding: 0.78rem 1rem;
  font-size: 0.92rem;
  background-color: #fff1f2;
  color: #be123c;
  border: 1px solid #fecdd3;
}
.logout-btn:hover {
  background-color: #e11d48;
  color: #ffffff;
  border-color: #e11d48;
}
:global(.dark) .logout-btn {
  background-color: rgba(244, 63, 94, 0.1);
  color: #fb7185;
  border-color: rgba(244, 63, 94, 0.2);
}
:global(.dark) .logout-btn:hover {
  background-color: rgba(244, 63, 94, 0.22);
  color: #ffffff;
}
.logout-btn.collapsed {
  justify-content: center;
  padding: 0.85rem;
  gap: 0;
}
.nav-link.collapsed {
  justify-content: center;
  padding: 0.85rem;
  gap: 0;
}
.nav-link.collapsed:hover {
  transform: scale(1.1);
}

.custom-scrollbar::-webkit-scrollbar { width: 4px; }
.custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(255, 255, 255, 0.05); border-radius: 10px; }

.page-enter-active, .page-leave-active { transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); }
.page-enter-from { opacity: 0; transform: translateY(10px); }
.page-leave-to { opacity: 0; transform: translateY(-10px); }

.animate-fade-in { animation: fadeIn 0.3s ease-out; }
@keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }

/* Tooltip Simulation via CSS if needed, or use a library */
[v-tooltip]:hover::after {
  content: attr(v-tooltip);
  position: absolute;
  right: 110%;
  top: 50%;
  transform: translateY(-50%);
  background: #0f172a;
  color: white;
  padding: 0.5rem 0.8rem;
  border-radius: 0.5rem;
  font-size: 10px;
  font-weight: 800;
  text-transform: uppercase;
  white-space: nowrap;
  border: 1px solid rgba(255,255,255,0.1);
  box-shadow: 0 10px 20px rgba(0,0,0,0.4);
  pointer-events: none;
  z-index: 100;
}
</style>
