#!/bin/bash

set -xe

version=$( ./gitversion /nonormalize /verbosity Quiet /output buildserver /showvariable SemVer )
sed -i 's/<version>.\+<\/version>/<version>$version<\/version>/' $1
git commit -m "version"
