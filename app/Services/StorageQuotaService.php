<?php

namespace App\Services;

use App\Models\Attachment;
use App\Models\StorageQuota;
use Illuminate\Support\Facades\Storage;

class StorageQuotaService
{
    public function getQuota(): StorageQuota
    {
        return StorageQuota::query()->firstOrCreate(
            ['name' => 'default'],
            [
                'total_bytes' => 50 * 1024 * 1024 * 1024,
                'is_active' => true,
            ]
        );
    }

    public function getUsedBytes(): int
    {
        return Attachment::query()->get()->sum(function ($attachment) {
            if (empty($attachment->file_path) || !Storage::disk('public')->exists($attachment->file_path)) {
                return 0;
            }

            return (int) Storage::disk('public')->size($attachment->file_path);
        });
    }

    public function getStats(): array
    {
        $quota = $this->getQuota();
        $usedBytes = $this->getUsedBytes();
        $totalBytes = max((int) $quota->total_bytes, 1);
        $remainingBytes = max($totalBytes - $usedBytes, 0);
        $usagePercentage = min(round(($usedBytes / $totalBytes) * 100, 2), 100);

        return [
            'quota' => $quota,
            'used_bytes' => $usedBytes,
            'total_bytes' => $totalBytes,
            'remaining_bytes' => $remainingBytes,
            'used_human' => $this->formatBytes($usedBytes),
            'total_human' => $this->formatBytes($totalBytes),
            'remaining_human' => $this->formatBytes($remainingBytes),
            'usage_percentage' => $usagePercentage,
            'is_full' => $remainingBytes <= 0,
        ];
    }

    public function canStore(int $incomingBytes = 0): bool
    {
        $stats = $this->getStats();
        return ($stats['used_bytes'] + max($incomingBytes, 0)) <= $stats['total_bytes'];
    }

    public function ensureCapacity(int $incomingBytes = 0): bool
    {
        return $this->canStore($incomingBytes);
    }

    public function formatBytes(int $bytes): string
    {
        if ($bytes >= 1024 * 1024 * 1024) {
            return round($bytes / (1024 * 1024 * 1024), 2) . ' GB';
        }

        if ($bytes >= 1024 * 1024) {
            return round($bytes / (1024 * 1024), 2) . ' MB';
        }

        if ($bytes >= 1024) {
            return round($bytes / 1024, 2) . ' KB';
        }

        return $bytes . ' B';
    }
}
