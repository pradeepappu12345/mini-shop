#!/usr/bin/env bash
# Runs on GitHub: turns the DEPLOY_SSH secret into an SSH host named "trial".
# Line 1: <host> <port> <user>. Line 2: known_hosts entry. Remaining lines: private key.
set -euo pipefail
umask 077
mkdir -p ~/.ssh
value=$(printf '%s\n' "$DEPLOY_SSH" | tr -d '\r')
read -r host port user <<< "$(sed -n 1p <<< "$value")"
sed -n 2p <<< "$value" > ~/.ssh/known_hosts
sed 1,2d <<< "$value" > ~/.ssh/id_deploy
ssh-keygen -y -P '' -f ~/.ssh/id_deploy > /dev/null 2>&1 || { echo "::error::DEPLOY_SSH does not contain a valid private key"; exit 1; }
printf 'Host trial\n  HostName %s\n  Port %s\n  User %s\n  IdentityFile ~/.ssh/id_deploy\n  IdentitiesOnly yes\n  StrictHostKeyChecking yes\n' "$host" "$port" "$user" > ~/.ssh/config
