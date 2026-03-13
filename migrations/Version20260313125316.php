<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260313125316 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE avatar (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, filename VARCHAR(255) NOT NULL)');
        $this->addSql('CREATE TABLE enigma (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, order_number INTEGER DEFAULT NULL, title VARCHAR(150) NOT NULL, instruction CLOB DEFAULT NULL, secret_code VARCHAR(16) NOT NULL, type_id INTEGER DEFAULT NULL, game_id INTEGER DEFAULT NULL, CONSTRAINT FK_2EA9D76EC54C8C93 FOREIGN KEY (type_id) REFERENCES type (id) NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_2EA9D76EE48FD905 FOREIGN KEY (game_id) REFERENCES game (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX IDX_2EA9D76EC54C8C93 ON enigma (type_id)');
        $this->addSql('CREATE INDEX IDX_2EA9D76EE48FD905 ON enigma (game_id)');
        $this->addSql('CREATE TABLE enigma_thumbnail (enigma_id INTEGER NOT NULL, thumbnail_id INTEGER NOT NULL, PRIMARY KEY (enigma_id, thumbnail_id), CONSTRAINT FK_1B0321AE457B6BA0 FOREIGN KEY (enigma_id) REFERENCES enigma (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_1B0321AEFDFF2E92 FOREIGN KEY (thumbnail_id) REFERENCES thumbnail (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX IDX_1B0321AE457B6BA0 ON enigma_thumbnail (enigma_id)');
        $this->addSql('CREATE INDEX IDX_1B0321AEFDFF2E92 ON enigma_thumbnail (thumbnail_id)');
        $this->addSql('CREATE TABLE game (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, title VARCHAR(100) NOT NULL, welcome_message CLOB DEFAULT NULL, welcome_image VARCHAR(255) DEFAULT NULL)');
        $this->addSql('CREATE TABLE game_setting (game_id INTEGER NOT NULL, setting_id INTEGER NOT NULL, PRIMARY KEY (game_id, setting_id), CONSTRAINT FK_AB6C7B7E48FD905 FOREIGN KEY (game_id) REFERENCES game (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_AB6C7B7EE35BD72 FOREIGN KEY (setting_id) REFERENCES setting (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX IDX_AB6C7B7E48FD905 ON game_setting (game_id)');
        $this->addSql('CREATE INDEX IDX_AB6C7B7EE35BD72 ON game_setting (setting_id)');
        $this->addSql('CREATE TABLE game_user (game_id INTEGER NOT NULL, user_id INTEGER NOT NULL, PRIMARY KEY (game_id, user_id), CONSTRAINT FK_6686BA65E48FD905 FOREIGN KEY (game_id) REFERENCES game (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_6686BA65A76ED395 FOREIGN KEY (user_id) REFERENCES user (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX IDX_6686BA65E48FD905 ON game_user (game_id)');
        $this->addSql('CREATE INDEX IDX_6686BA65A76ED395 ON game_user (user_id)');
        $this->addSql('CREATE TABLE setting (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, game INTEGER DEFAULT NULL)');
        $this->addSql('CREATE TABLE team (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, name VARCHAR(50) NOT NULL, position INTEGER DEFAULT NULL, current_enigma INTEGER DEFAULT NULL, note CLOB DEFAULT NULL, avatar_id INTEGER DEFAULT NULL, game_id INTEGER DEFAULT NULL, CONSTRAINT FK_C4E0A61F86383B10 FOREIGN KEY (avatar_id) REFERENCES avatar (id) NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_C4E0A61FE48FD905 FOREIGN KEY (game_id) REFERENCES game (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX IDX_C4E0A61F86383B10 ON team (avatar_id)');
        $this->addSql('CREATE INDEX IDX_C4E0A61FE48FD905 ON team (game_id)');
        $this->addSql('CREATE TABLE thumbnail (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, image VARCHAR(255) NOT NULL, information CLOB DEFAULT NULL)');
        $this->addSql('CREATE TABLE type (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, label VARCHAR(255) NOT NULL)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE avatar');
        $this->addSql('DROP TABLE enigma');
        $this->addSql('DROP TABLE enigma_thumbnail');
        $this->addSql('DROP TABLE game');
        $this->addSql('DROP TABLE game_setting');
        $this->addSql('DROP TABLE game_user');
        $this->addSql('DROP TABLE setting');
        $this->addSql('DROP TABLE team');
        $this->addSql('DROP TABLE thumbnail');
        $this->addSql('DROP TABLE type');
    }
}
