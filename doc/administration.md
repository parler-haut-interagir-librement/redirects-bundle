# Administration

The administration is a few Twig pages under the routes of `config/routes/admin.php`:

| Route | Page |
|---|---|
| `phil_redirects_admin_list` | The redirects, the latest first, with a search, the hits and the last hit; edit, enable, disable, delete |
| `phil_redirects_admin_create` | The form of a new redirect; `?from=<id>` fills it from a path of the 404 log |
| `phil_redirects_admin_edit` | The form of a redirect |
| `phil_redirects_admin_toggle`, `phil_redirects_admin_delete` | The buttons of the list |
| `phil_redirects_admin_not_found` | The 404 log, the most requested first, each path with *Create a redirect* |
| `phil_redirects_admin_not_found_delete` | Removes a path from the log |
| `phil_redirects_admin_export` | Every redirect as a CSV download |
| `phil_redirects_admin_import` | Uploads a CSV file, tried first without writing anything by default |

It needs Twig, the translator, `security.authorization_checker` and `security.csrf.token_manager`.

## Role and token

Every page checks `admin.role`. Writing, changing or enabling a regular expression needs `admin.regex_role` on top,
checked by `Redirects` on the redirect it saves, and regular expressions must be enabled; disabling one does not.
Every form carries a CSRF token of id `phil_redirects_admin`; a form without a valid one is refused with a `400`.
Every save goes through `Redirects`: a refusal — a loop, a chain, a source already taken, a host not allowed — is
shown on the form, in the user's language, with a `422`.

## Layout

Outside an EasyAdmin back office, the pages extend `admin.layout`, a template that defines the `title` and `content`
blocks. The default is a bare HTML page that asks robots not to index it; an application with a back office of its own
points it to a template of that back office. On an EasyAdmin dashboard, `admin.layout` is not used: see below.

```twig
{# templates/admin/redirects.html.twig #}
{% extends 'admin/base.html.twig' %}
{% block title %}{% endblock %}
{% block body %}{% block content %}{% endblock %}{% endblock %}
```

Every page also receives `routes`, the route name of each page by `list`, `create`, `edit`, `toggle`, `delete`,
`not_found`, `not_found_delete`, `import` and `export`: the bundle's, or the dashboard's. A page the application
overrides in `templates/bundles/PhilRedirectsBundle/` links through it, so that its links stay on the dashboard in a
back office.

## Translations

The labels, outcomes and refusals are in the `phil_redirects` translation domain, in English and French. A refusal's
reason is the key `error.<reason>` with its parameters. An application overrides any message in its own
`translations/phil_redirects.<locale>.*` file.

## In an EasyAdmin back office

With EasyAdminBundle (5.11.2 or later) registered, the bundle grafts the same pages on every dashboard through
`#[AdminRoute]`, with the same roles, token, refusals and forms. EasyAdmin names their routes after the dashboard's:

| Route under the dashboard `admin` | Path under the dashboard's | Same page as |
|---|---|---|
| `admin_redirects_list` | `/redirects` | `phil_redirects_admin_list` |
| `admin_redirects_create` | `/redirects/new` | `phil_redirects_admin_create` |
| `admin_redirects_edit` | `/redirects/{id}/edit` | `phil_redirects_admin_edit` |
| `admin_redirects_toggle`, `admin_redirects_delete` | `/redirects/{id}/toggle`, `/redirects/{id}/delete` | `phil_redirects_admin_toggle`, `phil_redirects_admin_delete` |
| `admin_redirects_not_found_list` | `/redirects/not-found` | `phil_redirects_admin_not_found` |
| `admin_redirects_not_found_delete` | `/redirects/not-found/{id}/delete` | `phil_redirects_admin_not_found_delete` |
| `admin_redirects_export` | `/redirects/export` | `phil_redirects_admin_export` |
| `admin_redirects_import` | `/redirects/import` | `phil_redirects_admin_import` |

On these routes the pages render in `@PhilRedirects/easyadmin/layout.html.twig`, inside the dashboard's menu and
theme: the page's `title` becomes the page title and its `content` EasyAdmin's `main` block; the page keeps its own
heading, so EasyAdmin's content header is left out. Their links and the redirection after a change stay on the routes
of the same dashboard. Importing `config/routes/admin.php` is then optional: without EasyAdmin, or for pages outside
the back office, the bundle's routes work as before.

The dashboard's menu links to the redirects, the 404 log and the import:

```php
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;
use Phil\RedirectsBundle\Infrastructure\EasyAdmin\RedirectsAdmin;

public function configureMenuItems(): iterable
{
    yield MenuItem::section('Redirects');
    yield from RedirectsAdmin::menuItems();
}
```

`RedirectsAdmin::menuItems()` gives three `MenuItem::linkTo()` on the controllers' `list` and `import` actions,
labelled `menu.redirects`, `menu.not_found` and `menu.import` of the `phil_redirects` domain. Cover the dashboard's path
with the firewall, as for any page of the back office; every page still checks `admin.role`.
