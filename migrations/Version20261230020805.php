<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261230020805 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE coeur (id INT AUTO_INCREMENT NOT NULL, date_envoi DATETIME DEFAULT NULL, emetteur_id INT NOT NULL, destinataire_id INT NOT NULL, UNIQUE INDEX coeur_unique (emetteur_id, destinataire_id), INDEX IDX_D9AA89BD79E92E8C (emetteur_id), INDEX IDX_D9AA89BDA4F84F6E (destinataire_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE profil (id INT AUTO_INCREMENT NOT NULL, pseudo VARCHAR(50) DEFAULT NULL, civilite VARCHAR(255) DEFAULT NULL, email VARCHAR(180) DEFAULT NULL, date_naissance DATE DEFAULT NULL, ville VARCHAR(100) DEFAULT NULL, description LONGTEXT DEFAULT NULL, date_inscription DATE DEFAULT NULL, actif TINYINT(1) NOT NULL, photo VARCHAR(255) DEFAULT NULL, user_id INT DEFAULT NULL, UNIQUE INDEX UNIQ_E6D6B29786CC499D (pseudo), UNIQUE INDEX UNIQ_E6D6B297A76ED395 (user_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE user (id INT AUTO_INCREMENT NOT NULL, email VARCHAR(180) NOT NULL, password VARCHAR(255) NOT NULL, roles JSON NOT NULL, is_verified TINYINT(1) NOT NULL, UNIQUE INDEX UNIQ_IDENTIFIER_EMAIL (email), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE coeur ADD CONSTRAINT FK_D9AA89BD79E92E8C FOREIGN KEY (emetteur_id) REFERENCES profil (id)');
        $this->addSql('ALTER TABLE coeur ADD CONSTRAINT FK_D9AA89BDA4F84F6E FOREIGN KEY (destinataire_id) REFERENCES profil (id)');
        $this->addSql('ALTER TABLE profil ADD CONSTRAINT FK_E6D6B297A76ED395 FOREIGN KEY (user_id) REFERENCES user (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE coeur DROP FOREIGN KEY FK_D9AA89BD79E92E8C');
        $this->addSql('ALTER TABLE coeur DROP FOREIGN KEY FK_D9AA89BDA4F84F6E');
        $this->addSql('ALTER TABLE profil DROP FOREIGN KEY FK_E6D6B297A76ED395');
        $this->addSql('DROP TABLE coeur');
        $this->addSql('DROP TABLE profil');
        $this->addSql('DROP TABLE user');
    }
}
