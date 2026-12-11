-- le local 700 (il aura id_local = 1)
INSERT INTO scientifique.local (nom) VALUES ('Local 700')
ON CONFLICT (nom) DO NOTHING;
