# Garde de session `admin` isolée du garde `web`

Les Administrateurs s'authentifient via le Portail d'administration sur un garde de session dédié `admin` (même provider `users`), et non sur le garde `web` des lecteurs. Ainsi, une connexion sur `/connexion` n'ouvre jamais l'accès au Back-Office, et une déconnexion d'un côté ne ferme pas la session de l'autre. Nous avons accepté de modifier tous les tests et middlewares existants qui supposaient un garde unique, car on réduit ainsi l'impact d'une session lecteur volée ou d'une attaque CSRF, et le Journal d'audit peut attribuer clairement chaque action du Back-Office.

## Considered Options

- **Garde `web` partagé + contrôle de rôle** (situation précédente) : plus simple, mais une seule session couvre le front-office et le Back-Office, et le Portail d'administration ne serait qu'un habillage visuel.
- **Table `admins` séparée** : isolation maximale, mais duplique la gestion des comptes et casse les relations existantes (notifications, documents) ; écartée.
