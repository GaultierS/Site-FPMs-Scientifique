-- outils de test (les photos s'ajoutent depuis la page Gestion > Outils, images dans frontend/public/outils/)
INSERT INTO scientifique.outil (nom, quantite_disponible) VALUES
  ('Marteau',           2),
  ('Scie à métaux',     1),
  ('Coupe-boulons',     1),
  ('Pince universelle', 2),
  ('Perceuse-visseuse', 1)
ON CONFLICT (nom) DO NOTHING;
