<?php

namespace App\Concerns;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

trait WithTempUploadedFiles
{
    public function temporaryUploadedFile(string $url)
    {
        // $curl = curl_init();
        // curl_setopt($curl, CURLOPT_URL, $url);
        // curl_setopt($curl, CURLOPT_RETURNTRANSFER, true); // Return the transfer as a string of the return value of curl_exec() instead of outputting it directly.
        // $content = curl_exec($curl);

        // dd($content, $url);
        dd(file_get_contents($url));
        try {
            // Step 1: Download file
            $response = Http::get($url);
            dd($response, file_get_contents($url));

            if (! $response->successful()) {
                return null;
            }

            // Step 2: Generate unique temp path
            $filename = basename(parse_url($url, PHP_URL_PATH)) ?: uniqid('file');
            $tempPath = 'livewire-tmp/' . uniqid() . '-' . $filename;

            // Step 3: Store in tmp disk
            Storage::put($tempPath, $response->body());

            // Step 4: Wrap as TemporaryUploadedFile
            return TemporaryUploadedFile::createFromLivewire($tempPath);
        } catch (\Throwable $e) {
            report($e);
            return null;
        }
    }
}
