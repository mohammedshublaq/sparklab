<?php

namespace App\Http\Controllers;

use App\Models\Dataset;
use App\Services\DatasetValidator;
use App\Services\S3Storage;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use InvalidArgumentException;
use Throwable;

class DatasetController extends Controller
{
    public function index()
    {
        return view('datasets.index', ['datasets' => Dataset::latest()->get()]);
    }

    public function store(Request $request, DatasetValidator $validator, S3Storage $storage)
    {
        // رفع الملفات الكبيرة على S3 بياخد أكتر من دقيقة
        set_time_limit(0);

        $request->validate(
            ['file' => ['required', 'file', 'max:' . config('sparklab.max_mb') * 1024]],
            [
                'file.required' => 'اختر ملفًا أولًا.',
                'file.max'      => 'حجم الملف أكبر من المسموح.',
                'file.uploaded' => 'فشل رفع الملف، تأكد من إعدادات الحجم في php.ini.',
            ]
        );

        $file = $request->file('file');
        $name = $file->getClientOriginalName();
        $format = strtolower($file->getClientOriginalExtension());

        try {
            $multiline = $validator->check($file->getRealPath(), $format);
        } catch (InvalidArgumentException $e) {
            return back()->withErrors(['file' => $e->getMessage()]);
        }

        $base = Str::slug(pathinfo($name, PATHINFO_FILENAME)) ?: 'dataset';
        $key = 'input/' . Str::uuid() . '/' . $base . '.' . $format;

        try {
            $storage->upload($file->getRealPath(), $key);
        } catch (Throwable $e) {
            report($e);

            return back()->withErrors(['file' => 'تعذر الرفع على S3. تأكد من المفاتيح والصلاحيات.']);
        }

        Dataset::create([
            'name'      => $name,
            'format'    => $format,
            'multiline' => $multiline,
            'size'      => $file->getSize(),
            's3_key'    => $key,
        ]);

        return back()->with('success', 'تم رفع الملف بنجاح.');
    }
}