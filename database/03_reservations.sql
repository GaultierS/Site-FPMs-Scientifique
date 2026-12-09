-- les locaux (700 uniquement )
CREATE TABLE scientifique.local (
    id_local      INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    nom           TEXT NOT NULL UNIQUE,
    code_cadenas  TEXT
);

-- demande de créneau
CREATE TABLE scientifique.reservation (
    id_reservation  INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    id_sso          TEXT NOT NULL REFERENCES scientifique.utilisateur (id_sso),
    id_local        INTEGER NOT NULL REFERENCES scientifique.local (id_local),
    debut           TIMESTAMPTZ NOT NULL,
    fin             TIMESTAMPTZ NOT NULL,
    statut          TEXT NOT NULL DEFAULT 'en_attente'
                    CHECK (statut IN ('en_attente', 'acceptee', 'refusee')),
    groupe          TEXT,
    commentaire     TEXT,
    date_demande    TIMESTAMPTZ NOT NULL DEFAULT now(),
    CHECK (fin > debut)
);
