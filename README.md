# Ocampan Holdings

A single-page corporate website built with Jekyll and hosted on GitHub Pages.
Production: **https://www.ocampan.com**.

The site uses only local HTML, CSS, and SVG assets: no JavaScript runtime,
analytics, cookies, external fonts, PHP, database, contact form, or mail service.
Contact is a standard link to **hello@ocampan.com**. The mailbox itself must
continue to be hosted by your existing email provider; Pages does not host email.

## Project layout

- `site/`: the **only** published source. Homepage, layout, CSS, favicon, 404,
  robots.txt, and sitemap.
- `_config.yml`: company name, description, email, canonical domain, and Jekyll settings.
- `test/site_test.rb`: generated-output checks, including a strict published-file allowlist.
- `.github/workflows/pages.yml`: PR validation and production deployment.
- `Gemfile`, `Gemfile.lock`, and `.ruby-version`: reproducible Ruby/Jekyll dependencies.

The old PHP application, tools, news, contact form, Composer dependencies, Docker
configuration, and GitLab configuration have been removed from `main`. The local
`legacy-php` branch preserves the last committed PHP site; it is an archive, not
a deployment source. Publish that backup to GitHub before retiring the old host:

```sh
git push origin legacy-php
```

Inspect archived files with `git show legacy-php:path/to/file` or use a separate
worktree. Do not merge the archive back into `main` or enable its old deployment
pipeline. The backup contains committed files only, not ignored server configuration,
mail, or other hosting data.

## Local development

Use Ruby 3.3 (see `.ruby-version`) and Bundler. Do not use macOS's system Ruby 2.6.

```sh
bundle install
bundle exec jekyll serve --host 127.0.0.1
```

Open http://127.0.0.1:4000. Restart the server after changing `_config.yml`.
Edit company copy in `site/index.html`, presentation in `site/assets/css/main.css`,
and shared markup in `site/_layouts/default.html`.

Run the same checks as CI:

```sh
JEKYLL_ENV=production bundle exec jekyll build --trace
bundle exec ruby test/site_test.rb
JEKYLL_ENV=production bundle exec jekyll build --baseurl /homepage --destination _site-preview --trace
SITE_DESTINATION=_site-preview SITE_BASEURL=/homepage bundle exec ruby test/site_test.rb
```

Commit `Gemfile.lock` when updating gems. Generated sites and installed gems are ignored.

## Deployment and first launch

GitHub is the deployment source of truth: **Ocampan/homepage**, branch **main**.
The `origin` remote points to `git@github.com:ocampan/homepage.git`.
Only `main` can deploy; archive and feature branches cannot publish the new site.

### 1. Prepare GitHub (before changing DNS)

1. Review the copy and confirm that `hello@ocampan.com` receives mail.
2. Confirm the repository's plan/visibility supports GitHub Pages. A private source
   repository does not make the Pages website private.
3. In the **Ocampan organization settings > Pages**, verify `ocampan.com` using
   GitHub's supplied TXT record. Keep the verification record afterward to
   protect against domain takeover.
4. In **Ocampan/homepage > Settings > Pages > Build and deployment**, choose
   **GitHub Actions**. Allow GitHub Actions and the actions used by the workflow.
5. Set the repository's **default branch to `main`** under GitHub's branch settings.
   Protect `main` with a ruleset requiring pull requests and the **Build and test**
   check. Under **Settings > Environments > github-pages**, permit deployments
   only from `main`; optionally require a deployment reviewer. Update any existing
   environment rule that still names the former deployment branch.
6. Merge the migration into `main` on GitHub. The workflow builds with the
   committed lockfile, tests the actual output at both `/` and `/homepage`,
   uploads only `_site`, then deploys that exact artifact. PRs only build/test;
   they do not get deployment permissions, publish previews, or touch production.
   No PAT, SSH key, or external hosting credentials are required.
7. Before assigning the custom domain, inspect the initial deployment at
   `https://ocampan.github.io/homepage/`. For this temporary preview, set
   `url: https://ocampan.github.io` and `baseurl: /homepage` in `_config.yml`
   and deploy, or inspect a local build if you do not want a temporary config
   commit. Restore `url: https://www.ocampan.com` and `baseurl: ""` before cutover.
   The production workflow intentionally does not auto-detect a preview URL.
8. Disable the old GitLab pipeline/schedules and any server-side deployment hooks
   or mirroring before proceeding. Revoke the old deployment SSH key and remove
   obsolete CI credentials once the old hosting rollback window has closed.
   Publishing this change only to GitHub cannot disable an existing GitLab pipeline.

