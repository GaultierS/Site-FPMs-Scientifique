-- les imprimantes du Cercle
CREATE TABLE scientifique.imprimante (
    id_imprimante   INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    modele          TEXT NOT NULL,
    multi_filament  BOOLEAN NOT NULL DEFAULT false
);

-- demande d'impression
CREATE TABLE scientifique.impression (
    id_impression   INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    id_sso          TEXT NOT NULL REFERENCES scientifique.utilisateur (id_sso),
    id_imprimante   INTEGER REFERENCES scientifique.imprimante (id_imprimante),  -- vide tant que pas choisie
    nom_fichier     TEXT NOT NULL,
    couleur         TEXT,
    origine_bobine  TEXT NOT NULL CHECK (origine_bobine IN ('bobine_client', 'achat', 'comite')),
    poids_g         NUMERIC(8,1),
    duree_min       INTEGER,
    statut          TEXT NOT NULL DEFAULT 'en_attente'
                    CHECK (statut IN ('en_attente', 'en_cours', 'terminee', 'refusee')),
    commentaire     TEXT,
    date_envoi      TIMESTAMPTZ NOT NULL DEFAULT now()
);
