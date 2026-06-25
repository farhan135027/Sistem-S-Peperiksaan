CREATE DATABASE farhan;

USE farhan;

CREATE TABLE pengguna (
    namapengguna VARCHAR(64) PRIMARY KEY,
    katalaluan VARCHAR(64) NOT NULL
);

CREATE TABLE pelajar (
    nomborkadpengenalan VARCHAR(12) PRIMARY KEY,
    namapenuh VARCHAR(64) NOT NULL,
    kelas VARCHAR(64) NOT NULL
);

CREATE TABLE peperiksaan (
    kodpeperiksaan VARCHAR(64) PRIMARY KEY,
    namapeperiksaan VARCHAR(64) NOT NULL
);

CREATE TABLE pelajarpeperiksaan (
    nomborkadpengenalan VARCHAR(12) NOT NULL,
    kodpeperiksaan VARCHAR(64) NOT NULL,
    CONSTRAINT pelajarpeperiksaankp PRIMARY KEY (nomborkadpengenalan, kodpeperiksaan),
    FOREIGN KEY (nomborkadpengenalan) REFERENCES pelajar (nomborkadpengenalan),
    FOREIGN KEY (kodpeperiksaan) REFERENCES peperiksaan (kodpeperiksaan),
    subjek TEXT NOT NULL
);