### 2. Move the web domain, not the email

Save the current DNS zone and old web server addresses first. Lower the web
records' TTL (for example to 300 seconds) ahead of the change when possible.
Keep the old host available during cutover.

1. In GitHub **Settings > Pages > Custom domain**, save **www.ocampan.com**
   **before** pointing DNS to GitHub. `_config.yml` controls canonical URLs, not
   GitHub's domain binding. An Actions deployment does not require a `CNAME` file.
2. At the DNS provider, replace only the conflicting **web** A/AAAA/CNAME records:

   | Type | Name | Value |
   | --- | --- | --- |
   | CNAME | `www` | `ocampan.github.io` |
   | A | `@` | `185.199.108.153` |
   | A | `@` | `185.199.109.153` |
   | A | `@` | `185.199.110.153` |
   | A | `@` | `185.199.111.153` |

   Remove stale apex/www AAAA records unless replacing them with GitHub's
   [documented IPv6 addresses][custom-domains]. Do not use wildcard DNS.
   If using Cloudflare DNS, start with these records **DNS only** (not proxied).
   No Worker, Pages project, redirect service, or mailer is needed.
3. **Preserve all MX, SPF, DKIM, DMARC, verification, mail host, and unrelated
   subdomain records.** Check whether MX points at `ocampan.com` itself, or mail
   clients use the apex/www hostname: changing those web records would also
   redirect that mail traffic. Move those dependencies to the email provider's
   documented mail hostnames before switching. If the current web server also
   hosts email, migrate email separately before cancelling it.
4. Wait for GitHub's DNS check and certificate provisioning (up to 24 hours).
   Enable **Enforce HTTPS** as soon as it becomes available. If issuance fails,
   check stale AAAA records, proxying, and restrictive CAA records against
   [GitHub's HTTPS guidance][https].
5. Confirm both `https://www.ocampan.com` and `https://ocampan.com` work.
   With both domains configured correctly, GitHub redirects the apex to `www`.

### 3. Launch acceptance checklist

- The deployment is green and serves the reviewed content.
- Apex redirects to `https://www.ocampan.com`; HTTPS is valid on both hosts.
- Desktop and mobile layouts, keyboard navigation, and the email link work.
- `/robots.txt` and `/sitemap.xml` reference the production domain.
- An unknown path shows the custom 404 with a route home.
- Former `/tools/*` and PHP URLs return 404, never raw PHP or legacy tools.
  GitHub Pages cannot reproduce Apache rewrite rules or server-side redirects;
  the old form is intentionally retired, not replaced with a static imitation.
- Send a test email to `hello@ocampan.com` from an external account and verify receipt.
- Leave the former web host available for at least the old DNS TTL and a short
  observation window. Cancel web hosting only once web and email checks pass;
  retain domain registration, DNS, and email hosting.

## Ongoing publishing and recovery

1. Create a branch, edit the Jekyll source/configuration, and preview locally.
2. Push the branch to the `origin` remote and open a PR against `main`.
3. Require passing **Build and test** and review, then merge.
4. Every push to `main` builds/tests/deploys automatically. The deployment job
   alone receives Pages/OIDC permissions. Production runs are serialized and do
   not cancel a deployment in progress. Manual **Run workflow** is also available
   on `main`; a manual run on another branch can test but cannot deploy.
5. A failed build/test leaves the last successful site live. If deployment fails,
   inspect the **GitHub Pages** workflow and retry after correcting the cause.

For a bad content release, **revert the offending commit with a new PR** and merge;
the same pipeline publishes the rollback. Do not force-push or depend on an
expiring Actions artifact for recovery. For a first-launch outage, restore the
saved web DNS records while leaving email records unchanged. Keep GitHub's domain
verification in place; remove DNS pointing at Pages before ever removing its
custom-domain binding or deleting the repository.

Routine maintenance is limited to reviewing dependency/action updates and checking
the domain, HTTPS, and mailbox. There is no running application server to patch.

References: [GitHub Pages custom workflows][workflows],
[custom-domain DNS and redirects][custom-domains], [HTTPS][https].

[workflows]: https://docs.github.com/en/pages/getting-started-with-github-pages/using-custom-workflows-with-github-pages
[custom-domains]: https://docs.github.com/en/pages/configuring-a-custom-domain-for-your-github-pages-site/managing-a-custom-domain-for-your-github-pages-site
[https]: https://docs.github.com/en/pages/getting-started-with-github-pages/securing-your-github-pages-site-with-https
