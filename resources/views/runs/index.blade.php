@extends('layouts.app')

@section('content')
<section class="overflow-x-auto rounded-xl bg-white p-6 shadow">
    <h2 class="mb-4 text-lg font-bold">سجل المهام</h2>
    <table class="w-full text-right text-sm">
        <thead class="border-b text-slate-500">
            <tr><th class="p-2">الملف</th><th class="p-2">العملية</th><th class="p-2">التاريخ</th><th class="p-2">الحالة</th><th class="p-2">النتيجة</th></tr>
        </thead>
        <tbody>
            @forelse ($runs as $run)
                <tr class="border-b last:border-0">
                    <td class="p-2" dir="ltr">{{ $run->dataset->name }}</td>
                    <td class="p-2">فحص البيانات</td>
                    <td class="p-2">{{ $run->created_at->format('Y-m-d H:i') }}</td>
                    <td class="p-2">@include('runs.status', ['status' => $run->status])</td>
                    <td class="p-2"><a href="{{ route('runs.show', $run) }}" class="text-orange-600">عرض</a></td>
                </tr>
            @empty
                <tr><td colspan="5" class="p-4 text-center text-slate-500">لا يوجد مهام بعد.</td></tr>
            @endforelse
        </tbody>
    </table>
</section>
@endsection