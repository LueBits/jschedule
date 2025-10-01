#!/bin/bash

# Function to display usage
usage() {
    echo "Usage: $0 -n <name> [-v <version>]"
    exit 1
}

# Parse command line arguments
while getopts ":n:v:" opt; do
    case $opt in
        n) name="$OPTARG" ;;
        v) version="$OPTARG" ;;
        *) usage ;;
    esac
done

# Check for mandatory parameter
if [ -z "$name" ]; then
    usage
fi

# Default version to empty if not provided
version=${version:-""}

# Determine if patching is needed
patchVersion=false
if [ "$version" == "git" ]; then
    version=$(git describe --tags --abbrev=0) 
    patchVersion=true
fi

echo $version