<?php

namespace App\Services\Documents;

use App\Models\Post;
use RuntimeException;

final class DuplicateImport extends RuntimeException
{
    public function __construct(public readonly Post $post)
    {
        parent::__construct($post->trashed()
            ? 'Tài liệu trùng với bài trong thùng rác. Khôi phục bài cũ nếu muốn cập nhật.'
            : 'Tài liệu trùng với bài đã có. Kiểm tra bài hiện tại trước khi cập nhật.');
    }
}
