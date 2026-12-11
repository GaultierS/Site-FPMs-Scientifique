-- couleurs de filament proposées, l'admin en ajoute ou en supprime
CREATE TABLE scientifique.couleur (
    nom             TEXT PRIMARY KEY
);

-- demande d'impression
CREATE TABLE scientifique.impression (
    id_impression   INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    id_sso          TEXT NOT NULL REFERENCES scientifique.utilisateur (id_sso),
    id_imprimante   INTEGER REFERENCES scientifique.imprimante (id_imprimante),  -- vide tant que pas choisie
    nom_fichier     TEXT NOT NULL,
    fichier         BYTEA NOT NULL,                                               -- le contenu du fichier STL / 3MF
    couleur         TEXT NOT NULL,                                                -- pas de clé étrangère : une couleur supprimée reste dans les anciennes demandes
    poids_g         NUMERIC(8,1),
    duree_min       INTEGER,
    statut          TEXT NOT NULL DEFAULT 'en_attente'
                    CHECK (statut IN ('en_attente', 'en_cours', 'terminee', 'refusee')),
    commentaire     TEXT,
    date_envoi      TIMESTAMPTZ NOT NULL DEFAULT now()
);
