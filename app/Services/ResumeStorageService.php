<?php

namespace App\Services;

use Cloudinary\Api\Upload\UploadApi;
use Cloudinary\Cloudinary;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\HeaderUtils;
use Throwable;

class ResumeStorageService
{
    private ?UploadApi $uploadApi;

    public function __construct(?UploadApi $uploadApi = null)
    {
        $this->uploadApi = $uploadApi;
    }

    public function serve(string $publicId, string $originalName): Response
    {
        $extension = strtolower(pathinfo($publicId, PATHINFO_EXTENSION));

        if (! in_array($extension, ['pdf', 'docx'], true)) {
            Log::warning('A resume snapshot has an unsupported file type.');

            return response('This resume file format is not supported.', 404);
        }

        try {
            $signedUrl = $this->cloudinaryUploadApi()->privateDownloadUrl($publicId, '', [
                'expires_at' => time() + 300,
                'resource_type' => 'raw',
                'type' => 'authenticated',
            ]);

            $download = Http::timeout(30)->get($signedUrl);
        } catch (Throwable) {
            Log::warning('Unable to retrieve a resume snapshot from Cloudinary.');

            return response('We could not load this resume right now. Please try again later.', 502);
        }

        if ($download->status() === 404) {
            Log::warning('A resume snapshot was not found in Cloudinary.', [
                'status' => 404,
            ]);

            return response('This resume file could not be found.', 404);
        }

        if (! $download->successful()) {
            Log::warning('Unable to retrieve a resume snapshot from Cloudinary.', [
                'status' => $download->status(),
            ]);

            return response('We could not load this resume right now. Please try again later.', 502);
        }

        $isPdf = $extension === 'pdf';
        $fallbackName = preg_replace('/[^A-Za-z0-9._-]/', '_', Str::ascii($originalName)) ?: '';
        $fallbackName = $fallbackName !== '' ? $fallbackName : ($isPdf ? 'resume.pdf' : 'resume.docx');
        $disposition = HeaderUtils::makeDisposition(
            $isPdf ? 'inline' : 'attachment',
            $originalName,
            $fallbackName,
        );

        return response($download->body(), 200, [
            'Content-Type' => $isPdf
                ? 'application/pdf'
                : 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'Content-Disposition' => $disposition,
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function signedUrl(string $publicId, int $seconds = 300): string
    {
        return $this->cloudinaryUploadApi()->privateDownloadUrl($publicId, '', [
            'expires_at' => time() + $seconds,
            'resource_type' => 'raw',
            'type' => 'authenticated',
        ]);
    }

    public function delete(string $publicId): void
    {
        $this->cloudinaryUploadApi()->destroy($publicId, [
            'resource_type' => 'raw',
            'type' => 'authenticated',
        ]);
    }

    private function cloudinaryUploadApi(): UploadApi
    {
        return $this->uploadApi ??= (new Cloudinary(config('services.cloudinary.url')))->uploadApi();
    }
}
