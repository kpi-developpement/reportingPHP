-- Reporting — espace utilisateur (PHP natif) : UNE seule table.
-- À importer une fois dans phpMyAdmin (onglet Importer). Ré-importer ne supprime rien.
-- MySQL 5.7+ / 8 ou MariaDB 10.2+, utf8mb4.
--
-- Chaque ligne est une donnée affichée ; la colonne `kind` dit laquelle :
--   compte  : compte de connexion     → email, nom, mot_de_passe (bcrypt), role, actif, acces_kyntus, acces_tesseo
--   import  : un import d'export      → societe, type, date_import
--   mois    : total d'un mois         → societe, type (RACC/SAV/PRESTA), annee, mois, net, brut
--   qualite : dernier import d'un type → societe, type, net (= total), materiel, cq, mt_facture, date_import
--   suivi   : MT validé VF (suivi)    → societe, type (RACC/SAV/B2B RACC/B2B SAV), annee, mois,
--                                       mt_attachement, montant_facture, delta_vf, delta_lie, delta_wsf,
--                                       mt_valide_vf, etat
-- La table est remplie et remplacée uniquement par sync.php (envoi signé depuis le serveur interne).

CREATE TABLE IF NOT EXISTS `reporting_data` (
  `id`              INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  `kind`            VARCHAR(10)   NOT NULL,
  `societe`         VARCHAR(20)   NULL,
  `type`            VARCHAR(20)   NULL,
  `annee`           SMALLINT      NULL,
  `mois`            TINYINT       NULL,
  `email`           VARCHAR(191)  NULL,
  `nom`             VARCHAR(191)  NULL,
  `mot_de_passe`    VARCHAR(255)  NULL,
  `role`            VARCHAR(20)   NULL,
  `actif`           TINYINT(1)    NULL,
  `acces_kyntus`    TINYINT(1)    NULL,
  `acces_tesseo`    TINYINT(1)    NULL,
  `net`             DECIMAL(15,2) NULL,
  `brut`            DECIMAL(15,2) NULL,
  `materiel`        DECIMAL(15,2) NULL,
  `cq`              DECIMAL(6,2)  NULL,
  `mt_facture`      DECIMAL(15,2) NULL,
  `mt_attachement`  DECIMAL(15,2) NULL,
  `montant_facture` DECIMAL(15,2) NULL,
  `delta_vf`        DECIMAL(15,2) NULL,
  `delta_lie`       DECIMAL(15,2) NULL,
  `delta_wsf`       DECIMAL(15,2) NULL,
  `mt_valide_vf`    DECIMAL(15,2) NULL,
  `etat`            VARCHAR(20)   NULL,
  `date_import`     DATETIME      NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `reporting_data_email_unique` (`email`),
  KEY `reporting_data_kind_societe_index` (`kind`, `societe`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
