from app import create_app
from app.models import db, Local, Etat, Utilisateur

app = create_app()
with app.app_context():
    if not db.session.get(Local, 1):
        db.session.add(Local(id_local=1, nom="Local Principal"))
    if not db.session.get(Etat, 1):
        db.session.add(Etat(id_etat=1, nom="Validée", couleur="#22c55e"))
    if not db.session.get(Utilisateur, "test"):
        db.session.add(Utilisateur(id_sso="test", nom="Test", prenom="Test", email="test@example.com"))
    db.session.commit()
    print("Données de base créées")