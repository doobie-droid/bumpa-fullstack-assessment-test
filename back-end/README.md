# BACKEND
This project uses Docker to simplify environment setup.

## Getting Started

1. Make sure you have [Docker](https://www.docker.com/get-started) and [Docker Compose](https://docs.docker.com/compose/install/) installed.

2. Run the following command in the project root (backend) to build and start the containers: 

```bash
docker-compose up -d --build
```
3. Run the following command in the project root (backend) to run your unit tests

```bash
docker-compose exec app php artisan test
```
4. You can visit the backend documentation [here](http://localhost:8000/documentation)