serve:
  @echo "Serving website at https://papa.orb.local"
  @docker run -it --rm --name papa -v "$PWD":/usr/src -w /usr/src php:8.2-alpine php -S 0.0.0.0:8022 -t /usr/src
