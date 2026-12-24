<?php

declare(strict_types=1);

namespace App\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261224112600 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Replace external Unsplash image URLs with local /images/tour-*.jpg paths in tours';
    }

    public function up(Schema $schema): void
    {
        $this->addSql("UPDATE tours SET image_url = '/images/tour-1.jpg' WHERE image_url LIKE '%photo-1506744038136-46273834b3fb%'");
        $this->addSql("UPDATE tours SET image_url = '/images/tour-2.jpg' WHERE image_url LIKE '%photo-1464822759023-fed622ff2c3b%'");
        $this->addSql("UPDATE tours SET image_url = '/images/tour-3.jpg' WHERE image_url LIKE '%photo-1470071459604-3b5ec3a7fe05%'");
        $this->addSql("UPDATE tours SET image_url = '/images/tour-1.jpg' WHERE image_url IS NULL OR image_url = '' OR image_url LIKE '%example.com%'");

        $this->addSql(<<<'SQL'
UPDATE tours
SET gallery_urls = CAST(
    REPLACE(
        REPLACE(
            REPLACE(
                REPLACE(
                    CAST(gallery_urls AS CHAR),
                    'https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=1200&q=80',
                    '/images/tour-1.jpg'
                ),
                'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=1200&q=80',
                '/images/tour-2.jpg'
            ),
            'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=1600&q=80',
            '/images/tour-2.jpg'
        ),
        'https://images.unsplash.com/photo-1470071459604-3b5ec3a7fe05?auto=format&fit=crop&w=1200&q=80',
        '/images/tour-3.jpg'
    ) AS JSON
)
WHERE CAST(gallery_urls AS CHAR) LIKE '%images.unsplash.com%'
SQL);
    }

    public function down(Schema $schema): void
    {
        $this->addSql("UPDATE tours SET image_url = 'https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=1200&q=80' WHERE image_url = '/images/tour-1.jpg'");
        $this->addSql("UPDATE tours SET image_url = 'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=1200&q=80' WHERE image_url = '/images/tour-2.jpg'");
        $this->addSql("UPDATE tours SET image_url = 'https://images.unsplash.com/photo-1470071459604-3b5ec3a7fe05?auto=format&fit=crop&w=1200&q=80' WHERE image_url = '/images/tour-3.jpg'");

        $this->addSql(<<<'SQL'
UPDATE tours
SET gallery_urls = CAST(
    REPLACE(
        REPLACE(
            REPLACE(
                CAST(gallery_urls AS CHAR),
                '/images/tour-1.jpg',
                'https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=1200&q=80'
            ),
            '/images/tour-2.jpg',
            'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=1200&q=80'
        ),
        '/images/tour-3.jpg',
        'https://images.unsplash.com/photo-1470071459604-3b5ec3a7fe05?auto=format&fit=crop&w=1200&q=80'
    ) AS JSON
)
WHERE CAST(gallery_urls AS CHAR) LIKE '%/images/tour-%'
SQL);
    }
}
