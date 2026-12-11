-- les outils du local
CREATE TABLE scientifique.outil (
    id_outil             INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    nom                  TEXT NOT NULL UNIQUE,
    quantite_disponible  INTEGER NOT NULL DEFAULT 0 CHECK (quantite_disponible >= 0),
    photo                BYTEA
);

-- une demande d'emprunt
CREATE TABLE scientifique.panier (
    id_panier      INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    id_sso         TEXT NOT NULL REFERENCES scientifique.utilisateur (id_sso),
    statut         TEXT NOT NULL DEFAULT 'en_attente'
                   CHECK (statut IN ('en_attente', 'pret', 'rendu', 'refuse')),
    date_creation  TIMESTAMPTZ NOT NULL DEFAULT now(),
    commentaire    TEXT
);

-- le contenu d'un panier (outil + quantité)
CREATE TABLE scientifique.panier_outil (
    id_panier  INTEGER NOT NULL REFERENCES scientifique.panier (id_panier) ON DELETE CASCADE,
    id_outil   INTEGER NOT NULL REFERENCES scientifique.outil (id_outil),
    quantite   INTEGER NOT NULL CHECK (quantite > 0),
    PRIMARY KEY (id_panier, id_outil)
);

-- historique des entrées (+) et sorties (-) du stock des outils
CREATE TABLE scientifique.mouvement_outil (
    id_mouvement    INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    id_outil        INTEGER NOT NULL REFERENCES scientifique.outil (id_outil),
    id_sso          TEXT NOT NULL REFERENCES scientifique.utilisateur (id_sso),  -- qui a fait le mouvement
    quantite        INTEGER NOT NULL CHECK (quantite <> 0),                       -- + entrée, - sortie
    motif           TEXT NOT NULL,
    date_mouvement  TIMESTAMPTZ NOT NULL DEFAULT now()
);
