<?php

namespace Yebto\ScreenshotAPI;

use Yebto\ApiClient\YebtoClient;

class ScreenshotAPI extends YebtoClient
{
    protected function module(): string
    {
        return 'screenshot';
    }

    protected function defaults(): array
    {
        return [
            'base_url' => 'https://api.yeb.to/v1',
            'key'      => null,
            'curl'     => [
                CURLOPT_TIMEOUT        => 30,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
                CURLOPT_USERAGENT      => 'yebto-screenshot-api-php',
            ],
        ];
    }

    /**
     * Capture a screenshot of a URL
     */
    public function capture(string $url, array $extra = []): array
    {
        return $this->post('capture', array_merge(compact('url'), $extra));
    }

    /**
     * Capture a screenshot from HTML content
     */
    public function captureHtml(string $html, array $extra = []): array
    {
        return $this->post('capture-html', array_merge(compact('html'), $extra));
    }

    /**
     * Capture a PDF of a URL
     */
    public function capturePdf(string $url, array $extra = []): array
    {
        return $this->post('capture-pdf', array_merge(compact('url'), $extra));
    }

    /**
     * Capture a video recording of a URL
     */
    public function captureVideo(string $url, array $extra = []): array
    {
        return $this->post('capture-video', array_merge(compact('url'), $extra));
    }

    /**
     * Capture screenshots of multiple URLs
     */
    public function bulk(array $urls, array $extra = []): array
    {
        return $this->post('bulk', array_merge(compact('urls'), $extra));
    }

    /**
     * Check bulk capture job status
     */
    public function bulkStatus(string $job_id, array $extra = []): array
    {
        return $this->post('bulk-status', array_merge(compact('job_id'), $extra));
    }

    /**
     * Create a scheduled screenshot
     */
    public function scheduleCreate(string $url, array $extra = []): array
    {
        return $this->post('schedule-create', array_merge(compact('url'), $extra));
    }

    /**
     * Update a scheduled screenshot
     */
    public function scheduleUpdate(string $schedule_id, array $extra = []): array
    {
        return $this->post('schedule-update', array_merge(compact('schedule_id'), $extra));
    }

    /**
     * Delete a scheduled screenshot
     */
    public function scheduleDelete(string $schedule_id, array $extra = []): array
    {
        return $this->post('schedule-delete', array_merge(compact('schedule_id'), $extra));
    }

    /**
     * List all scheduled screenshots
     */
    public function scheduleList(array $extra = []): array
    {
        return $this->post('schedule-list', $extra);
    }

    /**
     * Run a scheduled screenshot now
     */
    public function scheduleRun(string $schedule_id, array $extra = []): array
    {
        return $this->post('schedule-run', array_merge(compact('schedule_id'), $extra));
    }

    /**
     * Create a visual diff between screenshots
     */
    public function diff(string $url, array $extra = []): array
    {
        return $this->post('diff', array_merge(compact('url'), $extra));
    }

    /**
     * Check diff job status
     */
    public function diffStatus(string $job_id, array $extra = []): array
    {
        return $this->post('diff-status', array_merge(compact('job_id'), $extra));
    }

    /**
     * Check screenshot job status
     */
    public function status(string $job_id, array $extra = []): array
    {
        return $this->post('status', array_merge(compact('job_id'), $extra));
    }

    /**
     * Download a captured screenshot
     */
    public function download(string $job_id, array $extra = []): array
    {
        return $this->post('download', array_merge(compact('job_id'), $extra));
    }

    /**
     * Get page performance metrics
     */
    public function metrics(string $url, array $extra = []): array
    {
        return $this->post('metrics', array_merge(compact('url'), $extra));
    }

    /**
     * Extract text from a screenshot via OCR
     */
    public function ocr(string $url, array $extra = []): array
    {
        return $this->post('ocr', array_merge(compact('url'), $extra));
    }

    /**
     * Extract rendered HTML from a URL
     */
    public function extractHtml(string $url, array $extra = []): array
    {
        return $this->post('extract-html', array_merge(compact('url'), $extra));
    }

    /**
     * Extract visible text from a URL
     */
    public function extractText(string $url, array $extra = []): array
    {
        return $this->post('extract-text', array_merge(compact('url'), $extra));
    }

    /**
     * List available device presets
     */
    public function devices(array $extra = []): array
    {
        return $this->post('devices', $extra);
    }
}
