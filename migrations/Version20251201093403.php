<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251201093403 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // Convert 'non-functional' to 'non_functional' for enum compatibility
        $this->addSql("UPDATE requirement SET type = 'non_functional' WHERE type = 'non-functional'");
    }

    public function down(Schema $schema): void
    {
        // Convert back to 'non-functional'
        $this->addSql("UPDATE requirement SET type = 'non-functional' WHERE type = 'non_functional'");
    }
}
