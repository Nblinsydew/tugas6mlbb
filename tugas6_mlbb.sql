CREATE DATABASE tugas6_mlbb;
USE tugas6_mlbb;

CREATE TABLE hero_mlbb (
    id_hero CHAR(10) PRIMARY KEY NOT NULL,
    nama_hero VARCHAR(50),
    role_hero VARCHAR(30),
    lane VARCHAR(30),
    tingkat_kesulitan VARCHAR(20)
) ENGINE=INNODB;