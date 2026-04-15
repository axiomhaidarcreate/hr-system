<x-layouts.app>
    
    <!-- Page Header & Actions -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div>
            <div class="mb-2 text-sm text-slate-500">
                <a href="#" class="hover:text-primary transition">الرئيسية</a> / 
                <span class="text-slate-800 font-bold">كشوف الرواتب الشهرية</span>
            </div>
            <h2 class="text-2xl font-bold text-slate-800 mt-2">معالجة الرواتب</h2>
        </div>
        <div class="flex items-center gap-3 self-start md:self-auto">
            <button class="bg-white hover:bg-slate-50 text-slate-700 px-4 py-2.5 rounded-xl font-semibold border border-slate-200 shadow-sm flex items-center gap-2 transition-colors text-sm">
                تصدير PDF
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" /></svg>
            </button>
            <form action="{{ route('payroll.process') }}" method="POST">
                @csrf
                <input type="hidden" name="month" value="{{ $periodMonth }}">
                <input type="hidden" name="year" value="{{ $periodYear }}">
                <input type="hidden" name="employee_id" value="all">
                <button type="submit" class="bg-primary hover:bg-primary-dark text-white px-5 py-2.5 rounded-xl font-medium flex items-center gap-2 transition-colors shadow-sm text-sm" onclick="return confirm('هل أنت متأكد من معالجة جميع الرواتب المتبقية تلقائياً بناءً على إعدادات الخصم وقروض الموظفين؟')">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    معالجة الكل تلقائياً
                </button>
            </form>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-6 mb-8">
        
        <!-- Total Salaries (Primary Dark) -->
        <div class="bg-primary rounded-2xl p-6 shadow-sm border border-primary-dark flex flex-col justify-between h-36">
            <div class="flex justify-between items-start mb-2 w-full">
                <div class="bg-white/10 px-2 py-0.5 rounded text-[10px] text-white font-medium">الشهر الحالي</div>
                <div class="w-10 h-10 rounded-xl bg-white/20 flex items-center justify-center text-white">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z" /></svg>
                </div>
            </div>
            <div class="text-center w-full">
                <h3 class="text-xs font-medium text-white/80 mb-1">إجمالي الرواتب</h3>
                <div class="text-2xl font-bold text-white flex justify-center items-baseline gap-1" dir="ltr">
                    <span class="text-xs text-white/80">ر.س</span> {{ number_format($totalSalaries, 2) }}
                </div>
            </div>
        </div>

        <!-- Total Deductions -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 flex flex-col justify-between items-center text-center h-36">
            <div class="w-10 h-10 rounded-xl bg-orange-50 flex items-center justify-center text-orange-500 mb-2">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z" /></svg>
            </div>
            <h3 class="text-xs font-medium text-slate-500 mb-0.5">إجمالي الاستقطاعات</h3>
            <div class="text-xl font-bold text-slate-800 mb-1 flex justify-center items-baseline gap-1" dir="ltr">
                <span class="text-xs text-slate-400">ر.س</span> {{ number_format($totalDeductions, 2) }}
            </div>
        </div>

        <!-- Processed Employees -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 flex flex-col justify-between items-center text-center h-36">
            <div class="w-10 h-10 rounded-xl bg-indigo-50 flex items-center justify-center text-indigo-500 mb-2">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" /></svg>
            </div>
            <h3 class="text-xs font-medium text-slate-500 mb-0.5">موظفين تمت تسويتهم</h3>
            <div class="text-2xl font-bold text-slate-800 mb-1" dir="ltr">{{ $processedCount }} / {{ $totalEmployees }}</div>
        </div>

        <!-- Pending (Brown/Orange Dark) -->
        <div class="bg-amber-800 rounded-2xl p-6 shadow-sm border border-amber-900 flex flex-col justify-between text-center relative overflow-hidden h-36">
            <div class="flex justify-center w-full mb-2">
                <div class="w-10 h-10 rounded-xl bg-white/20 flex items-center justify-center text-white">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                </div>
            </div>
            <div class="z-10 text-center w-full">
                <h3 class="text-xs font-medium text-white/80 mb-1">طلبات معلقة</h3>
                <div class="text-3xl font-bold text-white mb-1">{{ $pendingCount }}</div>
            </div>
        </div>
    </div>

    <!-- Payroll Table Section -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden mb-8">
        
        <!-- Toolbar -->
        <div class="p-6 border-b border-slate-100 flex flex-col sm:flex-row justify-between items-center bg-white gap-4">
            <div class="flex items-center gap-3">
                <h3 class="font-bold text-slate-800 text-lg">كشف شهر أكتوبر 2024</h3>
                <span class="bg-teal-50 text-emerald-600 text-[10px] font-bold px-2 py-0.5 rounded-md border border-emerald-100">قيد المراجعة</span>
            </div>
            
            <div class="flex flex-wrap items-center gap-2 mt-4 sm:mt-0">
                <a href="{{ route('payroll.index', ['month' => $periodMonth, 'year' => $periodYear, 'status' => 'all']) }}" class="{{ $statusFilter === 'all' ? 'bg-slate-50 text-slate-600 font-bold border-slate-200 shadow-sm' : 'text-slate-500 hover:text-slate-800' }} border border-transparent px-4 py-2 rounded-lg text-sm transition-colors">الكل</a>
                <a href="{{ route('payroll.index', ['month' => $periodMonth, 'year' => $periodYear, 'status' => 'paid']) }}" class="{{ $statusFilter === 'paid' ? 'bg-slate-50 text-slate-600 font-bold border-slate-200 shadow-sm' : 'text-slate-500 hover:text-slate-800' }} border border-transparent px-4 py-2 rounded-lg text-sm transition-colors">المدفوعة</a>
                <a href="{{ route('payroll.index', ['month' => $periodMonth, 'year' => $periodYear, 'status' => 'pending']) }}" class="{{ $statusFilter === 'pending' ? 'bg-slate-50 text-slate-600 font-bold border-slate-200 shadow-sm' : 'text-slate-500 hover:text-slate-800' }} border border-transparent px-4 py-2 rounded-lg text-sm transition-colors">المعلقة</a>
                <div class="hidden sm:block w-px h-6 bg-slate-200 mx-2"></div>
                <!-- additional buttons... -->
            </div>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-right text-slate-500 font-sans">
                <thead class="text-xs text-slate-400 bg-white border-b border-slate-100">
                    <tr>
                        <th scope="col" class="px-6 py-4 font-bold">اسم الموظف</th>
                        <th scope="col" class="px-6 py-4 font-bold text-center">الراتب الأساسي</th>
                        <th scope="col" class="px-6 py-4 font-bold text-center">الاستقطاعات</th>
                        <th scope="col" class="px-6 py-4 font-bold text-center">القروض</th>
                        <th scope="col" class="px-6 py-4 font-bold text-center">صافي الراتب</th>
                        <th scope="col" class="px-6 py-4 font-bold text-center">الحالة</th>
                        <th scope="col" class="px-6 py-4 font-bold text-center">الإجراءات</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($employeesList as $emp)
                    @php $payroll = $emp->payrolls->first(); @endphp
                    <tr class="bg-white hover:bg-slate-50 transition whitespace-nowrap">
                        <td class="px-6 py-4 flex items-center gap-3">
                            <img class="w-8 h-8 rounded-full object-cover" src="{{ $emp->avatar_url ?: 'https://ui-avatars.com/api/?name='.urlencode($emp->full_name_ar ?? $emp->full_name ?? '').'&background=random' }}" alt="Avatar">
                            <div class="text-left" style="direction: ltr;">
                                <div class="text-sm font-bold text-slate-800 text-right" style="direction: rtl;">{{ $emp->full_name_ar ?? 'موظف غير متوفر' }}</div>
                                <div class="font-normal text-slate-400 text-[10px] text-right" style="direction: rtl;">{{ $emp->department->name_ar ?? 'بدون قسم' }}</div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-center text-slate-700 font-medium" dir="ltr"><span class="text-[10px] text-slate-400">ر.س</span> {{ number_format($emp->base_salary, 2) }}</td>
                        
                        @if($payroll)
                            <td class="px-6 py-4 text-center text-red-500 font-medium" dir="ltr">-{{ number_format($payroll->absent_deduction, 2) }}</td>
                            <td class="px-6 py-4 text-center text-orange-500 font-medium" dir="ltr">-{{ number_format($payroll->other_deductions, 2) }}</td>
                            <td class="px-6 py-4 text-center font-bold text-slate-800" dir="ltr"><span class="text-[10px] text-slate-400 font-normal">ر.س</span> {{ number_format($payroll->net_salary, 2) }}</td>
                            <td class="px-6 py-4 text-center">
                                @if($payroll->status === 'paid')
                                    <span class="bg-primary text-white text-[10px] font-bold px-3 py-1 rounded-full w-16 inline-block text-center shadow-sm">مدفوع</span>
                                @else
                                    <span class="bg-amber-400 text-slate-900 text-[10px] font-bold px-3 py-1 rounded-full w-16 inline-block text-center shadow-sm">معلق</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($payroll->status === 'paid')
                                    <button class="text-slate-400 hover:text-primary transition" title="مسير مدفوع - لا يمكن تعديله"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5 inline-block"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.75a.75.75 0 110-1.5.75.75 0 010 1.5zM12 12.75a.75.75 0 110-1.5.75.75 0 010 1.5zM12 18.75a.75.75 0 110-1.5.75.75 0 010 1.5z" /></svg></button>
                                @else
                                    <div class="relative group" x-data="{ open: false }" @click.away="open = false">
                                        <button @click="open = !open" class="text-slate-400 hover:text-primary transition p-1 rounded-full hover:bg-slate-50"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.75a.75.75 0 110-1.5.75.75 0 010 1.5zM12 12.75a.75.75 0 110-1.5.75.75 0 010 1.5zM12 18.75a.75.75 0 110-1.5.75.75 0 010 1.5z" /></svg></button>
                                        <div x-show="open" class="absolute left-0 mt-2 w-48 bg-white rounded-xl shadow-lg border border-slate-100 py-1 z-10 hidden group-hover:block">
                                            <form action="{{ route('payroll.markAsPaid', $payroll) }}" method="POST">
                                                @csrf @method('PATCH')
                                                <button type="submit" class="w-full text-right px-4 py-2 text-sm text-emerald-600 hover:bg-emerald-50 transition font-bold" onclick="return confirm('تأكيد صرف الراتب؟')">صرف الراتب</button>
                                            </form>
                                        </div>
                                    </div>
                                @endif
                            </td>
                        @else
                            <td class="px-6 py-4 text-center text-slate-300 font-medium">-</td>
                            <td class="px-6 py-4 text-center text-slate-300 font-medium">-</td>
                            <td class="px-6 py-4 text-center font-bold text-slate-300">-</td>
                            <td class="px-6 py-4 text-center">
                                <span class="bg-slate-100 text-slate-500 text-[10px] font-bold px-3 py-1 rounded-full inline-block text-center shadow-sm">بحاجة للمعالجة</span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <form action="{{ route('payroll.process') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="month" value="{{ $periodMonth }}">
                                    <input type="hidden" name="year" value="{{ $periodYear }}">
                                    <input type="hidden" name="employee_id" value="{{ $emp->id }}">
                                    <button type="submit" class="bg-indigo-50 border border-indigo-100 text-indigo-600 hover:bg-indigo-600 hover:text-white px-3 py-1.5 rounded-lg text-xs font-bold transition shadow-sm" onclick="return confirm('هل أنت متأكد من معالجة وتوليد مسير راتب هذا الموظف آلياً بخصوماته وسلفه؟')">
                                        معالجة الراتب
                                    </button>
                                </form>
                            </td>
                        @endif
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-slate-500">لا يوجد موظفين متوفرين.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="p-6 border-t border-slate-100 flex flex-col sm:flex-row justify-between items-center bg-white gap-4" dir="ltr">
            {{ $employeesList->links() }}
        </div>
    </div>
</x-layouts.app>
