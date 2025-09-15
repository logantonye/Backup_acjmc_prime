<?php

namespace App\Concerns;

trait WithTempUploadedFiles
{
    public function temporaryUploadedFile(array $files, bool $single = true): mixed
    {
        $prepared = collect($files);
        if ($single && is_null($prepared->get('path'))) {
            return $prepared->pluck('path')->first();
        } else {
            return $prepared->get('path');
        }

        return $prepared->pluck('path')->toArray();
    }
}
