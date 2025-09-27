<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250926095818 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE budgets (id CHAR(36) NOT NULL COMMENT \'(DC2Type:budget_id)\', name VARCHAR(255) NOT NULL, balance_minor BIGINT NOT NULL COMMENT \'(DC2Type:money_minor)\', created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', updated_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', deleted_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE contractors (id CHAR(36) NOT NULL COMMENT \'(DC2Type:contractor_id)\', name VARCHAR(255) NOT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', updated_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', deleted_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE invoices (id CHAR(36) NOT NULL COMMENT \'(DC2Type:invoice_id)\', number VARCHAR(190) NOT NULL COMMENT \'(DC2Type:invoice_number)\', contractor_id CHAR(36) NOT NULL COMMENT \'(DC2Type:contractor_id)\', amount_minor BIGINT NOT NULL COMMENT \'(DC2Type:money_minor)\', paid TINYINT(1) NOT NULL, due_date DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', updated_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', deleted_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', UNIQUE INDEX UNIQ_6A2F2F9596901F54 (number), INDEX invoices_idx_contractor_due (contractor_id, paid, due_date), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE warnings (id CHAR(36) NOT NULL COMMENT \'(DC2Type:warning_id)\', category VARCHAR(100) NOT NULL COMMENT \'(DC2Type:warning_category)\', state VARCHAR(16) NOT NULL COMMENT \'(DC2Type:warning_state)\', created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', updated_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', closed_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', deleted_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', subject_type VARCHAR(32) NOT NULL COMMENT \'(DC2Type:warning_subject_type)\', subject_id VARCHAR(36) NOT NULL, INDEX warnings_idx_subject_cat_state (subject_type, subject_id, category, state), INDEX warnings_idx_cat_state (category, state), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE budgets');
        $this->addSql('DROP TABLE contractors');
        $this->addSql('DROP TABLE invoices');
        $this->addSql('DROP TABLE warnings');
    }
}
