<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;
use League\Flysystem\Config;
use League\Flysystem\DirectoryAttributes;
use League\Flysystem\FileAttributes;
use League\Flysystem\FilesystemAdapter;
use League\Flysystem\UnableToReadFile;
use League\Flysystem\UnableToRetrieveMetadata;
use League\MimeTypeDetection\FinfoMimeTypeDetector;

/**
 * Keeps uploaded files (receipts, menu photos…) in the database.
 * Used on hosts with no lasting disk, like Vercel.
 */
class DatabaseFiles implements FilesystemAdapter
{
    public function __construct(private string $disk) {}

    private function rows()
    {
        return DB::table('stored_files')->where('disk', $this->disk);
    }

    private function row(string $path): ?object
    {
        return $this->rows()->where('path', $path)->first();
    }

    public function fileExists(string $path): bool
    {
        return $this->rows()->where('path', $path)->exists();
    }

    public function directoryExists(string $path): bool
    {
        return $this->rows()->where('path', 'like', rtrim($path, '/').'/%')->exists();
    }

    public function write(string $path, string $contents, Config $config): void
    {
        DB::table('stored_files')->updateOrInsert(
            ['disk' => $this->disk, 'path' => $path],
            [
                'contents' => base64_encode($contents),
                'mime' => (new FinfoMimeTypeDetector)->detectMimeType($path, $contents) ?? 'application/octet-stream',
                'size' => strlen($contents),
                'updated_at' => now(),
            ],
        );
    }

    public function writeStream(string $path, $contents, Config $config): void
    {
        $this->write($path, stream_get_contents($contents), $config);
    }

    public function read(string $path): string
    {
        $row = $this->row($path) ?? throw UnableToReadFile::fromLocation($path);

        return base64_decode($row->contents);
    }

    public function readStream(string $path)
    {
        $stream = fopen('php://temp', 'w+b');
        fwrite($stream, $this->read($path));
        rewind($stream);

        return $stream;
    }

    public function delete(string $path): void
    {
        $this->rows()->where('path', $path)->delete();
    }

    public function deleteDirectory(string $path): void
    {
        $this->rows()->where('path', 'like', rtrim($path, '/').'/%')->delete();
    }

    public function createDirectory(string $path, Config $config): void {}

    public function setVisibility(string $path, string $visibility): void {}

    public function visibility(string $path): FileAttributes
    {
        return new FileAttributes($path, null, 'public');
    }

    private function meta(string $path, string $type): FileAttributes
    {
        $row = $this->row($path) ?? throw UnableToRetrieveMetadata::create($path, $type);

        return new FileAttributes($path, (int) $row->size, null, strtotime($row->updated_at), $row->mime);
    }

    public function mimeType(string $path): FileAttributes
    {
        return $this->meta($path, 'mime_type');
    }

    public function lastModified(string $path): FileAttributes
    {
        return $this->meta($path, 'last_modified');
    }

    public function fileSize(string $path): FileAttributes
    {
        return $this->meta($path, 'file_size');
    }

    public function listContents(string $path, bool $deep): iterable
    {
        $prefix = trim($path, '/') === '' ? '' : rtrim($path, '/').'/';
        $dirs = [];

        foreach ($this->rows()->where('path', 'like', $prefix.'%')->orderBy('path')->get(['path', 'size', 'mime', 'updated_at']) as $row) {
            $rest = substr($row->path, strlen($prefix));
            if (! $deep && str_contains($rest, '/')) {
                $dirs[$prefix.strstr($rest, '/', true)] = true;

                continue;
            }
            yield new FileAttributes($row->path, (int) $row->size, null, strtotime($row->updated_at), $row->mime);
        }

        foreach (array_keys($dirs) as $dir) {
            yield new DirectoryAttributes($dir);
        }
    }

    public function move(string $source, string $destination, Config $config): void
    {
        $this->copy($source, $destination, $config);
        $this->delete($source);
    }

    public function copy(string $source, string $destination, Config $config): void
    {
        $this->write($destination, $this->read($source), $config);
    }
}
