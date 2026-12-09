CREATE SCHEMA scientifique;

CREATE TABLE scientifique.utilisateur (
    id_sso                  TEXT PRIMARY KEY,                     -- identifiant SSO
    date_inscription        TIMESTAMPTZ NOT NULL DEFAULT now(),   -- ajouté à la première connexion
    est_admin               BOOLEAN NOT NULL DEFAULT false,
    a_deja_loue_imprimante  BOOLEAN NOT NULL DEFAULT false,
    a_deja_reserve_local    BOOLEAN NOT NULL DEFAULT false
);
