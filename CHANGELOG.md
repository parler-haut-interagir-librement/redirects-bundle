# Changelog

[Français](CHANGELOG.fr.md)

All notable changes to `phil/redirects-bundle` will be documented in this file.

Updates should follow the [Keep a CHANGELOG](https://keepachangelog.com/) principles.

## 0.2.5-alpha - 2027-01-01

### Fixed

- A page number of the query string too large for an integer, `?page=99999999999999999999`, reads as the furthest page
  again: the Serializer of Symfony 8.2.3 refuses it, and the first page was shown.

## 0.2.4-alpha - 2026-12-26

### Security

- A CSV cell that starts with a tab, a line break, or one of the signs `=`, `+`, `-` and `@` in full width, which some
  spreadsheets read as the ASCII ones, is written after an apostrophe too: it could run as a formula. That apostrophe
  is dropped when the file is read back.

### Changed

- The development requirements name `phil/bench`, which runs the benchmarks.

## 0.2.3-alpha - 2026-12-22

### Security

- Refuses `twig/twig` before 3.32.1 when installed: the security release of Twig of 2026-12-21 fixes the advisories on
  the earlier versions, which are no longer accepted. The advisories fixed: `CVE-2026-156287` (high), `CVE-2026-156288`,
  `CVE-2026-156285` and `CVE-2026-156286`.

## 0.2.2-alpha - 2026-12-18

### Changed

- Accepts `phil/url` 0.3, the minor version its main branch opens, as well as 0.1.6 and 0.2.

### Security

- Refuses `symfony/security-core` before 8.2.2 when installed: the package runs it when the application has it, and the
  security releases of Symfony of 2026-12-16 fix the advisories on the earlier versions, which are no longer accepted.
  The advisories fixed: `symfony/security-core` `CVE-2026-149612`, `CVE-2026-151742` and `CVE-2026-149627`.

## 0.2.1-alpha - 2026-12-16

### Security

- Requires `symfony/http-foundation`, `symfony/http-kernel`, `symfony/routing` and `symfony/serializer` 8.2.2: the
  security releases of Symfony of 2026-12-16 fix the advisories on the earlier versions, which are no longer accepted.
  The advisories fixed: `symfony/http-foundation` `CVE-2026-149603` (high), `CVE-2026-149628` (high), `CVE-2026-151726`
  (high), `CVE-2026-149601`, `CVE-2026-149602`, `CVE-2026-149622`, `CVE-2026-151222` and `CVE-2026-150267`;
  `symfony/http-kernel` `CVE-2026-149617` (high), `CVE-2026-149618`, `CVE-2026-149623`, `CVE-2026-149630`,
  `CVE-2026-149636`, `CVE-2026-149646`, `CVE-2026-150097` and `CVE-2026-151743`; `symfony/routing` `CVE-2026-149619`,
  `CVE-2026-149620` and `CVE-2026-149621`; `symfony/serializer` `CVE-2026-149609` (high), `CVE-2026-149611` (high),
  `CVE-2026-149613` (high), `CVE-2026-149614` (high), `CVE-2026-151725` (high), `CVE-2026-149615` and `CVE-2026-149636`.

## 0.2.0-alpha - 2026-12-15

### Security

- Enabling a regular expression from the list of the administration no longer skips its role: the button of a
  disabled regular expression turned it on for anyone with the role of the administration, without
  `admin.regex_role`. `Redirects::create()`, `update()` and `enable()` take whether the author holds that role and
  check it on the redirect they save; disabling one stays open to the administration.
- Refuses `easycorp/easyadmin-bundle` before 5.11.2 when it is installed: the security release of 2026-12-15 fixes the
  advisories on the versions up to 5.11.1, among them custom actions and nested forms that bypass
  `setEntityPermission()` or the `EA_ACCESS_ENTITY` voters, search, filters and sorting that read restricted fields, and
  uploaded files saved under an executable or HTML extension. The 22 advisories of 2026-12-15, all fixed in 5.11.2:
  `GHSA-6f79-wg5c-74vr` and `GHSA-cvr9-v475-4f6g` (high); `GHSA-3cr4-466w-9j8g`, `GHSA-3mpj-pg6f-9x92`,
  `GHSA-56hr-3hgv-4vhj`, `GHSA-5gf3-4xf8-c4gv`, `GHSA-7cqh-6xmc-mc82`, `GHSA-7jxc-c45j-363w`, `GHSA-8g6j-953x-4wh6`,
  `GHSA-8p36-cxcp-xg24`, `GHSA-f535-mffv-3hgr`, `GHSA-gv25-jrv5-cqj3`, `GHSA-hrrm-67rx-mcwv`, `GHSA-hv2m-4qpv-pj6g`,
  `GHSA-qgg8-6wx2-m7vw`, `GHSA-rh3m-7xvp-gfxc`, `GHSA-w7f5-c3qg-37r8`, `GHSA-wp2c-2c4w-fhmv` and `GHSA-xhhj-2rrf-xx5c`
  (moderate); `GHSA-2jh6-r7qp-8fg4`, `GHSA-3rf5-v82h-xgqv` and `GHSA-84qg-g3px-fp77` (low).

### Added

- The administration in an EasyAdmin back office: with EasyAdminBundle 5.11 or later registered,
  `RedirectAdminController`, `NotFoundAdminController` and `TransferAdminController` are grafted on every dashboard
  through `#[AdminRoute]` (`admin_redirects_list`, `admin_redirects_not_found_list`, `admin_redirects_import` and the
  others under a dashboard whose route is `admin`), with the same roles, token and forms, rendered in
  `@PhilRedirects/easyadmin/layout.html.twig`; their links and the redirection after a change stay on the dashboard.
  The bundle's own routes work as before, without EasyAdmin.
- `RedirectsAdmin::routes()` and `RedirectsAdmin::dashboardRoute()`, the routes of a request, and
  `RedirectsAdmin::LAYOUT`.
- `RedirectAdminController::TOGGLE_ROUTE`, `DELETE_ROUTE` and `ID`, `NotFoundAdminController::DELETE_ROUTE` and
  `TransferAdminController::EXPORT_ROUTE`, shared by `config/routes/admin.php` and the routes of a dashboard.
- The administration templates receive `routes`, the route name of each page for the request.

### Changed

- `RedirectsAdmin::menuItems()` links to the controllers (`MenuItem::linkTo()`) instead of the bundle's routes
  (`MenuItem::linkToRoute()`): the links open the pages inside the dashboard.
- `AdminGuard::render()` and `AdminGuard::seeOther()` take the request first; `seeOther()` takes a page of
  `RedirectsAdmin::ROUTES` instead of a route name.
- The administration templates link through `routes` instead of the bundle's route names; an application that
  overrides a page should do the same, for its links to stay on an EasyAdmin dashboard.
- The section on the layout in [the administration documentation](doc/administration.md) describes the EasyAdmin back
  office.
- Accepts `phil/url` 0.2, the minor version its main branch opens, as well as 0.1.6.

### Fixed

- A stored redirect can be edited, enabled and disabled again: the check of a source already taken compared the
  redirect being changed by object rather than by id, and so refused every change read back from the database.

## 0.1.4-alpha - 2026-12-11

### Security

- Refuses `easycorp/easyadmin-bundle` before 5.11 when it is installed, 5.11 escaping the formatted value of
  `ColorField` in its `title` attribute and bounding the page number of an index; the advisories fixed in 5.10.1 and
  5.10.2 (GHSA-c5xv-2j99-45jj, GHSA-79rr-99xc-qph7, GHSA-h56q-w6ch-5948, GHSA-mfxg-4563-r7p4, GHSA-h72x-jh3r-wmqj) stay
  excluded.

### Changed

- Requires `phil/url` 0.1.6-alpha, released beside this version; earlier versions are no longer accepted.

## 0.1.3-alpha - 2026-12-01

### Changed

- Requires `symfony/serializer`, `symfony/property-access` and `symfony/property-info` 8.2: the pages read their query
  string with `#[MapQueryString]`, and need the Serializer of FrameworkBundle, on whenever `symfony/serializer` is
  installed.

### Fixed

- The lists of the redirects and of the 404 log read `?page=` into `PageQuery` with `#[MapQueryString]` and
  `skip_invalid_attributes`: a value that is not a whole number (`?page=abc`, `?page[]=2`) shows the first page instead
  of answering 400, a page below 1 the first, and a page above 100 000 the 100 000th, so that the offset of the query
  stays bounded. `AdminGuard::page()` is gone.

## 0.1.2-alpha - 2026-11-25

### Changed

- Requires the latest minor of each dependency (`doctrine/orm` 3.8, `doctrine/dbal` 4.6), and of each development
  requirement (`doctrine/doctrine-bundle` 3.4, `twig/twig` 3.31, `easycorp/easyadmin-bundle` 5.10,
  `symfony/service-contracts` 3.8, …). The dates and booleans of a row are read by the DBAL types themselves instead
  of the static `Type::getType()`, which DBAL 4.6 deprecates.
- The development requirements take `twig/twig` 3.31.1 or later, which fixes the advisories of its sandbox published on
  2026-11-24.
- The development requirements take `easycorp/easyadmin-bundle` 5.10.4 or later, the release that fixes
  GHSA-f7rw-7wx5-3c54: a link to a route, like the menu links of this bundle, passed its `routeParams` to the controller
  of that route as arguments.

### Security

- Conflicts with `easycorp/easyadmin-bundle` below 5.10.4, the release that fixes GHSA-f7rw-7wx5-3c54: an application
  cannot install this bundle next to a vulnerable EasyAdmin, which stays optional.

## 0.1.1-alpha - 2026-11-11

### Security

- The host of a target is read by `phil/url`, as a browser reads it: a target whose host is an IP address, written
  dotted (`https://127.0.0.1/`) or as a single number (`https://2130706433/`, the loopback address to a browser), or
  a single name (`https://intranet/`), or with a port out of range, is refused as a `host`; port 0 as a `target_url`.
- The location an absolute target gives is checked by `phil/url`, no longer by `parse_url()`, and sent in its
  canonical form: an international host in its ASCII form, the escaped dot segments resolved.

### Added

- The option `allow_localhost`, `false` by default: `true`, in development and tests, lets a target, an entry of
  `allowed_hosts` and a referrer be on `localhost` or under `.localhost`; an IP address stays refused. `Target::url()`,
  `Target::fromString()` and `RedirectDraft::rule()` take it as `allowLocalhost`, `LocationBuilder`, `TargetPolicy`,
  `NotFoundRecorder`, `Redirects` (with `allowLocalhost()`) and `DbalRedirectRepository` as their last argument.

### Changed

- An absolute target may have an international host, `https://bücher.example/`; `allowed_hosts` reads its entries
  by `phil/url`, so that `Bücher.example.` allows it, and an entry that is no host name alone — with a path, a port
  or a user name — allows nothing.
- The 404 log reads the host of a referrer by `phil/url`, whatever its scheme: `https://evil.example\@partner.example/`
  is logged under evil.example, where `parse_url()` read partner.example; a referrer with a user name or an IP
  address is logged without a host, an international one under its ASCII form.
- The package requires `phil/url` 0.1.3.

## 0.1.0-alpha - 2026-11-11

### Added

- `SourcePattern`: an exact path, a prefix matched segment by segment, a wildcard source (`*` for one segment, a last
  `**` for the rest, nine captures at most, 32 segments at most) and a regular expression of bounded length, for one
  host or every host, kept percent-encoded; `MatchKind`.
- `Target`: a path of the site, an absolute `http` or `https` URL, a route with its parameters (`route:name?key=value`)
  or none, `$1` to `$9` never in a scheme or a host; `RedirectStatus` (301, 302, 307, 308, 410) and `QueryPolicy`
  (drop, keep).
- `RedirectRule` and `InvalidRedirect`, whose reason is a translation key; `Redirect`, the stored redirect with its
  hits, last hit and dates; `NotFoundEntry`.
- The `RedirectRepository` and `NotFoundLogRepository` ports and their DBAL adapters on `phil_redirect` and
  `phil_redirect_not_found`, added to the schema the ORM generates by `RedirectSchemaListener`; `RowReader`.
- `RedirectTable`, indexed by host, kind and first segment; `RedirectTableCache`, kept for the request and in a PSR-6
  pool; `RedirectResolver`, `LocationBuilder` and `Resolution`.
- The `RedirectProvider` port, the providers listed in order, and `StoredRedirects`.
- `Redirects`: create, update, enable, delete, import and check, through `TargetPolicy` (external targets to allowed
  hosts only) and `ChainInspector` (loops always refused, chains refused or bounded); `RedirectRefused`,
  `RedirectNotFound`, `RedirectDraft`, `ImportReport` and `Finding`.
- `NotFoundListener` on `kernel.exception`, with the writes after the response and its state dropped on `kernel.reset`;
  `OldDomainListener`, `OldDomain` and `OldDomains`.
- The 404 log: `NotFoundRecorder`, `NotFoundHit`, the `NotFoundFilter` port, `DeclaredCrawlerFilter` and, with
  `phil/bot-detection-bundle`, `RobotVerdictFilter`.
- `RedirectCsv`, and the commands `phil:redirects:import`, `phil:redirects:export`, `phil:redirects:check` and
  `phil:redirects:purge-404`.
- The administration: `AdminGuard`, `RedirectAdminController`, `NotFoundAdminController`, `TransferAdminController`,
  their routes and Twig templates, with the messages of the `phil_redirects` domain in English and French;
  `RedirectsAdmin`, the links of an EasyAdmin menu.
- The configuration `phil_redirects`: `connection`, `providers`, `allowed_hosts`, `regex`, `chains`, `cache`, `hits`,
  `not_found_log`, `old_domains`, `csv`, `admin` and `clock`.
- The fuzz target of the pattern matcher and the benchmark of the resolver on 10,000 redirects.
- The documentation in `doc/`, one file per topic, indexed by the README.
- `CONTRIBUTING.md`, `SECURITY.md` and `CODE_OF_CONDUCT.md`.
