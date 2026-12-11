-- les locaux (700 uniquement )
CREATE TABLE scientifique.local (
    id_local      INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    nom           TEXT NOT NULL UNIQUE,
    code_cadenas  TEXT
);

-- les imprimantes du Cercle
CREATE TABLE scientifique.imprimante (
    id_imprimante   INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    modele          TEXT NOT NULL,
    multi_filament  BOOLEAN NOT NULL DEFAULT false
);

-- demande de créneau, pour le local OU pour une imprimante
CREATE TABLE scientifique.reservation (
    id_reservation  INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    id_sso          TEXT NOT NULL REFERENCES scientifique.utilisateur (id_sso),
    id_local        INTEGER REFERENCES scientifique.local (id_local),             -- rempli si c'est le local
    id_imprimante   INTEGER REFERENCES scientifique.imprimante (id_imprimante),   -- rempli si c'est une imprimante
    debut           TIMESTAMPTZ NOT NULL,
    fin             TIMESTAMPTZ NOT NULL,
    statut          TEXT NOT NULL DEFAULT 'en_attente'
                    CHECK (statut IN ('en_attente', 'acceptee', 'refusee', 'indisponible')),
    groupe          TEXT,
    commentaire     TEXT,
    date_demande    TIMESTAMPTZ NOT NULL DEFAULT now(),
    CHECK (fin > debut),
    -- exactement un des deux : soit le local, soit l'imprimante
    CHECK ((id_local IS NOT NULL AND id_imprimante IS NULL)
        OR (id_local IS NULL AND id_imprimante IS NOT NULL))
);
