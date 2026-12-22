<?php

namespace App\Services\Documents;

use App\Models\Post;
use RuntimeException;

final class DuplicateImport extends RuntimeException
{
    public function __construct(public readonly Post $post)
    {
        parent::__construct('Tài liệu trùng với bài đã có. Kiểm tra bài hiện tại trước khi cập nhật.');
    }
}
