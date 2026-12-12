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
    date_creation  TIMESTAMPTZ NOT NULL DEFAULT now()
);

-- le contenu d'un panier (outil + quantité)
CREATE TABLE scientifique.panier_outil (
    id_panier  INTEGER NOT NULL REFERENCES scientifique.panier (id_panier) ON DELETE CASCADE,
    id_outil   INTEGER NOT NULL REFERENCES scientifique.outil (id_outil),
    quantite   INTEGER NOT NULL CHECK (quantite > 0),
    PRIMARY KEY (id_panier, id_outil)
);

-- historique des entrées (+) et sorties (-) du stock des outils
CREATE TABLE scientifique.variation_stock_outil (
    id_variation    INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    id_outil        INTEGER NOT NULL REFERENCES scientifique.outil (id_outil),
    id_sso          TEXT NOT NULL REFERENCES scientifique.utilisateur (id_sso),  -- qui a changé le stock
    quantite        INTEGER NOT NULL CHECK (quantite <> 0),                       -- + entrée, - sortie
    motif           TEXT NOT NULL,
    date_variation  TIMESTAMPTZ NOT NULL DEFAULT now()
);
