<?php

namespace Yebto\ScreenshotAPI\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static array capture(string $url, array $extra = [])
 * @method static array captureHtml(string $html, array $extra = [])
 * @method static array capturePdf(string $url, array $extra = [])
 * @method static array captureVideo(string $url, array $extra = [])
 * @method static array bulk(array $urls, array $extra = [])
 * @method static array bulkStatus(string $job_id, array $extra = [])
 * @method static array scheduleCreate(string $url, array $extra = [])
 * @method static array scheduleUpdate(string $schedule_id, array $extra = [])
 * @method static array scheduleDelete(string $schedule_id, array $extra = [])
 * @method static array scheduleList(array $extra = [])
 * @method static array scheduleRun(string $schedule_id, array $extra = [])
 * @method static array diff(string $url, array $extra = [])
 * @method static array diffStatus(string $job_id, array $extra = [])
 * @method static array status(string $job_id, array $extra = [])
 * @method static array download(string $job_id, array $extra = [])
 * @method static array metrics(string $url, array $extra = [])
 * @method static array ocr(string $url, array $extra = [])
 * @method static array extractHtml(string $url, array $extra = [])
 * @method static array extractText(string $url, array $extra = [])
 * @method static array devices(array $extra = [])
 */
class ScreenshotAPI extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'yebto-screenshot';
    }
}
