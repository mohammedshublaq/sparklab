@extends('layouts.app')

@section('content')
<div class="rounded-2xl bg-white p-8 text-center">
    <h2 class="text-2xl font-bold text-teal-900">SparkLab</h2>
    <p class="mt-2 text-stone-600">ارفع ملف البيانات، وشغّل الفحص، وشوف النتيجة.</p>
    <a href="{{ route('datasets.index') }}" class="mt-5 inline-block rounded-full bg-teal-800 px-8 py-2 text-white">ابدأ برفع ملف</a>
</div>
@endsection