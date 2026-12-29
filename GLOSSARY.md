# BiblioHub

Bibliothèque numérique collaborative où des lecteurs consultent et publient des documents sous licence libre, sous la supervision d'une équipe interne.

## Gouvernance interne

**Administrateur** :
Membre habilité de l'équipe interne qui supervise le catalogue, les comptes et les référentiels depuis le **Back-Office**. C'est l'unique rôle interne : la modération est une mission de l'**Administrateur**, pas un rôle distinct.
_Avoid_: Modérateur, admin BO, super-admin

**Portail d'administration** :
Point d'entrée restreint par lequel un **Administrateur** s'authentifie avant d'accéder au **Back-Office**. Il est distinct de la connexion publique des lecteurs.
_Avoid_: Login admin, page de connexion admin, portail interne

**Back-Office** :
Espace de travail authentifié où l'**Administrateur** exerce ses missions (modération, gestion des comptes, référentiels).
_Avoid_: Console, dashboard admin, espace admin

**Journal d'audit** :
Registre chronologique et inaltérable des connexions et des opérations sensibles réalisées sur le **Portail d'administration** et dans le **Back-Office**.
_Avoid_: Logs de sécurité, historique admin, journal de sécurité
