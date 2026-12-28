# EFORGE staging

The public demo runs at [eforge-staging.up.railway.app](https://eforge-staging.up.railway.app).
Use fictional details for demo registrations and orders. The demo does not process payments.

## Publishing an update

1. Check the current branch with `git status -sb`. Railway watches `staging` on GitHub.
2. Run `npm run build` and `php artisan test --compact` against the local test setup.
3. Review the diff, commit the intended files, then push with `git push origin staging`.
4. Check the commit in Railway under the `staging` environment and the `eforge-staging` service.
   After it succeeds, check `/up`, the homepage, product photos, `/shop`, `/about` and `/contact` over HTTPS.

If a push does not trigger a build, open the service's Settings → Source. Confirm the branch
is `staging` and auto-deploy is enabled. The Railway GitHub App needs access to
`BearSoleh/electric-mobility-store` only. Compare the deployment commit with
`git rev-parse origin/staging` before sharing the preview.

## Runtime

The root Dockerfile builds the front end and serves Laravel through Apache. The service domain
and the container must use the same port. The default is 8080. A single private volume at
`/var/www/html/storage/app` keeps the staging SQLite database, product uploads and generated
application key across deployments. Local MySQL data and accounts stay on the development machine.

`deploy/start-staging.sh` runs pending migrations after the volume is mounted. The first start
loads the demo categories and sample catalogue. The EforgeCatalogSeeder then imports ten models and hides the four sample products once per volume, tracked by storage/app/.eforge-v1. Keep the volume attached, use one replica, and avoid destructive
database resets. Keep secrets, private uploads and database backups out of Git.
