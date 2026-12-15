CREATE TABLE branches (
id BIGSERIAL PRIMARY KEY,
name VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE categories (
id BIGSERIAL PRIMARY KEY,
name VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE books (
id BIGSERIAL PRIMARY KEY,
category_id BIGINT NOT NULL REFERENCES categories(id),
branch_id BIGINT NOT NULL DEFAULT 1 REFERENCES branches(id),
title VARCHAR(255) NOT NULL,
author VARCHAR(255) NOT NULL,
copies INT NOT NULL DEFAULT 1
);

CREATE TABLE customers (
id BIGSERIAL PRIMARY KEY,
name VARCHAR(255) NOT NULL,
email VARCHAR(255) UNIQUE
);

CREATE TABLE employees (
id BIGSERIAL PRIMARY KEY,
name VARCHAR(255) NOT NULL,
email VARCHAR(255) NOT NULL UNIQUE,
status VARCHAR(20) NOT NULL DEFAULT 'available' CHECK (status IN ('available', 'unavailable', 'active')),
phone VARCHAR(20)
);

CREATE TABLE loans (
id BIGSERIAL PRIMARY KEY,
book_id BIGINT NOT NULL REFERENCES books(id),
customer_id BIGINT NOT NULL REFERENCES customers(id),
employee_id BIGINT NOT NULL REFERENCES employees(id),
loaned_at DATE NOT NULL DEFAULT CURRENT_DATE,
returned_at DATE
);

INSERT INTO branches (name) VALUES
('Centrālā bibliotēka'),
('Pārdaugavas filiāle'),
('Teikas filiāle');

INSERT INTO categories (name) VALUES
('Daiļliteratūra'),
('Zinātniskā fantastika'),
('Detektīvi'),
('Vēsture'),
('Bērnu literatūra'),
('Dzeja'),
('Biogrāfijas'),
('Zinātne');

INSERT INTO books (category_id, branch_id, title, author, copies) VALUES
(1, 1, 'Mērnieku laiki', 'Reinis Kaudzīte, Matīss Kaudzīte', 4),
(6, 1, 'Lāčplēsis', 'Andrejs Pumpurs', 3),
(2, 1, 'Ceļojums uz Marsu', 'Jānis Bērziņš', 2),
(3, 1, 'Nāve Vecrīgā', 'Anita Ozola', 5),
(4, 1, 'Latvijas vēsture īsumā', 'Pēteris Krūmiņš', 6),
(5, 1, 'Sprīdītis', 'Anna Brigadere', 3),
(7, 1, 'Raiņa dzīve', 'Ilze Liepiņa', 1),
(8, 1, 'Kā darbojas Visums', 'Andris Kalniņš', 2);

INSERT INTO employees (name, email, status, phone) VALUES
('Laura Ozoliņa', 'laura.ozolina@biblioteka.lv', 'available', '26145873'),
('Mārtiņš Kalniņš', 'martins.kalnins@biblioteka.lv', 'available', '29384712'),
('Inese Bērziņa', 'inese.berzina@biblioteka.lv', 'available', '22617940'),
('Edgars Liepiņš', 'edgars.liepins@biblioteka.lv', 'unavailable', '27759031'),
('Dace Krūmiņa', 'dace.krumina@biblioteka.lv', 'available', '28402296'),
('Aivars Vītols', 'aivars.vitols@biblioteka.lv', 'available', '25938174');

INSERT INTO customers (name, email) VALUES
('Anna Zariņa', 'anna.zarina@epasts.lv'),
('Jānis Ozols', 'janis.ozols@epasts.lv'),
('Kristīne Sproģe', 'kristine.sproge@epasts.lv'),
('Roberts Jansons', 'roberts.jansons@epasts.lv'),
('Līga Āboliņa', 'liga.abolina@epasts.lv'),
('Artūrs Circenis', 'arturs.circenis@epasts.lv'),
('Elīna Vilks', 'elina.vilks@epasts.lv'),
('Gatis Rozītis', 'gatis.rozitis@epasts.lv');

INSERT INTO loans (book_id, customer_id, employee_id, loaned_at, returned_at) VALUES
(5, 3, 2, '2026-11-20', '2026-12-01'),
(1, 7, 4, '2026-11-25', NULL),
(7, 1, 1, '2026-12-02', NULL),
(3, 5, 6, '2026-11-10', '2026-11-24'),
(8, 2, 3, '2026-12-05', NULL);