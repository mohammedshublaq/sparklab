@extends('layouts.app')

@section('content')
<form action="{{ route('datasets.store') }}" method="POST" enctype="multipart/form-data" class="mb-8 rounded-2xl bg-white p-6 text-center">
    @csrf

    <label class="block cursor-pointer rounded-xl bg-teal-50 p-8 hover:bg-teal-100">
        <span class="block text-3xl">📄</span>
        <span id="file-name" class="mt-2 block font-bold text-teal-900">اضغط هنا واختر ملف</span>
        <span class="block text-sm text-stone-500">CSV أو JSON أو Parquet</span>
        <input type="file" name="file" accept=".csv,.json,.parquet" required class="sr-only"
               onchange="document.getElementById('file-name').textContent = this.files[0]?.name || 'اضغط هون واختر ملف'">
    </label>

    <button class="mt-4 rounded-full bg-teal-800 px-8 py-2 text-white hover:bg-teal-900">ارفع الملف</button>
</form>

<h2 class="mb-3 font-bold">ملفاتي</h2>

@forelse ($datasets as $dataset)
    <div class="mb-2 flex items-center justify-between rounded-xl bg-white p-4">
        <div>
            <p class="font-bold" dir="ltr">{{ $dataset->name }}</p>
            <p class="text-xs text-stone-500">
                {{ strtoupper($dataset->format) }} · {{ number_format($dataset->size / 1048576, 2) }} MB · {{ $dataset->created_at->format('d/m/Y') }}
            </p>
        </div>

        <form action="{{ route('runs.store', $dataset) }}" method="POST">
            @csrf
            <button class="rounded-full bg-teal-50 px-4 py-1 text-sm text-teal-800 hover:bg-teal-100">ابدأ الفحص</button>
        </form>
    </div>
@empty
    <p class="text-stone-500">لسه ما رفعت أي ملف.</p>
@endforelse
@endsection