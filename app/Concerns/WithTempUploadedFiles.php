<?php

namespace App\Concerns;

trait WithTempUploadedFiles
{
    public function temporaryUploadedFile(array $files, bool $single = true): string|array
    {
        return ($single) ?
            collect($files)->pluck('path')->first() :
            collect($files)->pluck('path')->toArray();
    }
}
