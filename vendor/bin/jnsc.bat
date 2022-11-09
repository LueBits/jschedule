@ECHO OFF
setlocal DISABLEDELAYEDEXPANSION
SET BIN_TARGET=%~dp0/../vortrixs/joomla-namespace-checker/bin/jnsc
php "%BIN_TARGET%" %*
