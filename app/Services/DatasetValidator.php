<?php

namespace App\Services;

use InvalidArgumentException;

class DatasetValidator
{
    /** بترجع true إذا ملف JSON عبارة عن مصفوفة (multiline) */
    public function check(string $path, string $format): bool
    {
        return match ($format) {
            'parquet' => $this->parquet($path),
            'csv'     => $this->csv($path),
            'json'    => $this->json($path),
            default   => throw new InvalidArgumentException('الصيغة غير مدعومة. المسموح: CSV أو JSON أو Parquet.'),
        };
    }

    private function parquet(string $path): bool
    {
        $size = filesize($path);
        $valid = false;

        if ($size >= 12) {
            $head = file_get_contents($path, false, null, 0, 4);
            $tail = file_get_contents($path, false, null, $size - 4, 4);
            $valid = $head === 'PAR1' && $tail === 'PAR1';
        }

        if (! $valid) {
            throw new InvalidArgumentException('ملف Parquet تالف.');
        }

        return false;
    }

    private function csv(string $path): bool
    {
        $handle = fopen($path, 'r');
        $header = fgetcsv($handle, null, ',', '"', '');

        if (! $header || $header === [null] || str_contains(implode('', $header), "\0")) {
            fclose($handle);
            throw new InvalidArgumentException('ملف CSV فارغ أو تالف.');
        }

        for ($i = 0; $i < 100 && ($row = fgetcsv($handle, null, ',', '"', '')) !== false; $i++) {
            if ($row !== [null] && count($row) !== count($header)) {
                fclose($handle);
                throw new InvalidArgumentException('ملف CSV تالف: عدد الأعمدة في السطر ' . ($i + 2) . ' لا يطابق العنوان.');
            }
        }

        fclose($handle);

        return false;
    }

    private function json(string $path): bool
    {
        $start = ltrim((string) file_get_contents($path, false, null, 0, 4096), "\xEF\xBB\xBF \t\r\n");

        if (str_starts_with($start, '[')) {
            // الملفات الكبيرة بيتأكد منها Spark نفسه
            if (filesize($path) <= 5 * 1024 * 1024) {
                $text = ltrim(file_get_contents($path), "\xEF\xBB\xBF");
                if (! is_array(json_decode($text, true))) {
                    throw new InvalidArgumentException('ملف JSON تالف.');
                }
            }

            return true;
        }

        $handle = fopen($path, 'r');
        $checked = 0;

        while ($checked < 100 && ($line = fgets($handle)) !== false) {
            $line = trim($line, "\xEF\xBB\xBF \t\r\n");
            if ($line === '') {
                continue;
            }
            if (! str_starts_with($line, '{') || ! is_array(json_decode($line, true))) {
                fclose($handle);
                throw new InvalidArgumentException('ملف JSON تالف. المسموح: مصفوفة، أو كائن في كل سطر.');
            }
            $checked++;
        }

        fclose($handle);

        if ($checked === 0) {
            throw new InvalidArgumentException('ملف JSON فارغ.');
        }

        return false;
    }
}