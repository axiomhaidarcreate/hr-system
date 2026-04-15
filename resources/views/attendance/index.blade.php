<x-layouts.app>
    
    <!-- Top Breadcrumb / Title -->
    <div class="mb-2 text-sm text-slate-500 flex justify-between items-end">
        <div>
            <a href="#" class="hover:text-primary transition">الرئيسية</a> / 
            <span class="text-slate-800 font-bold">سجل الحضور اليومي</span>
            <h2 class="text-2xl font-bold text-slate-800 mt-2">متابعة الحضور</h2>
        </div>
        
        <!-- Filter Toolbar -->
        <div class="flex items-end gap-3 hidden md:flex">
            <div>
                <label class="block text-xs font-bold text-slate-500 mb-1">اسم الموظف</label>
                <select class="bg-white border border-slate-200 text-slate-700 text-sm rounded-xl focus:ring-primary focus:border-primary block w-40 p-2.5 shadow-sm">
                    <option>الكل</option>
                    <option>سارة أحمد</option>
                    <option>محمد خالد</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-500 mb-1">التاريخ</label>
                <div class="relative">
                    <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-slate-400">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" /></svg>
                    </div>
                    <input type="text" placeholder="mm/dd/yyyy" class="bg-white border border-slate-200 text-slate-700 text-sm rounded-xl focus:ring-primary focus:border-primary block w-36 pr-9 p-2.5 shadow-sm" style="direction: ltr;">
                </div>
            </div>
            <button class="bg-primary hover:bg-primary-dark text-white px-5 py-2.5 rounded-xl font-medium flex items-center gap-2 transition-colors shadow-sm h-11">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3c2.755 0 5.455.232 8.083.678.533.09.917.556.917 1.096v1.044a2.25 2.25 0 01-.659 1.591l-5.432 5.432a2.25 2.25 0 00-.659 1.591v2.927a2.25 2.25 0 01-1.244 2.013L9.75 21v-6.568a2.25 2.25 0 00-.659-1.591L3.659 7.409A2.25 2.25 0 013 5.818V4.774c0-.54.384-1.006.917-1.096A48.32 48.32 0 0112 3z" /></svg>
                تطبيق التصفية
            </button>
        </div>
    </div>
    
    <!-- Mobile Filter Toolbar -->
    <div class="flex flex-col gap-3 md:hidden mb-6">
        <!-- Add mobile inputs if necessary, omitted for brevity to match desktop main view -->
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 lg:gap-6 mb-8 mt-6">
        
        <!-- Adherence Rate (Primary Solid) -->
        <div class="bg-primary rounded-2xl p-6 shadow-sm border border-primary-dark flex flex-col justify-between relative overflow-hidden h-36">
            <div class="flex justify-between items-start z-10 w-full mb-2">
                <div class="w-10 h-10 rounded-xl bg-white/20 flex items-center justify-center text-white">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </div>
            </div>
            <div class="z-10 text-center w-full">
                <h3 class="text-xs font-medium text-white/80 mb-1">نسبة الالتزام</h3>
                <div class="text-3xl font-bold text-white">{{ $adherenceRate }}%</div>
            </div>
        </div>

        <!-- Absents (Red border/accent) -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border-r-4 border-red-500 border-y border-l border-slate-100 flex justify-between flex-col h-36 text-center">
             <div class="flex justify-between w-full items-start px-2">
                 <div class="text-red-500 text-[10px] font-bold"></div>
                 <div class="w-10 h-10 rounded-xl bg-red-50 flex items-center justify-center text-red-500 relative right-[-10px]">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M22 10.5h-6m-2.25-4.125a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zM4 19.235v-.11a6.375 6.375 0 0112.66-1.548c0 .614-.099 1.212-.253 1.777Z" /><line x1="4" y1="4" x2="20" y2="20" stroke="currentColor" stroke-width="1.5"/></svg>
                </div>
             </div>
             <div>
                <h3 class="text-xs font-medium text-slate-500 mb-0.5">الغياب</h3>
                <div class="text-3xl font-bold text-slate-800">{{ $absentCount }}</div>
             </div>
        </div>

        <!-- Late (Indigo accent) -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 flex justify-between flex-col h-36 text-center">
            <div class="flex justify-between w-full items-start px-2">
                 <div class="text-indigo-500 text-[10px] font-bold">موظفين</div>
                 <div class="w-10 h-10 rounded-xl bg-indigo-50 flex items-center justify-center text-indigo-500 relative right-[-10px]">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </div>
             </div>
             <div>
                <h3 class="text-xs font-medium text-slate-500 mb-0.5">المتأخرون</h3>
                <div class="text-3xl font-bold text-slate-800">{{ sprintf('%02d', $lateCount) }}</div>
             </div>
        </div>

        <!-- Total Present -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 flex justify-between flex-col h-36 text-center">
             <div class="flex justify-between w-full items-start px-2">
                 <div class="text-slate-400 text-[10px] font-bold">اليوم</div>
                 <div class="w-10 h-10 rounded-xl bg-slate-100 flex items-center justify-center text-slate-600 relative right-[-10px]">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" /></svg>
                </div>
             </div>
             <div>
                <h3 class="text-xs font-medium text-slate-500 mb-0.5">إجمالي الحضور</h3>
                <div class="text-3xl font-bold text-slate-800">{{ $presentCount }}</div>
             </div>
        </div>

    </div>

    <!-- Attendance Table Section -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden mb-8">
        
        <!-- Table Header Toolbar -->
        <div class="p-6 border-b border-slate-100 flex justify-between items-center bg-white">
            <h3 class="font-bold text-slate-800 text-lg">سجل الحضور اليومي - 24 مايو 2024</h3>
            <button class="text-slate-600 hover:text-slate-800 text-sm font-semibold flex items-center gap-2 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" /></svg>
                تصدير التقرير
            </button>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-right text-slate-500">
                <thead class="text-xs text-slate-500 bg-white border-b border-slate-100">
                    <tr>
                        <th scope="col" class="px-6 py-4 font-bold">الموظف</th>
                        <th scope="col" class="px-6 py-4 font-bold">التاريخ</th>
                        <th scope="col" class="px-6 py-4 font-bold">تسجيل الدخول</th>
                        <th scope="col" class="px-6 py-4 font-bold">تسجيل الخروج</th>
                        <th scope="col" class="px-6 py-4 font-bold text-center">الحالة</th>
                        <th scope="col" class="px-6 py-4 font-bold">الإجراءات</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($attendances as $attendance)
                    <tr class="bg-white hover:bg-slate-50 transition whitespace-nowrap">
                        <td class="px-6 py-4 flex items-center gap-3">
                            <img class="w-10 h-10 rounded-full object-cover" src="https://ui-avatars.com/api/?name={{ urlencode($attendance->employee->full_name ?? '') }}&background=random" alt="Avatar">
                            <div class="text-left" style="direction: ltr;">
                                <div class="text-sm font-bold text-slate-800 text-right" style="direction: rtl;">{{ $attendance->employee->full_name_ar ?? 'موظف محذوف' }}</div>
                                <div class="font-normal text-slate-500 text-xs text-right" style="direction: rtl;">{{ $attendance->employee->department->name_ar ?? 'غير محدد' }}</div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-slate-600 font-medium">{{ \Carbon\Carbon::parse($attendance->date)->format('d M Y') }}</td>
                        <td class="px-6 py-4 font-bold text-slate-800" dir="ltr">{{ $attendance->check_in_time ? \Carbon\Carbon::parse($attendance->check_in_time)->format('h:i A') : '--:--' }}</td>
                        <td class="px-6 py-4 font-bold text-slate-800" dir="ltr">{{ $attendance->check_out_time ? \Carbon\Carbon::parse($attendance->check_out_time)->format('h:i A') : '--:--' }}</td>
                        <td class="px-6 py-4 text-center">
                            @if($attendance->status === 'present')
                                <span class="inline-flex items-center gap-1.5 bg-emerald-50 text-emerald-600 px-3 py-1 rounded-full text-xs font-bold w-20 justify-center">حاضر</span>
                            @elseif($attendance->status === 'late')
                                <span class="inline-flex items-center gap-1.5 bg-orange-50 text-orange-600 px-3 py-1 rounded-full text-xs font-bold w-20 justify-center">متأخر</span>
                            @else
                                <span class="inline-flex items-center gap-1.5 bg-red-50 text-red-500 px-3 py-1 rounded-full text-xs font-bold w-20 justify-center">غائب</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <button class="text-slate-500 hover:text-primary transition flex items-center gap-1 text-xs font-semibold">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-4 h-4"><path d="M5.433 13.917l1.262-3.155A4 4 0 017.58 9.42l6.92-6.918a2.121 2.121 0 013 3l-6.92 6.918c-.383.383-.84.685-1.343.886l-3.154 1.262a.5.5 0 01-.65-.65z" /><path d="M3.5 5.75c0-.69.56-1.25 1.25-1.25H10A.75.75 0 0010 3H4.75A2.75 2.75 0 002 5.75v9.5A2.75 2.75 0 004.75 18h9.5A2.75 2.75 0 0017 15.25V10a.75.75 0 00-1.5 0v5.25c0 .69-.56 1.25-1.25 1.25h-9.5c-.69 0-1.25-.56-1.25-1.25v-9.5z" /></svg>
                                تعديل يدوي
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-slate-500">لا يوجد سجلات حضور لهذا اليوم.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="p-6 border-t border-slate-100 flex flex-col sm:flex-row justify-between items-center gap-4 bg-white" dir="ltr">
            {{ $attendances->links() }}
        </div>
    </div>
</x-layouts.app>
