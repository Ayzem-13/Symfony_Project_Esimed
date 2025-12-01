<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251201093542 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // Convert 'user-interface' to 'user_interface' for enum compatibility
        $this->addSql("UPDATE requirement SET category = 'user_interface' WHERE category = 'user-interface'");
    }

    public function down(Schema $schema): void
    {
        // Convert back to 'user-interface'
        $this->addSql("UPDATE requirement SET category = 'user-interface' WHERE category = 'user_interface'");
    }
}
