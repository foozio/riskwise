#!/bin/bash
set -e

# Copy public directory contents to shared volume if it's empty
if [ ! "$(ls -A /var/www/public)" ]; then
    echo "Copying public directory contents to shared volume..."
    cp -r /var/www/public-backup/* /var/www/public/ 2>/dev/null || true
fi

# Execute the original command
exec "$@"