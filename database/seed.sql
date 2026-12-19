-- =====================================================================
-- seed.sql  -  SummIT Ticketing System (reference data only)
-- Run AFTER schema.sql.
--   psql -d SummIT -f seed.sql
-- Note: OVERRIDING SYSTEM VALUE is needed because the id columns are
-- GENERATED ALWAYS and we keep the original ids.
-- =====================================================================

BEGIN;

SET client_encoding = 'UTF8';


-- departments --

INSERT INTO public.departments (department_id, department_name)
OVERRIDING SYSTEM VALUE VALUES
    (1,  'Sales'),
    (2,  'Marketing'),
    (3,  'IT'),
    (4,  'Editiorial'),
    (6,  'Product'),
    (7,  'Growth'),
    (8,  'Data & Business Intelligence'),
    (9,  'E-Commerce'),
    (10, 'Finance'),
    (11, 'HR'),
    (12, 'Legal'),
    (13, 'Communications');

-- users

INSERT INTO public.users (first_name, last_name, role, job_title_id, username, password_hash, email, created_at)
OVERRIDING SYSTEM VALUE VALUES
    ('Anderson', 'Urbina', 'admin', 8, 'aurbina1', 'Future_Hash', 'aurbina1@example.com', now()),
    ('Jane', 'Smith', 'employee', 2, 'jsmith1', 'Future_Hash', 'jsmith1@example.com', now()),
    ('Alice', 'Johnson', 'employee', 3, 'ajohnson1', 'Future_Hash', 'ajohnson1@example.com', now()),
    ('Bob', 'Williams', 'employee', 5, 'bwilliams1', 'Future_Hash', 'bwilliams1@example.com', now()),
    ('Charlie', 'Brown', 'employee', 7, 'cbrown1', 'Future_Hash', 'cbrown1@example.com', now());

-- assets

INSERT INTO public.assets (asset_name, name_tag, manufacturer_id, asset_model, status, assigned_to_user_id)
OVERRIDING SYSTEM VALUE VALUES
    ('Laptop', 'IT000111', 1, 'HP G8 850', 'In Use', 1),
    ('Desktop', 'IT000122', 2, 'Dell OptiPlex 7070', 'In Use', 2),
    ('Monitor', 'IT000673', 3, 'Samsung Odyssey G7', 'Inventory', NULL),
    ('Printer', 'IT000484', 4, 'Apple AirPrint Pro', 'Retired', NULL),
    ('Tablet', 'IT000785', 5, 'Panasonic Toughpad FZ-G1', 'Suspended', NULL);

-- Ticket --

INSERT INTO public.tickets (title, description, status, impact, asset_id, requestor_id, extra_contact)
OVERRIDING SYSTEM VALUE VALUES
    ('Bob''s Tablet is not booting', 'Bob''s tablet is stuck on the boot screen and is not booting up properly.', 'open', 'high', 10, 4, 1),
    ('Software installation request', 'Requesting installation of new software.', 'tech_working', 'medium', 7, 2, NULL),
    ('Printer jam issue', 'The printer is jammed and not working.', 'closed', 'low', 9, 3, NULL),
    ('Tablet screen flickering', 'The tablet screen is flickering intermittently.', 'cancelled', 'medium', 10, 4, NULL),
    ('Monitor calibration needed', 'The monitor needs calibration for accurate colors.', 'open', 'low', 8, 5, NULL);

-- job_title

INSERT INTO public.job_title (title_id, title_name, department_id)
OVERRIDING SYSTEM VALUE VALUES
    (1,  'Sales Manager',                     1),
    (2,  'Sales Executive',                   1),
    (3,  'Account Manager',                   1),
    (4,  'Marketing Manager',                 2),
    (5,  'Marketing Specialist',              2),
    (6,  'Digital Marketing Executive',       2),
    (7,  'IT Manager',                        3),
    (8,  'Software Developer',                3),
    (9,  'IT Support Specialist',             3),
    (10, 'Editor-in-Chief',                   4),
    (11, 'Content Editor',                    4),
    (12, 'Copywriter',                        4),
    (13, 'Product Manager',                   6),
    (14, 'Product Designer',                  6),
    (15, 'Product Owner',                     6),
    (16, 'Growth Manager',                    7),
    (17, 'Growth Marketing Specialist',       7),
    (18, 'Business Development Manager',      7),
    (19, 'Data Analyst',                      8),
    (20, 'Business Intelligence Analyst',     8),
    (21, 'Data Scientist',                    8),
    (22, 'E-Commerce Manager',                9),
    (23, 'E-Commerce Specialist',             9),
    (24, 'Marketplace Manager',               9),
    (25, 'Finance Manager',                  10),
    (26, 'Financial Analyst',                10),
    (27, 'Accountant',                       10),
    (28, 'HR Manager',                       11),
    (29, 'HR Specialist',                    11),
    (30, 'Talent Acquisition Specialist',    11),
    (31, 'Legal Counsel',                    12),
    (32, 'Legal Officer',                    12),
    (33, 'Compliance Specialist',            12),
    (34, 'Communications Manager',           13),
    (35, 'Public Relations Specialist',      13),
    (36, 'Corporate Communications Officer', 13);

-- manufacturer

INSERT INTO public.manufacturer (manufacturer_id, manufacturer_name)
OVERRIDING SYSTEM VALUE VALUES
    (1, 'HP'),
    (2, 'DELL'),
    (3, 'SAMSUNG'),
    (4, 'APPLE'),
    (5, 'PANASONIC'),
    (6, 'LENOVO'),
    (7, 'KYOCERA');


-- Sequence positions

SELECT pg_catalog.setval(pg_get_serial_sequence('public.departments',  'department_id'),   15, true);
SELECT pg_catalog.setval(pg_get_serial_sequence('public.job_title',    'title_id'),        36, true);
SELECT pg_catalog.setval(pg_get_serial_sequence('public.manufacturer', 'manufacturer_id'),  7, true);
SELECT pg_catalog.setval('public.user_work_id_seq', 10001, false);

COMMIT;