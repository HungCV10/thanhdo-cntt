<?php

namespace App\Services\Documents;

use DOMDocument;
use Illuminate\Http\UploadedFile;
use InvalidArgumentException;
use Livewire\Features\SupportFileUploads\FileUploadConfiguration;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use ZipArchive;

final class DocumentValidator
{
    public const MAX_KB = 20480;

    public const MAX_FILES = 10;

    public const MAX_BATCH_BYTES = 50 * 1024 * 1024;

    public const MAX_TEXT_BYTES = 2 * 1024 * 1024;

    public static function removeTemporaryFile(TemporaryUploadedFile $file): void
    {
        $file->delete();
        // Livewire 4 lưu tên gốc và MIME trong tệp JSON riêng bên cạnh tệp tải lên.
        FileUploadConfiguration::storage()->delete(FileUploadConfiguration::path($file->getFilename().'.json'));
    }

    public function validate(UploadedFile $file): string
    {
        $path = $file->getRealPath();
        if (! $file->isValid() || ! $path || ! is_file($path) || ! filesize($path)
            || filesize($path) > self::MAX_KB * 1024) {
            throw new InvalidArgumentException('Tệp rỗng, không đọc được hoặc quá 20 MB.');
        }

        $extension = strtolower($file->getClientOriginalExtension());
        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($path);
        if ($extension === 'docx' && in_array($mime, [
            'application/zip', 'application/x-zip-compressed',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        ], true)) {
            return $extension;
        }

        if (! in_array($extension, ['html', 'htm', 'md', 'txt'], true)
            || ! in_array($mime, ['text/plain', 'text/html', 'text/markdown'], true)
            || filesize($path) > self::MAX_TEXT_BYTES
            || ! mb_check_encoding(file_get_contents($path), 'UTF-8')) {
            throw new InvalidArgumentException('Kiểm tra định dạng DOCX hoặc văn bản HTML/Markdown UTF-8 tối đa 2 MB.');
        }

        return $extension;
    }

    public function openWord(string $path): ZipArchive
    {
        $zip = new ZipArchive;
        if ($zip->open($path, ZipArchive::RDONLY) !== true || $zip->numFiles > 1500) {
            throw new InvalidArgumentException('Không mở được DOCX hoặc tài liệu có quá nhiều thành phần.');
        }

        $total = 0;
        $seen = [];
        for ($i = 0; $i < $zip->numFiles; $i++) {
            $entry = $zip->statIndex($i);
            $name = strtolower($entry['name'] ?? '');
            $total += $entry['size'] ?? 0;
            if (! $entry || $name === '' || isset($seen[$name]) || str_starts_with($name, '/')
                || str_contains($name, '\\') || str_contains($name, '../') || str_contains($name, ':')
                || str_contains($name, 'vbaproject') || str_contains($name, 'activex/')
                || ($entry['encryption_method'] ?? 0) !== 0
                || $entry['size'] > 10 * 1024 * 1024 || $total > 100 * 1024 * 1024) {
                throw new InvalidArgumentException('DOCX có thành phần không hỗ trợ hoặc vượt giới hạn giải nén.');
            }
            $seen[$name] = true;
        }

        $types = $this->readXml($zip, '[Content_Types].xml');
        foreach ($types->getElementsByTagName('Override') as $part) {
            if ($part->getAttribute('PartName') === '/word/document.xml'
                && $part->getAttribute('ContentType') === 'application/vnd.openxmlformats-officedocument.wordprocessingml.document.main+xml') {
                return $zip;
            }
        }

        throw new InvalidArgumentException('Tệp không phải tài liệu DOCX thông thường.');
    }

    public function readXml(ZipArchive $zip, string $name): DOMDocument
    {
        $xml = $zip->getFromName($name, self::MAX_TEXT_BYTES + 1);
        $dom = new DOMDocument;
        if (! $xml || strlen($xml) > self::MAX_TEXT_BYTES || str_contains($xml, "\0")
            || stripos($xml, '<!DOCTYPE') !== false || ! @$dom->loadXML($xml, LIBXML_NONET)
            || $dom->doctype || $dom->getElementsByTagName('*')->length > 50000) {
            throw new InvalidArgumentException('Cấu trúc XML của DOCX bị thiếu, không hợp lệ hoặc quá lớn.');
        }

        return $dom;
    }
}
