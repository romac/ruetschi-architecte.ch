serve env='dev':
  @echo "Environment: {{env}}"
  @echo "Serving website at https://papa.orb.local"
  @docker run --pull=always --name papa --rm -e APP_ENV={{env}} -e SERVER_NAME=:80 -v $PWD:/app -p 80:80 --tty dunglas/frankenphp:1-php8.5-trixie

deploy branch='main':
  @echo "Deploying branch '{{branch}}' to https://papa.orb.local"
  @git push deploy {{branch}}
