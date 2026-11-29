# The version being built, not the previous one: the .deb takes its version from
# the top entry of artifacts/debian/changelog, which `changelog-deb` writes with
# $(TAG). Only used by the echo below.
RELEASE_VERSION=$(patsubst v%,%,$(TAG))

# Build deb
#build-deb: build-phar
build-deb:
	@echo Copying phar
	@mkdir -p artifacts/debian/bin
	@cp ${BUILD_DIR}/phpmetrics.phar artifacts/debian/bin/phpmetrics

	@echo "Building .deb (${RELEASE_VERSION})"
	cd artifacts && dpkg-buildpackage -us -uc
	@echo moving deb
	mv phpmetrics*.deb ${BUILD_DIR}/phpmetrics.deb
	mv phpmetrics*.dsc ${BUILD_DIR}/phpmetrics.dsc
	mv phpmetrics*.tar.gz ${BUILD_DIR}/phpmetrics.tar.gz
	mv phpmetrics*.changes ${BUILD_DIR}/phpmetrics.changes
	rm -Rf artifacts/debian/phpmetrics artifacts/debian/tmp artifacts/debian/bin artifacts/debian/*.log

# The new entry gets the version being released ($(TAG)); the git log range starts
# at the latest existing tag (CURRENT_TAG), as the new tag does not exist yet here.
changelog-deb:
	@echo "phpmetrics ($(shell echo $(TAG) | sed s/^v//)) unstable; urgency=low" >/tmp/changelog
	@echo >> artifacts/debian/changelog
	@git log $(CURRENT_TAG)..HEAD --pretty=format:'   * %s ' --reverse >> /tmp/changelog
	@echo >> /tmp/changelog
	@echo >> /tmp/changelog
	@echo  "  -- Jean-François Lépine <lepinejeanfrancois@yahoo.fr>  $(shell date --rfc-2822)" >> /tmp/changelog
	@echo >> /tmp/changelog
	@# prepend to changelog
	@cat /tmp/changelog|cat - artifacts/debian/changelog > /tmp/out && mv /tmp/out artifacts/debian/changelog
	@echo >> artifacts/debian/changelog