# Previous release of the line being released, by version, not by reachability
# from HEAD: since release commits are no longer merged into master, git describe
# wouldn't find them as ancestors (git tag alone sorts alphabetically:
# v3.0.0rc7 > v2.10.0).
#
# The line has to be restricted to the major of $(TAG), otherwise the 3.x
# pre-release tags win over the whole 2.x line and `changelog-deb` would list
# the commits since a tag that is not even on master. "v2.11.1" gives the glob
# "v2.*", hence v2.11.0; without TAG the glob is "v*", i.e. the newest tag of
# the repository.
TAG_LINE=$(addsuffix .,$(firstword $(subst ., ,$(patsubst v%,%,$(TAG)))))
CURRENT_TAG=$(shell git tag --list 'v$(TAG_LINE)*' --sort=-v:refname | head -1)
BUILD_DIR=releases

include artifacts/phar/Makefile
include artifacts/debian/Makefile
include artifacts/standalone/Makefile

prepare-build:
	@# Disable the deletion of all releases packages as task build-debian is disabled.
	@#rm -Rf ${BUILD_DIR}
	@#mkdir ${BUILD_DIR}
	@# Only remove the phar that must be replaced by the new release.
	@rm -f ${BUILD_DIR}/phpmetrics.phar

build: prepare-build build-phar build-deb build-standalone
	./vendor/bin/phpunit -c phpunit.xml.dist --group=binary &&	echo "Done"

clear:
	rm -Rf *.buildinfo
	rm -Rf bin/build
