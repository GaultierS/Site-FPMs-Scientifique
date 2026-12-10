-- outils de test (photos dans frontend/public/outils/)
INSERT INTO scientifique.outil (nom, quantite_disponible, photo) VALUES
  ('Marteau',           2, '/outils/marteau.jpg'),
  ('Scie à métaux',     1, '/outils/scie-a-metaux.jpg'),
  ('Coupe-boulons',     1, '/outils/coupe-boulons.jpg'),
  ('Pince universelle', 2, '/outils/pince-universelle.jpg'),
  ('Perceuse-visseuse', 1, '/outils/perceuse-visseuse.jpg')
ON CONFLICT (nom) DO NOTHING;
