@extends('layouts.app')

@if (! $run->isFinished())
    @push('head')
        <meta http-equiv="refresh" content="10">
    @endpush
@endif

@section('content')
<section class="rounded-xl bg-white p-6 shadow">
    <div class="flex items-center justify-between">
        <h2 class="text-lg font-bold" dir="ltr">{{ $run->dataset->name }}</h2>
        @include('runs.status', ['status' => $run->status])
    </div>
    <p class="mt-2 text-xs text-slate-500" dir="ltr">Job: {{ $run->id }} | Step: {{ $run->step_id ?? '-' }}</p>

    @unless ($ok)
        <p class="mt-3 text-amber-600">تعذر تحديث الحالة حاليًا، سنحاول مرة أخرى.</p>
    @endunless

    @if ($run->status === 'Failed')
        <p class="mt-3 text-red-700">{{ $run->error }}</p>
    @endif
</section>

@if ($run->result)
    @php($r = $run->result)
    <div class="grid gap-4 sm:grid-cols-3">
        <div class="rounded-xl bg-white p-4 shadow"><p class="text-slate-500">عدد الصفوف</p><p class="text-2xl font-bold">{{ number_format($r['rows']) }}</p></div>
        <div class="rounded-xl bg-white p-4 shadow"><p class="text-slate-500">عدد الأعمدة</p><p class="text-2xl font-bold">{{ $r['columns_count'] }}</p></div>
        <div class="rounded-xl bg-white p-4 shadow"><p class="text-slate-500">زمن الفحص (ثانية)</p><p class="text-2xl font-bold">{{ $r['seconds'] ?? '-' }}</p></div>
    </div>

    @if (! empty($r['trip_distance']))
        <div class="rounded-xl bg-white p-4 shadow">
            أقل مسافة: <b>{{ $r['trip_distance']['min'] }}</b> | أكبر مسافة: <b>{{ $r['trip_distance']['max'] }}</b>
        </div>
    @endif

    <section class="overflow-x-auto rounded-xl bg-white p-6 shadow">
        <table class="w-full text-right text-sm">
            <thead class="border-b text-slate-500">
                <tr><th class="p-2">العمود</th><th class="p-2">النوع</th><th class="p-2">القيم الناقصة</th><th class="p-2">النسبة</th></tr>
            </thead>
            <tbody>
                @foreach ($r['columns'] as $column)
                    <tr class="border-b last:border-0">
                        <td class="p-2" dir="ltr">{{ $column['name'] }}</td>
                        <td class="p-2" dir="ltr">{{ $column['type'] }}</td>
                        <td class="p-2">{{ number_format($column['nulls']) }}</td>
                        <td class="p-2">{{ $column['null_percent'] }}%</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </section>

    <a href="{{ route('runs.download', $run) }}" class="inline-block rounded-lg bg-slate-900 px-6 py-2 font-bold text-white">تنزيل النتيجة JSON</a>
@endif
@endsection