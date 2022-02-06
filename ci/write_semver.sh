#!/bin/bash

set -xe

if [ "$#" == 0 ] then
    echo "xml file missing"
    exit(-1)
fi

docker run --rm -v "$(pwd):/repo" gittools/gitversion:5.6.6 /repo /output json /showvariable SemVer > version.txt
