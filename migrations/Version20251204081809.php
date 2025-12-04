<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251204081809 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE task DROP CONSTRAINT fk_527edb25fffe75c0');
        $this->addSql('DROP INDEX idx_527edb25fffe75c0');
        $this->addSql('ALTER TABLE task RENAME COLUMN parent_task_id TO previous_task_id');
        $this->addSql('ALTER TABLE task ADD CONSTRAINT FK_527EDB25BC2D6B55 FOREIGN KEY (previous_task_id) REFERENCES task (id) ON DELETE SET NULL NOT DEFERRABLE');
        $this->addSql('CREATE INDEX IDX_527EDB25BC2D6B55 ON task (previous_task_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE task DROP CONSTRAINT FK_527EDB25BC2D6B55');
        $this->addSql('DROP INDEX IDX_527EDB25BC2D6B55');
        $this->addSql('ALTER TABLE task RENAME COLUMN previous_task_id TO parent_task_id');
        $this->addSql('ALTER TABLE task ADD CONSTRAINT fk_527edb25fffe75c0 FOREIGN KEY (parent_task_id) REFERENCES task (id) ON DELETE SET NULL NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('CREATE INDEX idx_527edb25fffe75c0 ON task (parent_task_id)');
    }
}
