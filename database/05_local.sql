-- le local 700 (il aura id_local = 1)
INSERT INTO scientifique.local (nom) VALUES ('Local 700')
ON CONFLICT (nom) DO NOTHING;

-- un utilisateur de test (normalement créé par login.php)
INSERT INTO scientifique.utilisateur (id_sso) VALUES ('raphael')
ON CONFLICT (id_sso) DO NOTHING;

-- deux réservations de test dans la semaine en cours, en heure belge
-- (lundi de cette semaine à minuit, + 1 jour 10 h = mardi 10 h)
INSERT INTO scientifique.reservation (id_sso, id_local, debut, fin, statut, groupe) VALUES
  ('raphael', 1,
   (date_trunc('week', now() AT TIME ZONE 'Europe/Brussels') + interval '1 day 10 hours') AT TIME ZONE 'Europe/Brussels',
   (date_trunc('week', now() AT TIME ZONE 'Europe/Brussels') + interval '1 day 12 hours') AT TIME ZONE 'Europe/Brussels',
   'acceptee', 'Test'),
  ('raphael', 1,
   (date_trunc('week', now() AT TIME ZONE 'Europe/Brussels') + interval '3 days 14 hours') AT TIME ZONE 'Europe/Brussels',
   (date_trunc('week', now() AT TIME ZONE 'Europe/Brussels') + interval '3 days 17 hours') AT TIME ZONE 'Europe/Brussels',
   'en_attente', 'Test');
