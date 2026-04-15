<x-layouts.app>
    
    <!-- Page Header & Actions -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">الطلبات والاعتمادات</h2>
            <p class="text-slate-500 mt-1">إدارة ومراجعة كافة طلبات الموظفين المعلقة والسابقة.</p>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 lg:gap-6 mb-8">
        <!-- Pendings Card (Active Style) -->
        <div class="bg-primary rounded-2xl p-6 shadow-sm border border-primary-dark flex flex-col justify-between relative overflow-hidden transition-all h-36">
            <div class="absolute top-0 right-0 bg-white/10 px-3 py-1 rounded-bl-xl text-xs text-white/90">هذا الأسبوع</div>
            <div class="flex justify-between items-start z-10 w-full mb-2">
                <div class="w-10 h-10 rounded-xl bg-white/20 flex items-center justify-center text-white">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 12a.75.75 0 11-1.5 0 .75.75 0 011.5 0zM12.75 12a.75.75 0 11-1.5 0 .75.75 0 011.5 0zM18.75 12a.75.75 0 11-1.5 0 .75.75 0 011.5 0z" /></svg>
                </div>
            </div>
            <div class="z-10 text-center w-full">
                <h3 class="text-xs font-medium text-white/80 mb-1">الطلبات المعلقة</h3>
                <div class="text-3xl font-bold text-white mb-1">{{ $pendingCount }}</div>
            </div>
        </div>

        <!-- Approved -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 flex flex-col justify-between items-center text-center h-36">
            <div class="w-10 h-10 rounded-xl bg-orange-50 flex items-center justify-center text-orange-600 mb-2">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 01-1.043 3.296 3.745 3.745 0 01-3.296 1.043A3.745 3.745 0 0112 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 01-3.296-1.043 3.745 3.745 0 01-1.043-3.296A3.745 3.745 0 013 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 011.043-3.296 3.746 3.746 0 013.296-1.043A3.746 3.746 0 0112 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 013.296 1.043 3.746 3.746 0 011.043 3.296A3.745 3.745 0 0121 12z" /></svg>
            </div>
            <h3 class="text-xs font-medium text-slate-500 mb-0.5">تمت الموافقة</h3>
            <div class="text-2xl font-bold text-slate-800 mb-1">{{ $approvedCount }}</div>
        </div>

        <!-- Denied -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 flex flex-col justify-between items-center text-center h-36">
            <div class="w-10 h-10 rounded-xl bg-red-50 flex items-center justify-center text-red-500 mb-2">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 9.75l4.5 4.5m0-4.5l-4.5 4.5M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
            </div>
            <h3 class="text-xs font-medium text-slate-500 mb-0.5">طلبات مرفوضة</h3>
            <div class="text-2xl font-bold text-red-500 mb-1">{{ $rejectedCount }}</div>
        </div>
    </div>

    <!-- Main Two-Column Content -->
    <div class="flex flex-col lg:flex-row gap-6 lg:gap-8">
        
        <!-- Right Column: Requests List -->
        <div class="flex-1 w-full order-2 lg:order-1">
            
            <!-- Tabs -->
            <div class="flex items-center gap-6 border-b border-slate-100 px-6 pt-4">
                <!-- Leaves Tab -->
                <a href="?type=leave" class="{{ $type === 'leave' || $type === 'all' ? 'text-primary border-b-2 border-primary font-bold' : 'text-slate-500 hover:text-slate-800 font-medium' }} pb-3 px-2 flex items-center gap-2 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 017.843 4.582M12 3a8.997 8.997 0 00-7.843 4.582m15.686 0A11.953 11.953 0 0112 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0121 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0112 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 013 12c0-1.605.42-3.113 1.157-4.418" /></svg>
                    الإجازات
                    <span class="{{ $type === 'leave' || $type === 'all' ? 'bg-primary/10 text-primary' : 'bg-slate-100 text-slate-500' }} text-xs px-2 py-0.5 rounded-md">{{ $leavesCount }}</span>
                </a>
                <!-- Loans Tab -->
                <a href="?type=loan" class="{{ $type === 'loan' ? 'text-primary border-b-2 border-primary font-bold' : 'text-slate-500 hover:text-slate-800 font-medium' }} pb-3 px-2 flex items-center gap-2 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z" /></svg>
                    القروض
                    <span class="{{ $type === 'loan' ? 'bg-primary/10 text-primary' : 'bg-slate-100 text-slate-500' }} text-xs px-2 py-0.5 rounded-md">{{ $loansCount }}</span>
                </a>
                <!-- Resignations Tab -->
                <a href="?type=resignation" class="{{ $type === 'resignation' ? 'text-primary border-b-2 border-primary font-bold' : 'text-slate-500 hover:text-slate-800 font-medium' }} pb-3 px-2 flex items-center gap-2 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75" /></svg>
                    الاستقالات
                    <span class="{{ $type === 'resignation' ? 'bg-primary/10 text-primary' : 'bg-slate-100 text-slate-500' }} text-xs px-2 py-0.5 rounded-md">{{ $resignationsCount }}</span>
                </a>
            </div>

            <!-- List Body -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                <table class="w-full text-sm text-right text-slate-500">
                    <thead class="text-xs text-slate-400 bg-slate-50/80">
                        <tr>
                            <th scope="col" class="px-6 py-4 font-semibold">الموظف</th>
                            <th scope="col" class="px-6 py-4 font-semibold">التاريخ</th>
                            <th scope="col" class="px-6 py-4 font-semibold">النوع</th>
                            <th scope="col" class="px-6 py-4 font-semibold">السبب</th>
                            <th scope="col" class="px-6 py-4 font-semibold ml-auto text-left">الإجراء</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($requests as $req)
                        <!-- Request (Active if selected) -->
                        <tr class="{{ isset($selectedRequest) && $selectedRequest->id === $req->id ? 'bg-teal-50/30 hover:bg-teal-50/50' : 'bg-white hover:bg-slate-50/50' }} transition cursor-pointer relative" onclick="window.location.href='?type={{ $type }}&selected={{$req->id}}'">
                            @if(isset($selectedRequest) && $selectedRequest->id === $req->id)
                            <td class="absolute right-0 top-0 bottom-0 w-1 bg-primary"></td>
                            @endif
                            <td class="px-6 py-4 flex items-center gap-3">
                                <img class="w-10 h-10 rounded-full object-cover" src="{{ $req->employee->avatar_url ?? 'https://ui-avatars.com/api/?name='.urlencode($req->employee->full_name_ar ?? $req->employee->full_name ?? '').'&background=random' }}" alt="Avatar">
                                <div class="text-left" style="direction: ltr;">
                                    <div class="text-base font-bold text-slate-800 text-right" style="direction: rtl;">{{ $req->employee->full_name_ar ?? 'غير متوفر' }}</div>
                                    <div class="font-normal text-slate-500 text-[11px] text-right" style="direction: rtl;">{{ $req->employee->department->name_ar ?? 'غير محدد' }}</div>
                                </div>
                            </td>
                            <td class="px-6 py-4 font-medium text-slate-600">{{ \Carbon\Carbon::parse($req->created_at)->format('d M Y') }}</td>
                            <td class="px-6 py-4">
                                <span class="bg-primary text-white text-[10px] font-bold px-2 py-1 rounded">{{ $req->leave_type ?? 'إجازة' }}</span>
                            </td>
                            <td class="px-6 py-4 text-slate-500 text-xs truncate max-w-[100px]">{{ $req->reason }}</td>
                            <td class="px-6 py-4">
                                @if($req->status === 'pending')
                                <div class="flex items-center justify-end gap-2">
                                    <form action="{{ route('requests.updateStatus', $req) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="rejected">
                                        <button type="submit" class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-400 hover:text-red-500 hover:bg-red-50 transition" title="رفض"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg></button>
                                    </form>
                                    <form action="{{ route('requests.updateStatus', $req) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="approved">
                                        <button type="submit" class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-400 hover:text-emerald-500 hover:bg-emerald-50 transition" title="موافقة"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg></button>
                                    </form>
                                </div>
                                @elseif($req->status === 'approved')
                                    <span class="text-xs font-bold text-emerald-500 px-2">معتمد</span>
                                @else
                                    <span class="text-xs font-bold text-red-500 px-2">مرفوض</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-slate-500">لا يوجد طلبات.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Left Column: Request Details Pane -->
        <div class="w-full lg:w-80 bg-slate-50 rounded-2xl border border-slate-200 p-6 order-1 lg:order-2 self-start flex-shrink-0">
            <h3 class="font-bold text-center text-lg text-slate-800 mb-6">تفاصيل الطلب</h3>
            
            @if(isset($selectedRequest))
            <div class="flex flex-col items-center mb-6">
                <!-- Using placeholder matching the screenshot -->
                <div class="w-20 h-20 bg-slate-200 rounded-2xl mb-3 overflow-hidden border-4 border-white shadow-sm flex items-center justify-center">
                    <img src="{{ $selectedRequest->employee->avatar_url ?? 'https://ui-avatars.com/api/?name='.urlencode($selectedRequest->employee->full_name_ar ?? $selectedRequest->employee->full_name ?? '').'&background=random' }}" class="w-full h-full object-cover">
                </div>
                <h4 class="font-bold text-slate-800 text-lg">{{ $selectedRequest->employee->full_name_ar ?? 'غير متوفر' }}</h4>
                <p class="text-sm text-slate-500">طلب {{ $selectedRequest->leave_type ?? 'إجازة' }}</p>
            </div>

            <!-- Dates Line -->
            <div class="bg-white rounded-xl p-4 shadow-sm border border-slate-100 flex items-center justify-between text-center mb-4">
                <div>
                    <div class="text-[10px] text-slate-400 font-bold mb-1">تاريخ البدء</div>
                    <div class="font-bold text-slate-800 text-sm">{{ \Carbon\Carbon::parse($selectedRequest->start_date)->format('d M') }}</div>
                </div>
                <div class="text-slate-300">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" /></svg>
                </div>
                <div>
                    <div class="text-[10px] text-slate-400 font-bold mb-1">الانتهاء</div>
                    <div class="font-bold text-slate-800 text-sm">{{ \Carbon\Carbon::parse($selectedRequest->end_date)->format('d M') }}</div>
                </div>
            </div>

            <!-- Balance -->
            <div class="bg-white rounded-xl p-4 shadow-sm border border-slate-100 flex items-center justify-between mb-4">
                <div class="text-xs text-slate-500 font-bold">المدة</div>
                <div class="text-sm font-bold text-slate-800">
                    {{ \Carbon\Carbon::parse($selectedRequest->start_date)->diffInDays(\Carbon\Carbon::parse($selectedRequest->end_date)) + 1 }} يوم
                </div>
            </div>

            <!-- Notes -->
            <div class="mb-8">
                <div class="text-xs text-slate-500 font-bold mb-2 text-right">الملاحظات</div>
                <div class="bg-white rounded-xl p-4 shadow-sm border border-slate-100 text-sm text-slate-600 leading-relaxed text-right">
                    "{{ $selectedRequest->reason }}"
                </div>
            </div>

            <!-- Footer Actions -->
            @if($selectedRequest->status === 'pending')
            <div class="flex gap-3">
                <form action="{{ route('requests.updateStatus', $selectedRequest) }}" method="POST" class="flex-1 inline">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="rejected">
                    <button type="submit" class="w-full bg-red-50 hover:bg-red-100 text-red-600 font-bold py-3 rounded-xl transition-colors text-sm">رفض الطلب</button>
                </form>
                
                <form action="{{ route('requests.updateStatus', $selectedRequest) }}" method="POST" class="flex-1 inline">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="approved">
                    <button type="submit" class="w-full bg-primary hover:bg-primary-dark text-white font-bold py-3 rounded-xl transition-colors shadow-sm text-sm">اعتماد</button>
                </form>
            </div>
            @endif
            
            @else
            <div class="text-center py-12 text-slate-500 text-sm">لم يتم تحديد طلب للمراجعة.</div>
            @endif
        </div>

    </div>
</x-layouts.app>
