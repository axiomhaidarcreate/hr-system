<x-layouts.app>
    <!-- Page Header & Actions -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">لوحة القيادة العامة</h2>
            <p class="text-slate-500 mt-1">مرحباً بك مجدداً، إليك ملخص أداء المؤسسة اليوم</p>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-6 mb-8">
        <!-- Card 1 -->
        <x-stat-card title="إجمالي الموظفين" value="{{ number_format($totalEmployees) }}" trend="{{ $totalEmployees > 0 ? '100%+' : '0' }}" trendType="up" iconBg="bg-primary-light" iconColor="text-primary">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" /></svg>
        </x-stat-card>

        <!-- Card 2 -->
        <x-stat-card title="الحضور اليوم" value="{{ number_format($todayAttendanceRatio) }}%" subValue="مباشر" iconBg="bg-indigo-100" iconColor="text-indigo-600">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5m-9-6h.008v.008H12v-.008zM12 15h.008v.008H12V15zm0 2.25h.008v.008H12v-.008zM9.75 15h.008v.008H9.75V15zm0 2.25h.008v.008H9.75v-.008zM7.5 15h.008v.008H7.5V15zm0 2.25h.008v.008H7.5v-.008zm6.75-4.5h.008v.008h-.008v-.008zm0 2.25h.008v.008h-.008V15zm0 2.25h.008v.008h-.008v-.008zm2.25-4.5h.008v.008H16.5v-.008zm0 2.25h.008v.008H16.5V15z" /></svg>
        </x-stat-card>

        <!-- Card 3 -->
        <x-stat-card title="إجمالي الرواتب هذا الشهر" value="{{ number_format($totalPayroll) }}" subValue="ر.س" bgColor="bg-primary" textColor="text-white" iconBg="bg-primary-dark" iconColor="text-white">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z" /></svg>
        </x-stat-card>

        <!-- Card 4 -->
        <x-stat-card title="إجمالي الاستقطاعات" value="{{ number_format($totalDeductions) }}" subValue="ر.س" trend="0" trendType="down" iconBg="bg-orange-100" iconColor="text-orange-500">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6L9 12.75l4.286-4.286a11.948 11.948 0 014.306 6.43l.776 2.898m0 0l3.182-5.511m-3.182 5.51l-5.511-3.181" /></svg>
        </x-stat-card>
    </div>

    <!-- Charts Area -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 lg:gap-6 mb-8">
        <div class="lg:col-span-2 bg-white rounded-2xl p-6 shadow-sm border border-slate-100 h-[350px]">
            <div class="flex justify-between items-center mb-6">
                <h3 class="font-bold text-slate-800 text-lg">اتجاه الحضور</h3>
                <span class="text-xs bg-slate-100 text-slate-600 px-3 py-1 rounded-full">آخر 30 يوم</span>
            </div>
            <div class="relative h-64 w-full">
                <canvas id="attendanceChart"></canvas>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 h-[350px] flex flex-col">
            <div class="flex justify-between items-center mb-6">
                <h3 class="font-bold text-slate-800 text-lg">توزيع الرواتب</h3>
            </div>
            <div class="flex-1 flex flex-col gap-6 justify-center">
                <div class="flex items-center gap-4">
                    <div class="w-16 text-left text-sm font-medium text-slate-600">35%</div>
                    <div class="flex-1 h-2.5 bg-slate-100 rounded-full overflow-hidden">
                        <div class="h-full bg-primary w-[35%] rounded-full"></div>
                    </div>
                    <div class="w-24 text-sm font-semibold text-slate-800">الإدارة العليا</div>
                </div>
                <div class="flex items-center gap-4">
                    <div class="w-16 text-left text-sm font-medium text-slate-600">45%</div>
                    <div class="flex-1 h-2.5 bg-slate-100 rounded-full overflow-hidden">
                        <div class="h-full bg-indigo-500 w-[45%] rounded-full"></div>
                    </div>
                    <div class="w-24 text-sm font-semibold text-slate-800">قسم التقنية</div>
                </div>
                <div class="flex items-center gap-4">
                    <div class="w-16 text-left text-sm font-medium text-slate-600">20%</div>
                    <div class="flex-1 h-2.5 bg-slate-100 rounded-full overflow-hidden">
                        <div class="h-full bg-orange-400 w-[20%] rounded-full"></div>
                    </div>
                    <div class="w-24 text-sm font-semibold text-slate-800">قسم المبيعات</div>
                </div>
            </div>
            <p class="text-xs text-slate-400 text-center mt-4">بناءً على التقارير المالية المعتمدة للربع الحالي من السنة المالية.</p>
        </div>
    </div>

    <!-- Recent Activities -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="p-6 border-b border-slate-100 flex justify-between items-center">
            <div>
                <h3 class="font-bold text-slate-800 text-lg">الأنشطة الأخيرة</h3>
                <p class="text-sm text-slate-500">تحديثات النظام الفورية وحركات المستخدمين</p>
            </div>
        </div>
        <div class="divide-y divide-slate-100">
            @forelse($recentActivities as $activity)
            <div class="p-6 flex gap-4 items-start hover:bg-slate-50 transition-colors">
                <div class="w-12 h-12 bg-primary-light text-primary rounded-xl flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zM4 19.235v-.11a6.375 6.375 0 0112.66-1.548c0 .614-.099 1.212-.253 1.777Z" /></svg>
                </div>
                <div class="flex-1">
                    <h4 class="font-bold text-slate-800">{{ $activity['title'] }}</h4>
                    <p class="text-slate-500 text-sm mt-1">{{ $activity['description'] }}</p>
                </div>
                <div class="text-left text-xs bg-slate-50 p-2 rounded-lg text-slate-500 font-medium w-20 shrink-0">
                    <p dir="ltr" class="text-slate-700 mt-0.5 text-center">{{ $activity['time'] }}</p>
                </div>
            </div>
            @empty
            <div class="p-6 text-center text-slate-500">
                لا توجد أنشطة أخيرة
            </div>
            @endforelse
        </div>
        <div class="p-4 border-t border-slate-100 text-center bg-slate-50/50">
            <button class="text-primary font-semibold text-sm hover:text-primary-dark transition-colors">عرض جميع الأنشطة</button>
        </div>
    </div>

    <!-- Chart Setup Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('attendanceChart').getContext('2d');
            const gradient = ctx.createLinearGradient(0, 0, 0, 300);
            gradient.addColorStop(0, 'rgba(17, 94, 89, 0.2)');
            gradient.addColorStop(1, 'rgba(17, 94, 89, 0)');

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: ['الأسبوع 1', 'الأسبوع 2', 'الأسبوع 3', 'الأسبوع 4'],
                    datasets: [{
                        label: 'الحضور المباشر (%)',
                        data: [75, 82, 95, 98],
                        borderColor: '#115e59',
                        backgroundColor: gradient,
                        borderWidth: 3,
                        pointBackgroundColor: '#ffffff',
                        pointBorderColor: '#115e59',
                        pointBorderWidth: 2,
                        pointRadius: 5,
                        pointHoverRadius: 7,
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { display: false, min: 60, max: 100 },
                        x: { grid: { display: false, drawBorder: false }, ticks: { font: { family: "'Cairo', sans-serif" }, color: '#94a3b8' } }
                    }
                }
            });
        });
    </script>
</x-layouts.app>
