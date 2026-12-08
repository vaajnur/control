#!/bin/sh
# Register control.develop (and neighbors) on shared :80 proxy.
set -e

PROJECT_DIR="$(cd "$(dirname "$0")/../.." && pwd)"
PROXY_CONF="$PROJECT_DIR/docker/nginx/control.develop.proxy.conf"
YANA_PROXY="/mnt/data/yanalukacher.ru/docker/nginx/yanalukacher.develop.proxy.conf"
ECMA_CONF="$PROJECT_DIR/docker/nginx/ecma-script.develop.conf"
BITRIX_PROXY="/mnt/data/bitrix_course/docker/nginx/bitrix-course.develop.proxy.conf"
VUE3_PROXY="/mnt/data/vue3-course/docker/nginx/vue3-course.develop.proxy.conf"
PHP8_PROXY="/mnt/data/php8/docker/nginx/php8-course.develop.proxy.conf"
BITRIX24_PROXY="/mnt/data/exam31/docker/nginx/bitrix24.develop.proxy.conf"
COURSES_PROXY="/mnt/data/courses/docker/nginx/courses.develop.proxy.conf"

# Free :80 from sandboxes that catch all Host headers / bind exclusively
for name in php8-web-1 ecma_script-web-1 bitrix_course-web-1; do
  if docker ps --format '{{.Names}}' | grep -qx "$name"; then
    echo "Stopping $name (holds :80)..."
    docker stop "$name" >/dev/null
  fi
done

docker rm -f control_proxy >/dev/null 2>&1 || true

MOUNTS="-v $PROXY_CONF:/etc/nginx/conf.d/control.develop.conf:ro"
if [ -f "$YANA_PROXY" ]; then
  MOUNTS="$MOUNTS -v $YANA_PROXY:/etc/nginx/conf.d/yanalukacher.develop.conf:ro"
fi
if [ -f "$ECMA_CONF" ] && [ -d /mnt/data/ecma_script/public ]; then
  MOUNTS="$MOUNTS -v $ECMA_CONF:/etc/nginx/conf.d/ecma-script.develop.conf:ro"
  MOUNTS="$MOUNTS -v /mnt/data/ecma_script/public:/var/www/ecma:ro"
  MOUNTS="$MOUNTS -v /mnt/data/ecma_script/examples:/var/www/ecma-examples:ro"
  MOUNTS="$MOUNTS -v /mnt/data/ecma_script/es-interview-qa.md:/var/www/ecma-interview.md:ro"
fi
if [ -f "$BITRIX_PROXY" ]; then
  MOUNTS="$MOUNTS -v $BITRIX_PROXY:/etc/nginx/conf.d/bitrix-course.develop.conf:ro"
fi
if [ -f "$VUE3_PROXY" ]; then
  MOUNTS="$MOUNTS -v $VUE3_PROXY:/etc/nginx/conf.d/vue3-course.develop.conf:ro"
fi
if [ -f "$PHP8_PROXY" ]; then
  MOUNTS="$MOUNTS -v $PHP8_PROXY:/etc/nginx/conf.d/php8-course.develop.conf:ro"
fi
if [ -f "$BITRIX24_PROXY" ]; then
  MOUNTS="$MOUNTS -v $BITRIX24_PROXY:/etc/nginx/conf.d/bitrix24.develop.conf:ro"
fi
if [ -f "$COURSES_PROXY" ]; then
  MOUNTS="$MOUNTS -v $COURSES_PROXY:/etc/nginx/conf.d/courses.develop.conf:ro"
fi

echo "Starting control_proxy on :80..."
# shellcheck disable=SC2086
docker run -d \
  --name control_proxy \
  --restart unless-stopped \
  --network host \
  $MOUNTS \
  nginx:1.27-alpine >/dev/null

sleep 1
docker exec control_proxy nginx -t
echo "proxy ready — open http://control.develop/"
echo "             — open http://bitrix-course.develop/ (PHP :8102)"
echo "             — open http://vue3-course.develop/ (nginx :8103)"
echo "             — open http://php8-course.develop/ (PHP :8104)"
echo "             — open http://bitrix24.develop/ (nginx :8105)"
echo "             — open http://courses.develop/ (nginx :8106)"
