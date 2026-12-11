<!-- phil-dev source-sha256=2fe8fb0dccd5fc8215198f0a61553c1be90df0f83f1cde9ce7cb48dd65b23a79 -->
# Journal des modifications

[English](CHANGELOG.md)

Tous les changements notables de `phil/redirects-bundle` sont consignés dans ce fichier.

Les mises à jour suivent les principes de [Keep a CHANGELOG](https://keepachangelog.com/).

## 0.1.4-alpha - 2026-12-11

### Sécurité

- Refuse `easycorp/easyadmin-bundle` avant 5.11 quand il est installé, la 5.11 échappant la valeur formatée de
  `ColorField` dans son attribut `title` et bornant le numéro de page d'un index ; les avis corrigés en 5.10.1 et 5.10.2
  (GHSA-c5xv-2j99-45jj, GHSA-79rr-99xc-qph7, GHSA-h56q-w6ch-5948, GHSA-mfxg-4563-r7p4, GHSA-h72x-jh3r-wmqj) restent
  exclus.

### Modifié

- Exige `phil/url` 0.1.6-alpha, publiée en même temps que cette version ; les versions antérieures ne sont plus
  acceptées.

## 0.1.3-alpha - 2026-12-01

### Modifié

- Exige `symfony/serializer`, `symfony/property-access` et `symfony/property-info` 8.2 : les pages lisent leur chaîne de
  requête avec `#[MapQueryString]`, et ont besoin du Serializer de FrameworkBundle, actif dès que `symfony/serializer`
  est installé.

### Corrigé

- Les listes des redirections et du journal des 404 lisent `?page=` dans `PageQuery` avec `#[MapQueryString]` et
  `skip_invalid_attributes` : une valeur qui n'est pas un nombre entier (`?page=abc`, `?page[]=2`) montre la première
  page au lieu de répondre 400, une page inférieure à 1 la première, et une page au-delà de 100 000 la cent millième,
  pour que le décalage de la requête reste borné. `AdminGuard::page()` a disparu.

## 0.1.2-alpha - 2026-11-25

### Modifié

- Exige la dernière version mineure de chaque dépendance (`doctrine/orm` 3.8, `doctrine/dbal` 4.6) et de chaque
  dépendance de développement (`doctrine/doctrine-bundle` 3.4, `twig/twig` 3.31, `easycorp/easyadmin-bundle` 5.10,
  `symfony/service-contracts` 3.8, …). Les dates et les booléens d'une ligne sont lus par les types DBAL eux-mêmes au
  lieu du `Type::getType()` statique, que DBAL 4.6 déclare obsolète.
- Les dépendances de développement exigent `twig/twig` 3.31.1 ou plus récent, qui corrige les avis sur son bac à sable
  publiés le 2026-11-24.
- Les dépendances de développement exigent `easycorp/easyadmin-bundle` 5.10.4 ou plus récent, la version qui corrige
  GHSA-f7rw-7wx5-3c54 : un lien vers une route, comme les liens de menu de ce bundle, passait ses `routeParams` au
  contrôleur de cette route comme arguments.

### Sécurité

- Entre en conflit avec `easycorp/easyadmin-bundle` sous la 5.10.4, la version qui corrige GHSA-f7rw-7wx5-3c54 : une
  application ne peut pas installer ce bundle à côté d'un EasyAdmin vulnérable, qui reste facultatif.

## 0.1.1-alpha - 2026-11-11

### Sécurité

- L'hôte d'une cible est lu par `phil/url`, comme le lit un navigateur : une cible dont l'hôte est une adresse IP,
  écrite en notation pointée (`https://127.0.0.1/`) ou comme un seul nombre (`https://2130706433/`, l'adresse de
  bouclage pour un navigateur), ou un nom seul (`https://intranet/`), ou avec un port hors limites, est refusée comme
  `host` ; le port 0 comme `target_url`.
- L'emplacement que donne une cible absolue est vérifié par `phil/url`, et non plus par `parse_url()`, et envoyé sous
  sa forme canonique : un hôte international sous sa forme ASCII, les segments de points échappés résolus.

### Ajouté

- L'option `allow_localhost`, `false` par défaut : `true`, en développement et dans les tests, permet à une cible, à
  une entrée d'`allowed_hosts` et à un référent d'être sur `localhost` ou sous `.localhost` ; une adresse IP reste
  refusée. `Target::url()`, `Target::fromString()` et `RedirectDraft::rule()` la reçoivent comme `allowLocalhost`,
  `LocationBuilder`, `TargetPolicy`, `NotFoundRecorder`, `Redirects` (avec `allowLocalhost()`) et
  `DbalRedirectRepository` comme leur dernier argument.

### Modifié

- Une cible absolue peut avoir un hôte international, `https://bücher.example/` ; `allowed_hosts` lit ses entrées par
  `phil/url`, pour que `Bücher.example.` le permette, et une entrée qui n'est pas un nom d'hôte seul — avec un chemin,
  un port ou un nom d'utilisateur — ne permet rien.
- Le journal des 404 lit l'hôte d'un référent par `phil/url`, quel que soit son schéma :
  `https://evil.example\@partner.example/` est journalisé sous evil.example, là où `parse_url()` lisait
  partner.example ; un référent avec un nom d'utilisateur ou une adresse IP est journalisé sans hôte, un référent
  international sous sa forme ASCII.
- Le paquet exige `phil/url` 0.1.3.

## 0.1.0-alpha - 2026-11-11

### Ajouté

- `SourcePattern` : un chemin exact, un préfixe comparé segment par segment, une source à jokers (`*` pour un segment,
  un `**` final pour le reste, neuf captures au plus, 32 segments au plus) et une expression régulière de longueur
  bornée, pour un hôte ou tous les hôtes, gardé encodé en pourcentage ; `MatchKind`.
- `Target` : un chemin du site, une URL absolue `http` ou `https`, une route avec ses paramètres
  (`route:name?key=value`) ou aucune, `$1` à `$9` jamais dans un schéma ni un hôte ; `RedirectStatus` (301, 302, 307,
  308, 410) et `QueryPolicy` (abandonner, garder).
- `RedirectRule` et `InvalidRedirect`, dont le motif est une clé de traduction ; `Redirect`, la redirection stockée avec
  ses accès, son dernier accès et ses dates ; `NotFoundEntry`.
- Les ports `RedirectRepository` et `NotFoundLogRepository` et leurs adaptateurs DBAL sur `phil_redirect` et
  `phil_redirect_not_found`, ajoutés au schéma que génère l'ORM par `RedirectSchemaListener` ; `RowReader`.
- `RedirectTable`, indexée par hôte, sorte et premier segment ; `RedirectTableCache`, gardée pour la requête et dans un
  bassin PSR-6 ; `RedirectResolver`, `LocationBuilder` et `Resolution`.
- Le port `RedirectProvider`, les fournisseurs listés dans l'ordre, et `StoredRedirects`.
- `Redirects` : créer, mettre à jour, activer, supprimer, importer et vérifier, par `TargetPolicy` (des cibles externes
  vers des hôtes permis seulement) et `ChainInspector` (les boucles toujours refusées, les chaînes refusées ou bornées) ;
  `RedirectRefused`, `RedirectNotFound`, `RedirectDraft`, `ImportReport` et `Finding`.
- `NotFoundListener` sur `kernel.exception`, avec les écritures après la réponse et son état abandonné sur
  `kernel.reset` ; `OldDomainListener`, `OldDomain` et `OldDomains`.
- Le journal des 404 : `NotFoundRecorder`, `NotFoundHit`, le port `NotFoundFilter`, `DeclaredCrawlerFilter` et, avec
  `phil/bot-detection-bundle`, `RobotVerdictFilter`.
- `RedirectCsv`, et les commandes `phil:redirects:import`, `phil:redirects:export`, `phil:redirects:check` et
  `phil:redirects:purge-404`.
- L'administration : `AdminGuard`, `RedirectAdminController`, `NotFoundAdminController`, `TransferAdminController`,
  leurs routes et leurs gabarits Twig, avec les messages du domaine `phil_redirects` en anglais et en français ;
  `RedirectsAdmin`, les liens d'un menu EasyAdmin.
- La configuration `phil_redirects` : `connection`, `providers`, `allowed_hosts`, `regex`, `chains`, `cache`, `hits`,
  `not_found_log`, `old_domains`, `csv`, `admin` et `clock`.
- La cible de fuzz du comparateur de motifs et le banc d'essai du résolveur sur 10 000 redirections.
- La documentation dans `doc/`, un fichier par sujet, indexée par le README.
- `CONTRIBUTING.md`, `SECURITY.md` et `CODE_OF_CONDUCT.md`.
