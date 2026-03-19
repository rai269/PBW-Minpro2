-- ============================================================
-- DATABASE: portfolio_rafanov
-- Jalankan file ini di phpMyAdmin atau MySQL CLI
-- ============================================================

CREATE DATABASE IF NOT EXISTS portfolio_rafanov
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE portfolio_rafanov;

-- ============================================================
-- TABEL: profile
-- Menyimpan data diri utama (1 baris saja)
-- ============================================================
CREATE TABLE IF NOT EXISTS profile (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  name        VARCHAR(100)  NOT NULL,
  role        VARCHAR(100)  NOT NULL,
  tagline     VARCHAR(255)  NOT NULL,
  about_text  TEXT          NOT NULL,
  email       VARCHAR(150)  NOT NULL,
  github_url  VARCHAR(255)  NOT NULL,
  linkedin_url VARCHAR(255) NOT NULL,
  photo       VARCHAR(255)  NOT NULL
);

INSERT INTO profile (name, role, tagline, about_text, email, github_url, linkedin_url, photo) VALUES (
  'Rafanov',
  'CyberSec',
  'Cybersecurity and Machine Learning enthusiast • Linux & Python',
  'Mulawarman University Undergraduate Student on Information System, Focused on Cybersecurity and Machine Learning.',
  'raihanfariznovanto@gmail.com',
  'https://github.com/Rafanov',
  'https://id.linkedin.com/in/raihan-fariz-novanto-b03559340',
  'AyanamiSeriusNjir.jpg'
);

-- ============================================================
-- TABEL: skills
-- Menyimpan data skill + persentase
-- ============================================================
CREATE TABLE IF NOT EXISTS skills (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  name       VARCHAR(100) NOT NULL,
  percentage INT          NOT NULL,
  sort_order INT          DEFAULT 0
);

INSERT INTO skills (name, percentage, sort_order) VALUES
  ('Python',              65, 1),
  ('Linux',               87, 2),
  ('Cisco',               45, 3),
  ('Java',                40, 4),
  ('Penetration Testing', 85, 5),
  ('HTML/CSS',            80, 6);

-- ============================================================
-- TABEL: projects
-- Menyimpan data proyek/organisasi
-- ============================================================
CREATE TABLE IF NOT EXISTS projects (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  name        VARCHAR(150) NOT NULL,
  description TEXT         NOT NULL,
  sort_order  INT          DEFAULT 0
);

INSERT INTO projects (name, description, sort_order) VALUES
  ('2Sec Organization',  'First Mulawarman University Organization Focused on Cybersecurity and CTF', 1),
  ('Firdaus Academy',    'Small Information System Organization Focused on Learning together', 2);

-- ============================================================
-- TABEL: experiences
-- Menyimpan data pengalaman & pendidikan
-- ============================================================
CREATE TABLE IF NOT EXISTS experiences (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  title       VARCHAR(200) NOT NULL,
  period      VARCHAR(100) NOT NULL,
  description TEXT         NOT NULL,
  sort_order  INT          DEFAULT 0
);

INSERT INTO experiences (title, period, description, sort_order) VALUES
  ('CTF Player',                                  '2024 - Present', 'Always join the CTF game but never being Finalist lol', 1),
  ('Mulawarman University - Information System',  '2024 - Present', 'Focused on Cybersecurity and Machine Learning', 2);

-- ============================================================
-- TABEL: certificates
-- Menyimpan data sertifikasi
-- ============================================================
CREATE TABLE IF NOT EXISTS certificates (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  title      VARCHAR(200) NOT NULL,
  issuer     VARCHAR(200) NOT NULL,
  year       CHAR(4)      NOT NULL,
  category   VARCHAR(50)  NOT NULL,
  icon       VARCHAR(100) NOT NULL,
  sort_order INT          DEFAULT 0
);

INSERT INTO certificates (title, issuer, year, category, icon, sort_order) VALUES
  ('HCIA Networking',          'Huawei',                    '2024', 'Network',  'bi-hdd-network',  1),
  ('Ethical Hacker Certificate','Cisco Networking Academy', '2024', 'CyberSec', 'bi-shield-lock',  2),
  ('Linux Unhatched',          'Cisco Networking Academy',  '2024', 'Linux',    'bi-terminal',     3),
  ('Cisco CCNA: Introduction to Networks', 'Cisco Networking Academy', '2024', 'Cisco', 'bi-diagram-3', 4),
  ('Linux Fundamentals',       'TryHackMe',                 '2024', 'Linux',    'bi-cpu',          5),
  ('CTF Participant Certificate','2Sec Organization',        '2024', 'CTF',      'bi-flag',         6);