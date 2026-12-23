#!/usr/bin/env bash
# Runs on GitHub: turns the DEPLOY_SSH secret into an SSH host named "trial".
# The secret holds "<host> <port> <user>", a known_hosts entry and the private key.
# Extra spaces, blank lines and lost line breaks are tolerated. Values are never printed.
set -euo pipefail
umask 077
mkdir -p ~/.ssh
flat=$(printf '%s' "$DEPLOY_SSH" | tr -s '\r\n\t ' ' ')
problem=0
fail() { echo "::error::DEPLOY_SSH: $1"; problem=1; }

if [[ "$flat" =~ ([0-9]+\.[0-9]+\.[0-9]+\.[0-9]+)\ ([0-9]+)\ ([a-z][a-z0-9_]+) ]]; then
    printf 'Host trial\n  HostName %s\n  Port %s\n  User %s\n  IdentityFile ~/.ssh/id_deploy\n  IdentitiesOnly yes\n  StrictHostKeyChecking yes\n  ConnectTimeout 20\n  ServerAliveInterval 15\n' \
        "${BASH_REMATCH[1]}" "${BASH_REMATCH[2]}" "${BASH_REMATCH[3]}" > ~/.ssh/config
else
    fail "the first line (host, port, user) is missing"
fi

if [[ "$flat" =~ (\[[0-9.]+\]:[0-9]+\ ssh-ed25519\ [A-Za-z0-9+/=]+) ]]; then
    printf '%s\n' "${BASH_REMATCH[1]}" > ~/.ssh/known_hosts
else
    fail "the second line (server identity) is missing"
fi

if [[ "$flat" =~ -----BEGIN\ OPENSSH\ PRIVATE\ KEY-----(.*)-----END\ OPENSSH\ PRIVATE\ KEY----- ]]; then
    {
        echo '-----BEGIN OPENSSH PRIVATE KEY-----'
        printf '%s' "${BASH_REMATCH[1]}" | tr -d ' ' | fold -w 70
        printf '\n%s\n' '-----END OPENSSH PRIVATE KEY-----'
    } > ~/.ssh/id_deploy
    ssh-keygen -y -P '' -f ~/.ssh/id_deploy > /dev/null 2>&1 || fail "the private key is damaged"
elif [[ "$flat" == *"BEGIN OPENSSH PRIVATE KEY"* ]]; then
    fail "the private key is cut off at the end"
else
    fail "the private key is missing"
fi
exit $problem
