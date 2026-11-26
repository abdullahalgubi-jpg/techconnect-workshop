-- TechConnect schema and demo data for a new, empty PostgreSQL database.
-- Both sample accounts use the password: password

BEGIN;

CREATE TABLE public.migrations (
    id SERIAL PRIMARY KEY,
    migration VARCHAR(255) NOT NULL,
    batch INTEGER NOT NULL
);

CREATE TABLE public.users (
    id BIGSERIAL PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP(0) WITHOUT TIME ZONE,
    updated_at TIMESTAMP(0) WITHOUT TIME ZONE,
    CONSTRAINT users_email_unique UNIQUE (email)
);

CREATE TABLE public.registrations (
    id BIGSERIAL PRIMARY KEY,
    user_id BIGINT NOT NULL,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(30),
    company VARCHAR(255),
    ticket VARCHAR(20) NOT NULL,
    workshops JSON NOT NULL,
    comments TEXT,
    created_at TIMESTAMP(0) WITHOUT TIME ZONE,
    updated_at TIMESTAMP(0) WITHOUT TIME ZONE,
    CONSTRAINT registrations_user_id_foreign
        FOREIGN KEY (user_id) REFERENCES public.users (id) ON DELETE CASCADE
);

INSERT INTO public.migrations (migration, batch) VALUES
    ('2026_11_26_000001_create_users_table', 1),
    ('2026_11_26_000002_create_registrations_table', 1);

INSERT INTO public.users (name, email, password, created_at, updated_at) VALUES
    ('Workshop Demo', 'attendee@example.test', '$2y$10$1r/vfZa5mstlLRWD3YWL9OL8Ie0qHZ93w7vSXAea693gO.fzXzSuu', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
    ('Second Demo', 'guest@example.test', '$2y$10$M/mDkxzYpOXIXYBGFc5Q6.cl0vP2qdSF8OiJ2P/onmZnb6Fw/ejie', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP);

INSERT INTO public.registrations (
    user_id, name, email, company, ticket, workshops, comments, created_at, updated_at
) VALUES
    ((SELECT id FROM public.users WHERE email = 'attendee@example.test'), 'Workshop Demo', 'attendee@example.test', 'COMP315', 'regular', '["html-css", "javascript"]', NULL, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
    ((SELECT id FROM public.users WHERE email = 'guest@example.test'), 'Second Demo', 'guest@example.test', NULL, 'early', '["python"]', 'Interested in the beginner session.', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP);

COMMIT;
