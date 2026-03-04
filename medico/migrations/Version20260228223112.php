<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20260228223112 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Ajout du champ is_read pour les notifications d’ordonnance';
    }

    public function up(Schema $schema): void
    {
        // SQLite n'accepte pas NOT NULL → on met DEFAULT 0
        $this->addSql("ALTER TABLE ordonnance ADD COLUMN is_read BOOLEAN DEFAULT 0");
    }

    public function down(Schema $schema): void
    {
        // Reconstruction complète de la table (méthode SQLite)
        $this->addSql('CREATE TEMPORARY TABLE __temp__ordonnance AS 
            SELECT id, date_generation, pdf_path, consultation_id, patient_id, medecin_id 
            FROM ordonnance');

        $this->addSql('DROP TABLE ordonnance');

        $this->addSql('CREATE TABLE ordonnance (
            id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
            date_generation DATETIME NOT NULL,
            pdf_path VARCHAR(255) NOT NULL,
            consultation_id INTEGER NOT NULL,
            patient_id INTEGER NOT NULL,
            medecin_id INTEGER NOT NULL,
            CONSTRAINT FK_924B326C62FF6CDF FOREIGN KEY (consultation_id) REFERENCES consultation (id),
            CONSTRAINT FK_924B326C6B899279 FOREIGN KEY (patient_id) REFERENCES user (id),
            CONSTRAINT FK_924B326C4F31A84 FOREIGN KEY (medecin_id) REFERENCES user (id)
        )');

        $this->addSql('INSERT INTO ordonnance 
            (id, date_generation, pdf_path, consultation_id, patient_id, medecin_id)
            SELECT id, date_generation, pdf_path, consultation_id, patient_id, medecin_id 
            FROM __temp__ordonnance');

        $this->addSql('DROP TABLE __temp__ordonnance');

        $this->addSql('CREATE INDEX IDX_924B326C62FF6CDF ON ordonnance (consultation_id)');
        $this->addSql('CREATE INDEX IDX_924B326C6B899279 ON ordonnance (patient_id)');
        $this->addSql('CREATE INDEX IDX_924B326C4F31A84 ON ordonnance (medecin_id)');
    }
}
