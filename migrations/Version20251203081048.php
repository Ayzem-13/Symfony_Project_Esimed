<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251203081048 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE milestone ALTER responsible_id DROP NOT NULL');
        $this->addSql('ALTER TABLE project ALTER responsible_id DROP NOT NULL');
        $this->addSql('ALTER TABLE task ALTER responsible_id DROP NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE milestone ALTER responsible_id SET NOT NULL');
        $this->addSql('ALTER TABLE project ALTER responsible_id SET NOT NULL');
        $this->addSql('ALTER TABLE task ALTER responsible_id SET NOT NULL');
    }
}
