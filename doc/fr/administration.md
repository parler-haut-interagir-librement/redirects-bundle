<!-- phil-dev source-sha256=6da967ad869e8087edbd99f010658be4b3602c472a4f310ffb7ca11be5d6348f -->
# Administration

L'administration est faite de quelques pages Twig sous les routes de `config/routes/admin.php` :

| Route | Page |
|---|---|
| `phil_redirects_admin_list` | Les redirections, les plus récentes en premier, avec une recherche, les accès et le dernier accès ; modifier, activer, désactiver, supprimer |
| `phil_redirects_admin_create` | Le formulaire d'une nouvelle redirection ; `?from=<id>` le remplit à partir d'un chemin du journal des 404 |
| `phil_redirects_admin_edit` | Le formulaire d'une redirection |
| `phil_redirects_admin_toggle`, `phil_redirects_admin_delete` | Les boutons de la liste |
| `phil_redirects_admin_not_found` | Le journal des 404, les plus demandés en premier, chaque chemin avec *Créer une redirection* |
| `phil_redirects_admin_not_found_delete` | Retire un chemin du journal |
| `phil_redirects_admin_export` | Chaque redirection, en téléchargement CSV |
| `phil_redirects_admin_import` | Téléverse un fichier CSV, d'abord essayé sans rien écrire par défaut |

Elle exige Twig, le traducteur, `security.authorization_checker` et `security.csrf.token_manager`.

## Rôle et jeton

Chaque page vérifie `admin.role`. Écrire, changer ou activer une expression régulière exige en plus
`admin.regex_role`, vérifié par `Redirects` sur la redirection qu'il enregistre, et les expressions régulières doivent
être activées ; la désactiver, non. Chaque formulaire porte un jeton CSRF d'identifiant `phil_redirects_admin` ; un
formulaire sans jeton valide est refusé avec une `400`. Chaque enregistrement passe par
`Redirects` : un refus — une boucle, une chaîne, une source déjà prise, un hôte non permis — est affiché sur le
formulaire, dans la langue de l'utilisateur, avec une `422`.

## Mise en page

Hors d'une interface d'administration EasyAdmin, les pages étendent `admin.layout`, un gabarit qui définit les blocs
`title` et `content`. La valeur par défaut est une page HTML dépouillée qui demande aux robots de ne pas l'indexer ; une
application qui a sa propre interface d'administration la fait pointer vers un gabarit de celle-ci. Sur un tableau de
bord EasyAdmin, `admin.layout` ne sert pas : voir plus bas.

```twig
{# templates/admin/redirects.html.twig #}
{% extends 'admin/base.html.twig' %}
{% block title %}{% endblock %}
{% block body %}{% block content %}{% endblock %}{% endblock %}
```

Chaque page reçoit aussi `routes`, le nom de route de chaque page par `list`, `create`, `edit`, `toggle`, `delete`,
`not_found`, `not_found_delete`, `import` et `export` : ceux du bundle, ou ceux du tableau de bord. Une page que
l'application remplace dans `templates/bundles/PhilRedirectsBundle/` fait ses liens par `routes`, afin qu'ils restent
sur le tableau de bord dans une interface d'administration.

## Traductions

Les libellés, résultats et refus sont dans le domaine de traduction `phil_redirects`, en anglais et en français. La
raison d'un refus est la clé `error.<reason>` avec ses paramètres. L'application remplace n'importe quel message dans
son propre fichier `translations/phil_redirects.<locale>.*`.

## Dans une interface d'administration EasyAdmin

Quand EasyAdminBundle (5.11.2 ou plus récent) est enregistré, le bundle greffe les mêmes pages sur chaque tableau de
bord par `#[AdminRoute]`, avec les mêmes rôles, le même jeton, les mêmes refus et les mêmes formulaires. EasyAdmin nomme
leurs routes d'après celle du tableau de bord :

| Route sous le tableau de bord `admin` | Chemin sous celui du tableau de bord | Même page que |
|---|---|---|
| `admin_redirects_list` | `/redirects` | `phil_redirects_admin_list` |
| `admin_redirects_create` | `/redirects/new` | `phil_redirects_admin_create` |
| `admin_redirects_edit` | `/redirects/{id}/edit` | `phil_redirects_admin_edit` |
| `admin_redirects_toggle`, `admin_redirects_delete` | `/redirects/{id}/toggle`, `/redirects/{id}/delete` | `phil_redirects_admin_toggle`, `phil_redirects_admin_delete` |
| `admin_redirects_not_found_list` | `/redirects/not-found` | `phil_redirects_admin_not_found` |
| `admin_redirects_not_found_delete` | `/redirects/not-found/{id}/delete` | `phil_redirects_admin_not_found_delete` |
| `admin_redirects_export` | `/redirects/export` | `phil_redirects_admin_export` |
| `admin_redirects_import` | `/redirects/import` | `phil_redirects_admin_import` |

Sur ces routes, les pages sont rendues dans `@PhilRedirects/easyadmin/layout.html.twig`, avec le menu et le thème du
tableau de bord : le `title` de la page devient le titre de la page et son `content` le bloc `main` d'EasyAdmin ; la
page garde son propre titre, et l'en-tête de contenu d'EasyAdmin est donc omis. Leurs liens et la redirection après un
changement restent sur les routes du même tableau de bord. Importer `config/routes/admin.php` devient alors
facultatif : sans EasyAdmin, ou pour des pages hors de l'interface d'administration, les routes du bundle fonctionnent
comme avant.

Le menu du tableau de bord pointe vers les redirections, le journal des 404 et l'import :

```php
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;
use Phil\RedirectsBundle\Infrastructure\EasyAdmin\RedirectsAdmin;

public function configureMenuItems(): iterable
{
    yield MenuItem::section('Redirects');
    yield from RedirectsAdmin::menuItems();
}
```

`RedirectsAdmin::menuItems()` donne trois `MenuItem::linkTo()` sur les actions `list` et `import` des contrôleurs, avec
les libellés `menu.redirects`, `menu.not_found` et `menu.import` du domaine `phil_redirects`. Couvrez le chemin du
tableau de bord par le pare-feu, comme pour toute page de l'interface d'administration ; chaque page vérifie toujours
`admin.role`.
