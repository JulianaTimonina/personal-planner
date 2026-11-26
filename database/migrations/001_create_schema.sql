BEGIN;

CREATE TABLE users (
    id integer GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    email text NOT NULL UNIQUE,
    password_hash text NOT NULL
);

CREATE TABLE plans (
    id integer GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    user_id integer NOT NULL REFERENCES users (id),
    title text NOT NULL CHECK (btrim(title) <> ''),
    description text,
    due_date date,
    priority smallint CHECK (priority BETWEEN 1 AND 3),
    color text NOT NULL DEFAULT '#DBEAFE'
        CHECK (color IN ('#DBEAFE', '#DCFCE7', '#FEF3C7', '#FCE7F3', '#EDE9FE')),
    UNIQUE (user_id, id)
);

CREATE TABLE tasks (
    id integer GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    user_id integer NOT NULL REFERENCES users (id),
    plan_id integer,
    title text NOT NULL CHECK (btrim(title) <> ''),
    due_date date,
    priority smallint CHECK (priority BETWEEN 1 AND 3),
    is_completed boolean NOT NULL DEFAULT false,
    FOREIGN KEY (user_id, plan_id) REFERENCES plans (user_id, id) ON DELETE CASCADE
);

CREATE INDEX tasks_user_id_plan_id_idx ON tasks (user_id, plan_id);

COMMIT;
