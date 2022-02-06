#!/bin/bash

set -xe

ls -la $CI_PROJECT_DIR
version=$( ./gitversion $CI_PROJECT_DIR /nonormalize /verbosity Verbose /output buildserver /showvariable SemVer )
sed -i 's/<version>.\+<\/version>/<version>$version<\/version>/' $1
git commit -m "version"
