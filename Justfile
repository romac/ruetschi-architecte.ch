serve:
  @echo "Serving website at https://papa.orb.local"
  @docker run --name papa --rm -e SERVER_NAME=:80 -v $PWD:/app -p 80:80 --tty dunglas/frankenphp
