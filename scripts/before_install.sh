#!/bin/bash
set -euxo pipefail

# Stop apache before deployment
systemctl stop httpd