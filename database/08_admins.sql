-- les admins de test : le comité + le compte admin
INSERT INTO scientifique.utilisateur (id_sso, est_admin) VALUES
  ('antonin', true), ('romain', true), ('baptiste', true), ('admin', true)
ON CONFLICT (id_sso) DO UPDATE SET est_admin = true;