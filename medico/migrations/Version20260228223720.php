<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260228223720 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TEMPORARY TABLE __temp__ordonnance AS SELECT id, date_generation, pdf_path, consultation_id, patient_id, medecin_id, is_read FROM ordonnance');
        $this->addSql('DROP TABLE ordonnance');
        $this->addSql('CREATE TABLE ordonnance (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, date_generation DATETIME NOT NULL, pdf_path VARCHAR(255) NOT NULL, consultation_id INTEGER NOT NULL, patient_id INTEGER NOT NULL, medecin_id INTEGER NOT NULL, is_read BOOLEAN NOT NULL, CONSTRAINT FK_924B326C62FF6CDF FOREIGN KEY (consultation_id) REFERENCES consultation (id) ON UPDATE NO ACTION ON DELETE NO ACTION NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_924B326C6B899279 FOREIGN KEY (patient_id) REFERENCES user (id) ON UPDATE NO ACTION ON DELETE NO ACTION NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_924B326C4F31A84 FOREIGN KEY (medecin_id) REFERENCES user (id) ON UPDATE NO ACTION ON DELETE NO ACTION NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO ordonnance (id, date_generation, pdf_path, consultation_id, patient_id, medecin_id, is_read) SELECT id, date_generation, pdf_path, consultation_id, patient_id, medecin_id, is_read FROM __temp__ordonnance');
        $this->addSql('DROP TABLE __temp__ordonnance');
        $this->addSql('CREATE INDEX IDX_924B326C62FF6CDF ON ordonnance (consultation_id)');
        $this->addSql('CREATE INDEX IDX_924B326C6B899279 ON ordonnance (patient_id)');
        $this->addSql('CREATE INDEX IDX_924B326C4F31A84 ON ordonnance (medecin_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TEMPORARY TABLE __temp__ordonnance AS SELECT id, date_generation, pdf_path, is_read, consultation_id, patient_id, medecin_id FROM ordonnance');
        $this->addSql('DROP TABLE ordonnance');
        $this->addSql('CREATE TABLE ordonnance (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, date_generation DATETIME NOT NULL, pdf_path VARCHAR(255) NOT NULL, is_read BOOLEAN DEFAULT 0, consultation_id INTEGER NOT NULL, patient_id INTEGER NOT NULL, medecin_id INTEGER NOT NULL, CONSTRAINT FK_924B326C62FF6CDF FOREIGN KEY (consultation_id) REFERENCES consultation (id) NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_924B326C6B899279 FOREIGN KEY (patient_id) REFERENCES user (id) NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_924B326C4F31A84 FOREIGN KEY (medecin_id) REFERENCES user (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO ordonnance (id, date_generation, pdf_path, is_read, consultation_id, patient_id, medecin_id) SELECT id, date_generation, pdf_path, is_read, consultation_id, patient_id, medecin_id FROM __temp__ordonnance');
        $this->addSql('DROP TABLE __temp__ordonnance');
        $this->addSql('CREATE INDEX IDX_924B326C62FF6CDF ON ordonnance (consultation_id)');
        $this->addSql('CREATE INDEX IDX_924B326C6B899279 ON ordonnance (patient_id)');
        $this->addSql('CREATE INDEX IDX_924B326C4F31A84 ON ordonnance (medecin_id)');
    }
}
