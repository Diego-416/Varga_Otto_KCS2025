CREATE DATABASE `VARGA_OTTO_KCS2025`
CHARACTER SET utf8
COLLATE utf8_hungarian_ci;



USE `VARGA_OTTO_KCS2025`;

CREATE TABLE Statusz (
  ID TINYINT PRIMARY KEY NOT NULL AUTO_INCREMENT,
  Statusz VARCHAR(100) UNIQUE NOT NULL,
  Szin VARCHAR(100) NOT NULL
);

CREATE TABLE Szeria (
  SzeriaSzam VARCHAR(20) PRIMARY KEY
)


CREATE TABLE Termek (
  
  ID TINYINT PRIMARY KEY NOT NULL AUTO_INCREMENT,
  SzeriaSzam VARCHAR(20),
  Gyarto VARCHAR(100) NOT NULL,
  Tipus VARCHAR (100) NOT NULL,
  LeadasDatum DATE DEFAULT CURRENT_DATE(),
  Statusz VARCHAR(100) DEFAULT 'Beérkezett',
  StatuszValtozas DATE DEFAULT CURRENT_DATE(),

  CONSTRAINT FK_Statusz_Statusz FOREIGN KEY (Statusz) REFERENCES Statusz(Statusz),
  CONSTRAINT FK_Szeriaszam_Szeriaszam FOREIGN KEY (SzeriaSzam) REFERENCES Szeria(SzeriaSzam)
);

CREATE TABLE `Kapcsolattarto` (

  ID TINYINT PRIMARY KEY NOT NULL AUTO_INCREMENT,
  TermekAzonosito VARCHAR(20),
  Vnev VARCHAR(100) NOT NULL,
  Knev VARCHAR(100) NOT NULL,
  Unev VARCHAR(200) DEFAULT 'N.A.',
  Telefon VARCHAR (20) NOT NULL,
  Email VARCHAR (100) NOT NULL,

  CONSTRAINT FK_Termekazonosito_Szeriaszam FOREIGN KEY (TermekAzonosito) REFERENCES Termek(SzeriaSzam)
);



INSERT INTO Statusz (Statusz,Szin) VALUES 
('Beérkezett','blue'),
('Hibafeltárás','red'),
('Alkatrész beszerzés alatt','orange'),
('Javítás','purple'),
('Kész','green');


INSERT INTO Szeria VALUES
('SN1234567'),
('98120AS'),
('SCN00349');




INSERT INTO Termek (SzeriaSzam, Gyarto, Tipus) VALUES
('SN1234567', 'Samsung', 'TV'),
('98120AS', 'LG', 'Mosógép'),
('SCN00349', 'Lenovo', 'Laptop');


INSERT INTO Kapcsolattarto (TermekAzonosito,  Vnev , Knev, Unev, Telefon, Email) VALUES
('SN1234567', 'Kis', 'Lajos', DEFAULT, '06304585225', 'kislajos@gmail.com'),
('98120AS', 'Nagy', 'Árpád', DEFAULT, '06304585225', 'kislajos@gmail.com'),
('SCN00349', 'Balogh', 'Edina', DEFAULT, '06304523482', 'baloghedina@gmail.com');




