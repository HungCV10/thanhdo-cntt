<?php

namespace Tests\Feature;

use Tests\TestCase;

class PublicPageTest extends TestCase
{
    public function test_public_pages_render_without_seed_data(): void
    {
        foreach ([
            '/', '/gioi-thieu', '/chuong-trinh-dao-tao', '/tin-tuc', '/su-kien',
            '/du-an-sinh-vien', '/nghien-cuu', '/doanh-nghiep', '/lien-he', '/sitemap.xml',
        ] as $path) {
            $this->get($path)->assertOk();
        }
    }
}
