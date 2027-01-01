# Contribute

In order to run unit tests, please install the dev dependencies:

    curl -sS https://getcomposer.org/installer | php
    php composer.phar install

Then, in order to run the test suite:

    ./vendor/bin/phpunit

Thanks for your help.

## Why the code is so old?

### Philosophy

PhpMetrics has several goals:
+ be stable
+ be performant
+ run on the **maximum of PHP versions** (PHP 5.6 to PHP 8.6)
+ be installable everywhere, **without dependency conflicts**

For these reasons, the code of PhpMetrics is intentionally written in "legacy" PHP.

### Dependencies

Not all projects are on the latest version of PHP, Symfony, or Laravel. Yes, there are projects that use Symfony 2. And these projects may also need metrics and quality.

For these reasons, PhpMetrics comes with the minimum of dependencies. Only the dependency on `nikic/php-parser` is accepted.

No Pull Request that modifies the `require` block will be accepted.


## Releasing

Releases are cut by the `Release` GitHub Actions workflow
(`.github/workflows/release.yml`). Never tag by hand.

### Cutting a release

Open the [`Release` workflow](https://github.com/phpmetrics/PhpMetrics/actions/workflows/release.yml),
click "Run workflow" and give the version.

The version MUST start with `v` and follow the `vX.Y.Z` format. An optional
`rcN`, `alphaN` or `betaN` suffix is allowed (e.g. `v3.0.0rc9`). The workflow
refuses any other format, and refuses a tag that already exists.

The workflow always checks out `master`, whatever branch it is dispatched from,
then:

1. bumps the version in the sources (`make tag`), including `getVersion()` and
   the Debian changelog;
2. runs the test suite on PHP 8.3, builds the phar, the Debian package and
   the standalone binaries (`make build`), then runs the `binary` test group
   against them;
3. commits the bump and the artifacts, tags that commit and pushes the tag.
   `master` is protected and never receives this commit: it only lives under
   the tag, which is why `getVersion()` on `master` lags behind the latest tag;
4. publishes a GitHub release with generated notes and the artifacts attached.

The workflow tests a single PHP version. Make sure the CI matrix is green on
`master` before releasing.

### Promoting the release

Every release is published as a **pre-release**, so GitHub never labels it
"latest" on its own. Download the artifacts from the
[releases page](https://github.com/phpmetrics/PhpMetrics/releases), check
them, then edit the release and untick "Set as a pre-release".

Promoting triggers the `Homebrew` workflow (`.github/workflows/homebrew.yml`).
For a stable `vX.Y.Z` tag, it publishes the formula to the
`PhpMetrics/homebrew-phpmetrics` tap, then opens a pull request to update
`Formula/phpmetrics.rb` on protected `master`. Tags with an `rc`, `alpha` or
`beta` suffix are skipped.

The tap requires `HOMEBREW_TAP_TOKEN` with write access to its contents.
Without it, the workflow warns and skips the tap update. Enable **Allow
GitHub Actions to create and approve pull requests** in the repository's
Actions settings for the pull request step. To retry, run `Homebrew`
manually from `master` with the stable tag.

### When something goes wrong

If the workflow fails before the "Tag and push" step, nothing has been
published: fix the cause and run it again with the same version.

If it fails after the tag has been pushed, running it again is refused because
the tag exists. Delete the tag (`git push origin :refs/tags/vX.Y.Z`), delete
the GitHub release if one was created, then run the workflow again. Do it
quickly: Packagist indexes git tags, not GitHub releases, so composer users may
already see the version. For the same reason, never push a test tag to this
repository.

### Legacy: `make release`

`make release TAG=vX.Y.Z` is the former local process: it builds inside the
`phpmetrics/releasing` Docker image, then commits, tags and pushes from your
machine. It is kept as a fallback when GitHub Actions is unavailable, and does
not publish the GitHub release. It needs `docker`, `make` and an SSH agent
with push access. Prefer the workflow.
