serve env='prod':
  @echo "Environment: {{env}}"
  @echo "Serving website at https://papa.orb.local"
  @APP_ENV={{env}} docker compose up

# Start the website in the background.
up env='prod':
  @APP_ENV={{env}} docker compose up -d

# Stop the website and remove its container and network.
down:
  @docker compose down

restart:
  @docker compose restart papa

logs:
  @docker compose logs --follow papa

status:
  @docker compose ps

# Run PHP with the website's runtime, even when the website is stopped.
php *args:
  @docker compose run --rm --no-deps papa php {{args}}

deploy branch='main':
  @echo "Deploying branch '{{branch}}' to https://papa.orb.local"
  @git push deploy {{branch}}
