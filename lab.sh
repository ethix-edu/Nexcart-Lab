#!/bin/bash
# NexCart Lab — control script
# Usage: ./lab.sh {start|stop|restart|reset|destroy|status|logs}
set -e
cd "$(dirname "$0")"

case "$1" in
  start)
    docker compose up -d --build
    echo "NexCart is starting. Give the DB ~15-20s to initialize, then visit http://localhost:8080"
    ;;
  stop)
    docker compose stop
    ;;
  restart)
    docker compose restart
    echo "NOTE: restart keeps whatever state the containers are in (including"
    echo "a defaced site or a rotated hidden-admin password). Use 'reset' for a clean slate."
    ;;
  reset)
    echo "Tearing down containers and recreating from scratch — this wipes ALL state"
    echo "(database, uploaded files, defaced site, everything) back to pristine."
    docker compose down
    docker compose up -d --build
    echo "Reset complete. Give the DB ~15-20s, then visit http://localhost:8080"
    ;;
  destroy)
    docker compose down --rmi local -v
    echo "Containers, network, and built images removed."
    ;;
  status)
    docker compose ps
    ;;
  logs)
    docker compose logs -f
    ;;
  *)
    echo "Usage: $0 {start|stop|restart|reset|destroy|status|logs}"
    exit 1
    ;;
esac
