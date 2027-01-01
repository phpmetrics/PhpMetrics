# frozen_string_literal: true

# Homebrew formula for PhpMetrics.
#
# This file is the source of truth, but it is NOT what `brew install` reads:
# Homebrew only looks inside "taps", i.e. repositories named homebrew-<something>.
# .github/workflows/homebrew.yml publishes this formula to PhpMetrics/homebrew-phpmetrics
# when a stable release is promoted, which is what users actually install from:
#
#     brew tap phpmetrics/phpmetrics
#     brew install phpmetrics
#
# The workflow opens a pull request to update url and sha256 here.
# Do not bump them by hand; everything else can be edited freely.
#
# The formula ships the phar rather than the standalone binaries attached to each
# release. Those are ad-hoc signed (CodeDirectory identifier "micro.sfx", no
# Developer ID and no notarization), so macOS does run them once Homebrew has
# downloaded them, but shipping them would mean four url/sha256 pairs to keep in
# sync and a formula homebrew-core would not accept. The phar gives one formula
# for every architecture and matches what phpstan, php-cs-fixer and psalm do in
# homebrew-core. The cost is `depends_on "php"`, which pulls Homebrew's own PHP
# even for a user who already has one.
class Phpmetrics < Formula
  desc "Static analyzer for PHP: coupling, cyclomatic complexity, maintainability index"
  homepage "https://phpmetrics.github.io/"
  # Homebrew reads the version off the tag in the url, dropping the "v" prefix.
  url "https://github.com/PhpMetrics/PhpMetrics/releases/download/v2.12.0/phpmetrics.phar"
  sha256 "b75fa7c8e65808214ab77ed5f52aa5d15f0687f425f00ddd1bf61128b89823c7"
  license "MIT"

  livecheck do
    url :stable
    strategy :github_latest
  end

  depends_on "php"

  def install
    libexec.install "phpmetrics.phar"

    # A wrapper rather than a symlink: it pins the php Homebrew depends on,
    # instead of whichever php happens to come first in the user's PATH.
    (bin/"phpmetrics").write <<~SHELL
      #!/bin/bash
      exec "#{formula_opt_bin("php")}/php" "#{libexec}/phpmetrics.phar" "$@"
    SHELL
  end

  test do
    # --version prints "PhpMetrics <version> <https://phpmetrics.github.io/>"
    assert_match version.to_s, shell_output("#{bin}/phpmetrics --version")

    (testpath/"src/Foo.php").write <<~PHP
      <?php
      class Foo
      {
          public function bar($a)
          {
              return $a > 0 ? $a : -$a;
          }
      }
    PHP

    system bin/"phpmetrics", "--report-json=#{testpath}/report.json", "#{testpath}/src"
    assert_path_exists testpath/"report.json"
  end
end
