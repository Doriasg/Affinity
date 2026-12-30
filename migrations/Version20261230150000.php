<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261230150000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Ajoute les blocages entre profils';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE blocage (id INT AUTO_INCREMENT NOT NULL, date_blocage DATETIME NOT NULL, bloquant_id INT NOT NULL, bloque_id INT NOT NULL, UNIQUE INDEX blocage_unique (bloquant_id, bloque_id), INDEX IDX_92F33C426D636426 (bloquant_id), INDEX IDX_92F33C42A929EBC (bloque_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE blocage ADD CONSTRAINT FK_BLOCAGE_BLOQUANT FOREIGN KEY (bloquant_id) REFERENCES profil (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE blocage ADD CONSTRAINT FK_BLOCAGE_BLOQUE FOREIGN KEY (bloque_id) REFERENCES profil (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE blocage DROP FOREIGN KEY FK_BLOCAGE_BLOQUANT');
        $this->addSql('ALTER TABLE blocage DROP FOREIGN KEY FK_BLOCAGE_BLOQUE');
        $this->addSql('DROP TABLE blocage');
    }
}
