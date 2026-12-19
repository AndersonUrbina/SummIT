-- =====================================================================
-- schema.sql  -  SummIT Ticketing System (structure only, no data)
-- Run this FIRST, then seed.sql.
-- Target: an empty PostgreSQL database (e.g. SummIT)
--   psql -d SummIT -f schema.sql
-- =====================================================================

BEGIN;

SET client_encoding = 'UTF8';
SET standard_conforming_strings = on;

-- Clean slate (makes this file safe to re-run; WARNING: deletes data)

DROP TABLE IF EXISTS public.tickets      CASCADE;
DROP TABLE IF EXISTS public.assets       CASCADE;
DROP TABLE IF EXISTS public.users        CASCADE;
DROP TABLE IF EXISTS public.manufacturer CASCADE;
DROP TABLE IF EXISTS public.job_title    CASCADE;
DROP TABLE IF EXISTS public.departments  CASCADE;
DROP SEQUENCE IF EXISTS public.user_work_id_seq;


-- Tables --


CREATE TABLE public.departments (
    department_id   bigint GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    department_name character varying(255) NOT NULL,
    CONSTRAINT departments_name_key UNIQUE (department_name)
);

CREATE TABLE public.job_title (
    title_id      bigint GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    title_name    character varying(100) NOT NULL,
    department_id integer NOT NULL,
    CONSTRAINT job_title_title_name_key UNIQUE (title_name),
    CONSTRAINT job_title_department_id_title_name_key UNIQUE (department_id, title_name),
    CONSTRAINT job_title_department_id_fkey FOREIGN KEY (department_id)
        REFERENCES public.departments (department_id) ON DELETE RESTRICT
);

CREATE TABLE public.manufacturers (
    manufacturer_id   bigint GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    manufacturer_name character varying(100) NOT NULL,
    CONSTRAINT manufacturer_manufacturer_name_key UNIQUE (manufacturer_name)
);

CREATE SEQUENCE public.user_work_id_seq
    START WITH 10001
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;

CREATE TABLE public.users (
    user_id      bigint GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    first_name   character varying(100) NOT NULL,
    last_name    character varying(100) NOT NULL,
    role         text NOT NULL DEFAULT 'employee',
    job_title_id integer NOT NULL,
    work_id      integer DEFAULT nextval('public.user_work_id_seq'::regclass),
    created_at   timestamp with time zone NOT NULL DEFAULT now(),
    updated_at   timestamp with time zone NOT NULL DEFAULT now(),
    username     character varying(100) NOT NULL,
    password_hash     character varying(255) NOT NULL,
    email        character varying(100) NOT NULL CHECK (email ~* '^[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}$'),
    CONSTRAINT users_username_key UNIQUE (username),
    CONSTRAINT users_email_key UNIQUE (email),
    CONSTRAINT users_role_check CHECK (role = ANY (ARRAY['admin','employee','vendor'])),
    CONSTRAINT users_work_id_key UNIQUE (work_id),
    CONSTRAINT users_job_title_id_fkey FOREIGN KEY (job_title_id)
        REFERENCES public.job_title (title_id) ON DELETE SET NULL
);

ALTER SEQUENCE public.user_work_id_seq OWNED BY public.users.work_id;

CREATE TABLE public.assets (
    asset_id            bigint GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    asset_name          character varying(100) NOT NULL,
    name_tag            character varying(100) NOT NULL,
    manufacturer_id     integer NOT NULL,
    asset_model         character varying(255) NOT NULL,
    status              text NOT NULL,
    assigned_to_user_id integer NOT NULL,
    created_at          timestamp with time zone NOT NULL DEFAULT now(),
    updated_at          timestamp with time zone NOT NULL DEFAULT now(),
    CONSTRAINT assets_status_check CHECK (status = ANY (ARRAY['In Use','Inventory','Retired','Suspended'])),
    CONSTRAINT assets_manufacturer_id_fkey FOREIGN KEY (manufacturer_id)
        REFERENCES public.manufacturer (manufacturer_id) ON DELETE RESTRICT
);

CREATE TABLE public.tickets (
    ticket_id     bigint GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    title         character varying(255) NOT NULL,
    requestor_id     integer NOT NULL,
    extra_contact integer,
    asset_id      bigint,
    impact        text NOT NULL DEFAULT 'medium',
    priority      smallint GENERATED ALWAYS AS (
        CASE impact
            WHEN 'low'      THEN 4
            WHEN 'medium'   THEN 3
            WHEN 'high'     THEN 2
            WHEN 'critical' THEN 1
            ELSE NULL::integer
        END),
    created_at    timestamp without time zone NOT NULL DEFAULT now(),
    updated_at    timestamp without time zone NOT NULL DEFAULT now(),
    due_date      timestamp without time zone GENERATED ALWAYS AS (
        created_at +
        CASE impact
            WHEN 'critical' THEN '04:00:00'::interval
            WHEN 'high'     THEN '24:00:00'::interval
            WHEN 'medium'   THEN '72:00:00'::interval
            WHEN 'low'      THEN '7 days'::interval
            ELSE NULL::interval
        END),
    description   character varying(350),
    status       text NOT NULL DEFAULT 'open' CHECK (status = ANY (ARRAY['open','tech_working','cancelled','closed'])),
    CONSTRAINT tickets_impact_check CHECK (impact = ANY (ARRAY['low','medium','high','critical'])),
    CONSTRAINT tickets_extra_contact_key UNIQUE (extra_contact),
    CONSTRAINT tickets_asset_id_fkey FOREIGN KEY (asset_id)
        REFERENCES public.assets (asset_id) ON DELETE SET NULL,
    CONSTRAINT tickets_requestor_fkey FOREIGN KEY (requestor_id)
        REFERENCES public.users (user_id) ON DELETE RESTRICT,
    CONSTRAINT tickets_extra_contact_fkey FOREIGN KEY (extra_contact)
        REFERENCES public.users (user_id) ON DELETE SET NULL
);

COMMIT;