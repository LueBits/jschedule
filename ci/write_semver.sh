#!/bin/bash

set -xe

docker run --rm -v "$(pwd):/repo" gittools/gitversion:5.6.6 /repo /output json /showvariable SemVer > version.txt

version=$( cat version.txt )
sed -i 's/<version>.\+<\/version>/<version>0.1.0<\/version>/' $1
git commit -m "version"
