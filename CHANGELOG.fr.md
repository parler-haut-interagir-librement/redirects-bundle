<!-- phil-dev source-sha256=90f6da1387cd7011b46908e914eb039ed50605fecb15e5745b9d80b206082b9e -->
# Journal des modifications

[English](CHANGELOG.md)

Tous les changements notables de `phil/redirects-bundle` sont consignés dans ce fichier.

Les mises à jour suivent les principes de [Keep a CHANGELOG](https://keepachangelog.com/).

## 0.2.5-alpha - 2027-01-01

### Corrigé

- Un numéro de page trop grand pour un entier dans l'adresse, `?page=99999999999999999999`, se lit de nouveau comme la
  page la plus lointaine : le Serializer de Symfony 8.2.3 le refuse, et la première page s'affichait.

## 0.2.4-alpha - 2026-12-26

### Sécurité

- Une cellule CSV qui commence par une tabulation, un retour à la ligne, ou l'un des signes `=`, `+`, `-` et `@` en
  pleine largeur, que certains tableurs lisent comme ceux de l'ASCII, est écrite après une apostrophe elle aussi :
  elle pouvait s'exécuter comme une formule. Cette apostrophe est retirée quand le fichier est relu.

### Modifié

- Les dépendances de développement nomment `phil/bench`, qui exécute les bancs d'essai.

## 0.2.3-alpha - 2026-12-22

### Sécurité

- Refuse `twig/twig` avant la 3.32.1 quand il est installé : la version de sécurité de Twig du 2026-12-21 corrige les
  avis sur les versions antérieures, qui ne sont plus acceptées. Les avis corrigés : `CVE-2026-156287` (élevé),
  `CVE-2026-156288`, `CVE-2026-156285` et `CVE-2026-156286`.

## 0.2.2-alpha - 2026-12-18

### Modifié

- Accepte `phil/url` 0.3, la version mineure qu'ouvre sa branche principale, ainsi que 0.1.6 et 0.2.

### Sécurité

- Refuse `symfony/security-core` avant la 8.2.2 quand il est installé : le paquet s'en sert à l'exécution quand
  l'application l'a, et les versions de sécurité de Symfony du 2026-12-16 corrigent les avis sur les versions
  antérieures, qui ne sont plus acceptées. Les avis corrigés : `symfony/security-core` `CVE-2026-149612`,
  `CVE-2026-151742` et `CVE-2026-149627`.

## 0.2.1-alpha - 2026-12-16

### Sécurité

- Exige `symfony/http-foundation`, `symfony/http-kernel`, `symfony/routing` et `symfony/serializer` en 8.2.2 : les
  versions de sécurité de Symfony du 2026-12-16 corrigent les avis sur les versions antérieures, qui ne sont plus
  acceptées. Les avis corrigés : `symfony/http-foundation` `CVE-2026-149603` (élevé), `CVE-2026-149628` (élevé),
  `CVE-2026-151726` (élevé), `CVE-2026-149601`, `CVE-2026-149602`, `CVE-2026-149622`, `CVE-2026-151222` et
  `CVE-2026-150267` ; `symfony/http-kernel` `CVE-2026-149617` (élevé), `CVE-2026-149618`, `CVE-2026-149623`,
  `CVE-2026-149630`, `CVE-2026-149636`, `CVE-2026-149646`, `CVE-2026-150097` et `CVE-2026-151743` ; `symfony/routing`
  `CVE-2026-149619`, `CVE-2026-149620` et `CVE-2026-149621` ; `symfony/serializer` `CVE-2026-149609` (élevé),
  `CVE-2026-149611` (élevé), `CVE-2026-149613` (élevé), `CVE-2026-149614` (élevé), `CVE-2026-151725` (élevé),
  `CVE-2026-149615` et `CVE-2026-149636`.

## 0.2.0-alpha - 2026-12-15

### Sécurité

- Activer une expression régulière depuis la liste de l'administration ne contourne plus son rôle : le bouton d'une
  expression régulière désactivée l'activait pour quiconque avait le rôle de l'administration, sans
  `admin.regex_role`. `Redirects::create()`, `update()` et `enable()` prennent le fait que l'auteur tient ce rôle et
  le vérifient sur la redirection qu'elles enregistrent ; la désactivation reste ouverte à l'administration.
- Refuse `easycorp/easyadmin-bundle` avant la 5.11.2 quand il est installé : la version de sécurité du 2026-12-15
  corrige les avis sur les versions jusqu'à la 5.11.1, dont des actions personnalisées et des formulaires imbriqués qui
  passent outre `setEntityPermission()` ou les voteurs `EA_ACCESS_ENTITY`, la recherche, les filtres et le tri qui
  lisent des champs restreints, et des fichiers téléversés enregistrés sous une extension exécutable ou HTML. Les 22
  avis du 2026-12-15, tous corrigés par la 5.11.2 : `GHSA-6f79-wg5c-74vr` et `GHSA-cvr9-v475-4f6g` (élevés) ;
  `GHSA-3cr4-466w-9j8g`, `GHSA-3mpj-pg6f-9x92`, `GHSA-56hr-3hgv-4vhj`, `GHSA-5gf3-4xf8-c4gv`, `GHSA-7cqh-6xmc-mc82`,
  `GHSA-7jxc-c45j-363w`, `GHSA-8g6j-953x-4wh6`, `GHSA-8p36-cxcp-xg24`, `GHSA-f535-mffv-3hgr`, `GHSA-gv25-jrv5-cqj3`,
  `GHSA-hrrm-67rx-mcwv`, `GHSA-hv2m-4qpv-pj6g`, `GHSA-qgg8-6wx2-m7vw`, `GHSA-rh3m-7xvp-gfxc`, `GHSA-w7f5-c3qg-37r8`,
  `GHSA-wp2c-2c4w-fhmv` et `GHSA-xhhj-2rrf-xx5c` (moyens) ; `GHSA-2jh6-r7qp-8fg4`, `GHSA-3rf5-v82h-xgqv` et
  `GHSA-84qg-g3px-fp77` (faibles).

### Ajouté

- L'administration dans une interface d'administration EasyAdmin : quand EasyAdminBundle 5.11 ou plus récent est
  enregistré, `RedirectAdminController`, `NotFoundAdminController` et `TransferAdminController` sont greffés sur chaque
  tableau de bord par `#[AdminRoute]` (`admin_redirects_list`, `admin_redirects_not_found_list`,
  `admin_redirects_import` et les autres sous un tableau de bord dont la route est `admin`), avec les mêmes rôles, le
  même jeton et les mêmes formulaires, rendus dans `@PhilRedirects/easyadmin/layout.html.twig` ; leurs liens et la
  redirection après un changement restent sur le tableau de bord. Les routes propres du bundle fonctionnent comme
  avant, sans EasyAdmin.
- `RedirectsAdmin::routes()` et `RedirectsAdmin::dashboardRoute()`, les routes d'une requête, et
  `RedirectsAdmin::LAYOUT`.
- `RedirectAdminController::TOGGLE_ROUTE`, `DELETE_ROUTE` et `ID`, `NotFoundAdminController::DELETE_ROUTE` et
  `TransferAdminController::EXPORT_ROUTE`, partagés par `config/routes/admin.php` et les routes d'un tableau de bord.
- Les gabarits d'administration reçoivent `routes`, le nom de route de chaque page pour la requête.

### Modifié

- `RedirectsAdmin::menuItems()` pointe vers les contrôleurs (`MenuItem::linkTo()`) plutôt que vers les routes du bundle
  (`MenuItem::linkToRoute()`) : les liens ouvrent les pages dans le tableau de bord.
- `AdminGuard::render()` et `AdminGuard::seeOther()` prennent d'abord la requête ; `seeOther()` prend une page de
  `RedirectsAdmin::ROUTES` plutôt qu'un nom de route.
- Les gabarits d'administration font leurs liens par `routes` plutôt que par les noms de route du bundle ; une
  application qui remplace une page devrait faire de même, pour que ses liens restent sur un tableau de bord EasyAdmin.
- La section sur la mise en page de [la documentation d'administration](doc/fr/administration.md) décrit l'interface
  d'administration EasyAdmin.
- Accepte `phil/url` 0.2, la version mineure qu'ouvre sa branche principale, ainsi que 0.1.6.

### Corrigé

- Une redirection enregistrée se modifie, s'active et se désactive de nouveau : la vérification d'une source déjà prise
  comparait la redirection modifiée par objet plutôt que par identifiant, et refusait donc tout changement relu de la
  base de données.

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
